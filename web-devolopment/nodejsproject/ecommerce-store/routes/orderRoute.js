const express = require('express');
const router = express.Router();
const { 
    createOrder, // <--- Yeh import karna zaroori hai
    getMyOrders, 
    deleteOrder,
    getAllOrders, 
    updateOrderStatus 
} = require('../controllers/orderController');
const { protect, restrictTo } = require('../middleware/authMiddleware');

// Yeh naya route add karein order place karne ke liye
router.route('/').post(protect, createOrder);

router.get('/myorders', protect, getMyOrders);
router.route('/').get(protect, restrictTo('admin'), getAllOrders);
router.put('/:id/status', protect, restrictTo('admin'), updateOrderStatus);
router.delete('/:id', protect, restrictTo('admin'), deleteOrder);

module.exports = router;