const express = require("express");
const router = express.Router();

const {
    createWarehouse,
    getWarehouses,
    getWarehouseById,
    updateWarehouse,
    deleteWarehouse
} = require("../controllers/warehouseController");

const { protect, adminOnly } = require("../middleware/authMiddleware");

router.post("/", protect, adminOnly, createWarehouse);
router.get("/", protect, getWarehouses);
router.get("/:id", protect, getWarehouseById);
router.put("/:id", protect, adminOnly, updateWarehouse);
router.delete("/:id", protect, adminOnly, deleteWarehouse);

module.exports = router;