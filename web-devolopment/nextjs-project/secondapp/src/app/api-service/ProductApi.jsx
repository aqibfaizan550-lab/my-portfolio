import axios from "axios"

let getProducts = () => {
    return axios.get(`https://dummyjson.com/products`).then((res) => res.data.products);
}

let getProductSingle = (id) => {
    return axios.get(`https://dummyjson.com/products/${id}`).then((res) => res.data)
}

export {getProducts, getProductSingle}