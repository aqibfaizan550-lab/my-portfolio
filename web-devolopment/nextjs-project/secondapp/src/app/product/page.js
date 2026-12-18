"use client";
import React, { useEffect, useState } from 'react';
import ProductCard from '../component/common/ProductCard';
import axios from 'axios'; 

export default function Page() { 
  const [products, setProducts] = useState([]);

  const getProducts = () => {
    axios.get('https://dummyjson.com/products')
      .then((res) => {
        setProducts(res.data.products); 
      })
      .catch((err) => console.log(err));
  };

  useEffect(() => {
    getProducts();
  }, []);

  return (
    <div>
      <h1 className='text-2xl font-semibold text-black text-center py-10'>
        Products
      </h1>
      <div className='grid md:grid-cols-2 grid-cols-1 lg:grid-cols-4 gap-6 p-4'>    
        {
          products.map((obj, index)=>(
            <ProductCard key={index} data={obj}/>
          ))
        }
      </div>
    </div>
  );
}