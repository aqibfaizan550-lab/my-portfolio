const mongoose = require("mongoose");
const Sale = require("../models/Sale");
const Product = require("../models/Product");
const Customer = require("../models/Customer");
const Warehouse = require("../models/Warehouse");
const Inventory = require("../models/Inventory");
const StockMovement = require("../models/stockMovement");
const { notifyAdmins } = require("../utils/notificationService");
const Expense = require("../models/Expense");
const { logActivity } = require("../utils/activityLogger");

const createSale = async (req, res) => {
  try {
    const {
      customerId,
      customerName,
      customerPhone,
      warehouseId,
      items,
      discount = 0,
      tax = 0,
      paymentMethod = "cash",
      paymentStatus = "paid",
      notes = ""
    } = req.body;

    if (!warehouseId || !mongoose.Types.ObjectId.isValid(warehouseId)) {
      return res.status(400).json({ message: "Valid warehouse is required" });
    }

    if (!Array.isArray(items) || items.length === 0) {
      return res.status(400).json({ message: "Sale items are required" });
    }

    if (
      !Number.isFinite(Number(discount)) ||
      !Number.isFinite(Number(tax)) ||
      Number(discount) < 0 ||
      Number(tax) < 0
    ) {
      return res.status(400).json({ message: "Invalid discount or tax" });
    }

    if (!["cash", "card", "bank_transfer", "other"].includes(paymentMethod)) {
      return res.status(400).json({ message: "Invalid payment method" });
    }

    if (!["unpaid", "partial", "paid"].includes(paymentStatus)) {
      return res.status(400).json({ message: "Invalid payment status" });
    }

    const warehouse = await Warehouse.findOne({
      _id: warehouseId,
      isActive: true,
      isDeleted: false
    });

    if (!warehouse) {
      return res.status(404).json({ message: "Warehouse not found" });
    }

    let customer = null;

    if (customerId) {
      if (!mongoose.Types.ObjectId.isValid(customerId)) {
        return res.status(400).json({ message: "Invalid customer ID" });
      }

      customer = await Customer.findOne({
        _id: customerId,
        isActive: true,
        isDeleted: false
      });

      if (!customer) {
        return res.status(404).json({ message: "Customer not found" });
      }
    }

    const saleItems = [];
    let subtotal = 0;

    for (const item of items) {
      if (
        !item.productId ||
        !mongoose.Types.ObjectId.isValid(item.productId) ||
        !Number.isInteger(Number(item.quantity)) ||
        Number(item.quantity) <= 0
      ) {
        return res.status(400).json({ message: "Invalid product or quantity" });
      }

      const product = await Product.findOne({
        _id: item.productId,
        isActive: true,
        isDeleted: false
      });

      if (!product) {
        return res.status(404).json({
          message: `Product not found: ${item.productId}`
        });
      }

      const inventory = await Inventory.findOne({
        product: product._id,
        warehouse: warehouseId
      });

      if (!inventory || inventory.quantity < Number(item.quantity)) {
        return res.status(400).json({
          message: `Insufficient stock for ${product.name}`,
          availableStock: inventory ? inventory.quantity : 0
        });
      }

      const quantity = Number(item.quantity);
      const rawCost = Number(product.purchasePrice ?? product.costPrice ?? 0);
      const rawPrice = Number(product.sellingPrice ?? product.price ?? 0);

      const costPrice = Number.isFinite(rawCost) ? rawCost : 0;
      const sellingPrice = Number.isFinite(rawPrice) ? rawPrice : 0;
      const total = quantity * sellingPrice;

      saleItems.push({
        product: product._id,
        productName: product.name,
        sku: product.sku,
        quantity,
        costPrice,
        sellingPrice,
        total
      });

      subtotal += total;
    }

    if (Number(discount) > subtotal) {
      return res.status(400).json({
        message: "Discount cannot be greater than subtotal"
      });
    }

    const grandTotal = subtotal - Number(discount) + Number(tax);

    const sale = await Sale.create({
      saleNumber: `SALE-${Date.now()}`,
      customer: customer ? customer._id : null,
      customerName: customer ? customer.name : (customerName || ""),
      customerPhone: customer ? customer.phone : (customerPhone || ""),
      warehouse: warehouseId,
      items: saleItems,
      subtotal,
      discount: Number(discount),
      tax: Number(tax),
      grandTotal,
      paymentMethod,
      paymentStatus,
      notes,
      createdBy: req.user._id
    });

    await logActivity(req, {
      action: "CREATE",
      module: "SALES",
      description: `Created sale ${sale.saleNumber}`,
      targetId: sale._id,
      targetModel: "Sale",
      metadata: {
        grandTotal: sale.grandTotal,
        itemsCount: sale.items.length
      }
    });

    res.status(201).json({
      message: "Sale created successfully",
      sale
    });

  } catch (error) {
    res.status(500).json({
      message: "Failed to create sale",
      error: error.message
    });
  }
};

