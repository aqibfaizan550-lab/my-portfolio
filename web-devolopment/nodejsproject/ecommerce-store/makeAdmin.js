const mongoose = require('mongoose');
// Agar aapka dotenv use ho raha hai
require('dotenv').config(); 

const User = require('./model/User'); // Apne User model ka sahi path dein

async function makeUserAdmin() {
    try {
        // Apni MongoDB connection string yahan dein (ya process.env.MONGO_URI use karein)
        await mongoose.connect(process.env.MONGODB_URI || 'mongodb://127.0.0.1:27017/astore');
        
        const emailToAdmin = "saqibkhan@gmail.com"; // Yahan apni email likhein
        
        const updatedUser = await User.findOneAndUpdate(
            { email: emailToAdmin },
            { role: 'admin' },
            { new: true }
        );

        if (updatedUser) {
            console.log(`Kamiyabi! ${updatedUser.email} ab admin ban chuka hai.`);
        } else {
            console.log('Yeh email database mein nahi mili!');
        }

        process.exit();
    } catch (error) {
        console.error('Error:', error);
        process.exit(1);
    }
}

makeUserAdmin();