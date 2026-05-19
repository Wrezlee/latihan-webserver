<?php
    $DB_NAME = "kampus";
    $DB_USER = "root";
    $DB_PASS = "";
    $DB_SERVER_LOC = "localhost";

    if($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        $conn = mysqli_connect($DB_SERVER_LOC, $DB_USER, $DB_PASS, $DB_NAME);

        // Mengambil parameter sesuai dengan variabel yang dikirim dari Android Bab 12
        $mode       = $_POST['mode']; 
        $nim        = $_POST['nim'];
        $nama       = $_POST['nama'];
        $nama_prodi = $_POST['nama_prodi'];
        $imstr      = $_POST['image']; // String base64 gambar
        $file       = $_POST['file'];  // Nama file (contoh: DC2024...jpg)
        
        $path = "images/";
        $respon = array(); 
        $respon['kode'] = '000'; // Default sukses

        switch($mode) {
            case "insert":
                $sqlProdi = "SELECT id_prodi FROM prodi WHERE nama_prodi='$nama_prodi'";
                $resProdi = mysqli_query($conn, $sqlProdi);
                
                if(mysqli_num_rows($resProdi) > 0) {
                    $data = mysqli_fetch_assoc($resProdi);
                    $id_prodi = $data['id_prodi'];

                    $sql = "INSERT INTO mahasiswa (nim, nama, id_prodi, photos) 
                            VALUES ('$nim', '$nama', $id_prodi, '$file')";
                    $result = mysqli_query($conn, $sql);

                    if($result) {
                        // Proses penyimpanan file gambar ke folder
                        if(file_put_contents($path.$file, base64_decode($imstr)) == false) {
                            // Jika upload gambar gagal, hapus record database agar tidak orphan
                            mysqli_query($conn, "DELETE FROM mahasiswa WHERE nim='$nim'");
                            $respon['kode'] = "111";
                        }
                    } else {
                        $respon['kode'] = "111";
                    }
                }
                echo json_encode($respon);
                break;

            case "update":
                $sqlProdi = "SELECT id_prodi FROM prodi WHERE nama_prodi='$nama_prodi'";
                $resProdi = mysqli_query($conn, $sqlProdi);
                
                if(mysqli_num_rows($resProdi) > 0) {
                    $data = mysqli_fetch_assoc($resProdi);
                    $id_prodi = $data['id_prodi'];

                    if($imstr == "") {
                        // Update data saja jika tidak ada foto baru
                        $sql = "UPDATE mahasiswa SET nama='$nama', id_prodi=$id_prodi 
                                WHERE nim='$nim'";
                    } else {
                        // Update data dan simpan foto baru
                        if(file_put_contents($path.$file, base64_decode($imstr)) != false) {
                            $sql = "UPDATE mahasiswa SET nama='$nama', id_prodi=$id_prodi, photos='$file' 
                                    WHERE nim='$nim'";
                        } else {
                            $respon['kode'] = "111";
                        }
                    }
                    
                    if(isset($sql) && $sql != "") {
                        if(!mysqli_query($conn, $sql)) $respon['kode'] = "111";
                    }
                }
                echo json_encode($respon);
                break;

            case "delete":
                // Cari nama file foto untuk dihapus dari folder images
                $sqlFoto = "SELECT photos FROM mahasiswa WHERE nim='$nim'";
                $resFoto = mysqli_query($conn, $sqlFoto);
                
                if($resFoto && mysqli_num_rows($resFoto) > 0) {
                    $data = mysqli_fetch_assoc($resFoto);
                    $fotoLama = $data['photos'];
                    
                    if(!empty($fotoLama) && file_exists($path.$fotoLama)) {
                        unlink($path.$fotoLama); // Menghapus file fisik
                    }
                }

                $sql = "DELETE FROM mahasiswa WHERE nim='$nim'";
                if(!mysqli_query($conn, $sql)) {
                    $respon['kode'] = "111";
                }
                echo json_encode($respon);
                break;
        }
    }
?>