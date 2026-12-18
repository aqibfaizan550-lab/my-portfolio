const Stripe = require('stripe');
const stripe = new Stripe(process.env.STRIPE_SECRET_KEY);
const Order = require('../model/Order');
const Cart = require('../model/Cart');

const handleStripeWebhook = async (req, res, next) => {
    const sig = req.headers['stripe-signature'];
    let event;

    try {
        // Stripe ki signature verification taaki koi fake request na bhej sake
        event = stripe.webhooks.constructEvent(
            req.rawBody, 
            sig, 
            process.env.STRIPE_WEBHOOK_SECRET
        );
    } catch (err) {
        return res.status(400).send(`Webhook Error: ${err.message}`);
    }

    // Jab payment successfully complete ho jaye
    if (event.type === 'checkout.session.completed') {
        const session = event.data.object;

        const userId = session.metadata.userId;
        const shippingAddress = JSON.parse(session.metadata.shippingAddress);

        try {
            // User ka cart find karein taaki items mil sakein
            const cart = await Cart.findOne({ user: userId }).populate('items.product');
            if (cart && cart.items.length > 0) {
                const orderItems = cart.items.map(item => ({
                    product: item.product._id,
                    quantity: item.quantity,
                    price: item.price
                }));

                // 1. Database mein Order Create karna
                await Order.create({
                    user: userId,
                    orderItems,
                    shippingAddress,
                    totalPrice: session.amount_total / 100, // Cents se wapas normal currency mein convert
                    paymentInfo: {
                        id: session.payment_intent,
                        status: 'succeeded'
                    },
                    isPaid: true,
                    paidAt: Date.now()
                });

                // 2. Order place hone ke baad Cart ko khali karna
                await Cart.findOneAndDelete({ user: userId });
            }
        } catch (error) {
            console.error('Order creation error during webhook:', error);
        }
    }

    res.json({ received: true });
};

module.exports = { handleStripeWebhook };