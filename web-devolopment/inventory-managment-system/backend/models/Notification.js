
const mongoose = require("mongoose");

const notificationSchema = new mongoose.Schema({
  recipient: {
    type: mongoose.Schema.Types.ObjectId,
    ref: "User",
    required: true
  },

  type: {
    type: String,
    enum: ["low_stock", "sale", "purchase", "system"],
    default: "system"
  },

  title: {
    type: String,
    required: true
  },

  message: {
    type: String,
    required: true
  },

  link: {
    type: String,
    default: ""
  },

  isRead: {
    type: Boolean,
    default: false
  },

  readAt: {
    type: Date,
    default: null
  }

}, { timestamps: true });

notificationSchema.index({
  recipient: 1,
  isRead: 1,
  createdAt: -1
});

module.exports = mongoose.models.Notification ||
  mongoose.model("Notification", notificationSchema);
