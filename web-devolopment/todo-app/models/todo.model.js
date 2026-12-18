const mongoose = require('mongoose');

const todoSchema = new mongoose.Schema({
    title: {
        required: true,
        type: String,
    },
    description: {
        default: "",
        type: String,
    },
    isCompleted: {
        type: Boolean,
        default: false,
    }
}, { timestamps: true});
const todo = mongoose.model("todo", todoSchema);
module.exports = todo;