<?php
header('Content-Type: application/json; charset=utf-8');

$list_produk = [
    [
        "sku" => "PROD-001",
        "nama" => "Laptop ASUS ROG",
        "kategori" => "Elektronik",
        "harga" => 15000000,
        "stok" => 5,
    ],
    [
        "sku" => "PROD-002",
        "nama" => "Kemeja Flanel Kotak",
        "kategori" => "Pakaian",
        "harga" => 150000,
        "stok" => 24,
    ],
    [
        "sku" => "PROD-003",
        "nama" => "Keripik Singkong Pedas",
        "kategori" => "Makanan",
        "harga" => 15000,
        "stok" => 100,
    ]
];

$response = [
    "status" => "success",
    "total_data" => count($list_produk),
    "toko" => "Toko Serba Ada",
    "data" => $list_produk
];

echo json_encode($response);
?>