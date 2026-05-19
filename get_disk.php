<?php
$conn = mysqli_connect("localhost", "root", "", "vinyl");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$query = "SELECT * FROM disk";
$result = mysqli_query($conn, $query);

$diskList = [];
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $diskList[] = $row;
    }
}

mysqli_close($conn);
echo json_encode($diskList);
?>