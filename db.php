<?php
// formula 1
// $pdo = new PDO(
//     'mysql:host=localhost;
//     dbname=phpom;
//     charset=utf8',
//     'root', 
//     null);
// $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// formula 2
// try {
//     $pdo = new PDO(
//         'mysql:host=localhost;
//         dbname=phpom;
//         charset=utf8',
//         'root',
//         null,
//         [
//             PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
//         ]
//     );
// } catch (PDOException $e) {
//     die('Database connection failed: ' . $e->getMessage());
// }

// formula 3
$host ="localhost";
$user ="root";
$pass ="";
$db   ="phpom";

$conn = new mysqli($host, $user, $pass, $db);

//if ( $conn -> connect_error ){
//	die( $conn -> error );
//}else{
//	echo "Database connected"; 
//}

if ($conn->connect_error) {
	die($conn->connect_error);
}

?>
