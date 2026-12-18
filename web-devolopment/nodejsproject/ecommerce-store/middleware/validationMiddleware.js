const { body, validationResult } = require('express-validator');

const validateRegister = [
    body('name')
        .trim()
        .notEmpty()
        .withMessage('Naam bharna lazmi hai!'),
        
    body('email')
        .isEmail()
        .normalizeEmail()
        .withMessage('Kripya ek valid email address enter karein!'),
        
    body('password')
        .isLength({ min: 6 })
        .withMessage('Password kam se kam 6 characters ka hona chahiye!'),

    (req, res, next) => {
        const errors = validationResult(req);
        if (!errors.isEmpty()) {
            const error = new Error(errors.array()[0].msg); 
            error.statusCode = 400;
            return next(error);
        }
        next(); 
    }
];

module.exports = { validateRegister };