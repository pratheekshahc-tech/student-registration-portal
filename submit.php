<?php
/**
 * Student Registration Portal - Backend Processing & Success Page (submit.php)
 * Sanitizes and validates POST data on the server, then displays either
 * clear validation errors or a formatted, printable registration summary.
 */

// Security: Never expose raw PHP errors or server configuration to visitors
ini_set('display_errors', '0');
error_reporting(0);

date_default_timezone_set('Asia/Kolkata');

/**
 * Helper: Safely sanitize incoming text input.
 */
function sanitize_text($value)
{
    if (!is_string($value)) {
        return '';
    }
    $clean = trim($value);
    $clean = strip_tags($clean);
    return $clean;
}

/**
 * Helper: Safely escape text before outputting into HTML (prevents XSS).
 */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Allowed values for dropdown and radio validation (server-side integrity check)
$allowedGenders = ['Male', 'Female', 'Other'];
$allowedCourses = [
    'Bachelor of Engineering',
    'Bachelor of Technology',
    'Bachelor of Computer Applications',
    'Bachelor of Science',
    'Other',
];
$allowedBranches = [
    'Computer Science and Engineering',
    'Information Science and Engineering',
    'Electronics and Communication Engineering',
    'Mechanical Engineering',
    'Civil Engineering',
    'Other',
];
$allowedSemesters = ['1', '2', '3', '4', '5', '6', '7', '8'];
$allowedQualifications = ['PUC / 12th Standard', 'Diploma', 'Other'];
$allowedStates = [
    'Andhra Pradesh',
    'Arunachal Pradesh',
    'Assam',
    'Bihar',
    'Chhattisgarh',
    'Goa',
    'Gujarat',
    'Haryana',
    'Himachal Pradesh',
    'Jharkhand',
    'Karnataka',
    'Kerala',
    'Madhya Pradesh',
    'Maharashtra',
    'Manipur',
    'Meghalaya',
    'Mizoram',
    'Nagaland',
    'Odisha',
    'Punjab',
    'Rajasthan',
    'Sikkim',
    'Tamil Nadu',
    'Telangana',
    'Tripura',
    'Uttar Pradesh',
    'Uttarakhand',
    'West Bengal',
    'Andaman and Nicobar Islands',
    'Chandigarh',
    'Dadra and Nagar Haveli and Daman and Diu',
    'Delhi',
    'Jammu and Kashmir',
    'Ladakh',
    'Lakshadweep',
    'Puducherry',
];

$isPostRequest = ($_SERVER['REQUEST_METHOD'] === 'POST');
$errors = [];
$data = [];

