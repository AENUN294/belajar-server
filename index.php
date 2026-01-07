<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Inventaris Toko</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 20px; background-color: #f4f4f9; }
        form { max-width: 450px; margin: auto; padding: 25px; background: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; margin-top: 20px; padding: 12px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #0056b3; }
    </style>
</head>

<body>
    <h2>Tambah Produk Baru</h2>
    
    <form action="server.php" method="POST">
        <label for="nama_produk">Nama Produk:</label>
        <input type="text" id="nama_produk" name="nama_produk" placeholder="Misal: Laptop Gaming...">

        <label for="kategori">Kategori:</label>
        <select id="kategori" name="kategori">
            <option value="">-- Pilih Kategori --</option>
            <option value="Elektronik">Elektronik</option>
            <option value="Pakaian">Pakaian</option>
            <option value="Makanan">Makanan</option>
        </select>

        <label for="harga">Harga (Rp):</label>
        <input type="number" id="harga" name="harga" placeholder="0">

        <label for="stok">Jumlah Stok:</label>
        <input type="number" id="stok" name="stok" placeholder="0">

        <button type="submit">Simpan Produk</button>
    </form>

</body>
</html>