const { Product } = require('../models');

module.exports = async (req, res) => {
    try {
        const { name, price, stock, category } = req.body;
        const newProduct = await Product.create({ name, price, stock, category });
        
        res.status(201).json({
            message: 'Produk berhasil ditambahkan',
            data: newProduct
        });
    } catch (error) {
        res.status(500).json({ error: error.message });
    }
};