const { Op } = require('sequelize');
const { User, IpWhitelistRequest } = require('../models/associations');

// Get all IP whitelist requests
const getAllRequests = async (req, res) => {
    try {
        const { status } = req.query;

        const whereCondition = {};

        // Optional status filter
        if (status) {
            const allowedStatuses = [
                'processing',
                'completed',
                'failed',
                'delete',
            ];

            if (!allowedStatuses.includes(status)) {
                return res.status(422).json({
                    success: false,
                    message: 'Invalid status filter.',
                });
            }

            whereCondition.status = status;
        }

        const requests = await IpWhitelistRequest.findAll({
            where: whereCondition,
            include: [
                {
                    model: User,
                    as: 'user',
                    attributes: ['id', 'name', 'email'],
                },
            ],
            order: [['created_at', 'DESC']],
        });

        return res.json({
            success: true,
            total: requests.length,
            requests,
        });

    } catch (error) {
        return res.status(500).json({
            success: false,
            message: error.message,
        });
    }
};

// Update IP request status
const updateRequestStatus = async (req, res) => {
    try {
        const { id } = req.params;
        const { status, error_message } = req.body;

        const allowedStatuses = [
            'processing',
            'completed',
            'failed',
        ];

        if (!allowedStatuses.includes(status)) {
            return res.status(422).json({
                success: false,
                message: 'Invalid request status.',
            });
        }

        const request = await IpWhitelistRequest.findByPk(id);

        if (!request || request.status === 'delete') {
            return res.status(404).json({
                success: false,
                message: 'IP request not found.',
            });
        }

        await request.update({
            status: status,
            error_message: status === 'failed'
                ? (error_message || null)
                : null,
            processed_at: status === 'processing'
                ? null
                : new Date(),
        });

        return res.json({
            success: true,
            message: 'Request status updated successfully.',
            request,
        });

    } catch (error) {
        return res.status(500).json({
            success: false,
            message: error.message,
        });
    }
};

// Soft delete IP request
const deleteRequest = async (req, res) => {
    try {
        const { id } = req.params;

        const request = await IpWhitelistRequest.findByPk(id);

        if (!request || request.status === 'delete') {
            return res.status(404).json({
                success: false,
                message: 'IP request not found.',
            });
        }

        await request.update({
            status: 'delete',
        });

        return res.json({
            success: true,
            message: 'IP request deleted successfully.',
        });

    } catch (error) {
        return res.status(500).json({
            success: false,
            message: error.message,
        });
    }
};

// Admin dashboard summary
const getDashboardSummary = async (req, res) => {
    try {
        const today = new Date();

        const istDate = new Intl.DateTimeFormat('en-CA', {
            timeZone: 'Asia/Kolkata',
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
        }).format(today);

        const [year, month, day] = istDate.split('-').map(Number);

        const startOfDay = new Date(
            Date.UTC(year, month - 1, day) - (5.5 * 60 * 60 * 1000)
        );

        const endOfDay = new Date(
            startOfDay.getTime() + 24 * 60 * 60 * 1000
        );

        const [
            totalUsers,
            totalRequests,
            processingRequests,
            completedRequests,
            failedRequests,
            todayRequests,
        ] = await Promise.all([
            User.count(),

            IpWhitelistRequest.count({
                where: { status: { [Op.ne]: 'delete' } },
            }),

            IpWhitelistRequest.count({
                where: { status: 'processing' },
            }),

            IpWhitelistRequest.count({
                where: { status: 'completed' },
            }),

            IpWhitelistRequest.count({
                where: { status: 'failed' },
            }),

            IpWhitelistRequest.count({
                where: {
                    status: { [Op.ne]: 'delete' },
                    created_at: {
                        [Op.gte]: startOfDay,
                        [Op.lt]: endOfDay,
                    },
                },
            }),
        ]);

        return res.json({
            success: true,
            summary: {
                total_users: totalUsers,
                total_requests: totalRequests,
                processing_requests: processingRequests,
                completed_requests: completedRequests,
                failed_requests: failedRequests,
                today_requests: todayRequests,
            },
        });

    } catch (error) {
        return res.status(500).json({
            success: false,
            message: error.message,
        });
    }
};

module.exports = { getAllRequests, updateRequestStatus, deleteRequest, getDashboardSummary };