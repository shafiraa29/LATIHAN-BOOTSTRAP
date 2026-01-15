<?php
header('Content-Type: application/json');

$conn = mysqli_connect("localhost", "root", "", "nomnom");
if (!$conn) {
    echo json_encode(["labels"=>[], "totals"=>[]]);
    exit;
}

$query = "SELECT label, total FROM chart_cookies ORDER BY total DESC";
$result = mysqli_query($conn, $query);

$labels = [];
$totals = [];

while ($row = mysqli_fetch_assoc($result)) {
    $labels[] = $row['label'];
    $totals[] = (int)$row['total'];
}

echo json_encode([
    "labels" => $labels,
    "totals" => $totals
]);