if (!$isPostRequest) {
    http_response_code(405);
    $errors[] = 'Invalid request method. Please submit the application using the registration form.';
} else {
    // Retrieve and sanitize all submitted POST values
    $data = [
        'full_name'          => sanitize_text($_POST['full_name'] ?? ''),
        'dob'                => sanitize_text($_POST['dob'] ?? ''),
        'gender'             => sanitize_text($_POST['gender'] ?? ''),
        'email'              => trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL)),
        'mobile'             => sanitize_text($_POST['mobile'] ?? ''),
        'father_name'        => sanitize_text($_POST['father_name'] ?? ''),
        'mother_name'        => sanitize_text($_POST['mother_name'] ?? ''),
        'student_id'         => sanitize_text($_POST['student_id'] ?? ''),
        'course'             => sanitize_text($_POST['course'] ?? ''),
        'branch'             => sanitize_text($_POST['branch'] ?? ''),
        'college_name'       => sanitize_text($_POST['college_name'] ?? ''),
        'university_name'    => sanitize_text($_POST['university_name'] ?? ''),
        'semester'           => sanitize_text($_POST['semester'] ?? ''),
        'prev_qualification' => sanitize_text($_POST['prev_qualification'] ?? ''),
        'address'            => sanitize_text($_POST['address'] ?? ''),
        'city'               => sanitize_text($_POST['city'] ?? ''),
        'state'              => sanitize_text($_POST['state'] ?? ''),
        'pin_code'           => sanitize_text($_POST['pin_code'] ?? ''),
        'confirm'            => isset($_POST['confirm']) ? sanitize_text($_POST['confirm']) : '',
    ];

    // --- Section A: Personal Information Validation ---
    if ($data['full_name'] === '' || strlen($data['full_name']) < 2) {
        $errors[] = 'Full Name is required (at least 2 characters).';
    }

    if ($data['dob'] === '') {
        $errors[] = 'Date of Birth is required.';
    } else {
        $dobObj = DateTime::createFromFormat('Y-m-d', $data['dob']);
        $today = new DateTime('today');
        if (!$dobObj || $dobObj->format('Y-m-d') !== $data['dob']) {
            $errors[] = 'Please enter a valid Date of Birth.';
        } elseif ($dobObj > $today) {
            $errors[] = 'Date of Birth cannot be a future date.';
        }
    }

    if (!in_array($data['gender'], $allowedGenders, true)) {
        $errors[] = 'Please select a valid Gender option.';
    }

    if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid Email Address.';
    }

    if (!preg_match('/^[0-9]{10}$/', $data['mobile'])) {
        $errors[] = 'Mobile Number must contain exactly 10 digits.';
    }

    if ($data['father_name'] === '' || strlen($data['father_name']) < 2) {
        $errors[] = "Father's Name is required.";
    }

    if ($data['mother_name'] === '' || strlen($data['mother_name']) < 2) {
        $errors[] = "Mother's Name is required.";
    }

    // --- Section B: Academic Information Validation ---
    if (!in_array($data['course'], $allowedCourses, true)) {
        $errors[] = 'Please select a valid Course.';
    }

    if (!in_array($data['branch'], $allowedBranches, true)) {
        $errors[] = 'Please select a valid Branch / Department.';
    }

    if ($data['college_name'] === '') {
        $errors[] = 'College Name is required.';
    }

    if ($data['university_name'] === '') {
        $errors[] = 'University Name is required.';
    }

    if (!in_array($data['semester'], $allowedSemesters, true)) {
        $errors[] = 'Please select a valid Current Semester (1 to 8).';
    }

    if (!in_array($data['prev_qualification'], $allowedQualifications, true)) {
        $errors[] = 'Please select a valid Previous Qualification.';
    }

    // --- Section C: Address Information Validation ---
    if ($data['address'] === '' || strlen($data['address']) < 5) {
        $errors[] = 'Full Address is required.';
    }

    if ($data['city'] === '') {
        $errors[] = 'City is required.';
    }

    if (!in_array($data['state'], $allowedStates, true)) {
        $errors[] = 'Please select a valid State.';
    }

    if (!preg_match('/^[0-9]{6}$/', $data['pin_code'])) {
        $errors[] = 'PIN Code must contain exactly 6 digits.';
    }

    // --- Section D: Confirmation Checkbox Validation ---
    if ($data['confirm'] !== 'yes') {
        $errors[] = 'You must check the confirmation box before submitting the application.';
    }

    if (!empty($errors)) {
        http_response_code(400);
    }
}

$isSuccess = ($isPostRequest && empty($errors));
$formattedDob = '';
if ($isSuccess) {
    $dobObj = DateTime::createFromFormat('Y-m-d', $data['dob']);
    $formattedDob = $dobObj ? $dobObj->format('d F Y') : $data['dob'];
}
$submittedAt = date('d F Y, h:i A');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Application submission status for the Student Registration Portal.">
    <title><?php echo $isSuccess ? 'Registration Successful' : 'Submission Error'; ?> - Student Registration Portal</title>
    <link rel="stylesheet" href="style.css">
    <!-- Official jQuery Library CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
    <script src="script.js" defer></script>
