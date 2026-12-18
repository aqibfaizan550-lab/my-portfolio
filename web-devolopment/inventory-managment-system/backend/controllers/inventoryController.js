const mongoose = require("mongoose");
const Inventory = require("../models/Inventory");
const Product = require("../models/Product");
const Warehouse = require("../models/Warehouse");
const stockMovement = require("../models/stockMovement");

const initializeStock = async (req, res) => {
    try {
        const { productId, warehouseId, quantity } = req.body;

        if (!productId || !warehouseId || quantity === undefined) {
            return res.status(400).json({
                success: false,
                message: "Product, warehouse and quantity are required"
            });
        }

        if (
            !mongoose.isValidObjectId(productId) ||
            !mongoose.isValidObjectId(warehouseId)
        ) {
            return res.status(400).json({
                success: false,
                message: "Invalid product or warehouse ID"
            });
        }

        if (
            typeof quantity !== "number" ||
            !Number.isFinite(quantity) ||
            quantity < 0
        ) {
            return res.status(400).json({
                success: false,
                message: "Quantity must be a valid non-negative number"
            });
        }

        const product = await Product.findOne({
            _id: productId,
            isDeleted: false,
            isActive: true
        });

        if (!product) {
            return res.status(404).json({
                success: false,
                message: "Product not found or inactive"
            });
        }

        const warehouse = await Warehouse.findOne({
            _id: warehouseId,
            isDeleted: false,
            isActive: true
        });

        if (!warehouse) {
            return res.status(404).json({
                success: false,
                message: "Warehouse not found or inactive"
            });
        }

        const existingStock = await Inventory.findOne({
            product: productId,
            warehouse: warehouseId
        });

        if (existingStock) {
            return res.status(400).json({
                success: false,
                message: "Stock is already initialized for this warehouse"
            });
        }

        const inventory = await Inventory.create({
            product: productId,
            warehouse: warehouseId,
            quantity
        });

        const totalStock = await Inventory.aggregate([
            {
                $match: {
                    product: new mongoose.Types.ObjectId(productId)
                }
            },
            {
                $group: {
                    _id: null,
                    total: { $sum: "$quantity" }
                }
            }
        ]);

        product.quantity = totalStock[0]?.total || 0;
        await product.save();

        res.status(201).json({
            success: true,
            message: "Initial stock created successfully",
            inventory,
            totalProductStock: product.quantity
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};


const stockIn = async (req, res) => {
  try {
    const { productId, warehouseId, quantity, note } = req.body;

    if (!productId || !warehouseId || quantity === undefined) {
      return res.status(400).json({
        message: "Product, warehouse and quantity are required"
      });
    }

    if (
      !mongoose.Types.ObjectId.isValid(productId) ||
      !mongoose.Types.ObjectId.isValid(warehouseId)
    ) {
      return res.status(400).json({
        message: "Invalid product or warehouse ID"
      });
    }

    const stockQuantity = Number(quantity);

    if (!Number.isFinite(stockQuantity) || stockQuantity <= 0) {
      return res.status(400).json({
        message: "Quantity must be greater than zero"
      });
    }

    const product = await Product.findOne({
      _id: productId,
      isDeleted: false,
      isActive: true
    });

    if (!product) {
      return res.status(404).json({
        message: "Product not found"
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

    const inventory = await Inventory.findOne({
      product: productId,
      warehouse: warehouseId
    });

    if (!inventory) {
      return res.status(404).json({
        message: "Stock not initialized for this warehouse"
      });
    }

    const previousQuantity = inventory.quantity;
    const newQuantity = previousQuantity + stockQuantity;

    inventory.quantity = newQuantity;
    await inventory.save();

    const totalStock = await Inventory.aggregate([
      { $match: { product: product._id } },
      {
        $group: {
          _id: "$product",
          total: { $sum: "$quantity" }
        }
      }
    ]);

    product.quantity = totalStock[0]?.total || 0;
    await product.save();
    await stockMovement.create({
      product: productId,
      warehouse: warehouseId,
      movementType: "IN",
      quantity: stockQuantity,
      previousQuantity,
      newQuantity,
      note: note || "",
      createdBy: req.user._id
    });

    return res.status(200).json({
      message: "Stock added successfully",
      previousQuantity,
      addedQuantity: stockQuantity,
      newQuantity,
      totalProductStock: product.quantity
    });

  } catch (error) {
    return res.status(500).json({
      message: error.message
    });
  }
};


const stockOut = async (req, res) => {
  try {
    const { productId, warehouseId, quantity, note } = req.body;

    if (!productId || !warehouseId || quantity === undefined) {
      return res.status(400).json({
        message: "Product, warehouse and quantity are required"
      });
    }

    if (
      !mongoose.Types.ObjectId.isValid(productId) ||
      !mongoose.Types.ObjectId.isValid(warehouseId)
    ) {
      return res.status(400).json({
        message: "Invalid product or warehouse ID"
      });
    }

    const stockQuantity = Number(quantity);

    if (!Number.isFinite(stockQuantity) || stockQuantity <= 0) {
      return res.status(400).json({
        message: "Quantity must be greater than zero"
      });
    }

    const product = await Product.findOne({
      _id: productId,
      isDeleted: false,
      isActive: true
    });

    if (!product) {
      return res.status(404).json({
        message: "Product not found"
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

    const inventory = await Inventory.findOne({
      product: productId,
      warehouse: warehouseId
    });

    if (!inventory) {
      return res.status(404).json({
        message: "Stock not initialized in this warehouse"
      });
    }

    const previousQuantity = inventory.quantity;

    if (stockQuantity > previousQuantity) {
      return res.status(400).json({
        message: "Insufficient stock",
        availableStock: previousQuantity
      });
    }

    const newQuantity = previousQuantity - stockQuantity;

    inventory.quantity = newQuantity;
    await inventory.save();

    const totalStock = await Inventory.aggregate([
      { $match: { product: product._id } },
      {
        $group: {
          _id: "$product",
          total: { $sum: "$quantity" }
        }
      }
    ]);

    product.quantity = totalStock[0]?.total || 0;
    await product.save();

    await stockMovement.create({
      product: productId,
      warehouse: warehouseId,
      movementType: "OUT",
      quantity: stockQuantity,
      previousQuantity,
      newQuantity,
      note: note || "",
      createdBy: req.user._id
    });

    return res.status(200).json({
      message: "Stock removed successfully",
      previousQuantity,
      removedQuantity: stockQuantity,
      newQuantity,
      totalProductStock: product.quantity
    });

  } catch (error) {
    return res.status(500).json({
      message: error.message
    });
  }
};


const adjustStock = async (req, res) => {
  try {
    const { productId, warehouseId, newQuantity, note } = req.body;

    if (!productId || !warehouseId || newQuantity === undefined) {
      return res.status(400).json({
        message: "Product, warehouse and new quantity are required"
      });
    }

    if (
      !mongoose.Types.ObjectId.isValid(productId) ||
      !mongoose.Types.ObjectId.isValid(warehouseId)
    ) {
      return res.status(400).json({
        message: "Invalid product or warehouse ID"
      });
    }

    const adjustedQuantity = Number(newQuantity);

    if (!Number.isFinite(adjustedQuantity) || adjustedQuantity < 0) {
      return res.status(400).json({
        message: "New quantity must be zero or greater"
      });
    }

    const product = await Product.findOne({
      _id: productId,
      isDeleted: false
    });

    if (!product) {
      return res.status(404).json({
        message: "Product not found"
      });
    }

    const warehouse = await Warehouse.findOne({
      _id: warehouseId,
      isDeleted: false
    });

    if (!warehouse) {
      return res.status(404).json({
        message: "Warehouse not found"
      });
    }

    const inventory = await Inventory.findOne({
      product: productId,
      warehouse: warehouseId
    });

    if (!inventory) {
      return res.status(404).json({
        message: "Stock not initialized in this warehouse"
      });
    }

    const previousQuantity = inventory.quantity;

    if (previousQuantity === adjustedQuantity) {
      return res.status(400).json({
        message: "Stock is already at this quantity"
      });
    }

    inventory.quantity = adjustedQuantity;
    await inventory.save();

    const totalStock = await Inventory.aggregate([
      { $match: { product: product._id } },
      {
        $group: {
          _id: "$product",
          total: { $sum: "$quantity" }
        }
      }
    ]);

    product.quantity = totalStock[0]?.total || 0;
    await product.save();

    await stockMovement.create({
      product: productId,
      warehouse: warehouseId,
      movementType: "ADJUSTMENT",
      quantity: Math.abs(adjustedQuantity - previousQuantity),
      previousQuantity,
      newQuantity: adjustedQuantity,
      note: note || "",
      createdBy: req.user._id
    });

    return res.status(200).json({
      message: "Stock adjusted successfully",
      previousQuantity,
      newQuantity: adjustedQuantity,
      totalProductStock: product.quantity
    });

  } catch (error) {
    return res.status(500).json({
      message: error.message
    });
  }
};


const getStockHistory = async (req, res) => {
  try {
    const {
      productId,
      warehouseId,
      movementType,
      page = 1,
      limit = 10
    } = req.query;

    const currentPage = Math.max(1, parseInt(page) || 1);
    const perPage = Math.min(100, Math.max(1, parseInt(limit) || 10));

    const filter = {};

    if (productId) {
      if (!mongoose.Types.ObjectId.isValid(productId)) {
        return res.status(400).json({
          message: "Invalid product ID"
        });
      }

      filter.product = productId;
    }

    if (warehouseId) {
      if (!mongoose.Types.ObjectId.isValid(warehouseId)) {
        return res.status(400).json({
          message: "Invalid warehouse ID"
        });
      }

      filter.warehouse = warehouseId;
    }

    if (movementType) {
      if (!["IN", "OUT", "ADJUSTMENT"].includes(movementType)) {
        return res.status(400).json({
          message: "Invalid movement type"
        });
      }

      filter.movementType = movementType;
    }

    const totalRecords = await stockMovement.countDocuments(filter);

    const history = await stockMovement.find(filter)
      .populate("product", "name sku")
      .populate("warehouse", "name code")
      .populate("createdBy", "name email")
      .sort({ createdAt: -1 })
      .skip((currentPage - 1) * perPage)
      .limit(perPage);

    return res.status(200).json({
      totalRecords,
      currentPage,
      limit: perPage,
      totalPages: Math.ceil(totalRecords / perPage),
      history
    });

  } catch (error) {
    return res.status(500).json({
      message: error.message
    });
  }
};


const getLowStockProducts = async (req, res) => {
  try {
    const products = await Product.find({
      isDeleted: false,
      isActive: true,
      $expr: {
        $lte: ["$quantity", "$lowStockAlert"]
      }
    })
      .populate("category", "name")
      .sort({ quantity: 1 });

    return res.status(200).json({
      totalAlerts: products.length,
      products
    });

  } catch (error) {
    return res.status(500).json({
      message: error.message
    });
  }
};


const getInventoryList = async (req, res) => {
  try {
    const page = Math.max(1, parseInt(req.query.page) || 1);
    const limit = Math.min(100, Math.max(1, parseInt(req.query.limit) || 10));
    const skip = (page - 1) * limit;

    const filter = {};

    if (req.query.warehouseId) {
      if (!mongoose.Types.ObjectId.isValid(req.query.warehouseId)) {
        return res.status(400).json({
          message: "Invalid warehouse ID"
        });
      }

      filter.warehouse = req.query.warehouseId;
    }

    if (req.query.productId) {
      if (!mongoose.Types.ObjectId.isValid(req.query.productId)) {
        return res.status(400).json({
          message: "Invalid product ID"
        });
      }

      filter.product = req.query.productId;
    }

    const allInventory = await Inventory.find(filter)
      .populate({
        path: "product",
        match: { isDeleted: { $ne: true } },
        select: "name sku unit quantity lowStockAlert purchasePrice sellingPrice isActive"
      })
      .populate({
        path: "warehouse",
        match: { isDeleted: { $ne: true } },
        select: "name code city"
      })
      .sort({ updatedAt: -1 });

    const validInventory = allInventory.filter(
      (item) => item.product && item.warehouse
    );

    const totalInventory = validInventory.length;

    const inventory = validInventory.slice(skip, skip + limit);

    res.status(200).json({
      totalInventory,
      totalStock: validInventory.reduce(
        (sum, item) => sum + item.quantity,
        0
      ),
      currentPage: page,
      limit,
      totalPages: Math.ceil(totalInventory / limit),
      inventory
    });

  } catch (error) {
    res.status(500).json({
      message: "Failed to fetch inventory",
      error: error.message
    });
  }
};


module.exports = {
  initializeStock,
  stockIn,
  stockOut,
  adjustStock,
  getStockHistory,
  getLowStockProducts,
  getInventoryList
};
