const mongoose = require("mongoose");

const supplierSchema = new mongoose.Schema({

    name: {
        type: String,
        required: true,
        trim: true
    },

    companyName: {
        type: String,
        default: ""
    },

    email: {
        type: String,
        lowercase: true,
        trim: true,
        default: ""
    },

    phone: {
        type: String,
        required: true,
        trim: true
    },

    address: {
        type: String,
        default: ""
    },

    city: {
        type: String,
        default: ""
    },

    country: {
        type: String,
        default: "Pakistan"
    },

    taxNumber: {
        type: String,
        default: ""
    },

    notes: {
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

module.exports = mongoose.model("Supplier", supplierSchema);