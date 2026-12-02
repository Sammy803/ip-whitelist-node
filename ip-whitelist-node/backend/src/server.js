
require('dotenv').config();

const express = require('express');
const { testConnection } = require('./config/database');

const { User, IpWhitelistRequest } = require('./models/associations');

const userRoutes = require('./routes/userRoutes');
const ipWhitelistRoutes = require('./routes/ipWhitelistRoutes');

const adminRoutes = require('./routes/adminRoutes');


const app = express();
const PORT = process.env.PORT || 5000;

app.use(express.json());

app.get('/', (req, res) => {
    res.send('IP Whitelist Node Backend is running!');
});

app.get('/api/test', (req, res) => {
    res.json({
        success: true,
        message: 'Node.js API is working correctly',
    });
});

// User API routes
app.use('/api/users', userRoutes);

// app.post('/api/ip-requests', (req, res) => {
//     res.json({
//         success: true,
//         message: 'IP request route is working directly from server.js'
//     });
// });

// IP Whitelist API routes
app.use('/api/ip-requests', ipWhitelistRoutes);

app.use('/api/admin', adminRoutes);

const startServer = async () => {
    try {
        await testConnection();

        console.log('Database connection checked successfully!');

        app.listen(PORT, () => {
            console.log(`Server running at http://localhost:${PORT}`);
        });
    } catch (error) {
        console.error('Server startup failed:', error.message);
    }
};

startServer();
