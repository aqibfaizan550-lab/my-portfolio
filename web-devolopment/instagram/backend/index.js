const express = require('express');
const cors = require('cors');
const cookieParser = require('cookie-parser');
const dotenv = require('dotenv');
const connectDB = require('./utils/db');

dotenv.config();

const app = express();

// Middlewares (routes se pehle lagana behtar hota hai)
app.use(express.json());
app.use(express.urlencoded({ extended: true }));
app.use(cookieParser());

const corsOptions = {
    origin: "http://localhost:5173",
    credentials: true,
};
app.use(cors(corsOptions));

// Test Route
app.get('/', (req, res) => {
    return res.status(200).json({
        message: "i am coming from backend",
        success: true,
    });
});

const PORT = process.env.PORT || 8000;

app.listen(PORT, async() => {
    await connectDB();
    console.log(`server is running on ${PORT}`);
});