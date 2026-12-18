import { NextResponse } from "next/server";
import connectDB from "@/lib/db";
import User from "@/models/User";

export async function POST(request) {
    try {
        const setupKey = process.env.ADMIN_SETUP_KEY;
        const providedKey = request.headers.get("x-setup-key");

        if (!setupKey || providedKey !== setupKey) {
            return NextResponse.json(
                { success: false, message: "Unauthorized" },
                { status: 401 }
            );
        }

        const { email } = await request.json();

        if (typeof email !== "string" || !email.trim()) {
            return NextResponse.json(
                { success: false, message: "Email is required" },
                { status: 400 }
            );
        }

        await connectDB();

        const user = await User.findOne({
            email: email.trim().toLowerCase()
        });

        if (!user) {
            return NextResponse.json(
                { success: false, message: "User not found. Register first." },
                { status: 404 }
            );
        }

        user.role = "admin";
        await user.save();

        return NextResponse.json({
            success: true,
            message: "Admin role assigned successfully"
        });
    } catch (error) {
        console.error("Admin setup error:", error);

        return NextResponse.json(
            { success: false, message: "Admin setup failed" },
            { status: 500 }
        );
    }
}
