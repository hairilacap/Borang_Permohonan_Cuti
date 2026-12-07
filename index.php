<?php

// SESSION SETTINGS
session_set_cookie_params(0, "/");
session_start();

$view = $_GET['view'] ?? 'form';
$message = '';

function clean($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// ===============================
// UPDATE SESSION
// ===============================

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['action'] ?? '') === 'update_session') {

    $index = (int)($_POST['index'] ?? -1);

    $fields = ['nama', 'no_pendaftaran', 'kelas', 'no_telefon'];
    $valid = true;

    foreach ($fields as $field) {
        if (trim($_POST[$field] ?? '') === '') {
            $valid = false;
        }
    }

    if ($valid && isset($_SESSION['applications'][$index])) {

        foreach ($fields as $field) {
            $_SESSION['applications'][$index][$field] =
                trim($_POST[$field]);
        }

        header("Location: index.php?view=session&updated=1");
        exit();

    } else {
        $message = "Please fill in all fields.";
    }
}

// ===============================
// UPDATE COOKIES
// ===============================

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['action'] ?? '') === 'update_cookies') {

    $index = (int)($_POST['index'] ?? -1);

    $applications = json_decode($_COOKIE['applications'] ?? '[]', true);

    if (!is_array($applications)) {
        $applications = [];
    }

    $fields = ['nama', 'no_pendaftaran', 'kelas', 'no_telefon'];
    $valid = true;

    foreach ($fields as $field) {
        if (trim($_POST[$field] ?? '') === '') {
            $valid = false;
        }
    }

    if ($valid && isset($applications[$index])) {

        foreach ($fields as $field) {
            $applications[$index][$field] = trim($_POST[$field]);
        }

        $cookieData = json_encode($applications);

        if (strlen($cookieData) <= 3500) {

            setcookie(
                'applications',
                $cookieData,
                time() + 3600,
                "/"
            );

            header("Location: index.php?view=cookies&updated=1");
            exit();

        } else {
            $message = "Cookie storage limit exceeded.";
        }

    } else {
        $message = "Please fill in all fields.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Student Leave Application System</title>

    <link rel="stylesheet"
    href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

</head>

<body>

<div class="container">

    <h2 class="text-center">
        Student Leave Application System
    </h2>

    <hr>

    <!-- NAVIGATION -->

    <div class="text-center">

        <a href="index.php?view=session"
        class="btn btn-primary">Session</a>

        <a href="index.php?view=cookies"
        class="btn btn-success">Cookies</a>

        <a href="index.php?view=mysql"
        class="btn btn-info">MySQL</a>

        <a href="index.php"
        class="btn btn-default">Home</a>

    </div>

    <hr>


    <!-- ================= HOME ================= -->

    <?php if ($view === 'form'): ?>

        <h3>Leave Application Form</h3>

        <form action="proses.php" method="POST">

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="nama"
                class="form-control" required>
            </div>

            <div class="form-group">
                <label>Registration Number</label>
                <input type="text" name="no_pendaftaran"
                class="form-control" required>
            </div>

            <div class="form-group">
                <label>Class</label>
                <input type="text" name="kelas"
                class="form-control" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="no_telefon"
                class="form-control" required>
            </div>

            <div class="form-group">
                <label>Leave Type</label>

                <select name="jenis_cuti"
                class="form-control" required>

                    <option value="">-- Select Leave Type --</option>
                    <option value="Medical Leave">Medical Leave</option>
                    <option value="Emergency Leave">Emergency Leave</option>
                    <option value="Personal Leave">Personal Leave</option>
                    <option value="Family Matters">Family Matters</option>
                    <option value="Other">Other</option>

                </select>
            </div>

            <div class="form-group">
                <label>Start Date</label>
                <input type="date" name="tarikh_mula"
                class="form-control" required>
            </div>

            <div class="form-group">
                <label>End Date</label>
                <input type="date" name="tarikh_tamat"
                class="form-control" required>
            </div>

            <div class="form-group">
                <label>Reason for Leave</label>
                <textarea name="sebab_cuti"
                class="form-control" rows="4" required></textarea>
            </div>

            <div class="checkbox">
                <label>
                    <input type="checkbox"
                    name="declaration"
                    value="Yes" required>

                    I confirm that the information provided is correct.
                </label>
            </div>

            <button type="submit" class="btn btn-primary">
                Submit Application
            </button>

            <button type="reset" class="btn btn-default">
                Reset
            </button>

        </form>


    <!-- ================= SESSION ================= -->

    <?php elseif ($view === 'session'): ?>

        <h3>Session Data</h3>

        <p>Session data will be removed when the session ends.</p>

        <?php if (isset($_GET['updated'])): ?>

            <div class="alert alert-success">
                Session data updated successfully!
            </div>

        <?php endif; ?>

        <?php if ($message): ?>

            <div class="alert alert-danger">
                <?php echo clean($message); ?>
            </div>

        <?php endif; ?>

        <?php

        $applications = $_SESSION['applications'] ?? [];

        ?>

        <?php if (!empty($applications)): ?>

            <?php foreach ($applications as $i => $app): ?>

                <h4>Application <?php echo $i + 1; ?></h4>

                <form method="POST"
                action="index.php?view=session">

                    <input type="hidden"
                    name="action"
                    value="update_session">

                    <input type="hidden"
                    name="index"
                    value="<?php echo $i; ?>">

                    <div class="form-group">
                        <label>Full Name</label>

                        <input type="text"
                        name="nama"
                        class="form-control"
                        value="<?php echo clean($app['nama']); ?>"
                        required>
                    </div>

                    <div class="form-group">
                        <label>Registration Number</label>

                        <input type="text"
                        name="no_pendaftaran"
                        class="form-control"
                        value="<?php echo clean($app['no_pendaftaran']); ?>"
                        required>
                    </div>

                    <div class="form-group">
                        <label>Class</label>

                        <input type="text"
                        name="kelas"
                        class="form-control"
                        value="<?php echo clean($app['kelas']); ?>"
                        required>
                    </div>

                    <div class="form-group">
                        <label>Phone Number</label>

                        <input type="text"
                        name="no_telefon"
                        class="form-control"
                        value="<?php echo clean($app['no_telefon']); ?>"
                        required>
                    </div>

                    <p>
                        <strong>Leave Type:</strong>
                        <?php echo clean($app['jenis_cuti']); ?>
                    </p>

                    <p>
                        <strong>Start Date:</strong>
                        <?php echo clean($app['tarikh_mula']); ?>
                    </p>

                    <p>
                        <strong>End Date:</strong>
                        <?php echo clean($app['tarikh_tamat']); ?>
                    </p>

                    <p>
                        <strong>Reason:</strong>
                        <?php echo clean($app['sebab_cuti']); ?>
                    </p>

                    <button type="submit"
                    class="btn btn-primary">
                        Update Session
                    </button>

                </form>

                <hr>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="alert alert-warning">
                No session data available.
                Please submit an application first.
            </div>

        <?php endif; ?>


    <!-- ================= COOKIES ================= -->

    <?php elseif ($view === 'cookies'): ?>

        <h3>Cookies Data</h3>

        <p>Cookies data will expire after 1 hour.</p>

        <?php if (isset($_GET['updated'])): ?>

            <div class="alert alert-success">
                Cookies data updated successfully!
            </div>

        <?php endif; ?>

        <?php if ($message): ?>

            <div class="alert alert-danger">
                <?php echo clean($message); ?>
            </div>

        <?php endif; ?>

        <?php

        $applications = json_decode(
            $_COOKIE['applications'] ?? '[]',
            true
        );

        if (!is_array($applications)) {
            $applications = [];
        }

        ?>

        <?php if (!empty($applications)): ?>

            <?php foreach ($applications as $i => $app): ?>

                <h4>Application <?php echo $i + 1; ?></h4>

                <form method="POST"
                action="index.php?view=cookies">

                    <input type="hidden"
                    name="action"
                    value="update_cookies">

                    <input type="hidden"
                    name="index"
                    value="<?php echo $i; ?>">

                    <div class="form-group">
                        <label>Full Name</label>

                        <input type="text"
                        name="nama"
                        class="form-control"
                        value="<?php echo clean($app['nama']); ?>"
                        required>
                    </div>

                    <div class="form-group">
                        <label>Registration Number</label>

                        <input type="text"
                        name="no_pendaftaran"
                        class="form-control"
                        value="<?php echo clean($app['no_pendaftaran']); ?>"
                        required>
                    </div>

                    <div class="form-group">
                        <label>Class</label>

                        <input type="text"
                        name="kelas"
                        class="form-control"
                        value="<?php echo clean($app['kelas']); ?>"
                        required>
                    </div>

                    <div class="form-group">
                        <label>Phone Number</label>

                        <input type="text"
                        name="no_telefon"
                        class="form-control"
                        value="<?php echo clean($app['no_telefon']); ?>"
                        required>
                    </div>

                    <p>
                        <strong>Leave Type:</strong>
                        <?php echo clean($app['jenis_cuti']); ?>
                    </p>

                    <p>
                        <strong>Start Date:</strong>
                        <?php echo clean($app['tarikh_mula']); ?>
                    </p>

                    <p>
                        <strong>End Date:</strong>
                        <?php echo clean($app['tarikh_tamat']); ?>
                    </p>

                    <p>
                        <strong>Reason:</strong>
                        <?php echo clean($app['sebab_cuti']); ?>
                    </p>

                    <button type="submit"
                    class="btn btn-success">
                        Update Cookies
                    </button>

                </form>

                <hr>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="alert alert-warning">
                No cookies data available.
                Please submit an application first.
            </div>

        <?php endif; ?>


    <!-- ================= MYSQL ================= -->

    <?php elseif ($view === 'mysql'): ?>

        <h3>MySQL Database Records</h3>

        <?php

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

        $result = $conn->query(
            "SELECT * FROM permohonan ORDER BY id DESC"
        );

        ?>

        <?php if ($result && $result->num_rows > 0): ?>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Registration No.</th>
                            <th>Class</th>
                            <th>Phone</th>
                            <th>Leave Type</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Reason</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php while ($row = $result->fetch_assoc()): ?>

                            <tr>

                                <td><?php echo clean($row['id']); ?></td>

                                <td><?php echo clean($row['nama']); ?></td>

                                <td><?php echo clean($row['no_pendaftaran']); ?></td>

                                <td><?php echo clean($row['kelas']); ?></td>

                                <td><?php echo clean($row['no_telefon']); ?></td>

                                <td><?php echo clean($row['jenis_cuti']); ?></td>

                                <td><?php echo clean($row['tarikh_mula']); ?></td>

                                <td><?php echo clean($row['tarikh_tamat']); ?></td>

                                <td><?php echo clean($row['sebab_cuti']); ?></td>

                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="alert alert-warning">
                No records found in the database.
            </div>

        <?php endif; ?>

        <?php $conn->close(); ?>

    <?php endif; ?>

</div>

</body>
</html>