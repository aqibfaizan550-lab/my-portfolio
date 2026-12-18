const mongoose = require('mongoose');

const brandSchema = new mongoose.Schema({
    name: {
        type: String,
        required: [true, "brand name is required"],
        unique: true,
        trim: true,
    },
    slug: {
        type: String,
        required: [true, "slug is required"],
        lowercase: true,
        unique: true
    },
    logo: {
        type: String,
        default: ''
    }
}, { timestamps: true }); 

module.exports = mongoose.model('Brand', brandSchema); 