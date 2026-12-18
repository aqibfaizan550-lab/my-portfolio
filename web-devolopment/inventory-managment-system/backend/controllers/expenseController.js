
const Expense = require("../models/Expense");
const { logActivity } = require("../utils/activityLogger");

const createExpense = async (req, res) => {
  try {
    const {
      title,
      category,
      amount,
      description,
      paymentMethod,
      expenseDate,
      reference
    } = req.body;

    if (!title || !category || amount === undefined) {
      return res.status(400).json({
        message: "Title, category and amount are required"
      });
    }

    if (!Number.isFinite(Number(amount)) || Number(amount) <= 0) {
      return res.status(400).json({
        message: "Amount must be greater than zero"
      });
    }

    const expense = await Expense.create({
      title,
      category,
      amount: Number(amount),
      description,
      paymentMethod,
      expenseDate,
      reference,
      createdBy: req.user._id
    });
    await logActivity(req, {
  action: "CREATE",
  module: "EXPENSES",
  description: `Created expense: ${expense.title}`,
  targetId: expense._id,
  targetModel: "Expense",
  metadata: {
    amount: expense.amount,
    category: expense.category
  }
});

    res.status(201).json({
      message: "Expense created successfully",
      expense
    });

  } catch (error) {
    res.status(500).json({
      message: "Failed to create expense",
      error: error.message
    });
  }
};

const getExpenses = async (req, res) => {
  try {
    const page = Math.max(1, parseInt(req.query.page) || 1);
    const limit = Math.min(100, Math.max(1, parseInt(req.query.limit) || 10));
    const skip = (page - 1) * limit;

    const filter = { isDeleted: false };

    if (req.query.category) {
      filter.category = req.query.category;
    }

    if (req.query.search) {
      filter.title = {
        $regex: req.query.search,
        $options: "i"
      };
    }

    const totalExpenses = await Expense.countDocuments(filter);

    const expenses = await Expense.find(filter)
      .populate("createdBy", "name email")
      .sort({ expenseDate: -1 })
      .skip(skip)
      .limit(limit);

    res.status(200).json({
      totalExpenses,
      currentPage: page,
      limit,
      totalPages: Math.ceil(totalExpenses / limit),
      expenses
    });

  } catch (error) {
    res.status(500).json({
      message: "Failed to fetch expenses",
      error: error.message
    });
  }
};

const getExpenseById = async (req, res) => {
  try {
    const expense = await Expense.findOne({
      _id: req.params.id,
      isDeleted: false
    }).populate("createdBy", "name email");

    if (!expense) {
      return res.status(404).json({
        message: "Expense not found"
      });
    }

    res.status(200).json({ expense });

  } catch (error) {
    res.status(500).json({
      message: "Failed to fetch expense",
      error: error.message
    });
  }
};

const updateExpense = async (req, res) => {
  try {
    const expense = await Expense.findOne({
      _id: req.params.id,
      isDeleted: false
    });

    if (!expense) {
      return res.status(404).json({
        message: "Expense not found"
      });
    }

    const allowedFields = [
      "title",
      "category",
      "amount",
      "description",
      "paymentMethod",
      "expenseDate",
      "reference"
    ];

    allowedFields.forEach((field) => {
      if (req.body[field] !== undefined) {
        expense[field] = req.body[field];
      }
    });

    await expense.save();

    res.status(200).json({
      message: "Expense updated successfully",
      expense
    });

  } catch (error) {
    res.status(500).json({
      message: "Failed to update expense",
      error: error.message
    });
  }
};

const deleteExpense = async (req, res) => {
  try {
    const expense = await Expense.findOne({
      _id: req.params.id,
      isDeleted: false
    });

    if (!expense) {
      return res.status(404).json({
        message: "Expense not found"
      });
    }

    expense.isDeleted = true;
    await expense.save();

    res.status(200).json({
      message: "Expense deleted successfully"
    });

  } catch (error) {
    res.status(500).json({
      message: "Failed to delete expense",
      error: error.message
    });
  }
};


module.exports = {
  createExpense,
  getExpenses,
  getExpenseById,
  updateExpense,
  deleteExpense
};
