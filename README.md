# Student Registration Portal – Online Application Form

A responsive, full-stack **Student Registration Portal** built with **HTML5, CSS3, JavaScript, jQuery, and PHP** for a college Programming Assignment (5 marks).

> **Important:** Because this project uses **PHP** for backend form processing, it must be hosted on a PHP-compatible server (such as **InfinityFree**). **GitHub Pages cannot execute PHP.**

## Aim

To design and develop a secure, user-friendly, responsive online Student Registration Portal that collects student personal, academic, and address details, validates them on both client and server sides, and displays the submitted information on a printable confirmation page.

## Objectives

- Build a clean, responsive multi-section HTML5 application form (`index.php`).
- Style the interface using CSS3 Grid, cards, subtle shadows, focus effects, and a print stylesheet (`style.css`).
- Add interactive animations and client-side validation using JavaScript and jQuery (`script.js`).
- Process, sanitize, and validate submitted `POST` data using PHP (`submit.php`).
- Protect output against Cross-Site Scripting (XSS) using `htmlspecialchars()`.
- Deploy the application on a PHP-supported cloud hosting provider (InfinityFree).

## Technologies Used

- **Frontend:** HTML5, CSS3, JavaScript, jQuery 3.7.1 (official CDN)
- **Backend:** PHP (no database required)
- **Hosting:** InfinityFree (or any free PHP-compatible hosting)

## Project File Structure

```text
student-registration-portal/
├── index.php      # Student registration form (4 sections)
├── submit.php     # PHP POST processing, validation & printable success page
├── style.css      # Responsive styling + @media print stylesheet
├── script.js      # jQuery animations, client-side validation, reset & print
└── README.md      # Project documentation & hosting instructions
```

## Application Features

- **Section A – Personal Information:** Full Name, Date of Birth, Gender (radio buttons), Email Address, Mobile Number (exact 10 digits), Father's Name, Mother's Name.
- **Section B – Academic Information:** Student ID (optional), Course, Branch / Department, College Name, University Name, Current Semester (1–8), Previous Qualification.
- **Section C – Address Information:** Full Address, City, State, PIN Code (exact 6 digits).
- **Section D – Confirmation:** Required declaration checkbox, Submit Application (`POST` to `submit.php`), and Reset Form buttons.
- **Dual Validation:** Client-side jQuery validation **plus** mandatory server-side PHP validation (`filter_var()`, regex checks, allow-list checks for dropdowns/radios, future-date prevention).
- **Security:** `POST` method only, `htmlspecialchars()` escaping on all output, `strip_tags()` sanitization, and suppressed raw PHP error output.
- **jQuery Effects:** Page fade-in, staggered section reveal, button hover effects, input focus highlighting, smooth error display, and submit confirmation dialog.
- **Printable Confirmation Page:** Clean green success checkmark, organized summary sections, `window.print()` button with A4 `@media print` styling, and Back to Registration button.

## How to Run Locally

### Option 1: Using PHP Built-in Server (Quickest)
1. Install PHP (if not already installed).
2. Open PowerShell inside `student-registration-portal/`:
   ```powershell
   php -S localhost:8000
   ```
3. Open **http://localhost:8000** in your browser.

### Option 2: Using XAMPP
1. Install XAMPP and start **Apache** from the XAMPP Control Panel.
2. Copy the `student-registration-portal` folder into `C:\xampp\htdocs\`.
3. Open **http://localhost/student-registration-portal/** in your browser.

## How to Host Online on InfinityFree

1. Visit **https://www.infinityfree.com/** and create a free account.
2. Create a new **Free Hosting Account** and choose a free subdomain (e.g., `student-portal.infinityfreeapp.com`).
3. Open the **File Manager** (or connect via FTP using the provided credentials).
4. Open the **`htdocs/`** (or `public_html/`) directory.
5. Upload **all files inside `student-registration-portal/`** directly into that folder so `index.php` sits directly at the web root:
   - `index.php`
   - `submit.php`
   - `style.css`
   - `script.js`
   - `README.md`
6. Open your assigned public URL and test all form submissions, validation errors, and Print Application functionality.

## Live Website URL

- **Live URL:** `[Add your InfinityFree URL after deployment]`
- **GitHub Source Repo (optional):** `[Add GitHub repo URL if uploaded]`

## Functional Test Cases Covered

1. Valid submission → Displays `REGISTRATION SUCCESSFUL!` with all entered values.
2. Empty required fields → Displays clear error messages.
3. Invalid email address → Rejected by both jQuery and PHP `filter_var()`.
4. Mobile number < 10 digits → Rejected with mobile validation error.
5. Mobile number > 10 digits → Blocked by `maxlength="10"` and rejected by PHP regex.
6. Unchecked confirmation box → Submission blocked with error message.
7. Invalid PIN code → Rejected unless exactly 6 digits.
8. Reset button → Clears all fields and validation messages.
9. Print Application → Opens browser print dialog (`window.print()`) with A4 print CSS.
10. Mobile viewport → Single-column responsive layout with no horizontal overflow.
