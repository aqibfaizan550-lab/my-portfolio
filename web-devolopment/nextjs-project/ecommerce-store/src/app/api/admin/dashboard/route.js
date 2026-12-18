import { NextResponse } from "next/server";
import { getCurrentUser } from "@/lib/auth";

export async function GET() {
    const user = await getCurrentUser();

    if (!user) {
        return NextResponse.json(
            { success: false, message: "Please login first" },
            { status: 401 }
        );
    }

    if (user.role !== "admin") {
        return NextResponse.json(
            { success: false, message: "Admin access required" },
            { status: 403 }
        );
    }

    return NextResponse.json({
        success: true,
        message: "Welcome to the admin dashboard"
    });
}