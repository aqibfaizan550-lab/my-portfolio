const mongoose = require('mongoose');

const categorySchema = new mongoose.Schema({
    name: {
        type: String,
        required: [true, 'Category ka naam dena zaroori hai!'],
        unique: true,
        trim: true
    },
    slug: {
        type: String,
        required: true,
        lowercase: true,
        unique: true
    },
    description: {
        type: String,
        default: ''
    }
}, {
    timestamps: true // Yeh createdAt aur updatedAt fields automatically add kar dega
});

module.exports = mongoose.model('Category', categorySchema);