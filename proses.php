<?php

session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_permohonan_cuti";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");


// Check form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $nama = trim($_POST['nama'] ?? '');
    $no_pendaftaran = trim($_POST['no_pendaftaran'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $no_telefon = trim($_POST['no_telefon'] ?? '');
    $jenis_cuti = $_POST['jenis_cuti'] ?? '';
    $tarikh_mula = $_POST['tarikh_mula'] ?? '';
    $tarikh_tamat = $_POST['tarikh_tamat'] ?? '';
    $sebab_cuti = trim($_POST['sebab_cuti'] ?? '');
    $declaration = $_POST['declaration'] ?? '';

    // Allowed leave types
    $jenis_dibenarkan = [
        "Medical Leave",
        "Emergency Leave",
        "Personal Leave",
        "Family Matters",
        "Other"
    ];

    // Validate dates
    $mula = DateTime::createFromFormat('Y-m-d', $tarikh_mula);
    $tamat = DateTime::createFromFormat('Y-m-d', $tarikh_tamat);

    $tarikh_sah = (
        $mula &&
        $tamat &&
        $mula->format('Y-m-d') === $tarikh_mula &&
        $tamat->format('Y-m-d') === $tarikh_tamat
    );

    // Validate form
    if (
        $nama == "" ||
        $no_pendaftaran == "" ||
        $kelas == "" ||
        $no_telefon == "" ||
        !in_array($jenis_cuti, $jenis_dibenarkan, true) ||
        !$tarikh_sah ||
        $tarikh_mula > $tarikh_tamat ||
        $sebab_cuti == "" ||
        $declaration != "Yes"
    ) {
        die("
            <h2 style='color:red; text-align:center;'>
                Invalid Application!
            </h2>
            <p style='text-align:center;'>
                Please check your information.
            </p>
            <center>
                <a href='index.php'>Back to Application Form</a>
            </center>
        ");
    }


    // ==================================
    // 1. SESSION
    // ==================================

    $_SESSION['nama'] = $nama;
    $_SESSION['no_pendaftaran'] = $no_pendaftaran;
    $_SESSION['kelas'] = $kelas;
    $_SESSION['no_telefon'] = $no_telefon;


    // ==================================
    // 2. COOKIES
    // ==================================

    setcookie("nama", $nama, time() + 3600, "/");
    setcookie("no_pendaftaran", $no_pendaftaran, time() + 3600, "/");
    setcookie("kelas", $kelas, time() + 3600, "/");
    setcookie("no_telefon", $no_telefon, time() + 3600, "/");


    // ==================================
    // 3. MYSQL DATABASE
    // ==================================

    $sql = "INSERT INTO permohonan
    (
        nama,
        no_pendaftaran,
        kelas,
        no_telefon,
        jenis_cuti,
        tarikh_mula,
        tarikh_tamat,
        sebab_cuti
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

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


    // Execute query
    if ($stmt->execute()) {

        // Redirect to display saved information
        $stmt->close();
        $conn->close();

        header("Location: proses.php?success=1");
        exit();

    } else {

        echo "Error: " . $stmt->error;

    }

    $stmt->close();
    $conn->close();

} 


// ==================================
// DISPLAY SESSION AND COOKIES
// ==================================

elseif (isset($_GET['success'])) {

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Application Successful</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

</head>

<body>

<div class="container">

    <div class="row">

        <div class="col-md-8 col-md-offset-2">

            <div class="panel panel-success">

                <div class="panel-heading text-center">
                    <h3>Application Submitted Successfully!</h3>
                </div>

                <div class="panel-body">

                    <p class="text-center">
                        Your leave application has been recorded successfully.
                    </p>

                    <hr>

                    <!-- SESSION INFORMATION -->

                    <h3>Session Information</h3>

                    <?php

                    if (isset($_SESSION['nama'])) {

                        echo "Name: " . htmlspecialchars($_SESSION['nama']) . "<br>";
                        echo "Registration Number: " . htmlspecialchars($_SESSION['no_pendaftaran']) . "<br>";
                        echo "Class: " . htmlspecialchars($_SESSION['kelas']) . "<br>";
                        echo "Phone Number: " . htmlspecialchars($_SESSION['no_telefon']) . "<br>";

                    }

                    ?>

                    <hr>

                    <!-- COOKIES INFORMATION -->

                    <h3>Cookies Information</h3>

                    <?php

                    if (isset($_COOKIE['nama'])) {

                        echo "Name: " . htmlspecialchars($_COOKIE['nama']) . "<br>";
                        echo "Registration Number: " . htmlspecialchars($_COOKIE['no_pendaftaran']) . "<br>";
                        echo "Class: " . htmlspecialchars($_COOKIE['kelas']) . "<br>";
                        echo "Phone Number: " . htmlspecialchars($_COOKIE['no_telefon']) . "<br>";

                        echo "<br><p class='text-success'>Cookies saved for 1 hour.</p>";

                    } else {

                        echo "<p class='text-danger'>Cookies are not available.</p>";

                    }

                    ?>

                    <hr>

                    <!-- MYSQL INFORMATION -->

                    <h3>MySQL Database</h3>

                    <p class="text-success">
                        Your application data has been successfully saved in MySQL.
                    </p>

                    <p>
                        Database: db_permohonan_cuti
                        <br>
                        Table: permohonan
                    </p>

                    <hr>

                    <div class="text-center">

                        <a href="index.php" class="btn btn-primary">
                            Back to Application Form
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>

<?php

}

else {

    echo "Invalid request. Please submit the application form.";

}

?>