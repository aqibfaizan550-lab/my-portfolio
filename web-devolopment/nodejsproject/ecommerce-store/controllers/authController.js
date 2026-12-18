const jwt = require('jsonwebtoken');
const User = require('../model/User');
const bcrypt = require('bcryptjs');
const crypto = require('crypto');
const nodemailer = require('nodemailer');

// Helper function tokens banane ke liye (Access Token aur Refresh Token)
const generateTokens = (userId) => {
    // 1. Short-lived Access Token (15 minutes)
    const accessToken = jwt.sign({ id: userId }, process.env.JWT_SECRET, {
        expiresIn: '7d'
    });

    // 2. Long-lived Refresh Token (7 days)
    const refreshToken = jwt.sign({ id: userId }, process.env.JWT_REFRESH_SECRET, {
        expiresIn: '7d'
    });

    return { accessToken, refreshToken };
};

// 1. User Registration API (POST /api/auth/register)
const register = async (req, res, next) => {
    try {
        const { name, email, password, role } = req.body;

        const existingUser = await User.findOne({ email });
        if (existingUser) {
            const error = new Error('Yeh email pehle se registered hai!');
            error.statusCode = 400;
            return next(error);
        }

        const salt = await bcrypt.genSalt(10);
        const hashedPassword = await bcrypt.hash(password, salt);

        const newUser = await User.create({
            name,
            email,
            password: hashedPassword,
            role: role || 'customer'
        });

        newUser.password = undefined;

        res.status(201).json({
            success: true,
            message: 'User successfully register ho gaya hai!',
            data: newUser
        });
    } catch (error) {
        next(error);
    }
};

// 2. User Login API (POST /api/auth/login)
const login = async (req, res, next) => {
    try {
        const { email, password } = req.body;

        if (!email || !password) {
            const error = new Error('Kripya email aur password dono bharein!');
            error.statusCode = 400;
            return next(error);
        }

        const user = await User.findOne({ email }).select('+password');
        if (!user) {
            const error = new Error('Invalid email ya password!');
            error.statusCode = 401;
            return next(error);
        }

        const isPasswordMatched = await bcrypt.compare(password, user.password);
        if (!isPasswordMatched) {
            const error = new Error('Invalid email ya password!');
            error.statusCode = 401;
            return next(error);
        }

        // Tokens generate karna
        const { accessToken, refreshToken } = generateTokens(user._id);

        // Refresh token ko HTTP-Only secure cookie mein bhejna
        res.cookie('refreshToken', refreshToken, {
            httpOnly: true,
            secure: process.env.NODE_ENV === 'production',
            sameSite: 'strict',
            maxAge: 7 * 24 * 60 * 60 * 1000 // 7 days
        });

        user.password = undefined;

        res.json({
            success: true,
            message: 'Login successful!',
            accessToken,
            data: user
        });
    } catch (error) {
        next(error);
    }
};

// 3. Refresh Token Route (POST /api/auth/refresh-token)
const refreshTokenHandler = async (req, res, next) => {
    try {
        const cookies = req.cookies;
        if (!cookies?.refreshToken) {
            const error = new Error('Refresh token missing hai, unauthorized!');
            error.statusCode = 401;
            return next(error);
        }

        const refreshToken = cookies.refreshToken;
        const decoded = jwt.verify(refreshToken, process.env.JWT_REFRESH_SECRET);

        const newAccessToken = jwt.sign({ id: decoded.id }, process.env.JWT_SECRET, {
            expiresIn: '15m'
        });

        res.json({
            success: true,
            accessToken: newAccessToken
        });
    } catch (error) {
        const err = new Error('Refresh token invalid ya expire ho chuka hai!');
        err.statusCode = 403;
        next(err);
    }
};

// 4. Forgot Password API (POST /api/auth/forgotpassword)
const forgotPassword = async (req, res, next) => {
    try {
        const { email } = req.body;
        const user = await User.findOne({ email });

        if (!user) {
            const error = new Error('Is email se koi user registered nahi hai!');
            error.statusCode = 404;
            return next(error);
        }

        const resetToken = crypto.randomBytes(32).toString('hex');
        
        user.passwordResetToken = crypto
            .createHash('sha256')
            .update(resetToken)
            .digest('hex');
        
        user.passwordResetExpires = Date.now() + 10 * 60 * 1000; 
        await user.save({ validateBeforeSave: false });

        const resetUrl = `${req.protocol}://${req.get('host')}/api/auth/resetpassword/${resetToken}`;
        const message = `Aapne password reset karne ki request bheji hai. Kripya is link par click karein:\n\n${resetUrl}`;

        const transporter = nodemailer.createTransport({
            host: process.env.EMAIL_HOST,
            port: process.env.EMAIL_PORT,
            auth: {
                user: process.env.EMAIL_USERNAME,
                pass: process.env.EMAIL_PASSWORD
            }
        });

        await transporter.sendMail({
            to: user.email,
            subject: 'Aapka Password Reset Token (10 minute valid)',
            text: message
        });

        res.json({
            success: true,
            message: 'Password reset link successfully email par bhej diya gaya hai!'
        });
    } catch (error) {
        next(error);
    }
};

// 5. Reset Password API (PUT /api/auth/resetpassword/:token)
const resetPassword = async (req, res, next) => {
    try {
        const hashedToken = crypto
            .createHash('sha256')
            .update(req.params.token)
            .digest('hex');

        const user = await User.findOne({
            passwordResetToken: hashedToken,
            passwordResetExpires: { $gt: Date.now() }
        });

        if (!user) {
            const error = new Error('Token invalid hai ya expire ho chuka hai!');
            error.statusCode = 400;
            return next(error);
        }

        const salt = await bcrypt.genSalt(10);
        user.password = await bcrypt.hash(req.body.password, salt);
        
        user.passwordResetToken = undefined;
        user.passwordResetExpires = undefined;
        
        await user.save();

        res.json({
            success: true,
            message: 'Password successfully reset ho gaya hai! Ab aap login kar sakte hain.'
        });
    } catch (error) {
        next(error);
    }
};

// 6. Get User Profile API (GET /api/auth/profile)
const getUserProfile = async (req, res, next) => {
    try {
        const user = await User.findById(req.user.id);
        if (!user) {
            const error = new Error('User nahi mila!');
            error.statusCode = 404;
            return next(error);
        }

        res.json({
            success: true,
            data: user
        });
    } catch (error) {
        next(error);
    }
};



module.exports = {
    register,
    login,
    getUserProfile,
    refreshTokenHandler,
    forgotPassword, 
    resetPassword
};