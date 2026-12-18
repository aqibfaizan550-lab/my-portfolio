const Review = require('../model/Review');
const Product = require('../model/Product');

// Create or Update Product Review (POST /api/products/:productId/reviews)
const createProductReview = async (req, res, next) => {
    try {
        const { rating, comment } = req.body;
        const productId = req.params.productId;
        const userId = req.user._id;

        // 1. Check karein product exist karta hai ya nahi
        const product = await Product.findById(productId);
        if (!product) {
            const error = new Error('Yeh product nahi mila!');
            error.statusCode = 404;
            return next(error);
        }

        // 2. Check karein kya user pehle hi review de chuka hai?
        let review = await Review.findOne({ product: productId, user: userId });

        if (review) {
            // Agar pehle se diya hai toh update kar dein
            review.rating = Number(rating);
            review.comment = comment;
            await review.save();
        } else {
            // Naya review create karein
            review = await Review.create({
                user: userId,
                product: productId,
                rating: Number(rating),
                comment
            });
        }

        // 3. Product ki average rating calculate karna aur update karna
        const reviews = await Review.find({ product: productId });
        const totalReviews = reviews.length;
        const averageRating = reviews.reduce((acc, item) => item.rating + acc, 0) / totalReviews;

        product.ratings = averageRating;
        product.numOfReviews = totalReviews;
        await product.save();

        res.status(201).json({
            success: true,
            message: 'Review successfully save ho gaya hai!',
            review
        });
    } catch (error) {
        next(error);
    }
};

module.exports = { createProductReview };