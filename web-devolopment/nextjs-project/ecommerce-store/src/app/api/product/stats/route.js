import connectDB from "@/lib/db";
import Product from "@/models/Product";
import { successResponse, errorResponse } from "@/lib/apiResponse";

export async function GET(request) {
  try {
    await connectDB();

    // MongoDB Aggregation Pipeline for Category-wise Stats
    const stats = await Product.aggregate([
      {
        $group: {
          _id: "$category", // Category ke hisaab se group karo
          totalProducts: { $sum: 1 }, // Har category ke products count karo
          avgPrice: { $avg: "$price" }, // Har category ki average price nikalo
          minPrice: { $min: "$price" }, // Sasta product
          maxPrice: { $max: "$price" }, // Mehnga product
        },
      },
      {
        $sort: { totalProducts: -1 }, // Jismein sabse zyada products hain woh pehle aayein
      },
    ]);

    return successResponse("Product stats mil gaye", { stats });
  } catch (error) {
    console.error("Stats fetch error:", error.message);
    return errorResponse("Stats fetch nahi ho sake", 500);
  }
}