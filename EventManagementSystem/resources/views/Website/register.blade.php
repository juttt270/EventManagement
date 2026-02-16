<!-- Bootstrap 5 CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
    crossorigin="anonymous">
<style>
    :root {
        --primary-color: #2f3138;
        --secondary-color: #fff;
        --black: #000000;
        --white: #ffffff;
        --gray: #efefef;
        --gray-2: #757575;
    }

    * {
        font-family: 'Poppins', sans-serif;
    }

    html,
    body {
        height: 100vh;
        margin: 0;
        padding: 0;
    }

    body::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        z-index: 0;
        background: linear-gradient(135deg, #2f3138 60%, #23242a 100%);
    }

    .container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        z-index: 1;
    }

    .form-wrapper {
        width: 100%;
        max-width: 28rem;
        margin: auto;
    }

    .form {
        padding: 2.5rem 2rem 2rem 2rem;
        background: rgba(47, 49, 56, 0.35);
        border-radius: 1.25rem;
        border: 1.5px solid rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        box-shadow: none;
        position: relative;
        transition: background 0.3s;
    }

    .input-group {
        position: relative;
        width: 100%;
        margin: 1rem 0;
    }

    .input-group i {
        position: absolute;
        top: 50%;
        left: 1rem;
        transform: translateY(-50%);
        font-size: 1.4rem;
        color: #f82249;
        opacity: 0.8;
    }

    .input-group input,
    .input-group select {
        width: 100%;
        padding: 0.85rem 2.8rem;
        font-size: 1rem;
        background: rgba(255, 255, 255, 0.18);
        border-radius: 0.7rem;
        border: 1.5px solid rgba(255, 255, 255, 0.25);
        outline: none;
        color: #fff;
        transition: border 0.2s, background 0.2s;
        box-shadow: none;
    }
 
    .input-group select:focus {
        background: #2f3138;
        color: #fff;
    }
    .input-group select option {
        background: #2f3138;
        color: #fff;
    }

    .input-group input:focus,
    .input-group select:focus {
        border: 1.5px solid #f82249;
        background: rgba(255, 255, 255, 0.28);
        color: #fff;
    }

    .form button {
        cursor: pointer;
        width: 100%;
        padding: 0.7rem 0;
        border-radius: 0.7rem;
        border: none;
        background: linear-gradient(90deg, #f82249 60%, #2f3138 100%);
        color: #fff;
        font-size: 1.15rem;
        font-weight: 600;
        letter-spacing: 1px;
        margin-top: 0.5rem;
        box-shadow: 0 2px 8px 0 rgba(248, 34, 73, 0.10);
        transition: background 0.2s, box-shadow 0.2s;
    }

    .form button:hover {
        background: linear-gradient(90deg, #2f3138 0%, #f82249 100%);
        box-shadow: 0 4px 16px 0 rgba(248, 34, 73, 0.18);
    }

    .form p {
        margin: 1.1rem 0 0.2rem 0;
        font-size: 0.93rem;
        color: #fff;
        text-align: center;
        letter-spacing: 0.2px;
    }

    .form p a {
        color: #f82249;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s;
    }

    .form p a:hover {
        color: #fff;
        text-decoration: underline;
    }

    .form p b {
        color: #f82249;
        font-weight: 500;
        letter-spacing: 0.2px;
    }

    .text-danger {
        color: #dc3545 !important;
    }

    .text-success {
        color: #28a745 !important;
    }
</style>

<div class="container">
    <div class="form-wrapper">
        @if (Session::has('success'))
            <p class="text-success">{{ Session::get('success') }}</p>
        @endif
        <form action="/registerUser" method="post" class="form" id="registerForm">
            @csrf
            @if (Session::has('fail'))
                <p class="text-danger">{{ Session::get('fail') }}</p>
            @endif
            <div class="input-group">
                <i class='bx bxs-user'></i>
                <input type="text" placeholder="Username" name="name" value="{{ old('name') }}" id="name">
            </div>
            <span class="text-danger" id="nameError"></span>
            @error('name')
                <span class="text-danger">{{ $message }}</span>
            @enderror

            <div class="input-group">
                <i class='bx bx-mail-send'></i>
                <input type="email" placeholder="Email" name="email" value="{{ old('email') }}" id="email">
            </div>
            <span class="text-danger" id="emailError"></span>
            @error('email')
                <span class="text-danger">{{ $message }}</span>
            @enderror

            <div class="input-group">
                <i class='bx bxs-school'></i>
                <select name="department" class="form-select" id="department">
                    <option value="">Select Department</option>
                    <option value="CS" {{ old('department') == 'CS' ? 'selected' : '' }}>Computer Science</option>
                    <option value="IT" {{ old('department') == 'IT' ? 'selected' : '' }}>Information Technology
                    </option>
                    <option value="SE" {{ old('department') == 'SE' ? 'selected' : '' }}>Software Engineering
                    </option>
                </select>
            </div>
            <span class="text-danger" id="deptError"></span>
            @error('department')
                <span class="text-danger">{{ $message }}</span>
            @enderror

            <div class="input-group">
                <i class='bx bx-enrollment-id'></i>
                <input type="text" placeholder="Enrollment ID" name="enrollment_id"
                    value="{{ old('enrollment_id') }}" id="enrollment_id">
            </div>
            <span class="text-danger" id="enrollError"></span>
            @error('enrollment_id')
                <span class="text-danger">{{ $message }}</span>
            @enderror

            <div class="input-group">
                <i class='bx bxs-lock-alt'></i>
                <input type="password" placeholder="Password" name="password" id="password">
            </div>
            <span class="text-danger" id="passwordError"></span>
            @error('password')
                <span class="text-danger">{{ $message }}</span>
            @enderror

            <div class="input-group">
                <i class='bx bxs-lock-alt'></i>
                <input type="password" placeholder="Confirm password" name="password_confirmation" id="confirmPassword">
            </div>
            <span class="text-danger" id="confirmError"></span>
            @error('password_confirmation')
                <span class="text-danger">{{ $message }}</span>
            @enderror

            <button type="submit">Register</button>
            <p>
                <span>Already have an account?</span>
                <a href="{{ route('website.login') }}" class="text-primary">Sign in here</a>
            </p>
        </form>
    </div>
</div>

<script>
    document.getElementById("registerForm").addEventListener("submit", function (e) {
        let isValid = true;

        // Clear JS errors only (not server errors)
        document.getElementById("nameError").innerText = "";
        document.getElementById("emailError").innerText = "";
        document.getElementById("deptError").innerText = "";
        document.getElementById("enrollError").innerText = "";
        document.getElementById("passwordError").innerText = "";
        document.getElementById("confirmError").innerText = "";

        // Name validation
        let name = document.getElementById("name").value.trim();
        if (!/^[A-Za-z]+$/.test(name)) {
            document.getElementById("nameError").innerText = "Username should only contain alphabets.";
            isValid = false;
        }
        if (/^(.)\1+$/.test(name)) {
            document.getElementById("nameError").innerText = "Username cannot be all same letters.";
            isValid = false;
        }

        // Email validation
        let email = document.getElementById("email").value.trim();
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            document.getElementById("emailError").innerText = "Invalid email format.";
            isValid = false;
        }

        // Department validation
        let department = document.getElementById("department").value;
        if (department === "") {
            document.getElementById("deptError").innerText = "Please select a department.";
            isValid = false;
        }

        // Enrollment ID validation
        let enrollment_id = document.getElementById("enrollment_id").value.trim();
        if (enrollment_id.length < 3) {
            document.getElementById("enrollError").innerText = "Enrollment ID must be at least 3 characters.";
            isValid = false;
        }

        // Password validation
        let password = document.getElementById("password").value;
        let passwordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{6,}$/;
        if (!passwordPattern.test(password)) {
            document.getElementById("passwordError").innerText =
                "Password must contain 1 uppercase, 1 lowercase, 1 number, and 1 special character.";
            isValid = false;
        }

        // Confirm password validation
        let confirmPassword = document.getElementById("confirmPassword").value;
        if (password !== confirmPassword) {
            document.getElementById("confirmError").innerText = "Passwords do not match.";
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
        }
    });
</script>