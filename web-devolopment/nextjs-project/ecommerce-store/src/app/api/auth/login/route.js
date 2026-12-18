
import { NextResponse } from "next/server";
import bcrypt from "bcryptjs";
import { SignJWT } from "jose";
import connectDB from "@/lib/db";
import User from "@/models/User";

export async function POST(request) {
    try {
        const { email, password } = await request.json();

        if (
            typeof email !== "string" ||
            typeof password !== "string" ||
            !email.trim() ||
            !password
        ) {
            return NextResponse.json(
                { success: false, message: "Email and password are required" },
                { status: 400 }
            );
        }

        const normalizedEmail = email.trim().toLowerCase();

        await connectDB();

        const user = await User.findOne({
            email: normalizedEmail
        }).select("+password");

        if (!user || !(await bcrypt.compare(password, user.password))) {
            return NextResponse.json(
                { success: false, message: "Invalid email or password" },
                { status: 401 }
            );
        }

        const secret = process.env.AUTH_SECRET;

        if (!secret) {
            throw new Error("AUTH_SECRET is not configured");
        }

        const token = await new SignJWT({
            role: user.role
        })
            .setProtectedHeader({ alg: "HS256" })
            .setSubject(user._id.toString())
            .setIssuedAt()
            .setExpirationTime("7d")
            .sign(new TextEncoder().encode(secret));

        const response = NextResponse.json({
            success: true,
            message: "Login successful",
            user: {
                id: user._id.toString(),
                name: user.name,
                email: user.email,
                role: user.role
            }
        });

        response.cookies.set("astore_session", token, {
            httpOnly: true,
            secure: process.env.NODE_ENV === "production",
            sameSite: "lax",
            path: "/",
            maxAge: 60 * 60 * 24 * 7
        });

        return response;
    } catch (error) {
        if (error instanceof SyntaxError) {
            return NextResponse.json(
                { success: false, message: "Invalid JSON body" },
                { status: 400 }
            );
        }

        console.error("Login error:", error);

        return NextResponse.json(
            { success: false, message: "Login failed" },
            { status: 500 }
        );
    }
}
