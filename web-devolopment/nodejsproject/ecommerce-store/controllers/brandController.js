const Brand = require('../model/Brand');

exports.getBrands = async (req, res, next) => {
    try {
        const brands = await Brand.find();
        res.status(200).json({ success: true, brands });
    } catch (error) {
        next(error);
    }
};

exports.createBrands = async(req, res, next) => {
    try{
        const brand = await Brand.create(req.body);
        res.status(201).json({
            success: true,
            message: "brand create succesfully",
            brand
        });
    }catch(error){
        next(error);
    }
}