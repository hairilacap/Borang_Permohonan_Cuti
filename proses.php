<?php

// SESSION SETTINGS
session_set_cookie_params(0, "/");
session_start();

// DATABASE CONNECTION
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "db_permohonan_cuti"
);

if ($conn->connect_error) {
    die("Database connection failed: " .
    $conn->connect_error);
}

// GET FORM DATA
$nama = trim($_POST['nama'] ?? '');
$no_pendaftaran = trim($_POST['no_pendaftaran'] ?? '');
$kelas = trim($_POST['kelas'] ?? '');
$no_telefon = trim($_POST['no_telefon'] ?? '');
$jenis_cuti = trim($_POST['jenis_cuti'] ?? '');
$tarikh_mula = $_POST['tarikh_mula'] ?? '';
$tarikh_tamat = $_POST['tarikh_tamat'] ?? '';
$sebab_cuti = trim($_POST['sebab_cuti'] ?? '');
$declaration = $_POST['declaration'] ?? '';

// ALLOWED LEAVE TYPES
$allowed_leave = [
    'Medical Leave',
    'Emergency Leave',
    'Personal Leave',
    'Family Matters',
    'Other'
];

// VALIDATION
if (
    $nama === '' ||
    $no_pendaftaran === '' ||
    $kelas === '' ||
    $no_telefon === '' ||
    !in_array($jenis_cuti, $allowed_leave, true) ||
    $tarikh_mula === '' ||
    $tarikh_tamat === '' ||
    $sebab_cuti === '' ||
    $declaration !== 'Yes'
) {
    die("Please complete all required fields.");
}

// CHECK DATE
if ($tarikh_mula > $tarikh_tamat) {
    die("End date cannot be earlier than start date.");
}

// INSERT INTO MYSQL
$stmt = $conn->prepare(
    "INSERT INTO permohonan
    (nama, no_pendaftaran, kelas, no_telefon,
    jenis_cuti, tarikh_mula, tarikh_tamat, sebab_cuti)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssssssss",
    $nama,
    $no_pendaftaran,
    $kelas,
    $no_telefon,
    $jenis_cuti,
    $tarikh_mula,
    $tarikh_tamat,
    $sebab_cuti
);

// EXECUTE QUERY
if ($stmt->execute()) {

    // APPLICATION DATA
    $application = [
        'nama' => $nama,
        'no_pendaftaran' => $no_pendaftaran,
        'kelas' => $kelas,
        'no_telefon' => $no_telefon,
        'jenis_cuti' => $jenis_cuti,
        'tarikh_mula' => $tarikh_mula,
        'tarikh_tamat' => $tarikh_tamat,
        'sebab_cuti' => $sebab_cuti
    ];

    // =========================
    // SAVE DATA IN SESSION
    // =========================

    if (!isset($_SESSION['applications'])) {
        $_SESSION['applications'] = [];
    }

    $_SESSION['applications'][] = $application;


    // =========================
    // SAVE DATA IN COOKIES
    // =========================

    $applications = json_decode(
        $_COOKIE['applications'] ?? '[]',
        true
    );

    if (!is_array($applications)) {
        $applications = [];
    }

    $applications[] = $application;

    $cookieData = json_encode($applications);

    // COOKIE EXPIRY: 1 HOUR
    if (strlen($cookieData) <= 3500) {

        setcookie(
            'applications',
            $cookieData,
            time() + 3600,
            "/"
        );

    }

    // REDIRECT
    header("Location: index.php?view=session&success=1");
    exit();

} else {

    echo "Error: " . $stmt->error;

}

$stmt->close();
$conn->close();

?>