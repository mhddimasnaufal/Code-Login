<?php
include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<?php
$id = $_GET['id'];

$students = [
    1 => [
        "nama" => "ACHMADIYA JEUFFREUY SEMBIRING MILALA",
        "kota" => "Berastagi",
        "tempat_lahir" => "Berastagi, 8 Januari 2006",
        "motivasi" => "Jangan malu kalah saing sama yang cantik, malu lah ketika kalah saing sama beban masyarakat",
        "makanan_favorit" => ["Rendang sapi"],
        "hobi" => ["Menunda pekerjaan"],
        "provinsi" => "Sumatera Utara",
        "gambar" => "Achmad.png"
    ],
    2 => [
        "nama" => "FAHRI EFENDI",
        "kota" => "Jakarta",
        "tempat_lahir" => "Jakarta, 18 Maret 2007",
        "motivasi" => "Setiap tantangan adalah kesempatan untuk berkembang",
        "makanan_favorit" => ["Kentang Goreng"],
        "hobi" => ["Baca Manga"],
        "provinsi" => "DKI Jakarta",
        "gambar" => "Fahri.png"
    ],
    3 => [
        "nama" => "HAJUTOMAR RAHEL M. S",
        "kota" => "Samosir",
        "tempat_lahir" => "Samosir, 3 Maret 2006",
        "motivasi" => "Kamu mau perubahan, tetapi kenapa kamu masih nyaman ditempat yang sama?",
        "makanan_favorit" => ["Mie kuah Goreng"],
        "hobi" => ["Futsal", "Game"],
        "provinsi" => "Sumatera Utara",
        "gambar" => "Haju.png"
    ],
    4 => [
        "nama" => "HEZKYA JEREMY",
        "kota" => "Medan",
        "tempat_lahir" => "Medan, 03 April 2006",
        "motivasi" => "Terkadang kamu tidak akan pernah tahu nilai dari suatu moment sampai moment tu menjadi kenangan",
        "makanan_favorit" => ["Pizza Tuna"],
        "hobi" => ["Sepak bola"],
        "provinsi" => "Sumatera Utara",
        "gambar" => "Hezkya.png"
    ],
    5 => [
        "nama" => "IRVAN MAULANA",
        "kota" => "Medan",
        "tempat_lahir" => "Medan, 02 Juni 2006",
        "motivasi" => "Setiap detik adalah peluang baru untuk mengubah hidup",
        "makanan_favorit" => ["Kfc"],
        "hobi" => ["Sepak Bola"],
        "provinsi" => "Sumatera Utara",
        "gambar" => "Irvan.png"
    ],
    6 => [
        "nama" => "M IHSAN ZIKRI AULIA",
        "kota" => "Medan",
        "tempat_lahir" => "Medan, 14 Maret 2006",
        "motivasi" => "Datang, melihat, dan menguasainya adalah caraku untuk mengukur perbedaan dengan orang lain",
        "makanan_favorit" => ["Dimsum"],
        "hobi" => ["Main Game"],
        "provinsi" => "Sumatera Utara",
        "gambar" => "Ikhsan.png"
    ],
    7 => [
        "nama" => "M ILHAM BINTANG SAHPUTRA",
        "kota" => "Jakarta Timur",
        "tempat_lahir" => "Jakarta Timur, 02 Februari 2006",
        "motivasi" => "Selagi hidup masih aman",
        "makanan_favorit" => ["Mie ayam"],
        "hobi" => ["Rakit PC"],
        "provinsi" => "DKI Jakarta",
        "gambar" => "Ilham.png"
    ],
    8 => [
        "nama" => "MHD DIMAS NAUFAL",
        "kota" => "Medan",
        "tempat_lahir" => "Medan, 12 Juli 2006",
        "motivasi" => "Konsistensi hari ini adalah kunci kesuksesan besarmu",
        "makanan_favorit" => ["Rendang Daging"],
        "hobi" => ["Bermain Alat Musik", "Bulu Tangkis"],
        "provinsi" => "Sumatera Utara",
        "gambar" => "Dimas.png"
    ],
    9 => [
        "nama" => "MUHAMMAD SYAKIR SAIDY",
        "kota" => "Aceh",
        "tempat_lahir" => "Aceh, 11 Desember 2003",
        "motivasi" => "Kesuksesan adalah tentang menciptakan kesempatan, bukan menunggu kesempatan datang",
        "makanan_favorit" => ["Mie ayam"],
        "hobi" => ["Bulutangkis"],
        "provinsi" => "Aceh",
        "gambar" => "Syakir.png"
    ],
    10 => [
        "nama" => "MUHAMMAD ZHAFRANDI YAHYA",
        "kota" => "Medan",
        "tempat_lahir" => "Medan, 25 November 2006",
        "motivasi" => "hasil yg indah tidak terlahir dari langkah yang mudah",
        "makanan_favorit" => ["Nasi goreng"],
        "hobi" => ["Badminton"],
        "provinsi" => "Sumatera Utara",
        "gambar" => "Zhafran.png"
    ],
    11 => [
        "nama" => "MUZAKKI IRWANSYAH",
        "kota" => "Medan",
        "tempat_lahir" => "Medan, 26 September 2006",
        "motivasi" => "Bulan mengajarkan bahwa ada waktu untuk bersinar sendiri, dan ada waktu untuk bersinar bersama.",
        "makanan_favorit" => ["Mie Ayam Bakso"],
        "hobi" => ["Menonton Film"],
        "provinsi" => "Sumatera Utara",
        "gambar" => "Muzakki.png"
    ],
    12 => [
        "nama" => "NADIHE ZAINA BALQIS",
        "kota" => "Medan",
        "tempat_lahir" => "Medan, 12 Januari 2007",
        "motivasi" => "Jangan terjebak dalam zona nyaman, karena diluar sana masih banyak peluang yang menunggu",
        "makanan_favorit" => ["Ayam"],
        "hobi" => ["Nonton Film"],
        "provinsi" => "Sumatera Utara",
        "gambar" => "Nadih.png"
    ],
    13 => [
        "nama" => "NURTIARA BATUBARA",
        "kota" => "Medan",
        "tempat_lahir" => "Medan, 06 September 2006",
        "motivasi" => "MULAI DULU, SEMPURNA BELAKANGAN",
        "makanan_favorit" => ["Perkedel"],
        "hobi" => ["Nonton Film"],
        "provinsi" => "Sumatera Utara",
        "gambar" => "Nurtiara.png"
    ],
    14 => [
        "nama" => "RIONALDO SIAHAAN",
        "kota" => "Sumberjo",
        "tempat_lahir" => "Sumberjo, 09 Juli 2006",
        "motivasi" => "Tubuh itu bukan hanya tentang bertambah usia, tapi tentang bertambahnya kebijaksanaan dan keberanian.",
        "makanan_favorit" => ["Mie goreng"],
        "hobi" => ["Berenang"],
        "provinsi" => "Sumatera Utara",
        "gambar" => "Rio.png"
    ],
    15 => [
        "nama" => "RODO SAMUELY MARBUN",
        "kota" => "Laksa",
        "tempat_lahir" => "Laksa, 17 Maret 2003",
        "motivasi" => "Langkah kita kecil, yang besar hanyalah keterbukaan pikiran.",
        "makanan_favorit" => ["Pork Belly"],
        "hobi" => ["Membaca"],
        "provinsi" => "Sumatera Utara",
        "gambar" => "Rodo.png"
    ],
    16 => [
        "nama" => "SAMUEL MANOMU PANDIANGAN",
        "kota" => "Medan",
        "tempat_lahir" => "Medan, 27 Juni 2006",
        "motivasi" => "Tidak Semua Hari baik, Tapi Setiap Hari membawa Pelajaran.",
        "makanan_favorit" => ["Nasgor Goreng"],
        "hobi" => ["Touring"],
        "provinsi" => "Sumatera Utara",
        "gambar" => "Samuel.png"
    ],
    17 => [
        "nama" => "TRIANDIKA HALOMOAN SIHOTANG",
        "kota" => "Langsa",
        "tempat_lahir" => "Langsa, 19 Agustus 2005",
        "motivasi" => "Senja adalah cinta dan ketenangan — sederhana, tapi selalu meninggalkan rasa hangat di hati.",
        "makanan_favorit" => ["Nasi campur"],
        "hobi" => ["Naik Gunung"],
        "provinsi" => "Aceh",
        "gambar" => "Triandika.png"
    ],
    18 => [
        "nama" => "VICEROYTO ASIROT SILALAHI",
        "kota" => "Medan",
        "tempat_lahir" => "Medan, 19 September 2005",
        "motivasi" => "Hidup adalah perjalanan Nikmati setiap Langkah",
        "makanan_favorit" => ["Seafood"],
        "hobi" => ["Futsal"],
        "provinsi" => "Sumatera Utara",
        "gambar" => "Vice.png"
    ]
];

