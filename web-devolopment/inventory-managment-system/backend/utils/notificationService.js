
const User = require("../models/User");
const Notification = require("../models/Notification");

const notifyAdmins = async ({ type, title, message, link = "" }) => {
  const admins = await User.find({
    role: "admin",
    isActive: true
  }).select("_id");

  if (admins.length === 0) return;

  await Notification.insertMany(
    admins.map((admin) => ({
      recipient: admin._id,
      type,
      title,
      message,
      link
    }))
  );
};

module.exports = { notifyAdmins };
