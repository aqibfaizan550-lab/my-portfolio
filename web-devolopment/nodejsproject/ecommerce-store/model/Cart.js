const mongoose = require('mongoose');

// Cart ke andar har ek product ka item schema
const cartItemSchema = new mongoose.Schema({
    product: {
        type: mongoose.Schema.Types.ObjectId,
        ref: 'Product', // Product model ke sath relation (populate karne ke liye)
        required: true
    },
    quantity: {
        type: Number,
        required: [true, 'Quantity honi zaroori hai!'],
        min: [1, 'Quantity kam se kam 1 honi chahiye'],
        default: 1
    },
    price: {
        type: Number,
        required: true // Jis waqt add kiya gaya, us waqt product ki price kya thi
    }
});

// Main Cart Schema
const cartSchema = new mongoose.Schema({
    user: {
        type: mongoose.Schema.Types.ObjectId,
        ref: 'User', // User model ke sath relation
        required: true,
        unique: true // Ek user ka sirf ek hi active cart hoga
    },
    items: [cartItemSchema], // Multiple products ka array
    totalPrice: {
        type: Number,
        required: true,
        default: 0
    }
}, {
    timestamps: true
});

const Cart = mongoose.model('Cart', cartSchema);

module.exports = Cart;