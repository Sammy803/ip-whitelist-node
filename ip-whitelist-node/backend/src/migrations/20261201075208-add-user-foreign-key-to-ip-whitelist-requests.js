'use strict';

module.exports = {
    async up(queryInterface, Sequelize) {

        // Change users.id type without redefining its primary key
        await queryInterface.changeColumn('users', 'id', {
            type: Sequelize.BIGINT.UNSIGNED,
            allowNull: false,
            autoIncrement: true,
        });

        // Add foreign key to user_id
        await queryInterface.addConstraint(
            'ip_whitelist_requests',
            {
                fields: ['user_id'],
                type: 'foreign key',
                name: 'fk_ip_whitelist_requests_user',
                references: {
                    table: 'users',
                    field: 'id',
                },
                onUpdate: 'CASCADE',
                onDelete: 'RESTRICT',
            }
        );
    },

    async down(queryInterface, Sequelize) {

        await queryInterface.removeConstraint(
            'ip_whitelist_requests',
            'fk_ip_whitelist_requests_user'
        );

        await queryInterface.changeColumn('users', 'id', {
            type: Sequelize.INTEGER,
            allowNull: false,
            autoIncrement: true,
        });
    },
};