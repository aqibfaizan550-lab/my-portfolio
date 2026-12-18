const Cart = require('../model/Cart');
const Product = require('../model/Product');

// 1. Add Item to Cart / Update Quantity (POST /api/cart)
const addToCart = async (req, res, next) => {
    try {
        const { productId, quantity } = req.body;
        const userId = req.user._id || req.user.id; // 'protect' middleware se mili user ID

        // Product check karna ki database mein exist karta hai ya nahi
        const product = await Product.findById(productId);
        if (!product) {
            const error = new Error('Product nahi mila!');
            error.statusCode = 404;
            return next(error);
        }

        const qty = Number(quantity) || 1;

        // User ka cart dhoondna
        let cart = await Cart.findOne({ user: userId });

        if (!cart) {
            // Agar cart nahi hai, toh naya cart banao
            cart = await Cart.create({
                user: userId,
                items: [{ product: productId, quantity: qty, price: product.price }],
                totalPrice: product.price * qty
            });
        } else {
            // Agar cart pehle se hai, toh check karo ki product items array mein hai ya nahi
            const itemIndex = cart.items.findIndex(
                (item) => item.product.toString() === productId
            );

            if (itemIndex > -1) {
                // Product pehle se hai, toh quantity update karo
                cart.items[itemIndex].quantity += qty;
                // Price bhi update kar sakte hain agar change hui ho
                cart.items[itemIndex].price = product.price;
            } else {
                // Product naya hai, toh array mein push karo
                cart.items.push({
                    product: productId,
                    quantity: qty,
                    price: product.price
                });
            }

            // Total price dobara calculate karna
            cart.totalPrice = cart.items.reduce(
                (acc, item) => acc + item.price * item.quantity,
                0
            );

            await cart.save();
        }

        res.status(200).json({
            success: true,
            message: 'Cart successfully update ho gaya hai!',
            data: cart
        });
    } catch (error) {
        next(error);
    }
};



// 2. Get User Cart API (GET /api/cart)
// 2. Get User Cart API (GET /api/cart)
const getCart = async (req, res, next) => {
    try {
        const cart = await Cart.findOne({ user: req.user._id }).populate({
            path: 'items.product',
            select: 'title price description category images' // 'name' ki jagah 'title' aur 'images' add kar diya
        });

        if (!cart) {
            return res.status(200).json({
                success: true,
                data: { items: [], totalPrice: 0 }
            });
        }

        res.status(200).json({
            success: true,
            data: cart
        });
    } catch (error) {
        next(error);
    }
};

// 1. Remove Single Item from Cart (DELETE /api/cart/:productId)
const removeFromCart = async (req, res, next) => {
    try {
        // Yahan route ke mutabiq req.params.itemId use karein
        const targetId = req.params.itemId || req.params.productId;
        const userId = req.user._id || req.user.id;

        // User ka cart dhoondna
        let cart = await Cart.findOne({ user: userId });
        if (!cart) {
            const error = new Error('Cart nahi mila!');
            error.statusCode = 404;
            return next(error);
        }

        // Filter out item (Dono scenarios handle kiye hain: agar frontend se Cart Item ka _id aaye ya Product ki ID aaye)
        cart.items = cart.items.filter((item) => {
            const isMatchingProduct = item.product && item.product.toString() === targetId;
            const isMatchingCartItemId = item._id && item._id.toString() === targetId;
            
            // Agar in dono mein se kisi se bhi match ho jaye, toh use cart se hata do (! laga kar filter kiya hai)
            return !isMatchingProduct && !isMatchingCartItemId;
        });

        // Cart khali hone ke baad total price ko dobara calculate karna
        cart.totalPrice = cart.items.reduce(
            (acc, item) => acc + (item.price || 0) * item.quantity,
            0
        );

        await cart.save();

        res.status(200).json({
            success: true,
            message: 'Item cart se successfully hata diya gaya hai!',
            data: cart
        });
    } catch (error) {
        next(error);
    }
};

// 2. Clear Entire Cart (DELETE /api/cart)
const clearCart = async (req, res, next) => {
    try {
        const userId = req.user._id || req.user.id;

        let cart = await Cart.findOne({ user: userId });
        if (!cart) {
            const error = new Error('Cart pehle se hi khali hai!');
            error.statusCode = 404;
            return next(error);
        }

        // Items array ko empty kar dena aur totalPrice 0 kar dena
        cart.items = [];
        cart.totalPrice = 0;

        await cart.save();

        res.status(200).json({
            success: true,
            message: 'Cart ko poori tarah khali kar diya gaya hai!',
            data: cart
        });
    } catch (error) {
        next(error);
    }
};

const updateCartItem = async (req, res, next) => {
    try {
        const { productId, quantity } = req.body;
        const userId = req.user.id; // protect middleware se user milta hai

        let cart = await Cart.findOne({ user: userId });
        if (!cart) {
            return res.status(404).json({ success: false, message: 'Cart nahi mila' });
        }

        const itemIndex = cart.items.findIndex(item => item.product.toString() === productId);
        if (itemIndex > -1) {
            if (quantity <= 0) {
                cart.items.splice(itemIndex, 1); // Agar quantity 0 ya kam ho toh item hata dein
            } else {
                cart.items[itemIndex].quantity = quantity;
            }
            await cart.save();
            return res.status(200).json({ success: true, cart });
        } else {
            return res.status(404).json({ success: false, message: 'Item cart mein mojood nahi hai' });
        }
    } catch (error) {
        next(error);
    }
};

module.exports = { addToCart, getCart, removeFromCart, clearCart, updateCartItem };