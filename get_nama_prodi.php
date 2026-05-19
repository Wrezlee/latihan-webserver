<?php
$DB_NAME = "kampus";
$DB_USER = "root";
$DB_PASS = "";
$DB_SERVER_LOC = "localhost";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = mysqli_connect($DB_SERVER_LOC, $DB_USER, $DB_PASS, $DB_NAME);
    $sql = "SELECT nama_prodi FROM prodi ORDER BY nama_prodi ASC";
    $result = mysqli_query($conn, $sql);
    
    if(mysqli_num_rows($result) > 0) {
        header("Content-type: application/json; charset=UTF-8");
        $nama_prodi = array();
        while($nm_prodi = mysqli_fetch_assoc($result)) {
            array_push($nama_prodi, $nm_prodi);
        }
        echo json_encode($nama_prodi);
    }
}
?>