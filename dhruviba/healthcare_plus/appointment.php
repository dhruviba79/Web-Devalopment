
<?php
require_once 'access.php';
require_once 'db.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Appointment submission requires login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_SESSION['user_id'])) {
    $_SESSION['login_message'] = "Please login before booking an appointment.";
    header("Location: login.php");
    exit();
}

// Secure output
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Departments and doctors
$departments = [
    'General Medicine' => [
        'Dr. Amit Patel',
        'Dr. Neha Shah'
    ],
    'Cardiology' => [
        'Dr. Raj Mehta',
        'Dr. Priya Desai'
    ],
    'Dental Department' => [
        'Dr. Karan Shah',
        'Dr. Riya Patel'
    ],
    'Emergency' => [
        'Emergency Duty Doctor'
    ],
    'Laboratory' => [
        'Laboratory Specialist'
    ],
    'Pharmacy' => [
        'Pharmacist'
    ]
];

// Available appointment times
$timeSlots = [
    '09:00 AM',
    '10:00 AM',
    '11:00 AM',
    '12:00 PM',
    '01:00 PM',
    '02:00 PM',
    '03:00 PM',
    '04:00 PM',
    '05:00 PM'
];

// Form values
$service = trim($_GET['service'] ?? $_POST['service'] ?? 'General Checkup');
$name = $_SESSION['user_name'] ?? '';
$email = $_SESSION['user_email'] ?? '';
$phone = $_SESSION['user_phone'] ?? '';

$department = '';
$doctor = '';
$appointmentDate = '';
$appointmentTime = '';
$problem = '';

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $service = trim($_POST['service'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $doctor = trim($_POST['doctor'] ?? '');
    $appointmentDate = trim($_POST['appointment_date'] ?? '');
    $appointmentTime = trim($_POST['appointment_time'] ?? '');
    $problem = trim($_POST['problem'] ?? '');

    if (
        $service === '' ||
        $name === '' ||
        $email === '' ||
        $phone === '' ||
        $department === '' ||
        $doctor === '' ||
        $appointmentDate === '' ||
        $appointmentTime === ''
    ) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error = "Please enter a valid 10-digit phone number.";
    } elseif (!isset($departments[$department]) ||
              !in_array($doctor, $departments[$department], true)) {
        $error = "Please select a valid department and doctor.";
    } elseif (!in_array($appointmentTime, $timeSlots, true)) {
        $error = "Please select a valid appointment time.";
    } elseif ($appointmentDate < date('Y-m-d')) {
        $error = "Please select today or a future date.";
    } else {
        try {
            $sql = "INSERT INTO appointments
                    (service, name, email, phone, department, doctor,
                     appointment_date, appointment_time, problem)
                    VALUES
                    (:service, :name, :email, :phone, :department, :doctor,
                     :appointment_date, :appointment_time, :problem)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':service' => $service,
                ':name' => $name,
                ':email' => $email,
                ':phone' => $phone,
                ':department' => $department,
                ':doctor' => $doctor,
                ':appointment_date' => $appointmentDate,
                ':appointment_time' => $appointmentTime,
                ':problem' => $problem
            ]);

            $_SESSION['appointment_success'] =
                "Your appointment has been booked successfully!";

            header("Location: dashboard.php");
            exit();

        } catch (PDOException $e) {
            $error = "Unable to book your appointment. Please check your database table and try again.";
        }
    }
}

// Selected doctors for the form
$availableDoctors = $departments[$department] ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Book Appointment | Healthcare Plus</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #e9f9f6, #f5faff);
    color: #172b4d;
    min-height: 100vh;
    padding: 35px 15px;
}

.page-container {
    max-width: 850px;
    margin: auto;
}

.top-section {
    text-align: center;
    margin-bottom: 25px;
}

.logo {
    font-size: 35px;
    margin-bottom: 10px;
}

.top-section h1 {
    font-size: 30px;
    margin-bottom: 10px;
}

.top-section p {
    color: #64748b;
    line-height: 1.6;
}

.form-card {
    background: #ffffff;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 10px 35px rgba(23, 43, 77, 0.09);
}

