const express = require('express');
const { getBrands, createBrands } = require('../controllers/brandController');
const router = express.Router();

router.get('/', getBrands);
router.post('/', createBrands);

module.exports = router;