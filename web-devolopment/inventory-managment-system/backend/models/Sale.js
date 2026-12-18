const mongoose = require("mongoose");

const saleSchema = new mongoose.Schema({
  saleNumber: {
    type: String,
    required: true,
    unique: true,
    trim: true
  },

  customer: {
    type: mongoose.Schema.Types.ObjectId,
    ref: "Customer",
    default: null
  },

  customerName: {
    type: String,
    default: "",
    trim: true
  },

  customerPhone: {
    type: String,
    default: "",
    trim: true
  },

  warehouse: {
    type: mongoose.Schema.Types.ObjectId,
    ref: "Warehouse",
    required: true
  },

  items: [
    {
      product: {
        type: mongoose.Schema.Types.ObjectId,
        ref: "Product",
        required: true
      },

      productName: {
        type: String,
        required: true
      },

      sku: {
        type: String,
        default: ""
      },

      quantity: {
        type: Number,
        required: true,
        min: 1
      },

      costPrice: {
        type: Number,
        default: 0,
        min: 0
      },

      sellingPrice: {
        type: Number,
        required: true,
        min: 0
      },

      total: {
        type: Number,
        required: true,
        min: 0
      }
    }
  ],

  subtotal: {
    type: Number,
    required: true,
    min: 0
  },

  costPrice: {
    type: Number,
    default: 0,
    min: 0
  },

  discount: {
    type: Number,
    default: 0,
    min: 0
  },

  tax: {
    type: Number,
    default: 0,
    min: 0
  },

  grandTotal: {
    type: Number,
    required: true,
    min: 0
  },

  paymentMethod: {
    type: String,
    enum: ["cash", "card", "bank_transfer", "other"],
    default: "cash"
  },

  paymentStatus: {
    type: String,
    enum: ["unpaid", "partial", "paid"],
    default: "paid"
  },

  status: {
    type: String,
    enum: ["draft", "completed", "cancelled"],
    default: "draft"
  },

  notes: {
    type: String,
    default: ""
  },

  createdBy: {
    type: mongoose.Schema.Types.ObjectId,
    ref: "User",
    required: true
  }

}, { timestamps: true });

module.exports = mongoose.models.Sale ||
  mongoose.model("Sale", saleSchema);