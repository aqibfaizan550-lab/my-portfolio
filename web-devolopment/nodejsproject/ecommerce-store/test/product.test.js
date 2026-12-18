const request = require('supertest');
const express = require('express');
const mongoose = require('mongoose');

// Ek dummy Express app ya apna main app import karein
const app = express();
app.use(express.json());

// Example Test Route
app.get('/api/test-products', (req, res) => {
    res.status(200).json({ success: true, message: 'Products route is working!' });
});

// Jest test block
describe('GET /api/test-products', () => {
    it('should return success true and a welcome message', async () => {
        const response = await request(app).get('/api/test-products');
        
        // Assertions (Hum check kar rahe hain kya result waisa hi hai jaisa chahiye)
        expect(response.statusCode).toBe(200);
        expect(response.body.success).toBe(true);
        expect(response.body.message).toBe('Products route is working!');
    });
});