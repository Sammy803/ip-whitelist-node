const User = require('../models/User');

// Create user
const createUser = async (req, res) => {
    try {
        const { name, email } = req.body;

        const user = await User.create({ name, email });

        res.status(201).json({
            success: true,
            message: 'User created successfully',
            user,
        });
    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message,
        });
    }
};

// Get all users
const getUsers = async (req, res) => {
    try {
        const users = await User.findAll();

        res.json({
            success: true,
            users,
        });
    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message,
        });
    }
};

module.exports = { createUser, getUsers };