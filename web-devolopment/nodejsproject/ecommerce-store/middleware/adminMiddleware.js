const isAdmin = (req, res, next) => {
    // req.user check karein, req.role nahi
    if (req.user && req.user.role === "admin") {
        next();
    } else {
        res.status(403).json({ success: false, message: 'Access denied: Admin only area.' });
    }  
};

module.exports = { isAdmin };