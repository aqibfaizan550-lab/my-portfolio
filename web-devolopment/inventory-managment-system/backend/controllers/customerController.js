
const Customer = require("../models/Customer");

// CREATE CUSTOMER
const createCustomer = async (req, res) => {
  try {
    const {
      name,
      email,
      phone,
      companyName,
      address,
      city,
      country,
      taxNumber,
      notes
    } = req.body;

    if (!name || !phone) {
      return res.status(400).json({
        message: "Name and phone are required"
      });
    }

    const customer = await Customer.create({
      name,
      email,
      phone,
      companyName,
      address,
      city,
      country,
      taxNumber,
      notes
    });

    return res.status(201).json({
      message: "Customer created successfully",
      customer
    });

  } catch (error) {
    return res.status(500).json({
      message: error.message
    });
  }
};


// GET ALL CUSTOMERS
const getCustomers = async (req, res) => {
  try {
    const customers = await Customer.find({
      isDeleted: false
    }).sort({ createdAt: -1 });

    return res.status(200).json({
      totalCustomers: customers.length,
      customers
    });

  } catch (error) {
    return res.status(500).json({
      message: error.message
    });
  }
};


// GET CUSTOMER BY ID
const getCustomerById = async (req, res) => {
  try {
    const customer = await Customer.findOne({
      _id: req.params.id,
      isDeleted: false
    });

    if (!customer) {
      return res.status(404).json({
        message: "Customer not found"
      });
    }

    return res.status(200).json({
      customer
    });

  } catch (error) {
    return res.status(500).json({
      message: error.message
    });
  }
};


// UPDATE CUSTOMER
const updateCustomer = async (req, res) => {
  try {
    const customer = await Customer.findOne({
      _id: req.params.id,
      isDeleted: false
    });

    if (!customer) {
      return res.status(404).json({
        message: "Customer not found"
      });
    }

    const allowedFields = [
      "name",
      "email",
      "phone",
      "companyName",
      "address",
      "city",
      "country",
      "taxNumber",
      "notes",
      "isActive"
    ];

    allowedFields.forEach((field) => {
      if (req.body[field] !== undefined) {
        customer[field] = req.body[field];
      }
    });

    await customer.save();

    return res.status(200).json({
      message: "Customer updated successfully",
      customer
    });

  } catch (error) {
    return res.status(500).json({
      message: error.message
    });
  }
};


// DELETE CUSTOMER
const deleteCustomer = async (req, res) => {
  try {
    const customer = await Customer.findOne({
      _id: req.params.id,
      isDeleted: false
    });

    if (!customer) {
      return res.status(404).json({
        message: "Customer not found"
      });
    }

    customer.isDeleted = true;
    customer.isActive = false;

    await customer.save();

    return res.status(200).json({
      message: "Customer deleted successfully"
    });

  } catch (error) {
    return res.status(500).json({
      message: error.message
    });
  }
};


module.exports = {
  createCustomer,
  getCustomers,
  getCustomerById,
  updateCustomer,
  deleteCustomer
};
