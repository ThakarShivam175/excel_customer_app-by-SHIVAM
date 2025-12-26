<!DOCTYPE html>
<html>
<body>
<h3>Upload Excel File</h3>
<form action="import.php" method="POST" enctype="multipart/form-data">
    <input type="file" name="excel" required accept=".xls,.xlsx">
    <button type="submit">Upload</button>
</form>
<a href="list.php">View Data</a>
</body>
</html>