const jwt = require('jsonwebtoken');
const User = require('../model/User');

const protect = async (req, res, next) => {
    try {
        let token;

        if (req.headers.authorization && req.headers.authorization.startsWith('Bearer')) {
            token = req.headers.authorization.split(' ')[1];
        } else if (req.headers.authorization && req.headers.authorization.startsWith('bearer')) {
            token = req.headers.authorization.split(' ')[1];
        }

        if (!token) {
            const error = new Error("Aap login nahi hain, please dobara login karein!");
            error.statusCode = 401;
            return next(error);
        }

        const decode = jwt.verify(token, process.env.JWT_SECRET);
        
        // Yahan safe check laga diya hai taake id kisi bhi naam se ho toh mil jaye
        const userId = decode.id || decode.userId || decode._id;
        
        const currentUser = await User.findById(userId);

        if (!currentUser) {
            const error = new Error("Is token ka ab user database mein record nahi hai!");
            error.statusCode = 401;
            return next(error);
        }
        
        req.user = currentUser;
        next();
        
    } catch (err) {
        console.error("🔒 Auth Middleware Error:", err.message);
        const error = new Error('Not authorized, token failed ya expire ho gaya hai!');
        error.statusCode = 401;
        next(error);
    }
};

const restrictTo = (...roles) => {
    return (req, res, next) => {
        if (!roles.includes(req.user.role)) {
            const error = new Error('Aapke paas is action ko perform karne ki permission nahi hai!');
            error.statusCode = 403;
            return next(error);
        }
        next();
    };
};

module.exports = { protect, restrictTo };