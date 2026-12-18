const Stripe = require('stripe');
const Cart = require('../models/Cart');
const Order = require('../models/Order');

// .env se Stripe Secret Key load karna
const stripe = new Stripe(process.env.STRIPE_SECRET_KEY);

// Create Stripe Checkout Session (POST /api/payments/create-checkout-session)
const createCheckoutSession = async (req, res, next) => {
    try {
        const userId = req.user._id;
        const { shippingAddress } = req.body;

        // Step 1: User ka cart find karna
        const cart = await Cart.findOne({ user: userId }).populate('items.product');
        if (!cart || cart.items.length === 0) {
            const error = new Error('Aapka cart khali hai, payment initiate nahi ho sakti!');
            error.statusCode = 400;
            return next(error);
        }

        // Step 2: Stripe ke line items format karna
        const lineItems = cart.items.map((item) => {
            return {
                price_data: {
                    currency: 'usd', // Aap currency change kar sakte hain (jaise 'pkr' ya 'inr')
                    product_data: {
                        name: item.product.title,
                        description: item.product.description || 'E-commerce Product'
                    },
                    unit_amount: Math.round(item.price * 100) // Stripe cents mein amount leta hai (isliye price * 100)
                },
                quantity: item.quantity
            };
        });

        // Step 3: Stripe Checkout Session create karna
        const session = await stripe.checkout.sessions.create({
            payment_method_types: ['card'],
            line_items: lineItems,
            mode: 'payment',
            success_url: `${process.env.FRONTEND_URL || 'http://localhost:3000'}/order-success?session_id={CHECKOUT_SESSION_ID}`,
            cancel_url: `${process.env.FRONTEND_URL || 'http://localhost:3000'}/cart`,
            metadata: {
                userId: userId.toString(),
                shippingAddress: JSON.stringify(shippingAddress)
            }
        });

        res.status(200).json({
            success: true,
            url: session.url // Yeh URL frontend ko bheja jayega jahan user redirect hoga
        });
    } catch (error) {
        next(error);
    }
};

module.exports = { createCheckoutSession };