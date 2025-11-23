<?php
include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mahasiswa TRPL 2024</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="index.css">
</head>
<body>
        <header class="header">
    <div class="container d-flex justify-content-between align-items-center">

        <div class="text-center w-100">
            <h1 class="display-5 fw-bold">Mahasiswa/Mahasiswi TRPL 2024</h1>
            <p class="lead">Teknologi Rekayasa Perangkat Lunak - Angkatan 2024</p>
        </div>

        <!-- Tombol Logout -->
        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>
    </div>
    </header>


    <main class="container my-5">
        <div class="row">
            <?php
            $students = [
                [
                    "id" => 1,
                    "nama" => "ACHMADIYA JEUFFREUY SEMBIRING MILALA",
                    "kota" => "Kota Berastagi",
                    "motivasi" => "Jangan malu kalah saing sama yang cantik. malu lah ketika kalah saing sama beban masyarakat",
                    "gambar" => "Achmad.png"
                ],
                [
                    "id" => 2,
                    "nama" => "FAHRI EFENDI",
                    "kota" => "Kota Jakarta",
                    "motivasi" => "Setiap tantangan adalah kesempatan untuk berkembang",
                    "gambar" => "Fahri.png"
                ],
                [
                    "id" => 3,
                    "nama" => "HAJUTOMAR RAHEL M. S",
                    "kota" => "Kota Samosir",
                    "motivasi" => "Kamu mau perubahan, tetapi kenapa kamu masih nyaman ditempat yang sama",
                    "gambar" => "Haju.png"
                ],
                [
                    "id" => 4,
                    "nama" => "HEZKYA JEREMY",
                    "kota" => "Kota Medan",
                    "motivasi" => "Terkadang kamu tidak akan pernah tahu nilai dari suatu momen sampai momen itu menjadi kenangan",
                    "gambar" => "Hezkya.png"
                ],
                [
                    "id" => 5,
                    "nama" => "IRVAN MAULANA",
                    "kota" => "Kota Medan",
                    "motivasi" => "Setiap detik adalah peluang baru untuk mengubah hidup",
                    "gambar" => "Irvan.png"
                ],
                [
                    "id" => 6,
                    "nama" => "M. IHSAN ZIKRI AULIA",
                    "kota" => "Kota Medan",
                    "motivasi" => "Datang, melihat, dan menguasainya adalah caraku untuk mengukur perbedaan dengan orang lain",
                    "gambar" => "Ikhsan.png"
                ],
                [
                    "id" => 7,
                    "nama" => "M. ILHAM BINTANG SAHPUTRA",
                    "kota" => "Kota Jakarta",
                    "motivasi" => "Saat kau berhenti mencari arti hidup, disitulah hidup mulai memperlihatkan artinya",
                    "gambar" => "Ilham.png"
                ],
                [
                    "id" => 8,
                    "nama" => "MHD DIMAS NAUFAL",
                    "kota" => "Kota Medan",
                    "motivasi" => "Konsistensi hari ini adalah kunci kesuksesan besarmu",
                    "gambar" => "Dimas.png"
                ],
                [
                    "id" => 9,
                    "nama" => "MUHAMMAD SYAKIR SAIDY",
                    "kota" => "Kota Aceh",
                    "motivasi" => "Kesuksesan adalah tentang menciptakan kesempatan, bukan menunggu kesempatan datang",
                    "gambar" => "Syakir.png"
                ],
                [
                    "id" => 10,
                    "nama" => "MUHAMMAD ZHAFRANDI YAHYA",
                    "kota" => "Kota Medan",
                    "motivasi" => "hasil yang indah tidak terlahir dari langkah yg mudah",
                    "gambar" => "Zhafran.png"
                ],
                [
                    "id" => 11,
                    "nama" => "MUZAKKI IRWANSYAH",
                    "kota" => "Kota Medan",
                    "motivasi" => "Bulan mengajarkan bahwa ada waktu untuk bersinar sendiri, dan ada waktu untuk bersinar bersama",
                    "gambar" => "Muzakki.png"
                ],
                [
                    "id" => 12,
                    "nama" => "NADIHE ZAINA BALQIS",
                    "kota" => "Kota Medan",
                    "motivasi" => "Jangan terjebak dalam zona nyaman, karena di luar sana masih banyak peluang yang menunggu",
                    "gambar" => "Nadih.png"
                ],
                [
                    "id" => 13,
                    "nama" => "NURTIARA BATUBARA",
                    "kota" => "Kota Medan",
                    "motivasi" => "jadilah perubahan yang ingin kamu lihat di dunia. jangan menunggu orang lain, mulailah dari dirimu sendiri hari ini",
                    "gambar" => "Nurtiara.png"
                ],
                [
                    "id" => 14,
                    "nama" => "RIONALDO SIAHAAN",
                    "kota" => "Kota Sumberjo",
                    "motivasi" => "Tumbuh itu bukan hanya tentang bertambah usia, tapi tentang bertambahnya kebijaksanaan dan keberanian",
                    "gambar" => "Rio.png"
                ],
                [
                    "id" => 15,
                    "nama" => "RODO SAMUELY MARBUN",
                    "kota" => "Kota Medan",
                    "motivasi" => "Idealisme adalah kemewahan terakhir yang hanya dimiliki oleh Pemuda",
                    "gambar" => "Rodo.png"
                ],
                [
                    "id" => 16,
                    "nama" => "SAMUEL MANOMU PANDIANGAN",
                    "kota" => "Kota Laksa",
                    "motivasi" => "Tidak Semua Hari Baik, Tetapi setiap hari membawa Pelajaran",
                    "gambar" => "Samuel.png"
                ],
                [
                    "id" => 17,
                    "nama" => "TRIANDIKA HALOMOAN SIHOTANG",
                    "kota" => "Kota Langsa",
                    "motivasi" => "Senja adalah cinta dan ketenangan — sederhana, tapi selalu meninggalkan rasa hangat di hati",
                    "gambar" => "Triandika.png"
                ],
                [
                    "id" => 18,
                    "nama" => "VICEROYTO ASIROT SILALAHI",
                    "kota" => "Kota Medan",
                    "motivasi" => "Hidup adalah perjalanan, Nikmati Setiap Langkah",
                    "gambar" => "Vice.png"
                ]
            ];
            ?>

            <?php foreach ($students as $student): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card">
                        <div class="card-img-container">
                            <img 
                                src="<?= $student['gambar'] ?>" 
                                class="card-img-top" 
                                alt="<?= $student['nama'] ?>"
                            >
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= $student['nama'] ?></h5>
                            <p class="card-text"><?= $student['kota'] ?></p>
                            <p class="card-text motivasi">"<?= $student['motivasi'] ?>"</p>
                            <a href="profile.php?id=<?= $student['id'] ?>" class="btn btn-primary mt-auto">See Profile</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <footer class="footer text-center">
        <div class="container">
            <p class="mb-0"> © 2024 Mahasiswa TRPL. Semua Hak Dilindungi.</p>
            <p class="mb-0">Teknologi Rekayasa Perangkat Lunak - Angkatan 2024</p>
        </div>
    </footer>
</body>
</html>