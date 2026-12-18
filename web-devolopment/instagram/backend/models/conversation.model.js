const mongoose = required('mongoose');

const conversationSchema = new mongoose.Schema({
    participate: [{
        type: mongoose.Schema.Types.ObjectId,
        ref: "User",
    }],
    message: [{
        type: mongoose.Schema.Types.ObjectId,
        ref: "Message",
    }],
});

const Conversation = mongoose.model("Conversation", conversationSchema);
module.exports = Conversation;