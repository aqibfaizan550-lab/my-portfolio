const Category = require('../model/Category');

exports.getCategories = async (req, res, next) => {
    try {
        const categories = await Category.find();
        res.status(200).json({ success: true, categories });
    } catch (error) {
        next(error);
    }
};

exports.createCategories = async(req, res, next) => {
    try{
        const category = await Category.create(req.body);
        res.status(201).json({
            success: true,
            message: "category add succesfully",
            category
        });
    }catch(error){
        next(error);
    }
}