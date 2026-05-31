require('dotenv').config();
const express = require('express');
const app = express();
const productController = require('./controller'); // Otomatis membaca index.js di dalam controller

app.use(express.json());

// Endpoint REST API
app.get('/api/products', productController.getProducts);
app.post('/api/products', productController.createProduct);
app.put('/api/products/:id', productController.updateProduct);
app.delete('/api/products/:id', productController.delProduct);

module.exports = app;