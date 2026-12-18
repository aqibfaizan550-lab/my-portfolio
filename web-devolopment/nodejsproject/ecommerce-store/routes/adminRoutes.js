const express = require('express');
const router = express.Router();
const { protect } = require('../middleware/authMiddleware');
const { isAdmin } = require('../middleware/adminMiddleware');
const { createProduct, updateProducts, deleteProduct, getOrder, getUser, updateOrder, getAdminStats } = require('../controllers/adminController');

// Product Operations (Admin Only)
router.post('/products', protect, isAdmin, createProduct);
router.put('/products/:id', protect, isAdmin, updateProducts);
router.delete('/products/:id', protect, isAdmin, deleteProduct);

// Orders Management (Admin Only)
router.get('/orders', protect, isAdmin, getOrder);
router.put('/orders/:id/status', protect, isAdmin, updateOrder);
router.get('/stats', protect, isAdmin, getAdminStats);
router.get('/user', protect, isAdmin, getUser)
module.exports = router;