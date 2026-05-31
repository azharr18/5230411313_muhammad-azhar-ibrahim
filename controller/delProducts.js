const { Product } = require('../models');

module.exports = async (req, res) => {
    try {
        const { id } = req.params;
        const product = await Product.findByPk(id);
        
        if (!product) return res.status(404).json({ message: 'Produk tidak ditemukan' });

        await product.destroy();
        res.json({ message: 'Produk berhasil dihapus' });
    } catch (error) {
        res.status(500).json({ error: error.message });
    }
};