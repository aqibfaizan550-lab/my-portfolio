const Product = require("../models/Product");

const createProduct = async (req, res) => {
    try {
        const {
            name,
            sku,
            barcode,
            description,
            category,
            supplier,
            purchasePrice,
            sellingPrice,
            quantity,
            lowStockAlert,
            unit
        } = req.body;

        if (!name || !sku || purchasePrice == null || sellingPrice == null) {
            return res.status(400).json({
                success: false,
                message: "Required fields are missing"
            });
        }

        if (Number(purchasePrice) < 0 || Number(sellingPrice) < 0) {
            return res.status(400).json({
                success: false,
                message: "Prices cannot be negative"
            });
        }

        const existingProduct = await Product.findOne({
            $or: [
                { sku: sku.toUpperCase() },
                ...(barcode ? [{ barcode }] : [])
            ]
        });

        if (existingProduct) {
            return res.status(409).json({
                success: false,
                message: "SKU or barcode already exists"
            });
        }

        const product = await Product.create({
            name,
            sku,
            barcode,
            description,
            category,
            supplier,
            purchasePrice,
            sellingPrice,
            quantity: quantity ?? 0,
            lowStockAlert: lowStockAlert ?? 5,
            unit: unit || "pcs"
        });

        res.status(201).json({
            success: true,
            message: "Product created successfully",
            product
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};

const getProducts = async (req, res) => {
    try {
        const page = Math.max(1, parseInt(req.query.page) || 1);
        const limit = Math.min(100, Math.max(1, parseInt(req.query.limit) || 10));

        const skip = (page - 1) * limit;

        const {
            category,
            minPrice,
            maxPrice,
            status,
            sort
        } = req.query;

        const filter = {
            isDeleted: false
        };

        if (category) {
            filter.category = category;
        }

        if (minPrice !== undefined || maxPrice !== undefined) {
            filter.sellingPrice = {};

            if (minPrice !== undefined) {
                filter.sellingPrice.$gte = Number(minPrice);
            }

            if (maxPrice !== undefined) {
                filter.sellingPrice.$lte = Number(maxPrice);
            }
        }

        if (status === "active") {
            filter.isActive = true;
        }

        if (status === "inactive") {
            filter.isActive = false;
        }

        let sortOption = { createdAt: -1 };

        if (sort === "price_asc") {
            sortOption = { sellingPrice: 1 };
        }

        if (sort === "price_desc") {
            sortOption = { sellingPrice: -1 };
        }

        if (sort === "oldest") {
            sortOption = { createdAt: 1 };
        }

        const totalProducts = await Product.countDocuments(filter);

        const products = await Product.find(filter)
            .populate("category", "name")
            .populate("supplier", "name")
            .sort(sortOption)
            .skip(skip)
            .limit(limit);

        res.status(200).json({
            success: true,
            currentPage: page,
            limit,
            totalProducts,
            totalPages: Math.ceil(totalProducts / limit),
            products
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};

const getProductById = async (req, res) => {
    try {
        const product = await Product.findById(req.params.id)
            .populate("category", "name")
            .populate("supplier", "name");

        if (!product) {
            return res.status(404).json({
                success: false,
                message: "Product not found"
            });
        }

        res.status(200).json({
            success: true,
            product
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};

const updateProduct = async (req, res) => {
    try {
        const {
            name,
            sku,
            barcode,
            description,
            category,
            supplier,
            purchasePrice,
            sellingPrice,
            lowStockAlert,
            unit,
            isActive
        } = req.body;

        const product = await Product.findById(req.params.id);

        if (!product) {
            return res.status(404).json({
                success: false,
                message: "Product not found"
            });
        }

        if (sku) {
            const existingSKU = await Product.findOne({
                sku: sku.toUpperCase(),
                _id: { $ne: req.params.id }
            });

            if (existingSKU) {
                return res.status(409).json({
                    success: false,
                    message: "SKU already exists"
                });
            }
        }

        if (barcode) {
            const existingBarcode = await Product.findOne({
                barcode,
                _id: { $ne: req.params.id }
            });

            if (existingBarcode) {
                return res.status(409).json({
                    success: false,
                    message: "Barcode already exists"
                });
            }
        }

        Object.assign(product, {
            name,
            sku,
            barcode,
            description,
            category,
            supplier,
            purchasePrice,
            sellingPrice,
            lowStockAlert,
            unit,
            isActive
        });

        await product.save();

        res.status(200).json({
            success: true,
            message: "Product updated successfully",
            product
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};
const deleteProduct = async (req, res) => {
    try {
        const product = await Product.findOne({
            _id: req.params.id,
            isDeleted: false
        })
        .populate("category", "name")
        .populate("supplier", "name");
        if (!product || product.isDeleted) {
            return res.status(404).json({
                success: false,
                message: "Product not found"
            });
        }

        product.isDeleted = true;
        product.isActive = false;

        await product.save();

        res.status(200).json({
            success: true,
            message: "Product deleted successfully"
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};

const searchProducts = async (req, res) => {
    try {
        const { search } = req.query;

        if (!search || !search.trim()) {
            return res.status(400).json({
                success: false,
                message: "Search keyword is required"
            });
        }

        const products = await Product.find({
            isDeleted: false,
            $or: [
                { name: { $regex: search, $options: "i" } },
                { sku: { $regex: search, $options: "i" } },
                { barcode: { $regex: search, $options: "i" } }
            ]
        })
        .populate("category", "name")
        .populate("supplier", "name")
        .sort({ createdAt: -1 });

        res.status(200).json({
            success: true,
            total: products.length,
            products
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};

const uploadProductImage = async (req, res) => {
  try {
    if (!req.file) {
      return res.status(400).json({
        success: false,
        message: "Please select an image",
      });
    }

    const product = await Product.findOne({
      _id: req.params.id,
      isDeleted: false,
    });

    if (!product) {
      return res.status(404).json({
        success: false,
        message: "Product not found",
      });
    }

    product.image = `/uploads/${req.file.filename}`;

    await product.save();

    res.status(200).json({
      success: true,
      message: "Product image uploaded successfully",
      image: product.image,
      product,
    });
  } catch (error) {
    res.status(500).json({
      success: false,
      message: error.message,
    });
  }
};
module.exports = { createProduct, getProducts, getProductById, updateProduct, deleteProduct, uploadProductImage, searchProducts };