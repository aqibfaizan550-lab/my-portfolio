function validateBody(body){
if (
        !body ||
        typeof body.name !== "string" ||
        !body.name.trim() ||
        typeof body.price !== "number" ||
        body.price <= 0 ||
        typeof body.category !== "string" ||
        !body.category.trim()
    ) {
        return false;
    }

    return true;
}

export default validateBody;

