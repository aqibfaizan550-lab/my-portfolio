const express = require("express");
const {
  registerUser,
  authUser,
  allUser,
} = require("../controller/userControllers");
const { protect } = require("../middleware/authMiddleware");
const upload = require("../middleware/uploadMiddleware"); // apne upload file ka exact path check karein

const router = express.Router();

router.route("/").post(upload.single("pic"), registerUser).get(protect, allUser);
router.post("/login", authUser);

module.exports = router;