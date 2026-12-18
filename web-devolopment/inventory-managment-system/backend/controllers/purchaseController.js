
const mongoose = require("mongoose");
const Purchase = require("../models/Purchase");
const Supplier = require("../models/Supplier");
const Warehouse = require("../models/Warehouse");
const Product = require("../models/Product");
const Inventory = require("../models/Inventory");
const StockMovement = require("../models/StockMovement");

const createPurchase = async (req, res) => {
  try {
    const {
      supplierId,
      warehouseId,
      items,
      discount = 0,
      tax = 0,
      notes
    } = req.body;

    if (!supplierId || !warehouseId || !items || !items.length) {
      return res.status(400).json({
        message: "Supplier, warehouse and items are required"
      });
    }

    if (
      !mongoose.Types.ObjectId.isValid(supplierId) ||
      !mongoose.Types.ObjectId.isValid(warehouseId)
    ) {
      return res.status(400).json({
        message: "Invalid supplier or warehouse ID"
      });
    }

    const supplier = await Supplier.findOne({
      _id: supplierId,
      isDeleted: false,
      isActive: true
    });

    if (!supplier) {
      return res.status(404).json({
        message: "Supplier not found"
      });
    }

    const warehouse = await Warehouse.findOne({
      _id: warehouseId,
      isDeleted: false,
      isActive: true
    });

    if (!warehouse) {
      return res.status(404).json({
        message: "Warehouse not found"
      });
    }

    const purchaseItems = [];
    let subtotal = 0;

    for (const item of items) {
      if (
        !mongoose.Types.ObjectId.isValid(item.productId) ||
        !Number.isInteger(Number(item.quantity)) ||
        Number(item.quantity) <= 0 ||
        !Number.isFinite(Number(item.purchasePrice)) ||
        Number(item.purchasePrice) < 0
      ) {
        return res.status(400).json({
          message: "Invalid product, quantity or purchase price"
        });
      }

      const product = await Product.findOne({
        _id: item.productId,
        isDeleted: false,
        isActive: true
      });

      if (!product) {
        return res.status(404).json({
          message: `Product not found: ${item.productId}`
        });
      }

      const quantity = Number(item.quantity);
      const purchasePrice = Number(item.purchasePrice);
      const total = quantity * purchasePrice;

      subtotal += total;

      purchaseItems.push({
        product: product._id,
        quantity,
        purchasePrice,
        total
      });
    }

    const discountAmount = Number(discount);
    const taxAmount = Number(tax);

    if (
      !Number.isFinite(discountAmount) ||
      !Number.isFinite(taxAmount) ||
      discountAmount < 0 ||
      taxAmount < 0 ||
      discountAmount > subtotal
    ) {
      return res.status(400).json({
        message: "Invalid discount or tax"
      });
    }

    const grandTotal = subtotal - discountAmount + taxAmount;

    const purchase = await Purchase.create({
      purchaseNumber: `PUR-${Date.now()}`,
      supplier: supplierId,
      warehouse: warehouseId,
      items: purchaseItems,
      subtotal,
      discount: discountAmount,
      tax: taxAmount,
      grandTotal,
      notes: notes || "",
      createdBy: req.user._id
    });

    return res.status(201).json({
      message: "Purchase created successfully",
      purchase
    });

  } catch (error) {
    return res.status(500).json({
      message: error.message
    });
  }
};

const getPurchaseById = async (req, res) => {
  try {
    const { id } = req.params;

    if (!mongoose.Types.ObjectId.isValid(id)) {
      return res.status(400).json({
        message: "Invalid purchase ID"
      });
    }

    const purchase = await Purchase.findById(id)
      .populate("supplier", "name companyName phone email")
      .populate("warehouse", "name code city")
      .populate("items.product", "name sku purchasePrice sellingPrice")
      .populate("createdBy", "name email");

    if (!purchase) {
      return res.status(404).json({
        message: "Purchase not found"
      });
    }

    return res.status(200).json({
      message: "Purchase details fetched successfully",
      purchase
    });

  } catch (error) {
    return res.status(500).json({
      message: error.message
    });
  }
};


const getPurchases = async (req, res) => {
  try {
    const {
      search,
      status,
      paymentStatus,
      page = 1,
      limit = 10
    } = req.query;

    const currentPage = Math.max(1, parseInt(page) || 1);
    const perPage = Math.min(100, Math.max(1, parseInt(limit) || 10));

    const filter = {};

    if (search) {
      filter.purchaseNumber = {
        $regex: search,
        $options: "i"
      };
    }

    if (status) {
      filter.status = status;
    }

    if (paymentStatus) {
      filter.paymentStatus = paymentStatus;
    }

    const totalPurchases = await Purchase.countDocuments(filter);

    const purchases = await Purchase.find(filter)
      .populate("supplier", "name companyName")
      .populate("warehouse", "name code")
      .populate("createdBy", "name")
      .sort({ createdAt: -1 })
      .skip((currentPage - 1) * perPage)
      .limit(perPage);

    return res.status(200).json({
      totalPurchases,
      currentPage,
      limit: perPage,
      totalPages: Math.ceil(totalPurchases / perPage),
      purchases
    });

  } catch (error) {
    return res.status(500).json({
      message: error.message
    });
  }
};



const updatePurchaseStatus = async (req, res) => {
  try {
    const { id } = req.params;
    const { status } = req.body;

    if (!mongoose.Types.ObjectId.isValid(id)) {
      return res.status(400).json({
        message: "Invalid purchase ID"
      });
    }

    const allowedStatuses = [
      "draft",
      "pending",
      "received",
      "cancelled"
    ];

    if (!allowedStatuses.includes(status)) {
      return res.status(400).json({
        message: "Invalid purchase status"
      });
    }

    const purchase = await Purchase.findById(id);

    if (!purchase) {
      return res.status(404).json({
        message: "Purchase not found"
      });
    }

    if (["received", "cancelled"].includes(purchase.status)) {
      return res.status(400).json({
        message: "This purchase can no longer be changed"
      });
    }

    if (status === "received") {
      for (const item of purchase.items) {
        const product = await Product.findById(item.product);

        if (!product) {
          throw new Error("Purchase product not found");
        }

        let inventory = await Inventory.findOne({
          product: item.product,
          warehouse: purchase.warehouse
        });

        if (!inventory) {
          inventory = await Inventory.create({
            product: item.product,
            warehouse: purchase.warehouse,
            quantity: 0
          });
        }

        const previousQuantity = inventory.quantity;
        const newQuantity = previousQuantity + item.quantity;

        inventory.quantity = newQuantity;
        await inventory.save();

        const totalStock = await Inventory.aggregate([
          {
            $match: {
              product: product._id
            }
          },
          {
            $group: {
              _id: "$product",
              total: { $sum: "$quantity" }
            }
          }
        ]);

        product.quantity = totalStock[0]?.total || 0;
        await product.save();

        await StockMovement.create({
          product: item.product,
          warehouse: purchase.warehouse,
          movementType: "IN",
          quantity: item.quantity,
          previousQuantity,
          newQuantity,
          note: `Purchase received: ${purchase.purchaseNumber}`,
          createdBy: req.user._id
        });
      }
    }

    purchase.status = status;
    await purchase.save();

    return res.status(200).json({
      message: "Purchase status updated successfully",
      purchase
    });

  } catch (error) {
    return res.status(500).json({
      message: error.message
    });
  }
};



module.exports = {
  createPurchase,
  getPurchaseById,
  getPurchases,
  updatePurchaseStatus
};
