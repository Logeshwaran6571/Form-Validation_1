<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validated Registration Form</title>
    <style {csp-style-nonce}>
        :root {
            --bg: #f5efe6;
            --panel: #fffaf4;
            --text: #1f2933;
            --muted: #6b7280;
            --primary: #b45309;
            --primary-soft: #fde6c8;
            --danger: #c2410c;
            --danger-soft: #ffedd5;
            --success: #166534;
            --success-soft: #dcfce7;
            --border: #e5d3b3;
            --shadow: 0 22px 60px rgba(73, 47, 19, 0.14);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Trebuchet MS", "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at top left, rgba(255, 255, 255, 0.9), transparent 30%),
                linear-gradient(135deg, #f9efe2 0%, #f5d7a1 45%, #f6f1e9 100%);
            color: var(--text);
        }

        .page {
            width: min(100%, 1100px);
            margin: 0 auto;
            padding: 32px 18px;
        }

        .hero {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 24px;
            align-items: stretch;
        }

        .intro,
        .form-card {
            background: rgba(255, 250, 244, 0.92);
            border: 1px solid rgba(181, 83, 9, 0.14);
            border-radius: 28px;
            box-shadow: var(--shadow);
        }

        .intro {
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .intro::after {
            content: "";
            position: absolute;
            inset: auto -70px -70px auto;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(180, 83, 9, 0.08);
        }

        .eyebrow {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        h1 {
            margin: 18px 0 14px;
            font-size: clamp(2rem, 4vw, 3.3rem);
            line-height: 1.05;
        }

        .intro p {
            margin: 0 0 18px;
            font-size: 1rem;
            line-height: 1.7;
            color: #364152;
        }

        .feature-list {
            display: grid;
            gap: 14px;
            margin-top: 28px;
        }

        .feature-item {
            padding: 14px 16px;
            border-left: 4px solid var(--primary);
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.8);
        }

        .feature-item strong {
            display: block;
            margin-bottom: 6px;
        }

        .form-card {
            padding: 28px;
        }

        .status {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 16px;
            font-size: 0.95rem;
        }

        .status.success {
            background: var(--success-soft);
            color: var(--success);
            border: 1px solid rgba(22, 101, 52, 0.18);
        }

        .status.error {
            background: var(--danger-soft);
            color: var(--danger);
            border: 1px solid rgba(194, 65, 12, 0.18);
        }

        form {
            display: grid;
            gap: 16px;
        }

        .field-group {
            display: grid;
            gap: 8px;
        }

        label {
            font-weight: 700;
            font-size: 0.96rem;
        }

        input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: #fff;
            color: var(--text);
            font-size: 1rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }

        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(180, 83, 9, 0.14);
            transform: translateY(-1px);
        }

        .field-group.active input {
            background: #fffdf8;
        }

        .field-group.valid input {
            border-color: #16a34a;
        }

        .field-group.invalid input {
            border-color: var(--danger);
            box-shadow: 0 0 0 4px rgba(194, 65, 12, 0.12);
        }

        .help-text,
        .error-text {
            min-height: 20px;
            font-size: 0.88rem;
        }

        .help-text {
            color: var(--muted);
        }

        .error-text {
            color: var(--danger);
        }

        .button-row {
            padding-top: 8px;
        }

        button {
            width: 100%;
            padding: 15px 18px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, #b45309 0%, #d97706 100%);
            color: #fff;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
            box-shadow: 0 18px 28px rgba(180, 83, 9, 0.24);
        }

        button:hover {
            transform: translateY(-1px);
        }

        button:active {
            transform: translateY(0);
        }

        .submitted-data {
            margin-top: 12px;
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.82);
            border: 1px solid rgba(22, 101, 52, 0.14);
        }

        .submitted-data p {
            margin: 6px 0;
        }

        @media (max-width: 860px) {
            .hero {
                grid-template-columns: 1fr;
            }

            .intro,
            .form-card {
                padding: 24px;
                border-radius: 22px;
            }
        }
    </style>
