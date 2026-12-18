const express = require('express');
const router = express.Router();
const { createProductReview } = require('../controllers/reviewController');
const { protect } = require('../middleware/authMiddleware');

router.post('/:productId/reviews', protect, createProductReview);

module.exports = router;