
const mongoose = require("mongoose");

const activityLogSchema = new mongoose.Schema({
  performedBy: {
    type: mongoose.Schema.Types.ObjectId,
    ref: "User",
    required: true
  },

  action: {
    type: String,
    required: true
  },

  module: {
    type: String,
    required: true
  },

  description: {
    type: String,
    required: true
  },

  targetId: {
    type: mongoose.Schema.Types.ObjectId,
    default: null
  },

  targetModel: {
    type: String,
    default: ""
  },

  ipAddress: {
    type: String,
    default: ""
  },

  userAgent: {
    type: String,
    default: ""
  },

  metadata: {
    type: mongoose.Schema.Types.Mixed,
    default: {}
  }

}, { timestamps: true });

activityLogSchema.index({ performedBy: 1, createdAt: -1 });
activityLogSchema.index({ module: 1, createdAt: -1 });

module.exports = mongoose.models.ActivityLog ||
  mongoose.model("ActivityLog", activityLogSchema);
