const express = require('express');
const route = express.Router();
const {createTodo, getTodo, getTodoById, updateTodo, deleteTodo} = require('../controller/todo.controller');

route.post('/', createTodo);
route.get('/', getTodo);
route.get('/:id', getTodoById);
route.put('/:id', updateTodo);
route.delete('/:id', deleteTodo);
module.exports = route;