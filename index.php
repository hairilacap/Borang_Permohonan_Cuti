<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Leave Application</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>

<body>

<div class="container">

    <div class="row">
        <div class="col-md-8 col-md-offset-2">

            <div class="panel panel-primary">

                <div class="panel-heading text-center">
                    <h3>Student Leave Application Form</h3>
                </div>

                <div class="panel-body">

                    <form action="proses.php" method="POST" id="leaveForm" novalidate>

                        <!-- Full Name -->
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="nama" id="nama" class="form-control">
                            <span class="help-block" id="namaError" style="color: red;"></span>
                        </div>

                        <!-- Registration Number -->
                        <div class="form-group">
                            <label>Registration Number</label>
                            <input type="text" name="no_pendaftaran" id="no_pendaftaran" class="form-control">
                            <span class="help-block" id="pendaftaranError" style="color: red;"></span>
                        </div>

                        <!-- Class -->
                        <div class="form-group">
                            <label>Class</label>
                            <input type="text" name="kelas" id="kelas" class="form-control">
                            <span class="help-block" id="kelasError" style="color: red;"></span>
                        </div>

                        <!-- Phone Number -->
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" name="no_telefon" id="no_telefon" class="form-control">
                            <span class="help-block" id="telefonError" style="color: red;"></span>
                        </div>

                        <!-- Type of Leave -->
                        <div class="form-group">
                            <label>Type of Leave</label>

                            <select name="jenis_cuti" id="jenis_cuti" class="form-control">
                                <option value="">-- Select Leave Type --</option>
                                <option value="Medical Leave">Medical Leave</option>
                                <option value="Emergency Leave">Emergency Leave</option>
                                <option value="Personal Leave">Personal Leave</option>
                                <option value="Family Matters">Family Matters</option>
                                <option value="Other">Other</option>
                            </select>

                            <span class="help-block" id="cutiError" style="color: red;"></span>
                        </div>

                        <!-- Start Date -->
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="tarikh_mula" id="tarikh_mula" class="form-control">
                            <span class="help-block" id="mulaError" style="color: red;"></span>
                        </div>

                        <!-- End Date -->
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" name="tarikh_tamat" id="tarikh_tamat" class="form-control">
                            <span class="help-block" id="tamatError" style="color: red;"></span>
                        </div>

                        <!-- Reason -->
                        <div class="form-group">
                            <label>Reason for Leave</label>
                            <textarea name="sebab_cuti" id="sebab_cuti" class="form-control" rows="4"></textarea>
                            <span class="help-block" id="sebabError" style="color: red;"></span>
                        </div>

                        <!-- Declaration -->
                        <div class="form-group">

                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" name="declaration" id="declaration" value="Yes">
                                    I hereby declare that all information provided is true and correct.
                                </label>
                            </div>

                            <span class="help-block" id="declarationError" style="color: red;"></span>

                        </div>

                        <br>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary btn-block">
                            Submit Application
                        </button>

                        <!-- Reset Button -->
                        <button type="reset" class="btn btn-default btn-block">
                            Reset Form
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>


<!-- JavaScript Validation -->
<script>

document.getElementById("leaveForm").addEventListener("submit", function(event) {

    let valid = true;

    // Get form values
    let nama = document.getElementById("nama").value.trim();
    let pendaftaran = document.getElementById("no_pendaftaran").value.trim();
    let kelas = document.getElementById("kelas").value.trim();
    let telefon = document.getElementById("no_telefon").value.trim();
    let cuti = document.getElementById("jenis_cuti").value;
    let mula = document.getElementById("tarikh_mula").value;
    let tamat = document.getElementById("tarikh_tamat").value;
    let sebab = document.getElementById("sebab_cuti").value.trim();
    let declaration = document.getElementById("declaration").checked;

    // Clear previous errors
    document.querySelectorAll(".help-block").forEach(function(error) {
        error.innerHTML = "";
    });

    // Full Name
    if (nama === "") {
        document.getElementById("namaError").innerHTML =
            "Please enter your full name.";
        valid = false;
    }

    // Registration Number
    if (pendaftaran === "") {
        document.getElementById("pendaftaranError").innerHTML =
            "Please enter your registration number.";
        valid = false;
    }

    // Class
    if (kelas === "") {
        document.getElementById("kelasError").innerHTML =
            "Please enter your class.";
        valid = false;
    }

    // Phone Number
    if (telefon === "") {
        document.getElementById("telefonError").innerHTML =
            "Please enter your phone number.";
        valid = false;
    }

    // Type of Leave
    if (cuti === "") {
        document.getElementById("cutiError").innerHTML =
            "Please select your leave type.";
        valid = false;
    }

    // Start Date
    if (mula === "") {
        document.getElementById("mulaError").innerHTML =
            "Please select the start date.";
        valid = false;
    }

    // End Date
    if (tamat === "") {
        document.getElementById("tamatError").innerHTML =
            "Please select the end date.";
        valid = false;
    }

    // Check date range
    if (mula !== "" && tamat !== "" && mula > tamat) {
        document.getElementById("tamatError").innerHTML =
            "End date cannot be earlier than start date.";
        valid = false;
    }

    // Reason for Leave
    if (sebab === "") {
        document.getElementById("sebabError").innerHTML =
            "Please provide your reason for leave.";
        valid = false;
    }

    // Declaration
    if (!declaration) {
        document.getElementById("declarationError").innerHTML =
            "Please confirm your declaration.";
        valid = false;
    }

    // Prevent submission if invalid
    if (!valid) {
        event.preventDefault();
    }

});


// Clear errors when user types
document.getElementById("leaveForm").addEventListener("input", function(event) {

    let errorId = {
        nama: "namaError",
        no_pendaftaran: "pendaftaranError",
        kelas: "kelasError",
        no_telefon: "telefonError",
        tarikh_mula: "mulaError",
        tarikh_tamat: "tamatError",
        sebab_cuti: "sebabError"
    };

    if (errorId[event.target.name]) {
        document.getElementById(errorId[event.target.name]).innerHTML = "";
    }

});


// Clear leave type error
document.getElementById("jenis_cuti").addEventListener("change", function() {
    document.getElementById("cutiError").innerHTML = "";
});


// Clear declaration error
document.getElementById("declaration").addEventListener("change", function() {
    document.getElementById("declarationError").innerHTML = "";
});


// Reset form
document.getElementById("leaveForm").addEventListener("reset", function() {

    setTimeout(function() {

        document.querySelectorAll(".help-block").forEach(function(error) {
            error.innerHTML = "";
        });

    }, 0);

});

</script>

</body>
</html>