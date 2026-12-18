const express = require('express');
const cors = require('cors');
const app = express();
const mongoose = require('mongoose');
const connectDB = require('./config/db');
const todoRoutes = require('./routes/todo.route');
app.use(cors());
app.use(express.json());
app.use('/api/todos', todoRoutes);
require('dotenv').config();
const PORT = 5000;
connectDB().then(() => {
  app.listen(PORT, () => {
    console.log(`Server running on port ${PORT} and MongoDB is connected!`);
  });
});