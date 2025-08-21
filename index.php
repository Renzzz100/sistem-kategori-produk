<?php
$products = [
    [
        'nama' => 'Laptop Gaming RGB',
        'harga' => 12500000,
        'stok' => 8,
        'rating' => 4.7,
        'isAvailable' => true,
        'gambar' => 'laptop.jpg'
    ],
    [
        'nama' => 'Smartphone Flagship',
        'harga' => 8500000,
        'stok' => 15,
        'rating' => 4.5,
        'isAvailable' => true,
        'gambar' => 'smartphone.jpg'
    ],
    [
        'nama' => 'Headphone Wireless',
        'harga' => 1200000,
        'stok' => 3,
        'rating' => 4.2,
        'isAvailable' => true,
        'gambar' => 'headphone.jpg'
    ],
    [
        'nama' => 'Monitor 4K',
        'harga' => 4500000,
        'stok' => 0,
        'rating' => 4.8,
        'isAvailable' => false,
        'gambar' => 'monitor.jpg'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kategori Produk</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
            padding: 20px;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }

        .product-image {
            height: 200px;
            background: linear-gradient(45deg, #f0f0f0, #e0e0e0);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #666;
        }

        .product-info {
            padding: 20px;
        }

        .product-name {
            font-size: 1.3rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .product-price {
            font-size: 1.5rem;
            color: #667eea;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .product-details {
            display: grid;
            gap: 8px;
            margin-bottom: 15px;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px 0;
            border-bottom: 1px solid #eee;
        }

        .detail-label {
            font-weight: 500;
            color: #666;
        }

        .detail-value {
            font-weight: 600;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .available {
            background: #d4edda;
            color: #155724;
        }

        .unavailable {
            background: #f8d7da;
            color: #721c24;
        }

        .recommendation {
            background: #fff3cd;
            color: #856404;
            padding: 10px;
            border-radius: 8px;
            margin-top: 15px;
            font-size: 0.9rem;
            border-left: 4px solid #ffc107;
        }

        .rating {
            color: #ffc107;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🛍️ Sistem Kategori Produk</h1>
            <p>Kelola dan lihat informasi detail produk dengan kategori yang jelas</p>
        </div>

        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <?php
                // Operator ternary untuk berbagai kondisi
                $kategoriHarga = ($product['harga'] > 10000000) ? "Premium" :
                                (($product['harga'] > 5000000) ? "Menengah" : "Ekonomi");
                
                $statusStok = ($product['stok'] > 10) ? "Banyak" :
                            (($product['stok'] > 5) ? "Cukup" :
                            (($product['stok'] > 0) ? "Sedikit" : "Habis"));
                
                $kualitas = ($product['rating'] >= 4.5) ? "⭐⭐⭐⭐⭐" :
                            (($product['rating'] >= 4.0) ? "⭐⭐⭐⭐" :
                            (($product['rating'] >= 3.0) ? "⭐⭐⭐" : "⭐⭐"));
                
                $ketersediaan = $product['isAvailable'] ? "Tersedia" : "Tidak Tersedia";
                $statusClass = $product['isAvailable'] ? "available" : "unavailable";
                
                $rekomendasi = ($product['isAvailable'] && $product['stok'] > 0 && $product['rating'] >= 4.0) ? 
                    "💡 Direkomendasikan untuk dibeli!" : 
                    "⚠️ Pertimbangkan kembali sebelum membeli.";
                ?>
                
                <div class="product-card">
                    <div class="product-image">
                        <?= substr($product['nama'], 0, 2) ?>
                    </div>
                    
                    <div class="product-info">
                        <h3 class="product-name"><?= $product['nama'] ?></h3>
                        <div class="product-price">Rp <?= number_format($product['harga'], 0, ',', '.') ?></div>
                        
                        <div class="product-details">
                            <div class="detail-item">
                                <span class="detail-label">Kategori:</span>
                                <span class="detail-value"><?= $kategoriHarga ?></span>
                            </div>
                            
                            <div class="detail-item">
                                <span class="detail-label">Stok:</span>
                                <span class="detail-value"><?= $product['stok'] ?> unit (<?= $statusStok ?>)</span>
                            </div>
                            
                            <div class="detail-item">
                                <span class="detail-label">Rating:</span>
                                <span class="detail-value rating"><?= $kualitas ?> (<?= $product['rating'] ?>)</span>
                            </div>
                            
                            <div class="detail-item">
                                <span class="detail-label">Status:</span>
                                <span class="status-badge <?= $statusClass ?>"><?= $ketersediaan ?></span>
                            </div>
                        </div>
                        
                        <div class="recommendation">
                            <?= $rekomendasi ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>