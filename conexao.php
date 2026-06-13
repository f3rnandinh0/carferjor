<?php
$host = 'gateway01.eu-central-1.prod.aws.tidbcloud.com';
$porta = '4000';
$user = '3i4EGwdeSQSfm2b.root';
$pass = 'uigMOapqLJm8a8Zf';
$dbname = 'sys';

$conn = mysqli_init();
mysqli_options($conn, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, TRUE);
mysqli_ssl_set($conn, NULL, NULL, NULL, NULL, NULL);

if (!mysqli_real_connect($conn, $host, $user, $pass, $dbname, $porta)) {
    die("❌ Erro: " . mysqli_connect_error());
}

echo "<h2>✅ Conectado ao TiDB!</h2>";
echo "<p>Host: $host:$porta</p>";

$conn->query("CREATE TABLE IF NOT EXISTS visitas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    data TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("INSERT INTO visitas (id) VALUES (NULL)");

$resultado = $conn->query("SELECT COUNT(*) as total FROM visitas");
$total = $resultado->fetch_assoc()['total'];

echo "<p><strong>Total de visitas:</strong> $total</p>";

$conn->close();
?>