</head>
<body>
    <!-- Top Header -->
    <header class="site-header no-print">
        <div class="container header-content">
            <div class="institution-bar">
                <span class="institution-badge">Academic Portal</span>
                <span class="institution-name">[College / Institution Name]</span>
            </div>
            <div class="header-title-group">
                <h1>STUDENT REGISTRATION PORTAL</h1>
                <p class="subtitle">Online Student Application Form</p>
            </div>
        </div>
    </header>

    <main class="container page-content">
        <?php if (!$isSuccess): ?>
            <!-- Validation Error View -->
            <section class="form-card result-card error-card" aria-labelledby="error-heading">
                <div class="status-icon status-icon-error" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="15" y1="9" x2="9" y2="15"></line>
                        <line x1="9" y1="9" x2="15" y2="15"></line>
                    </svg>
                </div>

                <h2 id="error-heading" class="result-title error-title">Submission Failed</h2>
                <p class="result-subtitle">Please correct the following issue(s) and submit the form again.</p>

                <div class="alert alert-error" role="alert">
                    <ul class="error-list">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="button-row centered no-print">
                    <a href="index.php" class="btn btn-primary">Back to Registration</a>
                </div>
            </section>
        <?php else: ?>
            <!-- Success View -->
            <article class="form-card result-card success-card" aria-labelledby="success-heading">
                <div class="success-banner">
                    <div class="status-icon status-icon-success" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                    <h2 id="success-heading" class="result-title success-title">REGISTRATION SUCCESSFUL!</h2>
                    <p class="result-subtitle">Your application has been submitted successfully.</p>
                    <p class="submission-meta">Submitted on: <strong><?php echo e($submittedAt); ?> IST</strong></p>
                </div>

                <!-- Summary: Personal Information -->
                <section class="summary-section" aria-labelledby="summary-personal">
                    <h3 id="summary-personal" class="summary-heading">Personal Information</h3>
                    <div class="summary-grid">
                        <div class="summary-item">
                            <span class="summary-label">Full Name</span>
                            <span class="summary-value"><?php echo e($data['full_name']); ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Date of Birth</span>
                            <span class="summary-value"><?php echo e($formattedDob); ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Gender</span>
                            <span class="summary-value"><?php echo e($data['gender']); ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Email Address</span>
                            <span class="summary-value"><?php echo e($data['email']); ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Mobile Number</span>
                            <span class="summary-value"><?php echo e($data['mobile']); ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Father's Name</span>
                            <span class="summary-value"><?php echo e($data['father_name']); ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Mother's Name</span>
                            <span class="summary-value"><?php echo e($data['mother_name']); ?></span>
                        </div>
                    </div>
                </section>

                <!-- Summary: Academic Information -->
                <section class="summary-section" aria-labelledby="summary-academic">
                    <h3 id="summary-academic" class="summary-heading">Academic Information</h3>
                    <div class="summary-grid">
                        <div class="summary-item">
                            <span class="summary-label">Student ID / Application Number</span>
                            <span class="summary-value">
                                <?php echo $data['student_id'] !== '' ? e($data['student_id']) : 'Not Provided'; ?>
                            </span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Course</span>
                            <span class="summary-value"><?php echo e($data['course']); ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Branch / Department</span>
                            <span class="summary-value"><?php echo e($data['branch']); ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">College Name</span>
                            <span class="summary-value"><?php echo e($data['college_name']); ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">University Name</span>
                            <span class="summary-value"><?php echo e($data['university_name']); ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Current Semester</span>
                            <span class="summary-value">Semester <?php echo e($data['semester']); ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Previous Qualification</span>
                            <span class="summary-value"><?php echo e($data['prev_qualification']); ?></span>
                        </div>
                    </div>
                </section>

                <!-- Summary: Address Information -->
                <section class="summary-section" aria-labelledby="summary-address">
                    <h3 id="summary-address" class="summary-heading">Address Information</h3>
                    <div class="summary-grid">
                        <div class="summary-item field-full">
                            <span class="summary-label">Full Address</span>
                            <span class="summary-value"><?php echo nl2br(e($data['address'])); ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">City</span>
                            <span class="summary-value"><?php echo e($data['city']); ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">State</span>
                            <span class="summary-value"><?php echo e($data['state']); ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">PIN Code</span>
                            <span class="summary-value"><?php echo e($data['pin_code']); ?></span>
                        </div>
                    </div>
                </section>

                <div class="confirmation-note">
                    <strong>Declaration Confirmed:</strong>
                    I hereby confirm that all the information provided above is correct to the best of my knowledge.
                </div>

                <!-- Action Buttons -->
                <div class="button-row centered no-print">
                    <button type="button" id="print-btn" class="btn btn-primary">
                        Print Application
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        Back to Registration
                    </a>
                </div>
            </article>
        <?php endif; ?>
    </main>

    <footer class="site-footer no-print">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Student Registration Portal &bull; College Programming Assignment</p>
        </div>
    </footer>
</body>
</html>
