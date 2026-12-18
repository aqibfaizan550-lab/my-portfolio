const swaggerJSDoc = require('swagger-jsdoc');
const swaggerUi = require('swagger-ui-express');

// Swagger Options Definition
const options = {
    definition: {
        openapi: '3.0.0',
        info: {
            title: 'E-Commerce Backend API',
            version: '1.0.0',
            description: 'Node.js, Express, and MongoDB professional e-commerce backend documentation',
        },
        servers: [
            {
                url: 'http://localhost:4000',
                description: 'Development Server',
            },
        ],
    },
    // Batana ki kahan-kahan hamari routes files hain jahan documentation comments likhe hain
    apis: ['./routes/*.js'], 
};

const swaggerSpec = swaggerJSDoc(options);

const swaggerDocs = (app) => {
    // Route jahan Swagger UI khulega
    app.use('/api-docs', swaggerUi.serve, swaggerUi.setup(swaggerSpec));
    console.log('Swagger Docs available at http://localhost:4000/api-docs');
};

module.exports = swaggerDocs;