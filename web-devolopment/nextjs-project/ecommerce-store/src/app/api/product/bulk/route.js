import { NextResponse } from "next/server";
import connectDB from "@/lib/db";
import Product from "@/models/Product";
import { successResponse, errorResponse } from "@/lib/apiResponse";

export async function POST(request) {
  try {
    const body = await request.json();

    // Check karna ke data array hai ya nahi
    if (!Array.isArray(body) || body.length === 0) {
      return errorResponse("Kam az kam aik product ka array dena zaroori hai", 400);
    }

    await connectDB();

    // Mongoose ka insertMany method aik sath saare products save karta hai
    const products = await Product.insertMany(body);

    return successResponse("Saare products kamyaabi se save ho gaye", {
      count: products.length,
      products,
    }, 201);
  } catch (error) {
    console.error("Bulk insert error:", error.message);
    return errorResponse("Products bulk save nahi ho sake", 500);
  }
}

export async function DELETE(request){
    try{
        await connectDB();

        const {searchParams} = new URL(request.url);

        const category = searchParams.get("category")?.trim();

        let query = {};

        if(category){
            query.category = category;
        }

        const result = await Product.deleteMany(query);

    return successResponse("Products delete ho gaye", {
      deletedCount: result.deletedCount,
    });
  } catch (error) {
    console.error("Bulk delete error:", error.message);
    return errorResponse("Products delete nahi ho sake", 500);
  }
}