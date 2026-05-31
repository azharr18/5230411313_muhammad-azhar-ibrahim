const { Product } = require('../models');

module.exports = async (req, res) => {
    try {
        const { id } = req.params;
        const { price, stock } = req.body;

        const product = await Product.findByPk(id);
        if (!product) return res.status(404).json({ message: 'Produk tidak ditemukan' });

        await product.update({ price, stock });
        
        res.json({ message: 'Data harga dan stok produk berhasil diupdate' });
    } catch (error) {
        res.status(500).json({ error: error.message });
    }
};