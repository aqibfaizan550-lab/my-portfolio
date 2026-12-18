
const mongoose = require("mongoose");
const ActivityLog = require("../models/ActivityLog");

const getActivityLogs = async (req, res) => {
  try {
    const page = Math.max(1, parseInt(req.query.page) || 1);
    const limit = Math.min(100, Math.max(1, parseInt(req.query.limit) || 10));
    const skip = (page - 1) * limit;

    const filter = {};

    if (req.query.module) {
      filter.module = req.query.module.toUpperCase();
    }

    if (req.query.action) {
      filter.action = req.query.action.toUpperCase();
    }

    if (req.query.userId) {
      if (!mongoose.Types.ObjectId.isValid(req.query.userId)) {
        return res.status(400).json({
          message: "Invalid user ID"
        });
      }

      filter.performedBy = req.query.userId;
    }

    if (req.query.search) {
      filter.description = {
        $regex: req.query.search,
        $options: "i"
      };
    }

    const totalLogs = await ActivityLog.countDocuments(filter);

    const logs = await ActivityLog.find(filter)
      .populate("performedBy", "name email role")
      .sort({ createdAt: -1 })
      .skip(skip)
      .limit(limit);

    res.status(200).json({
      totalLogs,
      currentPage: page,
      limit,
      totalPages: Math.ceil(totalLogs / limit),
      logs
    });

  } catch (error) {
    res.status(500).json({
      message: "Failed to fetch activity logs",
      error: error.message
    });
  }
};

module.exports = { getActivityLogs };
