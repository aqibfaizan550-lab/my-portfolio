const mongoose = require("mongoose");

const warehouseSchema = new mongoose.Schema({

    name: {
        type: String,
        required: true,
        trim: true
    },

    code: {
        type: String,
        required: true,
        unique: true,
        uppercase: true,
        trim: true
    },

    address: {
        type: String,
        default: ""
    },

    city: {
        type: String,
        required: true
    },

    manager: {
        type: String,
        default: ""
    },

    phone: {
        type: String,
        default: ""
    },

    isActive: {
        type: Boolean,
        default: true
    },

    isDeleted: {
        type: Boolean,
        default: false
    }

}, { timestamps: true });

module.exports = mongoose.model("Warehouse", warehouseSchema);