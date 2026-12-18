const express = require('express');
const dotenv = require('dotenv');

dotenv.config(); // <-- Yeh sab se upar hona chahiye taake .env variables pehle load ho jayein

const mongoose = require('mongoose');
const helmet = require('helmet');
const rateLimit = require('express-rate-limit');
const morgan = require('morgan'); 
const logger = require('./utlis/logger'); 
const errorHandler = require('./middleware/errorMiddleware');

// Ab MONGODB_URI bilkul theek uthayega
mongoose.connect(process.env.MONGODB_URI || 'mongodb://127.0.0.1:27017/astore')
    .then(() => logger.info('MongoDB successfully connected!'))
    .catch((err) => logger.error(`MongoDB connection error: ${err.message}`));

const morganStream = {
    write: (message) => logger.info(message.trim())
};

const app = express();
const cors = require('cors');

// Yeh line sabhi routes se pehle honi chahiye
app.use(cors({
    origin: 'http://localhost:3000', // Aapke Next.js frontend ka URL
    credentials: true // Cookies ya headers allow karne ke liye
}));
app.use(morgan(':method :url :status :res[content-length] - :response-time ms', { stream: morganStream }));
app.use(helmet());

// 2. Rate Limiting Middleware
const limiter = rateLimit({
    windowMs: 15 * 60 * 1000, // 15 minutes
    max: 100, 
    message: {
        success: false,
        message: 'Bohat zyada requests aa gayi hain is IP se, kripya 15 minute baad koshish karein.'
    },
    standardHeaders: true,
    legacyHeaders: false,
});

app.use('/api', limiter);

// --- Baki Routes aur Middlewares ---
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Routes register karein...
app.use('/api/auth', require('./routes/authRoutes'));
app.use('/api/products', require('./routes/productRoute'));
app.use('/api/cart', require('./routes/cartRoutes'));
app.use('/api/orders', require('./routes/orderRoute'));
app.use('/api/payments', require('./routes/paymentRoutes'));
app.use('/api/webhook', require('./routes/webhookRoutes'));
app.use('/api/reviews', require('./routes/reviewRoutes'));
app.use('/api/categories', require('./routes/categoryRoutes'));
app.use('/api/brands', require('./routes/brandRoutes'));
app.use('/api/contact', require('./routes/contactRoutes'));
app.use('/api/admin', require('./routes/adminRoutes'));

app.get('/', (req, res) => {
    res.send('API is running securely...');
});


// Error Handler
app.use(errorHandler);

const PORT = process.env.PORT || 4000;
app.listen(PORT, () => {
    console.log(`Server running on port ${PORT}`);
});