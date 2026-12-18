import { NextResponse } from "next/server";
import connectDB from "@/lib/db";
import Product from "@/models/Product";
import validateBody from "@/lib/validation"; // Import add kar diya gaya hai

export async function GET(request, { params }) {
    try {
        await connectDB();

        const { id } = await params;

        if (!/^[0-9a-fA-F]{24}$/.test(id)) {
            return NextResponse.json(
                {
                    success: false,
                    message: "MongoDB ID is not valid",
                },
                { status: 400 }
            );
        }

        const product = await Product.findById(id);

        if (!product) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Product nahi mila",
                },
                { status: 404 }
            );
        }

        return NextResponse.json({
            success: true,
            product,
        });
    } catch (error) {
        console.error("Product fetch error:", error.message);

        if (error.name === "CastError") {
            return NextResponse.json(
                {
                    success: false,
                    message: "Invalid product ID",
                },
                { status: 400 }
            );
        }

        return NextResponse.json(
            {
                success: false,
                message: "Product fetch nahi ho saka",
            },
            { status: 500 }
        );
    }
}

export async function PUT(request, { params }) {
    try {
        await connectDB();

        const { id } = await params;

        if (!/^[0-9a-fA-F]{24}$/.test(id)) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Valid MongoDB ID required hai",
                },
                { status: 400 }
            );
        }

        const body = await request.json(); // Body pehle fetch ki hai

        if (!validateBody(body)) { // Validation function ab body ko sahi se check karega
            return NextResponse.json(
                {
                    success: false,
                    message: "Valid name, positive price aur category required hain",
                },
                { status: 400 }
            );
        }

        const product = await Product.findByIdAndUpdate(
            id,
            {
                name: body.name,
                price: body.price,
                category: body.category,
            },
            {
                new: true,
                runValidators: true,
            }
        );

        if (!product) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Product nahi mila",
                },
                { status: 404 }
            );
        }

        return NextResponse.json({
            success: true,
            message: "Product successfully update ho gaya",
            product,
        });
    } catch (error) {
        console.error("Product update error:", error.message);

        if (error.name === "CastError") { // 'C' capital kar diya hai
            return NextResponse.json(
                {
                    success: false,
                    message: "Invalid product ID",
                },
                { status: 400 }
            );
        }

        return NextResponse.json(
            {
                success: false,
                message: "Product update nahi ho saka",
            },
            { status: 500 }
        );
    }
}

export async function DELETE(request, { params }) {
    try {
        await connectDB();

        const { id } = await params;

        if (!/^[0-9a-fA-F]{24}$/.test(id)) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Valid MongoDB product ID required hai",
                },
                { status: 400 }
            );
        }

        const product = await Product.findByIdAndDelete(id);

        if (!product) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Product nahi mila",
                },
                { status: 404 }
            );
        }

        return NextResponse.json({
            success: true,
            message: "Product successfully delete ho gaya",
            product,
        });
    } catch (error) {
        console.error("Product delete error:", error.message);

        if (error.name === "CastError") { // 'C' capital kar diya hai
            return NextResponse.json(
                {
                    success: false,
                    message: "Invalid product ID",
                },
                { status: 400 }
            );
        }

        return NextResponse.json(
            {
                success: false,
                message: "Product delete nahi ho saka",
            },
            { status: 500 }
        );
    }
}

export async function PATCH(request, { params }) {
    try {
        await connectDB();

        const { id } = await params;

        if (!/^[0-9a-fA-F]{24}$/.test(id)) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Valid MongoDB product ID required hai",
                },
                { status: 400 }
            );
        }

        const body = await request.json();

        if (!body || typeof body !== "object" || Array.isArray(body)) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Valid update data required hai",
                },
                { status: 400 }
            );
        }

        const allowedFields = ["name", "price", "category"];
        const updates = {};
        const fields = Object.keys(body);

        if (
            fields.length === 0 ||
            fields.some((field) => !allowedFields.includes(field))
        ) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Valid update field required hai",
                },
                { status: 400 }
            );
        }

        if (
            ("name" in body &&
                (typeof body.name !== "string" || !body.name.trim())) ||
            ("price" in body &&
                (typeof body.price !== "number" || body.price <= 0)) ||
            ("category" in body &&
                (typeof body.category !== "string" ||
                    !body.category.trim()))
        ) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Update data valid nahi hai",
                },
                { status: 400 }
            );
        }

        for (const field of fields) {
            updates[field] =
                typeof body[field] === "string"
                    ? body[field].trim()
                    : body[field];
        }

        const product = await Product.findByIdAndUpdate(
            id,
            { $set: updates },
            { new: true, runValidators: true }
        );

        if (!product) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Product nahi mila",
                },
                { status: 404 }
            );
        }

        return NextResponse.json({
            success: true,
            message: "Product successfully update ho gaya",
            product,
        });
    } catch (error) {
        console.error("Product patch error:", error.message);

        if (
            error.name === "ValidationError" ||
            error.name === "CastError" ||
            error.name === "SyntaxError"
        ) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Update data valid nahi hai",
                },
                { status: 400 }
            );
        }

        return NextResponse.json(
            {
                success: false,
                message: "Product update nahi ho saka",
            },
            { status: 500 }
        );
    }
}