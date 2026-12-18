
import { NextResponse } from "next/server";
import bcrypt from "bcryptjs";
import connectDB from "@/lib/db";
import User from "@/models/User";

export async function POST(request) {
    try {
        await connectDB();

        const { name, email, password } = await request.json();

        if (
            typeof name !== "string" ||
            typeof email !== "string" ||
            typeof password !== "string" ||
            !name.trim() ||
            !email.trim() ||
            !password
        ) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Name, email and password are required"
                },
                { status: 400 }
            );
        }

        const normalizedName = name.trim();
        const normalizedEmail = email.trim().toLowerCase();

        if (normalizedName.length < 2) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Name must be at least 2 characters"
                },
                { status: 400 }
            );
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(normalizedEmail)) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Please enter a valid email"
                },
                { status: 400 }
            );
        }

        if (password.length < 8) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Password must be at least 8 characters"
                },
                { status: 400 }
            );
        }

        const existingUser = await User.findOne({
            email: normalizedEmail
        });

        if (existingUser) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Email is already registered"
                },
                { status: 409 }
            );
        }

        const hashedPassword = await bcrypt.hash(password, 12);

        const user = await User.create({
            name: normalizedName,
            email: normalizedEmail,
            password: hashedPassword
        });

        return NextResponse.json(
            {
                success: true,
                message: "Account created successfully",
                user: {
                    id: user._id,
                    name: user.name,
                    email: user.email,
                    role: user.role,
                    createdAt: user.createdAt
                }
            },
            { status: 201 }
        );
    } catch (error) {
        if (error.code === 11000) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Email is already registered"
                },
                { status: 409 }
            );
        }

        if (error instanceof SyntaxError) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Invalid JSON body"
                },
                { status: 400 }
            );
        }

        console.error("Registration error:", error);

        return NextResponse.json(
            {
                success: false,
                message: "Registration failed"
            },
            { status: 500 }
        );
    }
}
