const User = require('../models/user.model');
const bcrypt = require('bcryptjs');
const jwt = require('jsonwebtoken');

const register = async(req, res) => {
    try {
        const {username, email, password} = req.body;
        if(!username || !email || !password ){
            res.status(400).json({
                message: "there field are required",
                success: false,
            });
        }

        const user = await User.findOne({email});

        if(user){
            res.status(200).json({
                message: "email is already regsited",
                success: true,
            });
        }

        const hashedPassword = await bcrypt.hash(password, 10);
        await User.create({
            username, 
            email,
            password
        });

        res.status(201).json({
            message: "user created succesfully",
            success: true
        });
    } catch (error) {
        res.status(500).json({
            message: "server interval error",
            success: false,
        });
    }
}

const login = async(req, res) => {
    try{
    const {email, password} = req.body;

    if(!email || !password){
        res.status(401).json({
            message: "all of these field is required",
            success: true,
        })
    }

    const user = await User.findOne({email});
    if(!user){
        res.status(400).json({
            message: "user not found check your email or password",
            success: false
        });  
    }

    const ishashedPassword = await bcrypt.compare(password, user.password);
    if(!ishashedPassword){
        res.status(400).json({
            message: "user not found check your email or password",
            success: false
        });  
    }

    const token = await jwt.sign({userId: user._id}, process.env.SECRET_KEY, {expiresIn: '1d'});

    user = {
        _id: user._id,
        username: user.username,
        email: user.email,
        profilepicture: user.profilepicture,
        follower: user.follower,
        following: user.following,
        posts: user.posts,
        bio: user.bio
    };
    return res.cookie('token', token, {
        httpOnly: true,
        sameSite: 'strict',
        maxAge: 1*24*60*60*1000  
    }).json({
        message: `welcome back ${user.username}`,
        success: true,
        user
    });
    }catch(error){
        console.log("error message:"+error.message);
    }
};

const logout = async(req, res) => {
    try{
        return res.cookie("token", "", {maxAge: 0}).json({
            message: "logged out succesfully",
            success: true,
        })
    }catch(error){
        console.log("error message"+error.message);
    }
};

const getProfile = async(req, res) => {
    try{
        const userId = req.params.id;
        const user = await User.findById(userId);
        return res.status(200).json({
            message: "user profile fetched",
            success: true,
            user
        });
    }catch(error){
        console.log("error message:"+error.message);
    }
}