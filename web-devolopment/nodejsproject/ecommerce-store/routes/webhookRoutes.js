const express = require('express');
const router = express.Router();
const { handleStripeWebhook } = require('../controllers/webhookController');

// Raw body parser zaroori hai Stripe webhook ke liye
router.post('/webhook', express.raw({ type: 'application/json' }), handleStripeWebhook);

module.exports = router;