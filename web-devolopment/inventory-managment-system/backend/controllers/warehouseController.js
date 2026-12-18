const Warehouse = require("../models/Warehouse");

const createWarehouse = async (req, res) => {
    try {
        const { name, code, address, city, manager, phone } = req.body;

        if (!name || !code || !city) {
            return res.status(400).json({
                success: false,
                message: "Name, code and city are required"
            });
        }

        const existing = await Warehouse.findOne({
            code: code.trim().toUpperCase()
        });

        if (existing) {
            return res.status(400).json({
                success: false,
                message: "Warehouse code already exists"
            });
        }

        const warehouse = await Warehouse.create({
            name,
            code,
            address,
            city,
            manager,
            phone
        });

        res.status(201).json({
            success: true,
            message: "Warehouse created successfully",
            warehouse
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};

const getWarehouses = async (req, res) => {
    try {
        const warehouses = await Warehouse.find({
            isDeleted: false
        }).sort({ createdAt: -1 });

        res.status(200).json({
            success: true,
            total: warehouses.length,
            warehouses
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};

const getWarehouseById = async (req, res) => {
    try {
        const warehouse = await Warehouse.findOne({
            _id: req.params.id,
            isDeleted: false
        });

        if (!warehouse) {
            return res.status(404).json({
                success: false,
                message: "Warehouse not found"
            });
        }

        res.status(200).json({
            success: true,
            warehouse
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};

const updateWarehouse = async (req, res) => {
    try {
        const warehouse = await Warehouse.findOne({
            _id: req.params.id,
            isDeleted: false
        });

        if (!warehouse) {
            return res.status(404).json({
                success: false,
                message: "Warehouse not found"
            });
        }

        const allowedFields = [
            "name",
            "code",
            "address",
            "city",
            "manager",
            "phone",
            "isActive"
        ];

        allowedFields.forEach((field) => {
            if (req.body[field] !== undefined) {
                warehouse[field] = req.body[field];
            }
        });

        await warehouse.save();

        res.status(200).json({
            success: true,
            message: "Warehouse updated successfully",
            warehouse
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};

const deleteWarehouse = async (req, res) => {
    try {
        const warehouse = await Warehouse.findOne({
            _id: req.params.id,
            isDeleted: false
        });

        if (!warehouse) {
            return res.status(404).json({
                success: false,
                message: "Warehouse not found"
            });
        }

        warehouse.isDeleted = true;
        warehouse.isActive = false;

        await warehouse.save();

        res.status(200).json({
            success: true,
            message: "Warehouse deleted successfully"
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};

module.exports = {
    createWarehouse,
    getWarehouses,
    getWarehouseById,
    updateWarehouse,
    deleteWarehouse
};