<?php
/**
 * Student Registration Portal - Registration Form (index.php)
 * College Programming Assignment
 * Collects Personal, Academic, and Address details and posts to submit.php.
 */

// Do not expose raw PHP errors or server details to visitors
ini_set('display_errors', '0');
error_reporting(0);

// Dropdown option lists
$courses = [
    'Bachelor of Engineering',
    'Bachelor of Technology',
    'Bachelor of Computer Applications',
    'Bachelor of Science',
    'Other',
];

$branches = [
    'Computer Science and Engineering',
    'Information Science and Engineering',
    'Electronics and Communication Engineering',
    'Mechanical Engineering',
    'Civil Engineering',
    'Other',
];

$qualifications = [
    'PUC / 12th Standard',
    'Diploma',
    'Other',
];

$indianStates = [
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Online Student Registration Portal application form built with HTML5, CSS3, JavaScript, jQuery, and PHP.">
    <title>Student Registration Portal - Online Application Form</title>
    <link rel="stylesheet" href="style.css">
    <!-- Official jQuery Library CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
    <script src="script.js" defer></script>
</head>
<body>
    <!-- Top Header / Navigation Section -->
    <header class="site-header">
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

    <!-- Main Form Area -->
    <main class="container page-content">
        <div class="form-wrapper">
            <p class="form-intro">
                Please fill in all required fields marked with
                <span class="required-star" aria-hidden="true">*</span>
                <span class="sr-only">an asterisk</span>
                carefully before submitting your application.
            </p>

            <!-- Client-side Validation Error Summary (hidden by default) -->
            <div id="form-error-summary" class="alert alert-error" role="alert" aria-live="polite" style="display: none;"></div>

            <!-- Registration Form submitting via POST to submit.php -->
            <form id="registration-form" action="submit.php" method="POST" novalidate>

                <!-- SECTION A: PERSONAL INFORMATION -->
                <section class="form-card form-section" aria-labelledby="section-personal">
                    <div class="section-header">
                        <span class="section-badge">Section A</span>
                        <h2 id="section-personal">Personal Information</h2>
                    </div>

                    <div class="form-grid">
                        <!-- 1. Full Name -->
                        <div class="form-group">
                            <label for="full_name">Full Name <span class="required-star">*</span></label>
                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                placeholder="Enter your full name"
                                maxlength="100"
                                autocomplete="name"
                                required
                            >
                            <span class="field-error" id="error-full_name"></span>
                        </div>

                        <!-- 2. Date of Birth -->
                        <div class="form-group">
                            <label for="dob">Date of Birth <span class="required-star">*</span></label>
                            <input
                                type="date"
                                id="dob"
                                name="dob"
                                max="<?php echo date('Y-m-d'); ?>"
                                required
                            >
                            <span class="field-error" id="error-dob"></span>
                        </div>

                        <!-- 3. Gender -->
                        <div class="form-group field-full">
                            <fieldset class="radio-fieldset">
                                <legend>Gender <span class="required-star">*</span></legend>
                                <div class="radio-group">
                                    <label class="option-pill" for="gender_male">
                                        <input type="radio" id="gender_male" name="gender" value="Male" required>
                                        <span>Male</span>
                                    </label>
                                    <label class="option-pill" for="gender_female">
                                        <input type="radio" id="gender_female" name="gender" value="Female" required>
                                        <span>Female</span>
                                    </label>
                                    <label class="option-pill" for="gender_other">
                                        <input type="radio" id="gender_other" name="gender" value="Other" required>
                                        <span>Other</span>
                                    </label>
                                </div>
                            </fieldset>
                            <span class="field-error" id="error-gender"></span>
                        </div>

                        <!-- 4. Email Address -->
                        <div class="form-group">
                            <label for="email">Email Address <span class="required-star">*</span></label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="student@example.com"
                                maxlength="120"
                                autocomplete="email"
                                required
                            >
                            <span class="field-error" id="error-email"></span>
                        </div>

                        <!-- 5. Mobile Number -->
                        <div class="form-group">
                            <label for="mobile">Mobile Number <span class="required-star">*</span></label>
                            <input
                                type="tel"
                                id="mobile"
                                name="mobile"
                                placeholder="10-digit mobile number"
                                maxlength="10"
                                pattern="[0-9]{10}"
                                inputmode="numeric"
                                autocomplete="tel"
                                required
                            >
                            <span class="field-hint">Enter exactly 10 digits (numbers only).</span>
                            <span class="field-error" id="error-mobile"></span>
                        </div>

                        <!-- 6. Father's Name -->
                        <div class="form-group">
                            <label for="father_name">Father's Name <span class="required-star">*</span></label>
                            <input
                                type="text"
                                id="father_name"
                                name="father_name"
                                placeholder="Enter father's full name"
                                maxlength="100"
                                required
                            >
                            <span class="field-error" id="error-father_name"></span>
                        </div>

                        <!-- 7. Mother's Name -->
                        <div class="form-group">
                            <label for="mother_name">Mother's Name <span class="required-star">*</span></label>
                            <input
                                type="text"
                                id="mother_name"
                                name="mother_name"
                                placeholder="Enter mother's full name"
                                maxlength="100"
                                required
                            >
                            <span class="field-error" id="error-mother_name"></span>
                        </div>
                    </div>
                </section>

                <!-- SECTION B: ACADEMIC INFORMATION -->
                <section class="form-card form-section" aria-labelledby="section-academic">
                    <div class="section-header">
                        <span class="section-badge">Section B</span>
                        <h2 id="section-academic">Academic Information</h2>
                    </div>

                    <div class="form-grid">
                        <!-- 1. Student ID / Application Number (Optional) -->
                        <div class="form-group">
                            <label for="student_id">Student ID / Application Number <span class="optional-tag">(Optional)</span></label>
                            <input
                                type="text"
                                id="student_id"
                                name="student_id"
                                placeholder="e.g., APP2026001"
                                maxlength="40"
                            >
                            <span class="field-error" id="error-student_id"></span>
                        </div>

                        <!-- 2. Course -->
                        <div class="form-group">
                            <label for="course">Course <span class="required-star">*</span></label>
                            <select id="course" name="course" required>
                                <option value="">-- Select Course --</option>
                                <?php foreach ($courses as $course): ?>
                                    <option value="<?php echo htmlspecialchars($course, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($course, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error" id="error-course"></span>
                        </div>

                        <!-- 3. Branch / Department -->
                        <div class="form-group">
                            <label for="branch">Branch / Department <span class="required-star">*</span></label>
                            <select id="branch" name="branch" required>
                                <option value="">-- Select Branch / Department --</option>
                                <?php foreach ($branches as $branch): ?>
                                    <option value="<?php echo htmlspecialchars($branch, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($branch, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error" id="error-branch"></span>
                        </div>

                        <!-- 4. College Name -->
                        <div class="form-group">
                            <label for="college_name">College Name <span class="required-star">*</span></label>
                            <input
                                type="text"
                                id="college_name"
                                name="college_name"
                                placeholder="Enter your college name"
                                maxlength="150"
                                required
                            >
                            <span class="field-error" id="error-college_name"></span>
                        </div>

                        <!-- 5. University Name -->
                        <div class="form-group">
                            <label for="university_name">University Name <span class="required-star">*</span></label>
                            <input
                                type="text"
                                id="university_name"
                                name="university_name"
                                placeholder="Enter your university name"
                                maxlength="150"
                                required
                            >
                            <span class="field-error" id="error-university_name"></span>
                        </div>

                        <!-- 6. Current Semester -->
                        <div class="form-group">
                            <label for="semester">Current Semester <span class="required-star">*</span></label>
                            <select id="semester" name="semester" required>
                                <option value="">-- Select Semester --</option>
                                <?php for ($sem = 1; $sem <= 8; $sem++): ?>
                                    <option value="<?php echo $sem; ?>">Semester <?php echo $sem; ?></option>
                                <?php endfor; ?>
                            </select>
                            <span class="field-error" id="error-semester"></span>
                        </div>

                        <!-- 7. Previous Qualification -->
                        <div class="form-group">
                            <label for="prev_qualification">Previous Qualification <span class="required-star">*</span></label>
                            <select id="prev_qualification" name="prev_qualification" required>
                                <option value="">-- Select Qualification --</option>
                                <?php foreach ($qualifications as $qualification): ?>
                                    <option value="<?php echo htmlspecialchars($qualification, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($qualification, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error" id="error-prev_qualification"></span>
                        </div>
                    </div>
                </section>

                <!-- SECTION C: ADDRESS INFORMATION -->
                <section class="form-card form-section" aria-labelledby="section-address">
                    <div class="section-header">
                        <span class="section-badge">Section C</span>
                        <h2 id="section-address">Address Information</h2>
                    </div>

                    <div class="form-grid">
                        <!-- 1. Full Address -->
                        <div class="form-group field-full">
                            <label for="address">Full Address <span class="required-star">*</span></label>
                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                placeholder="House / Flat No., Street, Area, Landmark"
                                maxlength="400"
                                required
                            ></textarea>
                            <span class="field-error" id="error-address"></span>
                        </div>

                        <!-- 2. City -->
                        <div class="form-group">
                            <label for="city">City <span class="required-star">*</span></label>
                            <input
                                type="text"
                                id="city"
                                name="city"
                                placeholder="Enter city"
                                maxlength="80"
                                autocomplete="address-level2"
                                required
                            >
                            <span class="field-error" id="error-city"></span>
                        </div>

                        <!-- 3. State -->
                        <div class="form-group">
                            <label for="state">State <span class="required-star">*</span></label>
                            <select id="state" name="state" required>
                                <option value="">-- Select State --</option>
                                <?php foreach ($indianStates as $state): ?>
                                    <option value="<?php echo htmlspecialchars($state, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($state, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error" id="error-state"></span>
                        </div>

                        <!-- 4. PIN Code -->
                        <div class="form-group">
                            <label for="pin_code">PIN Code <span class="required-star">*</span></label>
                            <input
                                type="text"
                                id="pin_code"
                                name="pin_code"
                                placeholder="6-digit PIN code"
                                maxlength="6"
                                pattern="[0-9]{6}"
                                inputmode="numeric"
                                autocomplete="postal-code"
                                required
                            >
                            <span class="field-hint">Enter exactly 6 digits.</span>
                            <span class="field-error" id="error-pin_code"></span>
                        </div>
                    </div>
                </section>

                <!-- SECTION D: CONFIRMATION -->
                <section class="form-card form-section" aria-labelledby="section-confirmation">
                    <div class="section-header">
                        <span class="section-badge">Section D</span>
                        <h2 id="section-confirmation">Confirmation</h2>
                    </div>

                    <div class="confirmation-box">
                        <label class="checkbox-label" for="confirm">
                            <input type="checkbox" id="confirm" name="confirm" value="yes" required>
                            <span>I hereby confirm that all the information provided above is correct to the best of my knowledge.</span>
                        </label>
                        <span class="field-error" id="error-confirm"></span>
                    </div>

                    <div class="button-row">
                        <button type="submit" id="submit-btn" class="btn btn-primary">
                            Submit Application
                        </button>
                        <button type="reset" id="reset-btn" class="btn btn-secondary">
                            Reset Form
                        </button>
                    </div>
                </section>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Student Registration Portal &bull; College Programming Assignment</p>
        </div>
    </footer>
</body>
</html>
