
const express = require("express");
const router = express.Router();
const upload = require('../middleware/uploadMiddleware');
const {
    createProduct,
    getProducts,
    getProductById,
    updateProduct,
    deleteProduct,
    uploadProductImage,
    searchProducts,
} = require("../controllers/productController");

const { protect, adminOnly } = require("../middleware/authMiddleware");

router.post("/", protect, adminOnly, createProduct);
router.get("/", protect, getProducts);
router.get('/search', protect, searchProducts);
router.get('/:id', protect, getProductById);
router.put('/:id', protect, adminOnly, updateProduct);
router.delete('/:id', protect,adminOnly, deleteProduct);
router.post(
  "/:id/image",
  protect,
  adminOnly,
  upload.single("image"),
  uploadProductImage
);

module.exports = router;