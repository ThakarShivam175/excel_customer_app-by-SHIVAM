<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "excel_db");
if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}

require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_POST['import'])) {

    $fileName = $_FILES['excel_file']['tmp_name'];
    $spreadsheet = IOFactory::load($fileName);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray();

    
    $stmt = $conn->prepare("
        INSERT INTO customer_applications (
            own_or_rent_property,
            product_inquiry_for,
            product_inquiry_url,
            customer_name,
            customer_phone,
            customer_email,
            customer_home_address,
            customer_drivers_license,
            delivery_address,
            employer_name,
            employer_address,
            has_landlord,
            landlord_name,
            landlord_address,
            reference1_name,
            reference1_phone,
            reference2_name,
            reference2_phone,
            has_co_renter,
            co_renter_name,
            co_renter_address,
            co_renter_drivers_license,
            co_renter_employer_name,
            co_renter_employer_address,
            delivery_same_as_home,
            agreement_text,
            column_ab,
            column_ac,
            column_ad
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

   
    for ($i = 1; $i < count($rows); $i++) {

        $row = $rows[$i];

        
        for ($j = 0; $j < 29; $j++) {
            $row[$j] = $row[$j] ?? null;
        }

        $stmt->bind_param(
            str_repeat("s", 29),
            $row[0],  $row[1],  $row[2],  $row[3],  $row[4],
            $row[5],  $row[6],  $row[7],  $row[8],  $row[9],
            $row[10], $row[11], $row[12], $row[13], $row[14],
            $row[15], $row[16], $row[17], $row[18], $row[19],
            $row[20], $row[21], $row[22], $row[23], $row[24],
            $row[25], $row[26], $row[27], $row[28]
        );

        if (!$stmt->execute()) {
            echo "❌ Row $i failed: " . $stmt->error . "<br>";
        }
    }

    echo "<h3 style='color:green'>✅ Excel data imported successfully</h3>";

    $stmt->close();
    $conn->close();
}
?>