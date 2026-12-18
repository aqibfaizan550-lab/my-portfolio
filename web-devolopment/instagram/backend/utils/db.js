const mongoose = require('mongoose');

const connectDB = async(req, res) => {
    try{
        await mongoose.connect(process.env.MONGO_URI);
        console.log('mongo db created succesullt');
    }catch(error){
        console.log(error.message);
    }
    mongoose.connection.on("disconnected", () => {
        console.warn("MongoDB disconnected");
    });
}
module.exports = connectDB;