</head>
<body>
<?php
$errors = $errors ?? [];
$old = $old ?? [];
$success = $success ?? null;
$submitted = $submitted ?? [];
?>

<main class="page">
    <section class="hero">
        <div class="intro">
            <span class="eyebrow">CI4 + jQuery Form</span>
            <h1>Registration form with instant blur and focus validation.</h1>
            <p>Each field validates on <code>focus()</code> and <code>blur()</code>, and the form also validates again on submit inside CodeIgniter 4 so invalid data cannot slip through.</p>

            <div class="feature-list">
                <div class="feature-item">
                    <strong>Name and age checks</strong>
                    Only letters and spaces are allowed for the name, and age must stay in a sensible range.
                </div>
                <div class="feature-item">
                    <strong>Email, phone, and strong password rules</strong>
                    The password requires uppercase, lowercase, number, and special character.
                </div>
                <div class="feature-item">
                    <strong>Client and server validation together</strong>
                    jQuery gives instant feedback, while CI4 validates again on submit.
                </div>
            </div>
        </div>

        <div class="form-card">
            <?php if ($success): ?>
                <div class="status success">
                    <?= esc($success) ?>
                </div>
            <?php endif; ?>

            <?php if (! empty($errors)): ?>
                <div class="status error">
                    Please correct the highlighted fields and submit again.
                </div>
            <?php endif; ?>

            <form id="registrationForm" method="post" action="" novalidate>
                <?= csrf_field() ?>

                <div class="field-group <?= isset($errors['name']) ? 'invalid' : '' ?>" data-field="name">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" value="<?= esc($old['name'] ?? '') ?>">
                    <small class="help-text"></small>
                    <small class="error-text"><?= esc($errors['name'] ?? '') ?></small>
                </div>

                <div class="field-group <?= isset($errors['age']) ? 'invalid' : '' ?>" data-field="age">
                    <label for="age">Age</label>
                    <input type="number" id="age" name="age" placeholder="Enter your age" value="<?= esc($old['age'] ?? '') ?>">
                    <small class="help-text"></small>
                    <small class="error-text"><?= esc($errors['age'] ?? '') ?></small>
                </div>

                <div class="field-group <?= isset($errors['email']) ? 'invalid' : '' ?>" data-field="email">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" value="<?= esc($old['email'] ?? '') ?>">
                    <small class="help-text"></small>
                    <small class="error-text"><?= esc($errors['email'] ?? '') ?></small>
                </div>

                <div class="field-group <?= isset($errors['phone']) ? 'invalid' : '' ?>" data-field="phone">
                    <label for="phone">Phone No</label>
                    <input type="text" id="phone" name="phone" placeholder="Enter 10-digit phone number" value="<?= esc($old['phone'] ?? '') ?>" maxlength="10">
                    <small class="help-text"></small>
                    <small class="error-text"><?= esc($errors['phone'] ?? '') ?></small>
                </div>

                <div class="field-group <?= isset($errors['password']) ? 'invalid' : '' ?>" data-field="password">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a strong password">
                    <small class="help-text"></small>
                    <small class="error-text"><?= esc($errors['password'] ?? '') ?></small>
                </div>

                <div class="button-row">
                    <button type="submit">Submit Form</button>
                </div>
            </form>

            <?php if ($success && ! empty($submitted)): ?>
                <div class="submitted-data">
                    <p><strong>Name:</strong> <?= esc($submitted['name'] ?? '') ?></p>
                    <p><strong>Age:</strong> <?= esc($submitted['age'] ?? '') ?></p>
                    <p><strong>Email:</strong> <?= esc($submitted['email'] ?? '') ?></p>
                    <p><strong>Phone No:</strong> <?= esc($submitted['phone'] ?? '') ?></p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script {csp-script-nonce}>
    $(function () {
        const hints = {
            name: "Use at least 3 letters. Spaces are allowed.",
            age: "Enter a valid age between 1 and 120.",
            email: "Enter a proper email like name@example.com.",
            phone: "Use exactly 10 digits only.",
            password: "Use 8+ characters with uppercase, lowercase, number, and special character."
        };

        const validators = {
            name: function (value) {
                if (!value.trim()) {
                    return "Name is required.";
                }
                if (!/^[A-Za-z ]+$/.test(value.trim())) {
                    return "Name can contain only letters and spaces.";
                }
                if (value.trim().length < 3) {
                    return "Name must be at least 3 characters long.";
                }
                return "";
            },
            age: function (value) {
                if (!value.trim()) {
                    return "Age is required.";
                }
                const age = Number(value);
                if (!Number.isInteger(age)) {
                    return "Age must be a whole number.";
                }
                if (age < 1 || age > 120) {
                    return "Age must be between 1 and 120.";
                }
                return "";
            },
            email: function (value) {
                if (!value.trim()) {
                    return "Email is required.";
                }
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim())) {
                    return "Enter a valid email address.";
                }
                return "";
            },
            phone: function (value) {
                if (!value.trim()) {
                    return "Phone number is required.";
                }
                if (!/^\d{10}$/.test(value.trim())) {
                    return "Phone number must be exactly 10 digits.";
                }
                return "";
            },
            password: function (value) {
                if (!value) {
                    return "Password is required.";
                }
                if (value.length < 8) {
                    return "Password must be at least 8 characters long.";
                }
                if (!/[A-Z]/.test(value)) {
                    return "Add at least one uppercase letter.";
                }
                if (!/[a-z]/.test(value)) {
                    return "Add at least one lowercase letter.";
                }
                if (!/\d/.test(value)) {
                    return "Add at least one number.";
                }
                if (!/[^A-Za-z0-9]/.test(value)) {
                    return "Add at least one special character.";
                }
                return "";
            }
        };

        function getGroup(field) {
            return $('[data-field="' + field + '"]');
        }

        function setHint(field, message) {
            getGroup(field).find(".help-text").text(message || "");
        }

        function setError(field, message) {
            const group = getGroup(field);
            group.find(".error-text").text(message || "");
            group.removeClass("valid invalid");

            if (message) {
                group.addClass("invalid");
            } else if ($("#" + field).val().trim() !== "") {
                group.addClass("valid");
            }
        }

        function validateField(field) {
            const value = $("#" + field).val();
            const message = validators[field](value);
            setError(field, message);
            return message === "";
        }

        $("#name").focus(function () {
            getGroup("name").addClass("active");
            setHint("name", hints.name);
        }).blur(function () {
            getGroup("name").removeClass("active");
            validateField("name");
            setHint("name", "");
        });

        $("#age").focus(function () {
            getGroup("age").addClass("active");
            setHint("age", hints.age);
        }).blur(function () {
            getGroup("age").removeClass("active");
            validateField("age");
            setHint("age", "");
        });

        $("#email").focus(function () {
            getGroup("email").addClass("active");
            setHint("email", hints.email);
        }).blur(function () {
            getGroup("email").removeClass("active");
            validateField("email");
            setHint("email", "");
        });

        $("#phone").focus(function () {
            getGroup("phone").addClass("active");
            setHint("phone", hints.phone);
        }).blur(function () {
            getGroup("phone").removeClass("active");
            validateField("phone");
            setHint("phone", "");
        }).on("input", function () {
            this.value = this.value.replace(/\D/g, "").slice(0, 10);
        });

        $("#password").focus(function () {
            getGroup("password").addClass("active");
            setHint("password", hints.password);
        }).blur(function () {
            getGroup("password").removeClass("active");
            validateField("password");
            setHint("password", "");
        });

        $("#registrationForm").on("submit", function (event) {
            let firstInvalidField = null;
            let isValid = true;

            $.each(Object.keys(validators), function (_, field) {
                const fieldValid = validateField(field);
                if (!fieldValid && !firstInvalidField) {
                    firstInvalidField = $("#" + field);
                }
                isValid = isValid && fieldValid;
            });

            if (!isValid) {
                event.preventDefault();
                firstInvalidField.focus();
            }
        });
    });
</script>
</body>
</html>
