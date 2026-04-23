<?php
// 1. Masukkan Link API Open Data Jatim di dalam tanda kutip di bawah ini
$url_api = "4e2a97be-5146-4920-8edc-2f34869b745d.json";

// 2. Mengambil data dari internet (API)
$ambil_data = file_get_contents($url_api);

// 3. Mengubah data JSON menjadi bentuk Array yang bisa dibaca PHP
// Note: Biasanya data dari CKAN (Open Data) ada di dalam ['result']['records']
$data_array = json_decode($ambil_data, true);
$daftar_data = $data_array['result']['records'] ?? $data_array; // Menyesuaikan struktur data
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas Seminar Fasilkom - Open Data Jatim</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
    </style>
</head>
<body>

    <h2>Data Terpilih dari Open Data Jawa Timur</h2>

    <table>
        <tr>
            <th>No</th>
            <th>data_bulan </th>
            <th>data_tahun </th>
            <th>lokasi_kejadian_kebakaran </th>
            <th>kecamatan</th>
            <th>kelurahan</th>
            <th>luas_area_kebakaran</th>
            <th>klasifikasi_jenis_kebakaran</th>
            <th>klasifikasi_penyebab_kebakaran</th>
            <th>deskripsi_penyebab_kebakaran</th>
        </tr>

        <?php
        $no = 1;
        // 4. Menampilkan data satu per satu ke dalam tabel
        if (!empty($daftar_data) && is_array($daftar_data)) {
            foreach ($daftar_data as $baris) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                // PENTING: Ganti 'nama_kolom_1' sesuai dengan nama data dari API Jatim
                echo "<td>" . ($baris['nama_kolom_1'] ?? 'Data Kosong') . "</td>"; 
                echo "<td>" . ($baris['nama_kolom_2'] ?? 'Data Kosong') . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3'>Gagal mengambil data atau data kosong.</td></tr>";
        }
        ?>
    </table>

</body>
</html>