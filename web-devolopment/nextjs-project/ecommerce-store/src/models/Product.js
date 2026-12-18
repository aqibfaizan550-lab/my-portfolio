
import mongoose from "mongoose";

const productSchema = new mongoose.Schema(
    {
        name: {
            type: String,
            required: [true, "Product name required hai"],
            trim: true,
        },

        price: {
            type: Number,
            required: [true, "Product price required hai"],
            min: [0, "Price negative nahi ho sakti"],
        },

        category: {
            type: String,
            required: [true, "Product category required hai"],
            trim: true,
        },
    },
    {
        timestamps: true,
    }
);

const Product =
    mongoose.models.Product ||
    mongoose.model("Product", productSchema);

export default Product;


export async function PUT(request) {
    try {
        const body = await request.json();
        const { id, name, price, category } = body;

        if (
            !Number.isInteger(id) ||
            id < 1 ||
            typeof name !== "string" ||
            !name.trim() ||
            typeof category !== "string" ||
            !category.trim() ||
            typeof price !== "number" ||
            !Number.isFinite(price) ||
            price <= 0
        ) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Valid id, name, price aur category required hain",
                },
                { status: 400 }
            );
        }

        const product = products.find((item) => item.id === id);

        if (!product) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Product nahi mila",
                },
                { status: 404 }
            );
        }

        product.name = name.trim();
        product.price = price;
        product.category = category.trim();

        return NextResponse.json({
            success: true,
            message: "Product update ho gaya",
            product,
        });
    } catch {
        return NextResponse.json(
            {
                success: false,
                message: "Valid JSON body bhejo",
            },
            { status: 400 }
        );
    }
}

export async function DELETE(request) {
    try {
        const body = await request.json();
        const { id } = body;

        if (!Number.isInteger(id) || id < 1) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Valid product ID required hai",
                },
                { status: 400 }
            );
        }

        const productIndex = products.findIndex(
            (product) => product.id === id
        );

        if (productIndex === -1) {
            return NextResponse.json(
                {
                    success: false,
                    message: "Product nahi mila",
                },
                { status: 404 }
            );
        }

        const deletedProduct = products.splice(productIndex, 1)[0];

        return NextResponse.json({
            success: true,
            message: "Product delete ho gaya",
            product: deletedProduct,
        });
    } catch {
        return NextResponse.json(
            {
                success: false,
                message: "Valid JSON body bhejo",
            },
            { status: 400 }
        );
    }
}