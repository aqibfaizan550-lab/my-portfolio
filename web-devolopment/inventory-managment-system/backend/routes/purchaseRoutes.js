
const express = require("express");
const router = express.Router();

const {
  protect,
  adminOnly
} = require("../middleware/authMiddleware");

const {
  createPurchase,
  getPurchaseById,
  getPurchases,
  updatePurchaseStatus,
} = require("../controllers/purchaseController");

// Create Purchase
router.post("/", protect, adminOnly, createPurchase);

// Get All Purchases
router.get("/", protect, getPurchases);

// Update Purchase Status
router.patch("/:id/status", protect, adminOnly, updatePurchaseStatus);

// Get Purchase Details
router.get("/:id", protect, getPurchaseById);

module.exports = router;
