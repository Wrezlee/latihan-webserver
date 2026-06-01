<?php
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

$host = "localhost";
$database = "kampus";
$username_db = "root";
$password_db = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$database",
        $username_db,
        $password_db
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    echo json_encode([
        "sukses" => "000",
        "pesan" => "Koneksi database gagal"
    ]);
    exit();
}

$username = isset($_POST['username']) ? $_POST['username'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

$result = [
    "sukses" => "000",
    "pesan" => "Username atau password salah"
];

if (!empty($username) && !empty($password)) {
    try {
        $sql = "SELECT id, user_name 
                FROM user 
                WHERE user_name = :username 
                AND pass_word = MD5(:password)";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $result = [
                "sukses" => "111",
                "pesan" => "Login berhasil",
                "id" => $row['id'],
                "username" => $row['user_name']
            ];
        }

    } catch (PDOException $e) {
        $result = [
            "sukses" => "000",
            "pesan" => "Query gagal"
        ];
    }
}

echo json_encode($result);
?>