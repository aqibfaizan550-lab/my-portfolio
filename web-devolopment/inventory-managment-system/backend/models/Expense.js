
const mongoose = require("mongoose");

const expenseSchema = new mongoose.Schema({
  title: {
    type: String,
    required: true,
    trim: true
  },

  category: {
    type: String,
    required: true,
    enum: [
      "rent",
      "salary",
      "electricity",
      "transport",
      "maintenance",
      "marketing",
      "other"
    ]
  },

  amount: {
    type: Number,
    required: true,
    min: 0
  },

  description: {
    type: String,
    default: ""
  },

  paymentMethod: {
    type: String,
    enum: ["cash", "card", "bank_transfer", "other"],
    default: "cash"
  },

  expenseDate: {
    type: Date,
    default: Date.now
  },

  reference: {
    type: String,
    default: ""
  },

  createdBy: {
    type: mongoose.Schema.Types.ObjectId,
    ref: "User",
    required: true
  },

  isDeleted: {
    type: Boolean,
    default: false
  }

}, { timestamps: true });

module.exports = mongoose.models.Expense ||
  mongoose.model("Expense", expenseSchema);
