<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama_produk = htmlspecialchars($_POST['nama_produk'] ?? '');
    $kategori    = htmlspecialchars($_POST['kategori'] ?? '');
    $harga       = $_POST['harga'] ?? '';
    $stok        = $_POST['stok'] ?? '';

    $errors = [];
    
    if (empty($nama_produk)) {
        $errors[] = "Nama produk tidak boleh kosong.";
    }

    if (empty($kategori)) {
        $errors[] = "Silakan pilih kategori produk.";
    }

    if (empty($harga)) {
        $errors[] = "Harga wajib diisi.";
    } elseif (!is_numeric($harga)) {
        $errors[] = "Harga harus berupa angka.";
    } elseif ($harga < 1000) {
        $errors[] = "Harga minimal adalah Rp 1.000.";
    }

    if ($stok === "") {
        $errors[] = "Stok wajib diisi.";
    } elseif ($stok < 0) {
        $errors[] = "Stok tidak boleh kurang dari 0.";
    }

    echo "<div style='font-family: sans-serif; max-width: 500px; margin: 20px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;'>";
    
    if (count($errors) > 0) {
        echo "<h2 style='color: red;'>Gagal Menyimpan!</h2>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li style='color: #d9534f;'>$error</li>";
        }
        echo "</ul>";
    } else {
        $harga_format = number_format($harga, 0, ',', '.');
        
        echo "<h2 style='color: green;'>Produk Berhasil Ditambahkan</h2>";
        echo "<p><strong>Barang:</strong> $nama_produk</p>";
        echo "<p><strong>Kategori:</strong> $kategori</p>";
        echo "<p><strong>Harga:</strong> Rp $harga_format</p>";
        echo "<p><strong>Stok Awal:</strong> $stok unit</p>";
        echo "<hr>";
        echo "<p style='color: gray; font-size: 0.9em;'>Data siap dikirim ke database...</p>";
    }
    
    echo "<br><a href='index.php' style='text-decoration: none; background: #eee; padding: 5px 10px; border-radius: 4px;'>&larr; Kembali</a>";
    echo "</div>";

} else {
    echo "Akses dilarang.";
}
?>