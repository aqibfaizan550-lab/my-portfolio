const express = require('express');
const router = express.Router();
const { getCart, addToCart, removeFromCart, updateCartItem } = require('../controllers/cartController');
const { protect } = require('../middleware/authMiddleware');

router.route('/')
    .get(protect, getCart)
    .post(protect, addToCart)
    .put(protect, updateCartItem); // <-- Agar frontend '/cart' par PUT bhej raha hai

router.delete('/:itemId', protect, removeFromCart);

module.exports = router;