
import { cookies } from "next/headers";
import { jwtVerify } from "jose";
import connectDB from "./db";
import User from "@/models/User";

export async function getCurrentUser() {
    try {
        const cookieStore = await cookies();
        const token = cookieStore.get("astore_session")?.value;

        if (!token || !process.env.AUTH_SECRET) {
            return null;
        }

        const { payload } = await jwtVerify(
            token,
            new TextEncoder().encode(process.env.AUTH_SECRET)
        );

        if (!payload.sub) {
            return null;
        }

        await connectDB();

        const user = await User.findById(payload.sub).select("-password");

        return user;
    } catch {
        return null;
    }
}
