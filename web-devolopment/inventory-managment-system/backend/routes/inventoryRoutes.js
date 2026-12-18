
const express = require("express");
const router = express.Router();

const {
  protect,
  adminOnly
} = require("../middleware/authMiddleware");

const {
  initializeStock,
  stockIn,
  stockOut,
  adjustStock,
  getStockHistory,
  getLowStockProducts,
  getInventoryList
} = require("../controllers/inventoryController");

router.get("/", protect, getInventoryList);

router.get("/history", protect, getStockHistory);

router.get("/low-stock", protect, getLowStockProducts);

router.post("/initialize", protect, adminOnly, initializeStock);

router.post("/stock-in", protect, adminOnly, stockIn);

router.post("/stock-out", protect, adminOnly, stockOut);

router.post("/adjust", protect, adminOnly, adjustStock);

module.exports = router;
