const express = require('express');
const { submitContact } = require('../controllers/contactControllers');
const {getContact} = require('../controllers/contactControllers');
const router = express.Router();

router.post('/', submitContact);
router.get('/', getContact);
module.exports = router;