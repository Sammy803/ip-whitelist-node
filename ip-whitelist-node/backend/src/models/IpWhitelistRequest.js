const { DataTypes } = require('sequelize');
const { sequelize } = require('../config/database');

const IpWhitelistRequest = sequelize.define('IpWhitelistRequest', {
    id: {
        type: DataTypes.BIGINT.UNSIGNED,
        primaryKey: true,
        autoIncrement: true,
    },

    user_id: {
        type: DataTypes.BIGINT.UNSIGNED,
        allowNull: false,
    },

    ip_address: {
        type: DataTypes.STRING(45),
        allowNull: false,
    },

    status: {
        type: DataTypes.ENUM('processing', 'completed', 'failed', 'delete'),
        defaultValue: 'processing',
        allowNull: false,
    },

    error_message: {
        type: DataTypes.TEXT,
        allowNull: true,
    },

    processed_at: {
        type: DataTypes.DATE,
        allowNull: true,
    },

    attempts: {
        type: DataTypes.SMALLINT,
        defaultValue: 0,
        allowNull: false,
    },

    email_sent_at: {
        type: DataTypes.DATE,
        allowNull: true,
    },

    note: {
        type: DataTypes.TEXT,
        allowNull: true,
    },
}, {
    tableName: 'ip_whitelist_requests',

    timestamps: true,

    createdAt: 'created_at',
    updatedAt: 'updated_at',
});

module.exports = IpWhitelistRequest;