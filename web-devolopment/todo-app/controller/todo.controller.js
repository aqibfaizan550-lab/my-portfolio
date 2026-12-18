const todo = require('../models/todo.model');
const mongoose = require('mongoose');
const createTodo = async (req, res) => {
    try {
        const { title, description } = req.body;
        if (!title || title.trim() === "") {
            return res.status(400).json({
                success: false,
                message: "title is required"
            });
        }

        const createdTodo = await todo.create({
            title: title.trim(),
            description: description,
        });

        return res.status(201).json({
            success: true,
            message: "todo created successfully",
            data: createdTodo
        });
    } catch (error) {
        return res.status(500).json({
            success: false,
            message: "internal server error",
            error: error?.message || "Something went wrong"
        });
    }
};

const getTodo = async (req, res) => {
    try {
        const { search, page = 1, limit = 10, sort } = req.query;

        let query = {};
        let sortOptions = {};

        if (search) {
            query.title = { $regex: search, $options: 'i' };
        }

        if (sort === "asc") {
            sortOptions.createdAt = 1;
        } else {
            sortOptions.createdAt = -1;
        }

        const pageNum = Math.max(parseInt(page, 10) || 1, 1);
        const limitNum = Math.max(parseInt(limit, 10) || 10, 1);
        const skip = (pageNum - 1) * limitNum;

        const todos = await todo.find(query).sort(sortOptions).skip(skip).limit(limitNum);
        const totalTodos = await todo.countDocuments(query);

        return res.status(200).json({
            success: true,
            message: "todos fetched successfully",
            total: totalTodos,
            page: pageNum,
            limit: limitNum,
            data: todos,
        });
    } catch (error) {
        return res.status(500).json({
            success: false,
            message: "internal server error",
            error: error?.message || "Something went wrong"
        });
    }
};

const getTodoById = async(req, res) => {
    try{
        const {id} = req.params;

        if(!mongoose.Types.ObjectId.isValid(id)){
            return res.status(400).json({
                success: false,
                message: "invalid object id",
            });
        }

        const TodoById = await todo.findById(id);
        return res.status(200).json({
            success: true,
            message: "todo find by id",
            TodoById,
        });
    }catch(error)
    {
        return res.status(500).json({
            success: false,
            message: "interval server error",
            error: error.message,
        });
    }
}  

const updateTodo = async(req, res) => {
    try{
        const {id} = req.params;
        const {title, description} = req.body;

        if(!mongoose.Types.ObjectId.isValid(id)){
            return res.status(400).json({
                success: false,
                message: "invalid object id"
            });
        }

        if(!title || title.trim() === ""){
            return res.status(400).json({
                success: false,
                message: "title is required"
            });
        }
        const updatedTodo = await todo.findByIdAndUpdate(
            id,
            {title, description},
            {new: true, runValidator: true},
        );


        return res.status(201).json({
            success: true,
            message: "toodo updated succesfully",
            updatedTodo
        });
    }
    catch(error){
        return res.status(500).json({
            success: false,
            message: "interval server error",
            error: error.message
        });
    }
}

const toggleTodo = async(req, res) => {
    try{
        const {id} = req.params;
    if(!mongoose.Types.ObjectId.isValid(id)){
        return res.status(500).json({
            success: false,
            message: "interval server error"
        });
    }

    const findTodo = await todo.findById(id);

    if(!findTodo){
        return res.status(404).json({
            success: true,
            message: "todo is not found"
        });
    }

    findTodo.isCompleted = !findTodo.isCompleted;

    return res.status(200).json({
        success: true,
        message: "is completed changed succesfully",
        findTodo
    });
    }catch(error){
        return res.status(500).json({
            success: false,
            message: "interval server error",
            error: error.message
        });
    }
}

const deleteTodo = async(req, res) => {
    try{
    const {id} = req.params;

    if(!mongoose.Types.ObjectId.isValid(id)){
        return res.status(400).json({
            success: false,
            message: "invalid object id"
        });
    }

    const deleteTodofind = await todo.findByIdAndDelete(id);

    return res.status(200).json({
        success: true,
        message: "todo deletd succesfully",
        deleteTodofind
    });
    }catch(error){
        return res.status(500).json({
            success: false,
            message: "server interval error",
            error: error.message
        })
    }
}

module.exports = { createTodo, getTodo, getTodoById, updateTodo, deleteTodo };