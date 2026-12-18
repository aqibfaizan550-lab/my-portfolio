
const express = require("express");
const router = express.Router();

const {
  protect,
  adminOnly
} = require("../middleware/authMiddleware");

const {
  getProfitLossReport,
  getInventoryReport
} = require("../controllers/reportController");

router.get("/profit-loss", protect, adminOnly, getProfitLossReport);

router.get("/inventory", protect, adminOnly, getInventoryReport);

module.exports = router;
