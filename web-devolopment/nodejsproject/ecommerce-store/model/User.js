const mongoose = require('mongoose');
const bcrypt = require('bcryptjs');

const userSchema = new mongoose.Schema({
    name: {
        type: String,
        required: [true, 'Naam likhna zaroori hai!'],
        trim: true
    },
    email: {
        type: String,
        required: [true, 'Email likhna zaroori hai!'],
        unique: true,
        lowercase: true,
        trim: true
    },
    password: {
        type: String,
        required: [true, 'Password likhna zaroori hai!'],
        minlength: [6, 'Password kam az kam 6 characters ka hona chahiye'],
        select: false // Jab bhi user fetch karenge, password automatically hidden rahega
    },
    role: {
        type: String,
        enum: ['user', 'customer', 'admin'],
        default: 'user'
    },
    passwordResetToken: String,
    passwordResetExpires: Date
}, {
    timestamps: true
});

// Password match karne ke liye schema method
userSchema.methods.comparePassword = async function(candidatePassword, userPassword) {
    return await bcrypt.compare(candidatePassword, userPassword);
};

const User = mongoose.model('User', userSchema);

module.exports = User;