import axios from "axios";

// All Products Fetch Functions
let getProduct = () => {
  return axios
    .get("https://dummyjson.com/products")
    .then((res) => res.data.products);
};

// Single Product Fetch Function (ID Basis)
let getSingleProduct = (id) => {
  return axios
    .get(`https://dummyjson.com/products/${id}`)
    .then((res) => res.data);
};

export { getProduct, getSingleProduct };