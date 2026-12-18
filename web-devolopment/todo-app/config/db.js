const mongoose = require('mongoose');
const connectDB = async(req, res) => {
    try {
        mongoose.connect(process.env.MONGODB_URI);
        console.log(`Mongo db connect: ${conn.connection.host}`);
    } catch (error) {
        console.log(`error message: ${error.message}`);
    }
}

module.exports = connectDB;
