<?php
// JSON string
$json_string = '{"nama":"Antoni","umur":22,"hobi":["Mendaki","Liburan","Bersepeda"]}';

// Decode ke array
$data_array = json_decode($json_string, true);

// Decode ke object
$data_object = json_decode($json_string);

// --- Tampilkan isi array ---
echo "=== Bentuk Array ===<br>";
echo "Nama: " . $data_array['nama'] . "<br>";
echo "Umur: " . $data_array['umur'] . "<br>";
echo "Hobi Pertama: " . $data_array['hobi'][0] . "<br>";
echo "Hobi Kedua: " . $data_array['hobi'][1] . "<br>";
echo "Hobi Ketiga: " . $data_array['hobi'][2] . "<br>";

echo "<hr>";

// --- Tampilkan isi object ---
echo "=== Bentuk Object ===<br>";
echo "Nama: " . $data_object->nama . "<br>";
echo "Umur: " . $data_object->umur . "<br>";
echo "Hobi Pertama: " . $data_object->hobi[0] . "<br>";
echo "Hobi Kedua: " . $data_object->hobi[1] . "<br>";
echo "Hobi Ketiga: " . $data_object->hobi[2] . "<br>";
?>
