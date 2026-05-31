const { Product } = require('../models');

module.exports = async (req, res) => {
    try {
        const products = await Product.findAll();
        res.json({
            message: 'Berhasil mengambil semua data produk',
            data: products
        });
    } catch (error) {
        res.status(500).json({ error: error.message });
    }
};