.form-title {
    font-size: 21px;
    margin-bottom: 25px;
    color: #172b4d;
    border-bottom: 1px solid #e5eeee;
    padding-bottom: 15px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.full-width {
    grid-column: 1 / -1;
}

label {
    font-weight: 600;
    margin-bottom: 8px;
    font-size: 14px;
}

input,
select,
textarea {
    width: 100%;
    padding: 13px 14px;
    border: 1px solid #d9e5e5;
    border-radius: 9px;
    font-size: 14px;
    outline: none;
    background: #fbfefe;
    color: #172b4d;
    transition: 0.2s;
}

input:focus,
select:focus,
textarea:focus {
    border-color: #12b89a;
    box-shadow: 0 0 0 3px rgba(18, 184, 154, 0.12);
}

textarea {
    min-height: 110px;
    resize: vertical;
}

.submit-btn {
    width: 100%;
    padding: 15px;
    margin-top: 25px;
    border: none;
    border-radius: 9px;
    background: #12b89a;
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.submit-btn:hover {
    background: #0e987f;
    transform: translateY(-2px);
}

.alert {
    padding: 13px 15px;
    margin-bottom: 20px;
    border-radius: 8px;
    font-size: 14px;
}

.error {
    background: #fff0f0;
    color: #bd3030;
    border: 1px solid #ffd1d1;
}

.back-link {
    display: inline-block;
    margin-top: 22px;
    text-decoration: none;
    color: #0e987f;
    font-weight: 600;
}

.back-link:hover {
    text-decoration: underline;
}

.required {
    color: #e04444;
}

@media (max-width: 600px) {
    body {
        padding: 20px 12px;
    }

    .form-card {
        padding: 22px 17px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .full-width {
        grid-column: auto;
    }

    .top-section h1 {
        font-size: 25px;
    }
}
</style>
</head>

<body>

<div class="page-container">

    <div class="top-section">
        <div class="logo">🏥</div>
        <h1>Book Your Appointment</h1>
        <p>
            Healthcare Plus – Your health is our priority.
            Schedule your appointment with our medical team.
        </p>
    </div>

    <div class="form-card">

        <h2 class="form-title">Appointment Information</h2>

        <?php if ($error !== ''): ?>
            <div class="alert error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="appointment.php">

            <div class="form-grid">

                <div class="form-group full-width">
                    <label>Service</label>
                    <input
                        type="text"
                        name="service"
                        value="<?= e($service) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Full Name <span class="required">*</span></label>
                    <input
                        type="text"
                        name="name"
                        value="<?= e($name) ?>"
                        maxlength="100"
                        required
                        placeholder="Enter your full name"
                    >
                </div>

                <div class="form-group">
                    <label>Email Address <span class="required">*</span></label>
                    <input
                        type="email"
                        name="email"
                        value="<?= e($email) ?>"
                        maxlength="190"
                        required
                        placeholder="Enter your email"
                    >
                </div>

                <div class="form-group">
                    <label>Phone Number <span class="required">*</span></label>
                    <input
                        type="tel"
                        name="phone"
                        value="<?= e($phone) ?>"
                        maxlength="10"
                        pattern="[0-9]{10}"
                        required
                        placeholder="10-digit mobile number"
                    >
                </div>

                <div class="form-group">
                    <label>Department <span class="required">*</span></label>
                    <select name="department" id="department" required>
                        <option value="">Select Department</option>

                        <?php foreach ($departments as $dept => $doctors): ?>
                            <option
                                value="<?= e($dept) ?>"
                                <?= $department === $dept ? 'selected' : '' ?>
                            >
                                <?= e($dept) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Doctor <span class="required">*</span></label>
                    <select name="doctor" id="doctor" required>
                        <option value="">Select Doctor</option>

                        <?php foreach ($availableDoctors as $doc): ?>
                            <option
                                value="<?= e($doc) ?>"
                                <?= $doctor === $doc ? 'selected' : '' ?>
                            >
                                <?= e($doc) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Appointment Date <span class="required">*</span></label>
                    <input
                        type="date"
                        name="appointment_date"
                        id="appointment_date"
                        min="<?= date('Y-m-d') ?>"
                        value="<?= e($appointmentDate) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Appointment Time <span class="required">*</span></label>
                    <select name="appointment_time" required>
                        <option value="">Select Time</option>

                        <?php foreach ($timeSlots as $slot): ?>
                            <option
                                value="<?= e($slot) ?>"
                                <?= $appointmentTime === $slot ? 'selected' : '' ?>
                            >
                                <?= e($slot) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group full-width">
                    <label>Describe Your Health Problem</label>
                    <textarea
                        name="problem"
                        placeholder="Write your health problem or symptoms..."
                    ><?= e($problem) ?></textarea>
                </div>

            </div>

            <button type="submit" class="submit-btn">
                Book Appointment →
            </button>

        </form>

        <div style="text-align:center;">
            <a href="index.php" class="back-link">← Back to Home</a>
        </div>

    </div>

</div>

<script>
// Department-wise doctor selection
const departmentDoctors = <?= json_encode($departments) ?>;

const departmentSelect = document.getElementById('department');
const doctorSelect = document.getElementById('doctor');

departmentSelect.addEventListener('change', function () {

    const selectedDepartment = this.value;

    doctorSelect.innerHTML =
        '<option value="">Select Doctor</option>';

    if (departmentDoctors[selectedDepartment]) {

        departmentDoctors[selectedDepartment].forEach(function (doctor) {

            const option = document.createElement('option');

            option.value = doctor;
            option.textContent = doctor;

            doctorSelect.appendChild(option);
        });
    }
});
</script>

</body>
</html>
