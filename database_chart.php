<?php
header('Content-Type: application/json');

// Koneksi ke database nomnom
$conn = mysqli_connect("localhost", "root", "", "nomnom");

if (!$conn) {
    die(json_encode(['error' => 'Koneksi database gagal']));
}

// Ambil data sesuai dengan query yang Anda minta
$query = "SELECT label, total FROM chart_cookies ORDER BY total DESC";
$result = mysqli_query($conn, $query);

$labels = [];
$totals = [];

while($row = mysqli_fetch_assoc($result)) {
    $labels[] = $row['label'];
    $totals[] = $row['total'];
}

// Mengirimkan data dalam format JSON
echo json_encode([
    'labels' => $labels,
    'totals' => $totals
]);
?>