
const express = require("express");
const router = express.Router();

const { protect, adminOnly } = require("../middleware/authMiddleware");
const { createSale, getSales, updateSaleStatus, getSaleById, getSaleInvoice } = require("../controllers/saleController");

router.post("/", protect, adminOnly, createSale);
router.get("/", protect, getSales);
router.get('/:id/invoice', protect, getSaleInvoice);
router.get('/:id', protect, adminOnly, getSaleById);
router.patch('/:id/status', protect, adminOnly, updateSaleStatus);
module.exports = router;
