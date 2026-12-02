const User = require('./User');
const IpWhitelistRequest = require('./IpWhitelistRequest');

User.hasMany(IpWhitelistRequest, {
    foreignKey: 'user_id',
    as: 'ipRequests',
});

IpWhitelistRequest.belongsTo(User, {
    foreignKey: 'user_id',
    as: 'user',
});

module.exports = { User, IpWhitelistRequest };