const getSales = async (req, res) => {
  try {
    const page = Math.max(1, parseInt(req.query.page) || 1);
    const limit = Math.min(100, Math.max(1, parseInt(req.query.limit) || 10));
    const skip = (page - 1) * limit;

    const { search, status, paymentStatus, paymentMethod } = req.query;

    const filter = {};

    if (search) {
      filter.$or = [
        { saleNumber: { $regex: search,$options: "i" } },
        { customerName: { $regex: search,$options: "i" } },
        { customerPhone: { $regex: search,$options: "i" } }
      ];
    }

    if (status) filter.status = status;
    if (paymentStatus) filter.paymentStatus = paymentStatus;
    if (paymentMethod) filter.paymentMethod = paymentMethod;

    const totalSales = await Sale.countDocuments(filter);

    const sales = await Sale.find(filter)
      .populate("customer", "name phone email")
      .populate("warehouse", "name code")
      .populate("createdBy", "name email")
      .sort({ createdAt: -1 })
      .skip(skip)
      .limit(limit);

    res.status(200).json({
      totalSales,
      currentPage: page,
      limit,
      totalPages: Math.ceil(totalSales / limit),
      hasNextPage: page < Math.ceil(totalSales / limit),
      hasPreviousPage: page > 1,
      sales
    });

  } catch (error) {
    res.status(500).json({
      message: "Failed to fetch sales",
      error: error.message
    });
  }
};

const getSaleById = async (req, res) => {
  try {
    const { id } = req.params;

    if (!mongoose.Types.ObjectId.isValid(id)) {
      return res.status(400).json({
        message: "Invalid sale ID"
      });
    }

    const sale = await Sale.findById(id)
      .populate("customer", "name email phone companyName")
      .populate("warehouse", "name code city")
      .populate("items.product", "name sku image")
      .populate("createdBy", "name email");

    if (!sale) {
      return res.status(404).json({
        message: "Sale not found"
      });
    }

    res.status(200).json({
      message: "Sale details fetched successfully",
      sale
    });

  } catch (error) {
    res.status(500).json({
      message: "Failed to fetch sale details",
      error: error.message
    });
  }
};

