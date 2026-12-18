const mongoose = require('mongoose');

const messageSchema = new mongoose.Schema({
    senderId: {
        type: mongoose.Schema.Types.ObjectId, ref: "User"
    },
    recieverId: {
        type: mongoose.Schema.Types.ObjectId, ref: "User"
    },
    message: {
        type: String, 
        required: true,
    },
});

const message = mongoose.model("Message", messageSchema);
module.exports = message;