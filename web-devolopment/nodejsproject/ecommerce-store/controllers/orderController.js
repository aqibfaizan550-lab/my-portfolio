const Order = require('../model/Order');
const Cart = require('../model/Cart');

// 1. Create New Order (POST /api/orders)
const createOrder = async (req, res, next) => {
    try {
        const userId = req.user._id;
        const { shippingAddress, paymentMethod } = req.body;

        // Step 1: User ka cart find karna
        const cart = await Cart.findOne({ user: userId });
        if (!cart || cart.items.length === 0) {
            const error = new Error('Aapka shopping cart khali hai, order place nahi ho sakta!');
            error.statusCode = 400;
            return next(error);
        }

        // Step 2: Naya Order create karna cart ke data ke sath
        const order = await Order.create({
            user: userId,
            orderItems: cart.items,
            shippingAddress,
            paymentMethod: paymentMethod || 'COD',
            totalPrice: cart.totalPrice,
            paymentStatus: paymentMethod === 'Online' ? 'Pending' : 'Pending', // Online payment ke liye baad mein gateway status aayega
            orderStatus: 'Processing'
        });

        // Step 3: Order place hone ke baad cart ko empty kar dena
        cart.items = [];
        cart.totalPrice = 0;
        await cart.save();

        res.status(201).json({
            success: true,
            message: 'Order successfully place ho gaya hai!',
            data: order
        });
    } catch (error) {
        next(error);
    }
};

const getMyOrders = async (req, res, next) => {
    try {
        // Sirf us user ke orders nikalna jo login hai
        const orders = await Order.find({ user: req.user._id }).sort({ createdAt: -1 });

        res.status(200).json({
            success: true,
            count: orders.length,
            orders
        });
    } catch (error) {
        next(error);
    }
};

// 2. Get All Orders (Admin Only) (GET /api/orders)
const getAllOrders = async (req, res, next) => {
    try {
        // Store ke saare orders nikalna, sath mein user ka naam aur email bhi populate karna
        const orders = await Order.find({}).populate('user', 'name email').sort({ createdAt: -1 });

        res.status(200).json({
            success: true,
            count: orders.length,
            orders
        });
    } catch (error) {
        next(error);
    }
};

// 3. Update Order Status to Delivered / Shipped (Admin Only) (PUT /api/orders/:id/status)
const updateOrderStatus = async (req, res, next) => {
    try {
        const order = await Order.findById(req.params.id);

        if (!order) {
            const error = new Error('Yeh order database mein nahi mila!');
            error.statusCode = 404;
            return next(error);
        }

        // Status update karna (jaise 'Pending' se 'Shipped' ya 'Delivered')
        if (req.body.status) {
            order.orderStatus = req.body.status;
        }

        // Agar order deliver ho gaya hai, toh isDelivered flag true kar dena
        if (req.body.status === 'Delivered') {
            order.isDelivered = true;
            order.deliveredAt = Date.now();
        }

        const updatedOrder = await order.save();

        res.status(200).json({
            success: true,
            message: 'Order status successfully update ho gaya hai!',
            order: updatedOrder
        });
    } catch (error) {
        next(error);
    }
};
const deleteOrder = async (req, res, next) => {
    try {
        await Order.findByIdAndDelete(req.params.id);
        res.status(200).json({
            success: true,
            message: "Order successfully delete ho gaya!"
        });
    } catch (error) {
        next(error);
    }
};
module.exports = { 
    createOrder, // Pichle lesson wala function
    getMyOrders, 
    getAllOrders, 
    updateOrderStatus,
    deleteOrder,
};
