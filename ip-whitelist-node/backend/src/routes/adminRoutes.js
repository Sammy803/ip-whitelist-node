const express = require('express');
const router = express.Router();

const {
    getAllRequests,
    updateRequestStatus,
    deleteRequest,
    getDashboardSummary
} = require('../controllers/adminController');

const { getUsers } = require('../controllers/userController');

// Get all IP requests
router.get('/ip-requests', getAllRequests);

// Update request status
router.patch('/ip-requests/:id/status', updateRequestStatus);

// Soft delete request
router.delete('/ip-requests/:id', deleteRequest);

router.get('/dashboard-summary', getDashboardSummary);
router.get('/users', getUsers);

module.exports = router;