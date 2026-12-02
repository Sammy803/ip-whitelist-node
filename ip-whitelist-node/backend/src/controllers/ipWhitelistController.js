const { Op } = require('sequelize');
const { User, IpWhitelistRequest } = require('../models/associations');

// Submit IP whitelist request
const createRequest = async (req, res) => {
    try {
        const { user_id, ip_address, note } = req.body;

        // Basic validation
        if (!user_id || !ip_address || !ip_address.trim()) {
            return res.status(422).json({
                success: false,
                message: 'User ID and IP address are required.',
            });
        }

        // Check whether user exists
        const user = await User.findByPk(user_id);

        if (!user) {
            return res.status(404).json({
                success: false,
                message: 'User not found.',
            });
        }

        // Calculate today's start in IST
        const now = new Date();

        const istDate = new Intl.DateTimeFormat('en-CA', {
            timeZone: 'Asia/Kolkata',
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
        }).format(now);

        const [year, month, day] = istDate.split('-').map(Number);

        // Convert IST midnight to UTC
        const startOfDay = new Date(
            Date.UTC(year, month - 1, day) - (5.5 * 60 * 60 * 1000)
        );

        const endOfDay = new Date(
            startOfDay.getTime() + (24 * 60 * 60 * 1000)
        );

        // Count all requests submitted by this user today
        const todayCount = await IpWhitelistRequest.count({
            where: {
                user_id: user_id,
                created_at: {
                    [Op.gte]: startOfDay,
                    [Op.lt]: endOfDay,
                },
            },
        });

        // Maximum 5 requests per day
        if (todayCount >= 5) {
            return res.status(429).json({
                success: false,
                message: 'You have reached the maximum limit of 5 IP whitelist requests for today. Please try again tomorrow.',
            });
        }

        // Create request
        const request = await IpWhitelistRequest.create({
            user_id: user_id,
            ip_address: ip_address.trim(),
            note: note || null,
            status: 'processing',
        });

        return res.status(201).json({
            success: true,
            message: 'IP whitelist request submitted successfully.',
            request,
        });

    } catch (error) {
        return res.status(500).json({
            success: false,
            message: error.message,
        });
    }
};

// Get user's IP request history
const getMyRequests = async (req, res) => {
    try {
        const { user_id } = req.query;

        if (!user_id) {
            return res.status(422).json({
                success: false,
                message: 'User ID is required.',
            });
        }

        const user = await User.findByPk(user_id);

        if (!user) {
            return res.status(404).json({
                success: false,
                message: 'User not found.',
            });
        }

        const requests = await IpWhitelistRequest.findAll({
            where: {
                user_id: user_id,
            },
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

module.exports = { createRequest, getMyRequests };