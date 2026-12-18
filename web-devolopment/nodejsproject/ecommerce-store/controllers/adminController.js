const Product = require('../model/Product');
const Order = require('../model/Order');
const User = require('../model/User');

const createProduct = async (req, res, next) => {
    try {
        const product = await Product.create(req.body);
        res.status(201).json({
            success: true,
            message: "product created succesfully",
            product
        });
    } catch (error) {
        next(error);
    }
};

const updateProducts = async (req, res, next) => {
    try {
        const id = req.params.id; // yahan req.body.params ki jagah req.params.id aayega
        const product = await Product.findByIdAndUpdate(id, req.body, { new: true });
        res.status(200).json({
            success: true,
            message: "product updated succesfully",
            product
        });
    } catch (error) {
        next(error);
    }
};

const deleteProduct = async (req, res, next) => {
    try {
        const id = req.params.id;
        await Product.findByIdAndDelete(id);
        res.status(200).json({
            success: true,
            message: "product deleted succesfully",
        });
    } catch (error) { 
        next(error);
    }
};

const updateOrder = async (req, res, next) => {
    try {
        const id = req.params.id;
        const { status } = req.body;
        const order = await Order.findByIdAndUpdate(id, { status }, { new: true });
        res.status(200).json({
            success: true,
            message: "order status updated succesfully",
            order
        });
    } catch (error) {
        next(error);
    }
};

const getOrder = async (req, res, next) => {
    try {
        const order = await Order.find({}).populate('user', 'name email').populate('items.products');
        res.status(200).json({
            success: true,
            order
        });
    } catch (error) {
        next(error);
    }
};

const getAdminStats = async (req, res, next) => {
    try {
        const productCount = await Product.countDocuments(); // countDocument ki jagah countDocuments hota hai
        const userCount = await User.countDocuments();
        const orderCount = await Order.countDocuments();

        res.status(200).json({
            success: true,
            message: "count get succesfully",
            productCount,
            userCount,
            orderCount
        });
    } catch (error) {
        next(error);
    }
};

const getUser = async(req, res, next) => {
    try{
        // .pupulate ki jagah .populate aur .staus ki jagah .status kar diya hai
        const users = await User.find({}); // Yahan user ki jagah users bhi behtar hai
        res.status(200).json({
            success: true,
            message: "user get successfully",
            users // Yahan object key 'users' kar dein taake frontend se match ho jaye
        });
    }catch(error){
        next(error);
    }   
}


module.exports = { 
    createProduct, 
    updateProducts, 
    getUser,
    deleteProduct, 
    getOrder, 
    updateOrder, 
    getAdminStats 
};