$student = $students[$id];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $student['nama'] ?> - TRPL 2024</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="profile.css">
</head>
<body>
    <header class="header">
    <div class="container position-relative">

        <!-- Tombol Logout di kanan -->
        <a href="logout.php" 
           class="btn btn-danger position-absolute" 
           style="top: 20px; right: 20px;">
           Logout
        </a>

        <div class="text-center">
            <h1 class="display-4 fw-bold"><?= $student['nama'] ?></h1>
            <p class="lead">Mahasiswa TRPL 2024</p>
        </div>
    </div>
    </header>

    <main class="container my-5">
        <div class="row">
            <div class="col-md-4 text-center">
                <img src="<?= $student['gambar'] ?>" alt="<?= $student['nama'] ?>" class="img-fluid rounded-circle profile-img mb-3">
                <h3><?= $student['nama'] ?></h3>
                <h5><?= $student['kota'] ?></h5>
            </div>
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3>Biodata</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>Tempat, Tanggal Lahir:</strong> <?= $student['tempat_lahir'] ?></p>
                        <p>Mahasiswa aktif Teknologi Rekayasa Perangkat Lunak angkatan 2024.</p>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h3>Motivasi</h3>
                    </div>
                    <div class="card-body">
                        <blockquote class="blockquote">
                            <p>"<?= $student['motivasi'] ?>"</p>
                        </blockquote>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h3>Makanan Favorit</h3>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            <?php foreach ($student['makanan_favorit'] as $makanan): ?>
                                <li class="list-group-item"><?= $makanan ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h3>Hobi</h3>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            <?php foreach ($student['hobi'] as $hobi): ?>
                                <li class="list-group-item"><?= $hobi ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h3>Alamat</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>Kota:</strong> <?= $student['kota'] ?></p>
                        <p><strong>Provinsi:</strong> <?= $student['provinsi'] ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-primary">Kembali ke Halaman Utama</a>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p>© 2024 Mahasiswa TRPL. Semua Hak Dilindungi.</p>
    </footer>
</body>
</html>