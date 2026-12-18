
const express = require("express");
const router = express.Router();

const {
  protect,
  adminOnly
} = require("../middleware/authMiddleware");

const {
  createExpense,
  getExpenses,
  getExpenseById,
  updateExpense,
  deleteExpense
} = require("../controllers/expenseController");

router.post("/", protect, adminOnly, createExpense);

router.get("/", protect, getExpenses);

router.get("/:id", protect, getExpenseById);

router.put("/:id", protect, adminOnly, updateExpense);

router.delete("/:id", protect, adminOnly, deleteExpense);

module.exports = router;
