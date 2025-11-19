<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up - SEWAQU</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #3b82f6;
      --primary-dark: #1d4ed8;
      --secondary: #6b7280;
      --success: #10b981;
      --danger: #ef4444;
      --warning: #f59e0b;
      --light: #f8fafc;
      --dark: #1f2937;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #fff;
      background: #000 url('{{ asset('assets/img/bg2.jpg') }}') no-repeat center center fixed;
      background-size: cover;
      position: relative;
      padding: 20px;
    }

    /* Background Shapes */
    .bg-shape {
      position: fixed;
      width: 400px;
      height: 400px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.15);
      filter: blur(100px);
      z-index: 0;
    }

    .bg-shape:nth-child(1) {
      top: -80px;
      left: -80px;
    }

    .bg-shape:nth-child(2) {
      bottom: -80px;
      right: -80px;
    }

    .signup-container {
      width: 100%;
      max-width: 600px;
      padding: 30px;
      position: relative;
      z-index: 2;
      margin: auto;
    }

    .signup-card {
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(25px);
      border-radius: 20px;
      padding: 3rem;
      text-align: center;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
      border: 1px solid rgba(255, 255, 255, 0.15);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .signup-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
    }

    .logo-section {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      margin-bottom: 25px;
    }

    .logo-section img {
      width: 50px;
      height: auto;
      filter: brightness(0) invert(1);
    }

    .logo-section h1 {
      font-size: 28px;
      font-weight: 700;
      color: white;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .signup-header {
      margin-bottom: 30px;
    }

    .signup-header h2 {
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 8px;
      color: #e2e8f0;
      text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
    }

    .signup-header p {
      font-size: 14px;
      color: rgba(255, 255, 255, 0.8);
    }

    .form-row {
      display: flex;
      gap: 20px;
      margin-bottom: 15px;
    }

    .form-group {
      flex: 1;
      text-align: left;
    }

    .form-label {
      display: block;
      margin-bottom: 8px;
      font-size: 14px;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.9);
    }

    .input-with-icon {
      position: relative;
      margin-bottom: 15px;
    }

    .input-with-icon i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: rgba(255, 255, 255, 0.7);
      font-size: 16px;
      z-index: 2;
    }

    .signup-card input {
      width: 100%;
      padding: 14px 15px 14px 45px;
      border: 2px solid rgba(255, 255, 255, 0.2);
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.1);
      color: #fff;
      font-size: 15px;
      transition: all 0.3s;
      backdrop-filter: blur(10px);
    }

    .signup-card input:focus {
      border-color: var(--primary);
      outline: none;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
      background: rgba(255, 255, 255, 0.15);
    }

    .signup-card input::placeholder {
      color: rgba(255, 255, 255, 0.5);
    }

    .password-toggle {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: rgba(255, 255, 255, 0.7);
      cursor: pointer;
      font-size: 14px;
      z-index: 2;
      transition: color 0.3s ease;
    }

    .password-toggle:hover {
      color: white;
    }

    .password-strength {
      font-size: 13px;
      text-align: left;
      margin-top: -5px;
      margin-bottom: 15px;
      height: 18px;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .strength-weak {
      color: var(--danger);
    }

    .strength-medium {
      color: var(--warning);
    }

    .strength-strong {
      color: var(--success);
    }

    .strength-meter {
      height: 4px;
      border-radius: 2px;
      background: rgba(255, 255, 255, 0.2);
      margin-top: 5px;
      overflow: hidden;
      margin-bottom: 15px;
    }

    .strength-meter-fill {
      height: 100%;
      width: 0%;
      transition: all 0.3s ease;
      border-radius: 2px;
    }

    .meter-weak {
      background: var(--danger);
      width: 33%;
    }

    .meter-medium {
      background: var(--warning);
      width: 66%;
    }

    .meter-strong {
      background: var(--success);
      width: 100%;
    }

    .terms {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      font-size: 14px;
      color: rgba(255, 255, 255, 0.8);
      margin: 20px 0;
      text-align: left;
      background: rgba(255, 255, 255, 0.05);
      padding: 15px;
      border-radius: 10px;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .terms input[type="checkbox"] {
      accent-color: var(--primary);
      width: 18px;
      height: 18px;
      cursor: pointer;
      margin-top: 2px;
      flex-shrink: 0;
    }

    .terms a {
      color: var(--primary);
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .terms a:hover {
      color: #60a5fa;
      text-decoration: underline;
    }

    .signup-button {
      width: 100%;
      padding: 14px;
      border: none;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: #fff;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 6px 20px rgba(37, 117, 252, 0.4);
      position: relative;
      overflow: hidden;
    }

    .signup-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(37, 117, 252, 0.5);
    }

    .signup-button:active {
      transform: translateY(0);
    }

    .signup-button::after {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }

    .signup-button:hover::after {
      left: 100%;
    }

    .login-link {
      margin-top: 25px;
      font-size: 15px;
      color: rgba(255, 255, 255, 0.8);
    }

    .login-link a {
      color: var(--primary);
      text-decoration: none;
      font-weight: 600;
      margin-left: 5px;
      transition: all 0.3s ease;
    }

    .login-link a:hover {
      color: #60a5fa;
      text-decoration: underline;
      transform: translateX(2px);
    }

    .status-message {
      padding: 12px 15px;
      border-radius: 10px;
      font-size: 14px;
      margin-bottom: 20px;
      text-align: left;
      backdrop-filter: blur(10px);
      border-left: 4px solid;
    }

    .status-success {
      background: rgba(34, 197, 94, 0.15);
      color: #4ade80;
      border-left-color: #4ade80;
    }

    .status-error {
      background: rgba(239, 68, 68, 0.15);
      color: #f87171;
      border-left-color: #f87171;
    }

    /* Animation */
    @keyframes fadeIn {
      from { 
        opacity: 0; 
        transform: translateY(20px) scale(0.95); 
      }
      to { 
        opacity: 1; 
        transform: translateY(0) scale(1); 
      }
    }

    .signup-card {
      animation: fadeIn 0.8s ease-out;
    }

    /* Loading state */
    .btn-loading {
      position: relative;
      color: transparent !important;
    }

    .btn-loading::after {
      content: '';
      position: absolute;
      width: 20px;
      height: 20px;
      top: 50%;
      left: 50%;
      margin-left: -10px;
      margin-top: -10px;
      border: 2px solid transparent;
      border-top: 2px solid white;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Perbaikan untuk mobile */
    @media (max-width: 768px) {
      body {
        display: block;
        padding: 15px;
        min-height: auto;
        align-items: flex-start;
      }
      
      .signup-container {
        padding: 15px;
        max-width: 100%;
        margin-top: 20px;
        margin-bottom: 40px;
      }
      
      .signup-card {
        padding: 2rem 1.5rem;
      }
      
      .form-row {
        flex-direction: column;
        gap: 0;
      }

      .bg-shape {
        width: 250px;
        height: 250px;
      }
      
      .logo-section h1 {
        font-size: 24px;
      }
      
      .signup-header h2 {
        font-size: 22px;
      }
    }

    @media (max-width: 480px) {
      .signup-card {
        padding: 1.5rem;
      }
      
      .logo-section {
        flex-direction: column;
        gap: 8px;
      }
      
      .logo-section h1 {
        font-size: 22px;
      }
      
      .signup-header h2 {
        font-size: 20px;
      }
      
      .terms {
        font-size: 13px;
        padding: 12px;
      }
    }
  </style>
</head>

<body>
  <!-- Background Shapes -->
  <div class="bg-shape"></div>
  <div class="bg-shape"></div>

  <div class="signup-container">
    <div class="signup-card">
      <div class="logo-section">
        <img src="{{ asset('/images/logo2.png') }}" alt="SEWAQU Logo">
        <h1>SEWAQU</h1>
      </div>

      <div class="signup-header">
        <h2>Create Account</h2>
        <p>Sign up to get started with SEWAQU</p>
      </div>

      @if ($errors->any())
        <div class="status-message status-error">
          <i class="fas fa-exclamation-circle me-2"></i>
          @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      @endif

      @if (session('success'))
        <div class="status-message status-success">
          <i class="fas fa-check-circle me-2"></i>
          {{ session('success') }}
        </div>
      @endif

      <form action="{{ route('register') }}" method="POST" id="signupForm">
        @csrf

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">
              <i class="fas fa-user me-2"></i>First Name
            </label>
            <div class="input-with-icon">
              <i class="fas fa-user"></i>
              <input type="text" name="first_name" placeholder="First Name" required value="{{ old('first_name') }}">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">
              <i class="fas fa-user me-2"></i>Last Name
            </label>
            <div class="input-with-icon">
              <i class="fas fa-user"></i>
              <input type="text" name="last_name" placeholder="Last Name" required value="{{ old('last_name') }}">
            </div>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-envelope me-2"></i>Email Address
          </label>
          <div class="input-with-icon">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="Enter your email" required value="{{ old('email') }}">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-lock me-2"></i>Password
          </label>
          <div class="input-with-icon">
            <i class="fas fa-lock"></i>
            <input type="password" id="password" name="password" placeholder="Create password" required minlength="8">
            <button type="button" class="password-toggle" onclick="togglePassword('password')">
              <i class="fas fa-eye"></i>
            </button>
          </div>
          <div id="password-strength" class="password-strength"></div>
          <div class="strength-meter">
            <div id="strength-meter-fill" class="strength-meter-fill"></div>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-lock me-2"></i>Confirm Password
          </label>
          <div class="input-with-icon">
            <i class="fas fa-lock"></i>
            <input type="password" id="confirm-password" name="password_confirmation" placeholder="Confirm password" required>
            <button type="button" class="password-toggle" onclick="togglePassword('confirm-password')">
              <i class="fas fa-eye"></i>
            </button>
          </div>
          <div id="password-match" class="password-strength"></div>
        </div>

        <div class="terms">
          <input type="checkbox" id="terms" name="terms" required {{ old('terms') ? 'checked' : '' }}>
          <label for="terms">
            I agree to all the <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a>
          </label>
        </div>

        <button type="submit" class="signup-button" id="signupBtn">
          <i class="fas fa-user-plus me-2"></i>Create Account
        </button>
      </form>

      <div class="login-link">
        Already have an account? <a href="{{ route('login') }}">Sign in here</a>
      </div>
    </div>
  </div>

  <script>
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm-password');
    const strengthText = document.getElementById('password-strength');
    const strengthMeter = document.getElementById('strength-meter-fill');
    const matchText = document.getElementById('password-match');
    const signupBtn = document.getElementById('signupBtn');

    passwordInput.addEventListener('input', checkPasswordStrength);
    confirmPasswordInput.addEventListener('input', checkPasswordMatch);

    // Toggle password visibility
    function togglePassword(fieldId) {
      const field = document.getElementById(fieldId);
      const toggleIcon = field.parentElement.querySelector('.password-toggle i');
      
      if (field.type === 'password') {
        field.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
      } else {
        field.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
      }
    }

    function checkPasswordStrength() {
      const value = passwordInput.value;
      let strength = 0;
      const feedback = [];

      // Check password length
      if (value.length >= 8) {
        strength++;
      } else {
        feedback.push("Minimal 8 karakter");
      }

      // Check for uppercase letters
      if (/[A-Z]/.test(value)) {
        strength++;
      } else {
        feedback.push("Huruf besar");
      }

      // Check for numbers
      if (/[0-9]/.test(value)) {
        strength++;
      } else {
        feedback.push("Angka");
      }

      // Check for special characters
      if (/[^A-Za-z0-9]/.test(value)) {
        strength++;
      } else {
        feedback.push("Karakter khusus");
      }

      // Update strength meter and text
      if (value.length === 0) {
        strengthText.textContent = "";
        strengthText.className = "password-strength";
        strengthMeter.className = "strength-meter-fill";
        strengthMeter.style.width = "0%";
      } else if (value.length < 8) {
        strengthText.innerHTML = `<i class="fas fa-exclamation-triangle"></i> Password terlalu pendek`;
        strengthText.className = "password-strength strength-weak";
        strengthMeter.className = "strength-meter-fill meter-weak";
      } else if (strength <= 2) {
        strengthText.innerHTML = `<i class="fas fa-times-circle"></i> Lemah - Tambahkan: ${feedback.slice(0, 2).join(', ')}`;
        strengthText.className = "password-strength strength-weak";
        strengthMeter.className = "strength-meter-fill meter-weak";
      } else if (strength === 3) {
        strengthText.innerHTML = `<i class="fas fa-check-circle"></i> Sedang - ${feedback.length > 0 ? 'Tambahkan: ' + feedback[0] : 'Bagus!'}`;
        strengthText.className = "password-strength strength-medium";
        strengthMeter.className = "strength-meter-fill meter-medium";
      } else {
        strengthText.innerHTML = `<i class="fas fa-shield-alt"></i> Kuat - Password aman`;
        strengthText.className = "password-strength strength-strong";
        strengthMeter.className = "strength-meter-fill meter-strong";
      }

      // Also check password match when password changes
      checkPasswordMatch();
    }

    function checkPasswordMatch() {
      const password = passwordInput.value;
      const confirmPassword = confirmPasswordInput.value;

      if (confirmPassword.length === 0) {
        matchText.textContent = "";
        matchText.className = "password-strength";
      } else if (password === confirmPassword) {
        matchText.innerHTML = `<i class="fas fa-check-circle"></i> Password cocok`;
        matchText.className = "password-strength strength-strong";
      } else {
        matchText.innerHTML = `<i class="fas fa-times-circle"></i> Password tidak cocok`;
        matchText.className = "password-strength strength-weak";
      } 
    }

    // Form submission loading state
    document.getElementById('signupForm').addEventListener('submit', function(e) {
      const password = passwordInput.value;
      const confirmPassword = confirmPasswordInput.value;
      const termsChecked = document.getElementById('terms').checked;
      
      // Client-side validation
      if (password !== confirmPassword) {
        e.preventDefault();
        matchText.innerHTML = `<i class="fas fa-exclamation-triangle"></i> Password tidak cocok!`;
        matchText.className = "password-strength strength-weak";
        matchText.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return false;
      }
      
      if (!termsChecked) {
        e.preventDefault();
        alert('Anda harus menyetujui Terms & Conditions dan Privacy Policy');
        return false;
      }
      
      // Show loading state
      signupBtn.classList.add('btn-loading');
      signupBtn.disabled = true;
      
      // Allow form submission to proceed to backend
    });

    // Add interactive effects
    document.querySelectorAll('.signup-card input').forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'translateY(-2px)';
      });
      
      input.addEventListener('blur', function() {
        this.parentElement.style.transform = 'translateY(0)';
      });
    });

    // Prevent zoom on input focus in mobile
    document.addEventListener('touchstart', function() {}, {passive: true});
  </script>
</body>
</html>