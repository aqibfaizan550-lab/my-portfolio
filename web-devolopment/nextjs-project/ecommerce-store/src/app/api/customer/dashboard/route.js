import { getCurrentUser } from "@/lib/auth";
import { NextResponse } from "next/server";

export async function GET(){
    const user = await getCurrentUser();
    
    if(!user){
        return NextResponse.json({
            success: false,
            message: "login first"
        }, {status: 401});
    }

    return NextResponse.json({
        success: true,
        message: "Customer dashboard access granted",
        user: {
            name: user.name,
            email: user.email
        }
    })




}