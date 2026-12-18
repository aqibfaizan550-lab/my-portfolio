const Supplier = require("../models/Supplier");
const Product = require("../models/Product");

const createSupplier = async (req, res) => {
    try {
        const { name, companyName, email, phone, address, city, country, taxNumber, notes } = req.body;

        if (!name || !phone) {
            return res.status(400).json({
                success: false,
                message: "Name and phone are required"
            });
        }

        const supplier = await Supplier.create({
            name,
            companyName,
            email,
            phone,
            address,
            city,
            country,
            taxNumber,
            notes
        });

        res.status(201).json({
            success: true,
            message: "Supplier created successfully",
            supplier
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};

const getSuppliers = async (req, res) => {
    try {
        const suppliers = await Supplier.find({
            isDeleted: false
        }).sort({ createdAt: -1 });

        res.status(200).json({
            success: true,
            total: suppliers.length,
            suppliers
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};

const getSupplierById = async (req, res) => {
    try {
        const supplier = await Supplier.findOne({
            _id: req.params.id,
            isDeleted: false
        });

        if (!supplier) {
            return res.status(404).json({
                success: false,
                message: "Supplier not found"
            });
        }

        res.status(200).json({
            success: true,
            supplier
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};

const updateSupplier = async (req, res) => {
    try {
        const supplier = await Supplier.findOne({
            _id: req.params.id,
            isDeleted: false
        });

        if (!supplier) {
            return res.status(404).json({
                success: false,
                message: "Supplier not found"
            });
        }

        const allowedFields = [
            "name",
            "companyName",
            "email",
            "phone",
            "address",
            "city",
            "country",
            "taxNumber",
            "notes",
            "isActive"
        ];

        allowedFields.forEach((field) => {
            if (req.body[field] !== undefined) {
                supplier[field] = req.body[field];
            }
        });

        await supplier.save();

        res.status(200).json({
            success: true,
            message: "Supplier updated successfully",
            supplier
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};

const deleteSupplier = async (req, res) => {
    try {
        const supplier = await Supplier.findOne({
            _id: req.params.id,
            isDeleted: false
        });

        if (!supplier) {
            return res.status(404).json({
                success: false,
                message: "Supplier not found"
            });
        }

        const products = await Product.countDocuments({
            supplier: supplier._id,
            isDeleted: false
        });

        if (products > 0) {
            return res.status(400).json({
                success: false,
                message: "Cannot delete supplier because products are assigned to it"
            });
        }

        supplier.isDeleted = true;
        supplier.isActive = false;

        await supplier.save();

        res.status(200).json({
            success: true,
            message: "Supplier deleted successfully"
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};

module.exports = {
    createSupplier,
    getSuppliers,
    getSupplierById,
    updateSupplier,
    deleteSupplier
};