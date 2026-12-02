const express = require('express');
const router = express.Router();

const {
    createRequest,
    getMyRequests,
} = require('../controllers/ipWhitelistController');

// Submit IP request
router.post('/', createRequest);

// Get user's request history
router.get('/', getMyRequests);

module.exports = router;

