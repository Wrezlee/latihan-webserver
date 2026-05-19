<?php
$DB_NAME = "kampus";
$DB_USER = "root";
$DB_PASS = "";
$DB_SERVER_LOC = "localhost";

$conn = mysqli_connect($DB_SERVER_LOC, $DB_USER, $DB_PASS, $DB_NAME);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Menangkap parameter pencarian nama dari Kotlin
    $nama = isset($_POST['nama']) ? $_POST['nama'] : "";
    
    // IP Server untuk akses gambar
    $server_ip = "10.218.144.139"; 
    

    $version = time(); 
   
    $sql = "SELECT 
                m.nim, 
                m.nama, 
                p.nama_prodi, 
                CONCAT('http://$server_ip/kampus/images/', m.photos, '?v=$version') AS url 
            FROM mahasiswa m
            JOIN prodi p ON m.id_prodi = p.id_prodi 
            WHERE m.nama LIKE '%$nama%' 
            ORDER BY m.nim DESC";
    
    $result = mysqli_query($conn, $sql);
    
    if($result) {
        header("Content-type: application/json; charset=UTF-8");
        $data_mhs = array();
        
        while($row = mysqli_fetch_assoc($result)) {
           
            if(empty($row['nim']) || empty($row['nama'])) {
                continue;
            }
            array_push($data_mhs, $row);
        }
        
        echo json_encode($data_mhs);
    } else {
       
        header("HTTP/1.1 500 Internal Server Error");
        echo json_encode(array("error" => mysqli_error($conn)));
    }
}
mysqli_close($conn);
?>