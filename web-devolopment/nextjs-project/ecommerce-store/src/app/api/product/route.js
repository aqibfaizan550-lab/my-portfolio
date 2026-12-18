
import { NextResponse } from "next/server";
import connectDB from "@/lib/db";
import Product from "@/models/Product";
import validateBody from "@/lib/validation";
import { successResponse, errorResponse } from "@/lib/apiResponse";
import { getCurrentUser } from "@/lib/auth";

export async function GET(request) {
    try {
        await connectDB();

        const { searchParams } = new URL(request.url);

        const page = Math.max(1, Number(searchParams.get("page")) || 1);
        const limit = Math.min(
            50,
            Math.max(1, Number(searchParams.get("limit")) || 10)
        );
        const skip = (page - 1) * limit;

        const search = searchParams.get("search")?.trim() || "";
        const category = searchParams.get("category")?.trim() || "";
        const minPrice = searchParams.get("minPrice");
        const maxPrice = searchParams.get("maxPrice");
        const sortBy = searchParams.get("sortBy")?.trim() || "createdAt";
        const order = searchParams.get("order")?.trim() === "asc" ? 1 : -1;

        const allowedSortFields = ["name", "price", "category", "createdAt"];
        const safeSortBy = allowedSortFields.includes(sortBy)
            ? sortBy
            : "createdAt";

        const query = {};

        if (search) {
            query.name = {
                $regex: search,
                $options: "i",
            };
        }

        if (category) {
            query.category = category;
        }

        if (minPrice || maxPrice) {
            query.price = {};

            if (minPrice && Number.isFinite(Number(minPrice))) {
                query.price.$gte = Number(minPrice);
            }

            if (maxPrice && Number.isFinite(Number(maxPrice))) {
                query.price.$lte = Number(maxPrice);
            }

            if (Object.keys(query.price).length === 0) {
                delete query.price;
            }
        }

        const sortQuery = {
            [safeSortBy]: order,
        };

        const [products, totalProducts] = await Promise.all([
            Product.find(query)
                .sort(sortQuery)
                .skip(skip)
                .limit(limit),
            Product.countDocuments(query),
        ]);

        return successResponse("Products mil gaye", {
            products,
            pagination: {
                currentPage: page,
                limit,
                totalProducts,
                totalPages: Math.ceil(totalProducts / limit),
            },
        });
    } catch (error) {
        console.error("Products fetch error:", error.message);
        return errorResponse("Products fetch nahi ho sake", 500);
    }
}

export async function POST(request) {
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

        const body = await request.json();
        const { name, price, category } = body;

        if (!validateBody(body)) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Valid name, positive price aur category required hain",
                },
                { status: 400 }
            );
        }

        await connectDB();

        const product = await Product.create({
            name: name.trim(),
            price,
            category: category.trim(),
        });

        return NextResponse.json(
            {
                success: true,
                message: "Product database mein save ho gaya",
                product,
            },
            { status: 201 }
        );
    } catch (error) {
        console.error("Product save error:", error.message);

        if (
            error.name === "ValidationError" ||
            error.name === "SyntaxError"
        ) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Product data valid nahi hai",
                },
                { status: 400 }
            );
        }

        return NextResponse.json(
            {
                success: false,
                message: "Product save nahi ho saka",
            },
            { status: 500 }
        );
    }
}
