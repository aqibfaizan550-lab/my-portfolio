
const ActivityLog = require("../models/ActivityLog");

const logActivity = async (req, data) => {
  try {
    if (!req.user?._id) return;

    await ActivityLog.create({
      performedBy: req.user._id,
      action: data.action,
      module: data.module,
      description: data.description,
      targetId: data.targetId || null,
      targetModel: data.targetModel || "",
      ipAddress: req.ip || "",
      userAgent: req.get("user-agent") || "",
      metadata: data.metadata || {}
    });

  } catch (error) {
    console.error("Activity Log Error:", error.message);
  }
};

module.exports = { logActivity };
