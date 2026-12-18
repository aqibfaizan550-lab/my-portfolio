const express = require('express');
const router = express.Router();
const { getMyOrders, getAllOrders, updateOrderStatus } = require('../controllers/orderController');
const { protect, restrictTo } = require('../middleware/authMiddleware');

router.get('/myorders', protect, getMyOrders);
router.route('/').get(protect, restrictTo('admin'), getAllOrders);
router.put('/:id/status', protect, restrictTo('admin'), updateOrderStatus);

module.exports = router;