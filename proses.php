<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Gunakan form untuk mengirim data.");
}
$nama = $_POST["nama"] ?? "";
if (!is_string($nama)) {
    http_response_code(400);
    exit("Nama harus berupa teks.");
}
$nama = trim($nama);
$email = $_POST["email"] ?? "";
if (!is_string($email)) {
    http_response_code(git400);
    exit("Email harus berupa teks.");
}
$email = trim($email);

$pesan = $_POST["pesan"] ?? "";
if (!is_string($pesan)) {
    http_response_code(400);
    exit("Pesan harus berupa teks.");
}
$pesan = trim($pesan);
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Respons Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main>
        <h1>Data berhasil diterima</h1>
        <p>Nama:
            <?= htmlspecialchars(
                $nama,
                ENT_QUOTES | ENT_SUBSTITUTE,
                "UTF-8"
            ) ?>
        </p>
        <p>Email:
            <?= htmlspecialchars(
                $email,
                ENT_QUOTES | ENT_SUBSTITUTE,
                "UTF-8"
            ) ?>
        </p>
        <h2>Pesan</h2>
        <p class="pesan">
            <?= htmlspecialchars(
                $pesan,
                ENT_QUOTES | ENT_SUBSTITUTE,
                "UTF-8"
            ) ?>
        </p>
        <p>Data hanya ditampilkan, tidak disimpan permanen.</p>
        <a href="index.php">Kembali ke form</a>
    </main>
</body>

</html>