const updateSaleStatus = async (req, res) => {
  try {
    const { id } = req.params;
    const { status } = req.body;

    if (!mongoose.Types.ObjectId.isValid(id)) {
      return res.status(400).json({ message: "Invalid sale ID" });
    }

    if (!["completed", "cancelled"].includes(status)) {
      return res.status(400).json({ message: "Invalid sale status" });
    }

    const sale = await Sale.findById(id);

    if (!sale) {
      return res.status(404).json({ message: "Sale not found" });
    }

    if (sale.status !== "draft") {
      return res.status(400).json({
        message: "Only draft sales can be completed or cancelled"
      });
    }

    if (status === "completed") {
      for (const item of sale.items) {
        const inventory = await Inventory.findOne({
          product: item.product,
          warehouse: sale.warehouse
        });

        if (!inventory || inventory.quantity < item.quantity) {
          return res.status(400).json({
            message: `Insufficient stock for ${item.productName}`,
            availableStock: inventory ? inventory.quantity : 0,
            requiredStock: item.quantity
          });
        }
      }

      for (const item of sale.items) {
        const inventory = await Inventory.findOne({
          product: item.product,
          warehouse: sale.warehouse
        });

        const previousQuantity = inventory.quantity;

        inventory.quantity -= item.quantity;
        await inventory.save();

        const productTotal = await Inventory.aggregate([
          {
            $match: {
              product: item.product
            }
          },
          {
            $group: {
              _id: null,
              totalQuantity: { $sum: "$quantity" }
            }
          }
        ]);

        await Product.findByIdAndUpdate(item.product, {
          quantity: productTotal[0]?.totalQuantity || 0
        });

        const updatedProduct = await Product.findById(item.product);

        if (
          updatedProduct &&
          updatedProduct.quantity <= updatedProduct.lowStockAlert
        ) {
          await notifyAdmins({
            type: "low_stock",
            title: "Low Stock Alert",
            message: `${updatedProduct.name} has only ${updatedProduct.quantity} units remaining.`,
            link: "/dashboard/inventory"
          });
        }

        await StockMovement.create({
          product: item.product,
          warehouse: sale.warehouse,
          movementType: "OUT",
          quantity: item.quantity,
          previousQuantity,
          newQuantity: inventory.quantity,
          note: `Sale ${sale.saleNumber}`,
          createdBy: req.user._id
        });
      }
    }

    sale.status = status;
    await sale.save();

    await logActivity(req, {
      action: status.toUpperCase(),
      module: "SALES",
      description: `Sale ${sale.saleNumber} status changed to ${status}`,
      targetId: sale._id,
      targetModel: "Sale"
    });

    res.status(200).json({
      message: status === "completed"
        ? "Sale completed and stock deducted successfully"
        : "Sale cancelled successfully",
      sale
    });

  } catch (error) {
    res.status(500).json({
      message: "Failed to update sale status",
      error: error.message
    });
  }
};

const getSaleInvoice = async (req, res) => {
  try {
    const { id } = req.params;

    if (!mongoose.Types.ObjectId.isValid(id)) {
      return res.status(400).json({
        message: "Invalid sale ID"
      });
    }

    const sale = await Sale.findById(id)
      .populate("customer", "name email phone address city")
      .populate("warehouse", "name code address city")
      .populate("createdBy", "name email");

    if (!sale) {
      return res.status(404).json({
        message: "Sale not found"
      });
    }

    if (sale.status !== "completed") {
      return res.status(400).json({
        message: "Invoice is available only for completed sales"
      });
    }

    const invoice = {
      invoiceNumber: sale.saleNumber,
      invoiceDate: sale.createdAt,

      business: {
        name: "StockFlow Inventory",
        address: "Your Business Address"
      },

      customer: {
        name: sale.customerName || sale.customer?.name || "Walk-in Customer",
        phone: sale.customerPhone || sale.customer?.phone || "",
        email: sale.customer?.email || "",
        address: sale.customer?.address || ""
      },

      warehouse: sale.warehouse,

      items: sale.items.map((item, index) => ({
        serialNumber: index + 1,
        productName: item.productName,
        sku: item.sku,
        quantity: item.quantity,
        price: item.sellingPrice,
        total: item.total
      })),

      subtotal: sale.subtotal,
      discount: sale.discount,
      tax: sale.tax,
      grandTotal: sale.grandTotal,

      paymentMethod: sale.paymentMethod,
      paymentStatus: sale.paymentStatus,
      status: sale.status,

      createdBy: sale.createdBy,
      notes: sale.notes
    };

    res.status(200).json({
      message: "Invoice generated successfully",
      invoice
    });

  } catch (error) {
    res.status(500).json({
      message: "Failed to generate invoice",
      error: error.message
    });
  }
};

module.exports = { createSale, getSales, getSaleById, updateSaleStatus, getSaleInvoice };