<?php
// encode.php
$data = [
    "Nama" => "Antoni",
    "Umur" => 22,
    "Hobi" => ["Touring", "Mendaki", "Badminton"]
];

// Encode ke JSON
$json_data = json_encode($data);

// Tampilkan JSON
echo $json_data;