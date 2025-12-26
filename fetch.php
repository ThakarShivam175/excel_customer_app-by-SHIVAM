<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);


$conn = new mysqli("localhost", "root", "", "excel_db");
if ($conn->connect_error) {
    die(json_encode([
        "error" => "DB Connection Failed"
    ]));
}


$draw   = isset($_POST['draw']) ? intval($_POST['draw']) : 0;
$start  = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;
$search = $_POST['search']['value'] ?? "";


$sql = "SELECT * FROM customer_applications";


if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $sql .= " WHERE
        entry_id LIKE '%$search%' OR
        own_or_rent_property LIKE '%$search%' OR
        product_inquiry_for LIKE '%$search%' OR
        product_inquiry_url LIKE '%$search%' OR
        customer_name LIKE '%$search%' OR
        customer_phone LIKE '%$search%' OR
        customer_email LIKE '%$search%' OR
        customer_home_address LIKE '%$search%' OR
        employer_name LIKE '%$search%' OR
        landlord_name LIKE '%$search%' OR
        reference1_name LIKE '%$search%' OR
        reference2_name LIKE '%$search%'
    ";
}


$totalQuery = $conn->query("SELECT COUNT(*) AS total FROM customer_applications");
$totalRecords = $totalQuery->fetch_assoc()['total'];

// 🔢 Filtered records
$filteredQuery = $conn->query($sql);
$totalFiltered = $filteredQuery->num_rows;

$sql .= " LIMIT $start, $length";
$dataQuery = $conn->query($sql);


$data = [];
while ($row = $dataQuery->fetch_assoc()) {
    $data[] = [
        $row['entry_id'],
        $row['own_or_rent_property'],
        $row['product_inquiry_for'],
        $row['product_inquiry_url'],
        $row['customer_name'],
        $row['customer_phone'],
        $row['customer_email'],
        $row['customer_home_address'],
        $row['customer_drivers_license'],
        $row['delivery_address'],
        $row['employer_name'],
        $row['employer_address'],
        $row['has_landlord'],
        $row['landlord_name'],
        $row['landlord_address'],
        $row['reference1_name'],
        $row['reference1_phone'],
        $row['reference2_name'],
        $row['reference2_phone'],
        $row['has_co_renter'],
        $row['co_renter_name'],
        $row['co_renter_address'],
        $row['co_renter_drivers_license'],
        $row['co_renter_employer_name'],
        $row['co_renter_employer_address'],
        $row['delivery_same_as_home'],
        $row['agreement_text'],
        $row['column_ab'],
        $row['column_ac'],
        $row['column_ad']
    ];
}


echo json_encode([
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalFiltered,
    "data" => $data
]);