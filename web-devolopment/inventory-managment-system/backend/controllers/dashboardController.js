const Product = require("../models/Product");
const Category = require("../models/Category");
const User = require("../models/User");

const getDashboardStats = async (req, res) => {
    try {
        const totalProducts = await Product.countDocuments();

        const totalCategories = await Category.countDocuments();

        const totalUsers = await User.countDocuments();

        const lowStockProducts = await Product.countDocuments({
            $expr: {
                $lte: ["$quantity", "$lowStockAlert"]
            }
        });

        const stockValue = await Product.aggregate([
            {
                $group: {
                    _id: null,
                    total: {
                        $sum: {
                            $multiply: ["$purchasePrice", "$quantity"]
                        }
                    }
                }
            }
        ]);

        res.status(200).json({
            success: true,
            stats: {
                totalProducts,
                totalCategories,
                totalUsers,
                lowStockProducts,
                stockValue: stockValue[0]?.total || 0
            }
        });

    } catch (error) {
        res.status(500).json({
            success: false,
            message: error.message
        });
    }
};

module.exports = { getDashboardStats };