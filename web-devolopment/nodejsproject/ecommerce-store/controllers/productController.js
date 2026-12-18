const Product = require('../model/Product');

// 1. Get All Products with Filtering, Sorting, Pagination
const getProducts = async (req, res, next) => {
    try {
        // Filtering
        let queryObj = { ...req.query };
        const excludedFields = ['page', 'sort', 'limit', 'fields', 'keyword'];
        excludedFields.forEach(field => delete queryObj[field]);

        let queryStr = JSON.stringify(queryObj);
        queryStr = queryStr.replace(/\b(gte|gt|lte|lt)\b/g, match => `$${match}`);

        let query = Product.find(JSON.parse(queryStr)).populate('category brand');

        // Keyword Search
        if (req.query.keyword) {
            query = query.find({
                title: { $regex: req.query.keyword, $options: 'i' }
            });
        }

        // Sorting
        if (req.query.sort) {
            const sortBy = req.query.sort.split(',').join(' ');
            query = query.sort(sortBy);
        } else {
            query = query.sort('-createdAt');
        }

        // Pagination
        const page = parseInt(req.query.page, 10) || 1;
        const limit = parseInt(req.query.limit, 10) || 10;
        const skip = (page - 1) * limit;

        query = query.skip(skip).limit(limit);

        const products = await query;
        const totalProducts = await Product.countDocuments(JSON.parse(queryStr));

        const result = {
            count: products.length,
            total: totalProducts,
            totalPages: Math.ceil(totalProducts / limit),
            currentPage: page,
            products
        };

        res.status(200).json({
            success: true,
            source: 'mongodb-database',
            ...result
        });
    } catch (error) {
        next(error);
    }
};

// 2. Create Product (Admin Only)
const createProduct = async (req, res, next) => {
    try {
        req.body.user = req.user._id;
        const product = await Product.create(req.body);

        res.status(201).json({
            success: true,
            message: 'Product successfully create ho gaya hai!',
            data: product
        });
    } catch (error) {
        next(error);
    }
};

// 3. Update Product
const updateProduct = async (req, res, next) => {
    try {
        let product = await Product.findById(req.params.id);
        if (!product) {
            const error = new Error('Yeh product nahi mila!');
            error.statusCode = 404;
            return next(error);
        }

        product = await Product.findByIdAndUpdate(req.params.id, req.body, {
            new: true,
            runValidators: true,
        });

        res.status(200).json({
            success: true,
            message: 'Product successfully update ho gaya!',
            data: product
        });
    } catch (error) {
        next(error);
    }
};

getProductById = async (req, res, next) => {
    try {
        const product = await Product.findById(req.params.id).populate('category brand');
        if (!product) {
            return res.status(404).json({ success: false, message: 'Product nahi mila.' });
        }
        res.status(200).json({ success: true, product });
    } catch (error) {
        next(error);
    }
};

// 4. Delete Product
const deleteProduct = async (req, res, next) => {
    try {
        const product = await Product.findById(req.params.id);
        if (!product) {
            const error = new Error('Yeh product nahi mila!');
            error.statusCode = 404;
            return next(error);
        }

        await product.deleteOne();

        res.status(200).json({
            success: true,
            message: 'Product successfully delete ho gaya hai!'
        });
    } catch (error) {
        next(error);
    }
};

module.exports = {
    getProducts,
    createProduct,
    getProductById,
    updateProduct,
    deleteProduct
};