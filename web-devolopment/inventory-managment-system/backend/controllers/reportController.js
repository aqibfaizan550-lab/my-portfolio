const mongoose = require('mongoose');
const Sale = require("../models/Sale");
const Expense = require("../models/Expense");
const Product = require("../models/Product");
const Inventory = require("../models/Inventory");
const Warehouse = require("../models/Warehouse");
const getProfitLossReport = async (req, res) => {
  try {
    const { from, to } = req.query;

    const startDate = from ? new Date(from) : new Date("2000-01-01");
    const endDate = to ? new Date(to) : new Date();

    if (
      Number.isNaN(startDate.getTime()) ||
      Number.isNaN(endDate.getTime()) ||
      startDate > endDate
    ) {
      return res.status(400).json({
        message: "Invalid date range"
      });
    }

    // Include the complete end date
    endDate.setHours(23, 59, 59, 999);

    const dateFilter = {
      createdAt: {
        $gte: startDate,
        $lte: endDate
      },
      status: "completed"
    };

    const salesSummary = await Sale.aggregate([
      { $match: dateFilter },
      { $unwind: "$items" },
      {
        $group: {
          _id: null,
          salesRevenue: { $sum: "$items.total" },
          totalDiscount: { $sum: "$discount" },
          costOfGoodsSold: {
            $sum: {
              $multiply: [
                "$items.quantity",
                { $ifNull: ["$items.costPrice", 0] }
              ]
            }
          },
          missingCostItems: {
            $sum: {
              $cond: [
                { $eq: [{ $ifNull: ["$items.costPrice", null] }, null] },
                1,
                0
              ]
            }
          }
        }
      }
    ]);

    const totalSales = await Sale.countDocuments(dateFilter);

    const expenseSummary = await Expense.aggregate([
      {
        $match: {
          isDeleted: false,
          expenseDate: {
            $gte: startDate,
            $lte: endDate
          }
        }
      },
      {
        $group: {
          _id: null,
          totalExpenses: { $sum: "$amount" }
        }
      }
    ]);

    const summary = salesSummary[0] || {
      salesRevenue: 0,
      totalDiscount: 0,
      costOfGoodsSold: 0,
      missingCostItems: 0
    };

    const totalExpenses = expenseSummary[0]?.totalExpenses || 0;

    const netSales = summary.salesRevenue - summary.totalDiscount;
    const grossProfit = netSales - summary.costOfGoodsSold;
    const netProfit = grossProfit - totalExpenses;

    res.status(200).json({
      period: {
        from: startDate,
        to: endDate
      },
      totalSales,
      salesRevenue: summary.salesRevenue,
      totalDiscount: summary.totalDiscount,
      netSales,
      costOfGoodsSold: summary.costOfGoodsSold,
      grossProfit,
      totalExpenses,
      netProfit,
      missingCostItems: summary.missingCostItems
    });

  } catch (error) {
    res.status(500).json({
      message: "Failed to generate profit/loss report",
      error: error.message
    });
  }
};


const getInventoryReport = async (req, res) => {
  try {
    const { warehouseId, search } = req.query;

    const inventoryFilter = {};

    if (warehouseId) {
      if (!mongoose.Types.ObjectId.isValid(warehouseId)) {
        return res.status(400).json({
          message: "Invalid warehouse ID"
        });
      }

      inventoryFilter.warehouse = warehouseId;
    }

    const inventories = await Inventory.find(inventoryFilter)
      .populate("product", "name sku purchasePrice sellingPrice lowStockAlert isActive isDeleted")
      .populate("warehouse", "name code city")
      .sort({ updatedAt: -1 });

    const filteredInventories = inventories.filter((item) => {
      if (!item.product || item.product.isDeleted) return false;

      if (search) {
        const term = search.toLowerCase();

        return (
          item.product.name.toLowerCase().includes(term) ||
          item.product.sku.toLowerCase().includes(term)
        );
      }

      return true;
    });

    const report = filteredInventories.map((item) => ({
      productId: item.product._id,
      productName: item.product.name,
      sku: item.product.sku,
      warehouse: item.warehouse,
      quantity: item.quantity,
      purchasePrice: item.product.purchasePrice,
      sellingPrice: item.product.sellingPrice,
      stockCostValue: item.quantity * item.product.purchasePrice,
      potentialSalesValue: item.quantity * item.product.sellingPrice,
      lowStockAlert: item.product.lowStockAlert,
      isLowStock: item.quantity <= item.product.lowStockAlert
    }));

    const totalStock = report.reduce(
      (sum, item) => sum + item.quantity,
      0
    );

    const totalCostValue = report.reduce(
      (sum, item) => sum + item.stockCostValue,
      0
    );

    const totalPotentialSalesValue = report.reduce(
      (sum, item) => sum + item.potentialSalesValue,
      0
    );

    const lowStockItems = report.filter(
      (item) => item.isLowStock
    ).length;

    res.status(200).json({
      summary: {
        totalProducts: report.length,
        totalStock,
        totalCostValue,
        totalPotentialSalesValue,
        lowStockItems
      },
      report
    });

  } catch (error) {
    res.status(500).json({
      message: "Failed to generate inventory report",
      error: error.message
    });
  }
};



module.exports = { getProfitLossReport, getInventoryReport };
