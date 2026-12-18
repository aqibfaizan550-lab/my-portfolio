const mongoose = require('mongoose');

const productSchema = new mongoose.Schema({
    title: {
        type: String,
        required: [true, 'Product ka title dena zaroori hai!'],
        trim: true
    },
    description: {
        type: String,
        required: [true, 'Product ki description deni zaroori hai!']
    },
    price: {
        type: Number,
        required: [true, 'Product ka price dena zaroori hai!'],
        min: 0
    },
    stock: {
        type: Number,
        required: true,
        default: 0,
        min: 0
    },
    // Category ka Reference
    category: {
        type: mongoose.Schema.Types.ObjectId,
        ref: 'Category',
        required: [true, 'Product ki category honi zaroori hai!']
    },
    // Brand ka Reference
    brand: {
        type: mongoose.Schema.Types.ObjectId,
        ref: 'Brand',
        required: [true, 'Product ka brand hona zaroori hai!']
    },
    images: [String],
    ratingsAverage: {
        type: Number,
        default: 4.5,
        min: 1,
        max: 5
    }
}, {
    timestamps: true
});

module.exports = mongoose.model('Product', productSchema);