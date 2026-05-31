// 1. Panggil sesuai nama file di folder (pakai 's')
const getProducts = require('./getProducts');
const createProducts = require('./createProducts');
const updateProducts = require('./updateProducts');
const delProducts = require('./delProducts');

// (Jika kamu juga punya controller user seperti login/register, letakkan require-nya di sini)

module.exports = {
    getProducts,
    // 2. Kita ekspor (mapping) dengan nama tanpa 's' di sebelah kiri 
    // agar file app.js tidak perlu ikut diubah dan tidak error
    createProduct: createProducts, 
    updateProduct: updateProducts,
    delProduct: delProducts
    
    // (Jangan lupa ekspor juga controller user di sini jika ada)
};