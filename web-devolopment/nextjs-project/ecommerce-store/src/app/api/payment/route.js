
import { NextResponse } from "next/server";

export async function POST(request) {
  try {
    const { items, paymentStatus } = await request.json();

    if (!Array.isArray(items) || items.length === 0) {
      return NextResponse.json(
        {
          success: false,
          message: "Cart is empty",
        },
        { status: 400 }
      );
    }

    if (paymentStatus === "success") {
      return NextResponse.json({
        success: true,
        message: "Test payment successful!",
        testMode: true,
      });
    }

    return NextResponse.json(
      {
        success: false,
        message: "Test payment failed!",
        testMode: true,
      },
      { status: 400 }
    );
  } catch {
    return NextResponse.json(
      {
        success: false,
        message: "Invalid request",
      },
      { status: 400 }
    );
  }
}
