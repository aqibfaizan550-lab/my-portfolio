
import { NextResponse } from "next/server";
import connectDB from "@/lib/db";
import Order from "@/models/Order";
import { getCurrentUser } from "@/lib/auth";

export async function GET() {
    try {
        const user = await getCurrentUser();

        if (!user || user.role !== "admin") {
            return NextResponse.json(
                {
                    success: false,
                    message: "Admin access required",
                },
                { status: user ? 403 : 401 }
            );
        }

        await connectDB();

        const orders = await Order.find({})
            .sort({ createdAt: -1 })
            .lean();

        return NextResponse.json({
            success: true,
            count: orders.length,
            orders,
        });
    } catch (error) {
        console.error("Admin orders fetch error:", error);

        return NextResponse.json(
            {
                success: false,
                message: "Orders fetch nahi ho sake",
            },
            { status: 500 }
        );
    }
}
