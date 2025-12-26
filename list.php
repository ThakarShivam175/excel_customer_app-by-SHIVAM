<!DOCTYPE html>
<html>
<head>
    <title>Customer Applications</title>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        table {
            width: 100%;
            font-size: 13px;
        }
        .datatables_processing{
            display: none;
        }
    </style>
</head>
<body>

<h2>Upload Excel File</h2>

<form action="import.php" method="POST" enctype="multipart/form-data">
    <input type="file" name="excel_file" required>
    <button type="submit" name="import">Upload Excel</button>
</form>

<hr>

<h2>Customer Applications List</h2>

<table id="table" class="display">
    <thead>
        <tr>
            <th>id</th>
            <th>entry_id</th>
<th>Own/Rent Property</th>
<th>Product Inquiry For</th>
<th>Product Inquiry URL</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Home Address</th>
<th>Driver License</th>
<th>Delivery Address</th>
<th>Employer Name</th>
<th>Employer Address</th>
<th>Has Landlord</th>
<th>Landlord Name</th>
<th>Landlord Address</th>
<th>Reference1 Name</th>
<th>Reference1 Phone</th>
<th>Reference2 Name</th>
<th>Reference2 Phone</th>
<th>Has Co-Renter</th>
<th>Co-Renter Name</th>
<th>Co-Renter Address</th>
<th>Co-Renter DL</th>
<th>Co-Renter Employer</th>
<th>Co-Renter Employer Address</th>
<th>Delivery Same As Home</th>
<th>Agreement Text</th>
<th>Column AB</th>
<th>Column AC</th>
<th>Column AD</th>
        </tr>
    </thead>
</table>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
    $('#table').DataTable({
        processing: true,
        serverSide: true,
        deferRender: true,
        ajax: {
            url: "fetch.php",
            type: "POST"
        },
        scrollX: true,
        pageLength: 10,

        columns: [
            { data: 0 }, 
            { data: 1 },
            { data: 2 },
            { data: 3 },
            { data: 4 },
            { data: 5 },
            { data: 6 },
            { data: 7 },
            { data: 8 },
            { data: 9 },
            { data: 10 },
            { data: 11 },
            { data: 12 },
            { data: 13 },
            { data: 14 },
            { data: 15 },
            { data: 16 },
            { data: 17 },
            { data: 18 },
            { data: 19 },
            { data: 20 },
            { data: 21 },
            { data: 22 },
            { data: 23 },
            { data: 24 },
            { data: 25 },
            { data: 26 },
            { data: 27 },
            { data: 28 },
            { data: 29 }
        ]
    });
});
</script>

</body>
</html>