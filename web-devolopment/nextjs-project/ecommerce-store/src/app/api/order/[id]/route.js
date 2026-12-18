
import { NextResponse } from "next/server";
import mongoose from "mongoose";
import connectDB from "@/lib/db";
import Order from "@/models/Order";
import { getCurrentUser } from "@/lib/auth";

const allowedStatuses = [
    "Pending",
    "Processing",
    "Shipped",
    "Delivered",
    "Cancelled",
];

export async function PATCH(request, { params }) {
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

        const { id } = await params;

        if (!mongoose.isValidObjectId(id)) {
            return NextResponse.json(
                { success: false, message: "Invalid order ID" },
                { status: 400 }
            );
        }

        const body = await request.json();
        const { orderStatus } = body;

        if (!allowedStatuses.includes(orderStatus)) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Invalid order status",
                    allowedStatuses,
                },
                { status: 400 }
            );
        }

        await connectDB();

        const order = await Order.findByIdAndUpdate(
            id,
            { orderStatus },
            { new: true, runValidators: true }
        );

        if (!order) {
            return NextResponse.json(
                { success: false, message: "Order not found" },
                { status: 404 }
            );
        }

        return NextResponse.json({
            success: true,
            message: "Order status update ho gaya",
            order,
        });
    } catch (error) {
        console.error("Order status update error:", error);

        return NextResponse.json(
            { success: false, message: "Order status update nahi ho saka" },
            { status: 500 }
        );
    }
}
