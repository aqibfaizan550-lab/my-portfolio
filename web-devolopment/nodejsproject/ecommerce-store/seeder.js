const mongoose = require('mongoose');
require('dotenv').config(); // Yeh line .env file ko load karegi

// Models import (Folder name 'model' ke mutabiq)
const Product = require('./model/Product');       
const Category = require('./model/Category');     
const Brand = require('./model/Brand');           

// .env se MONGODB_URI uthayega
const MONGO_URI = process.env.MONGODB_URI; 

const importData = async () => {
    try {
        await mongoose.connect(MONGO_URI);
        console.log('📦 MongoDB Connected Successfully for Seeding...');

        // Purana data delete karna ho to uncomment kar sakte hain:
        // await Product.deleteMany();
        // await Category.deleteMany();
        // await Brand.deleteMany();

        // 1. 10 Categories Insert Karein
        const categoriesData = [
            { name: 'Electronics', slug: 'electronics', description: 'Electronic items and gadgets' },
            { name: 'Smartphones', slug: 'smartphones', description: 'Latest mobile phones' },
            { name: 'Laptops', slug: 'laptops', description: 'Laptops and computers' },
            { name: 'Clothing', slug: 'clothing', description: 'Men and women clothing' },
            { name: 'Footwear', slug: 'footwear', description: 'Shoes and sneakers' },
            { name: 'Home Appliances', slug: 'home-appliances', description: 'Appliances for home' },
            { name: 'Sports', slug: 'sports', description: 'Sports equipment and gear' },
            { name: 'Books', slug: 'books', description: 'Educational and fiction books' },
            { name: 'Beauty', slug: 'beauty', description: 'Cosmetics and skincare' },
            { name: 'Toys', slug: 'toys', description: 'Toys for kids' }
        ];
        const createdCategories = await Category.insertMany(categoriesData);
        console.log('✅ 10 Categories Inserted!');

        // 2. 10 Brands Insert Karein
        const brandsData = [
            { name: 'Apple', slug: 'apple', logo: 'apple.png' },
            { name: 'Samsung', slug: 'samsung', logo: 'samsung.png' },
            { name: 'Sony', slug: 'sony', logo: 'sony.png' },
            { name: 'Nike', slug: 'nike', logo: 'nike.png' },
            { name: 'Adidas', slug: 'adidas', logo: 'adidas.png' },
            { name: 'Dell', slug: 'dell', logo: 'dell.png' },
            { name: 'HP', slug: 'hp', logo: 'hp.png' },
            { name: 'LG', slug: 'lg', logo: 'lg.png' },
            { name: 'Philips', slug: 'philips', logo: 'philips.png' },
            { name: 'Levis', slug: 'levis', logo: 'levis.png' }
        ];
        const createdBrands = await Brand.insertMany(brandsData);
        console.log('✅ 10 Brands Inserted!');

        // 3. 10 Products Insert Karein
        const productsData = [
            {
                title: 'iPhone 15 Pro',
                description: 'Latest Apple iPhone with A17 Pro chip',
                price: 999,
                stock: 25,
                category: createdCategories[1]._id, // Smartphones
                brand: createdBrands[0]._id,         // Apple
                images: ['iphone15.jpg']
            },
            {
                title: 'Samsung Galaxy S24',
                description: 'Flagship Samsung phone with AI features',
                price: 899,
                stock: 30,
                category: createdCategories[1]._id,
                brand: createdBrands[1]._id,         // Samsung
                images: ['s24.jpg']
            },
            {
                title: 'MacBook Pro M3',
                description: 'Powerful laptop for developers and creators',
                price: 1999,
                stock: 15,
                category: createdCategories[2]._id, // Laptops
                brand: createdBrands[0]._id,         // Apple
                images: ['macbook.jpg']
            },
            {
                title: 'Dell Inspiron 15',
                description: 'Reliable everyday office and study laptop',
                price: 650,
                stock: 20,
                category: createdCategories[2]._id,
                brand: createdBrands[5]._id,         // Dell
                images: ['dell.jpg']
            },
            {
                title: 'Sony WH-1000XM5',
                description: 'Industry-leading noise canceling headphones',
                price: 399,
                stock: 50,
                category: createdCategories[0]._id, // Electronics
                brand: createdBrands[2]._id,         // Sony
                images: ['sony_hp.jpg']
            },
            {
                title: 'Nike Air Max',
                description: 'Comfortable running and casual shoes',
                price: 120,
                stock: 40,
                category: createdCategories[4]._id, // Footwear
                brand: createdBrands[3]._id,         // Nike
                images: ['nike_shoes.jpg']
            },
            {
                title: 'Adidas Ultraboost',
                description: 'High performance sports sneakers',
                price: 140,
                stock: 35,
                category: createdCategories[4]._id,
                brand: createdBrands[4]._id,         // Adidas
                images: ['adidas_shoes.jpg']
            },
            {
                title: 'Levi Jeans Slim Fit',
                description: 'Classic denim jeans for men',
                price: 60,
                stock: 60,
                category: createdCategories[3]._id, // Clothing
                brand: createdBrands[9]._id,         // Levis
                images: ['levis_jeans.jpg']
            },
            {
                title: 'LG 4K Smart TV',
                description: '55-inch Ultra HD Smart OLED TV',
                price: 750,
                stock: 10,
                category: createdCategories[5]._id, // Home Appliances
                brand: createdBrands[7]._id,         // LG
                images: ['lgtv.jpg']
            },
            {
                title: 'Philips Air Fryer',
                description: 'Healthy oil-free kitchen cooking air fryer',
                price: 150,
                stock: 25,
                category: createdCategories[5]._id,
                brand: createdBrands[8]._id,         // Philips
                images: ['airfryer.jpg']
            }
        ];

        await Product.insertMany(productsData);
        console.log('✅ 10 Products Inserted Successfully!');

        process.exit();
    } catch (error) {
        console.error('❌ Error while seeding data:', error);
        process.exit(1);
    }
};

importData();