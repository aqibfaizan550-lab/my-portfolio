
const mongoose = require("mongoose");

const stockMovementSchema = new mongoose.Schema({
  product: {
    type: mongoose.Schema.Types.ObjectId,
    ref: "Product",
    required: true
  },
  warehouse: {
    type: mongoose.Schema.Types.ObjectId,
    ref: "Warehouse",
    required: true
  },
  movementType: {
    type: String,
    enum: ["IN", "OUT", "ADJUSTMENT"],
    required: true
  },
  quantity: {
    type: Number,
    required: true,
    min: 0
  },
  previousQuantity: {
    type: Number,
    required: true,
    min: 0
  },
  newQuantity: {
    type: Number,
    required: true,
    min: 0
  },
  note: {
    type: String,
    default: ""
  },
  createdBy: {
    type: mongoose.Schema.Types.ObjectId,
    ref: "User"
  }
}, { timestamps: true });

module.exports = mongoose.models.StockMovement || mongoose.model("StockMovement", stockMovementSchema);
