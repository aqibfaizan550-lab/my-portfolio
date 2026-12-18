const mongoose = require('mongoose');
const userSchema = new mongoose.Schema({
    userName: {type: String, required: true, unique: true},
    email: {type: String, required: true, unique: true},
    profilePicture: {type: String, required: true},
    password: {type: String, required: true},
    bio: {type: String, default: ""},
    gender: {type: String, enum: ['male', 'female']},
    followers: {type: mongoose.Schema.Types.ObjectId, ref: "User"},
    following: {type: mongoose.Schema.Types.ObjectId, ref: "User"},
    followers: {type: mongoose.Schema.Types.ObjectId, ref: "user"},
    bookmark: {type: mongoose.Schema.Types.ObjectId, ref: "Post"},
});

const user = mongoose.model("User", userSchema);
module.exports = user;