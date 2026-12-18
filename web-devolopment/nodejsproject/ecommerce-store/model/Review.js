const mongoose = require('mongoose');

const reviewSchema = new mongoose.Schema({
    product: {
        type: mongoose.Schema.Types.ObjectId,
        ref: "product",
        required: true,
    },
    user: {
        type: mongoose.Schema.Types.ObjectId,
        ref: "user",
        required: true
    },
    rating: {
        type: Number,
        min: 1,
        max: 5,
        required: [true, 'ratin is important']
    },
    comment: {
        type: String,
        required: [true, 'comment with revirew is complacart'],
        trim: true
    }
}, {timestamp: true});

reviewSchema.index({user: 1, product: 1}, {unique: true});
const review = mongoose.model('Review', reviewSchema);
module.exports = review;
