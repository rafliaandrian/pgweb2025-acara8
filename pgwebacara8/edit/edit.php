<?php 
$id = $_POST['id']; 
$kecamatan = $_POST['kecamatan']; 
$longitude = $_POST['longitude']; 
$latitude = $_POST['latitude']; 
$luas = $_POST['luas']; 
$jumlah_penduduk = $_POST['jumlah_penduduk']; 

$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "latihan_8"; 

$conn = new mysqli($servername, $username, $password, $dbname); 
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
} 

// Ganti ke tabel yang benar (data_kecamatan)
$sql = "UPDATE data_kecamatan 
        SET kecamatan='$kecamatan', longitude=$longitude, latitude=$latitude, 
        luas=$luas, jumlah_penduduk=$jumlah_penduduk 
        WHERE id=$id"; 

if ($conn->query($sql) === TRUE) { 
    echo "
    <html>
    <head>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <meta http-equiv='refresh' content='2;url=index.php?id=$id'>
    </head>
    <body class='bg-dark text-light d-flex justify-content-center align-items-center vh-100'>
    <div class='text-center'>
      <div class='alert alert-success shadow-lg' style='width:400px;'>
        <strong>✅ Data berhasil diperbarui!</strong><br>Mengalihkan kembali ke halaman edit...
      </div>
    </div>
    </body>
    </html>";
} else { 
    echo "
    <html><body class='bg-dark text-light text-center'>
      <div class='alert alert-danger mt-5'>
        <strong>Error!</strong> ".$conn->error."
      </div>
    </body></html>";
} 

$conn->close(); 

header("Location: ../index.php");
?>
