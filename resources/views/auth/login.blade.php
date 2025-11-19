<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login SEWAQU</title>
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
      overflow: hidden;
    }

    /* Background Shapes */
    .bg-shape {
      position: absolute;
      width: 350px;
      height: 350px;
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

    .login-container {
      width: 100%;
      max-width: 420px;
      padding: 20px;
      position: relative;
      z-index: 2;
    }

    .login-card {
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(25px);
      border-radius: 20px;
      padding: 2.5rem;
      text-align: center;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
      border: 1px solid rgba(255, 255, 255, 0.15);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .login-card:hover {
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

    .login-header {
      margin-bottom: 30px;
    }

    .login-header h2 {
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 8px;
      color: #e2e8f0;
      text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
    }

    .login-header p {
      font-size: 14px;
      color: rgba(255, 255, 255, 0.8);
    }

    .form-group {
      margin-bottom: 20px;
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

    .login-card input {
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

    .login-card input:focus {
      border-color: var(--primary);
      outline: none;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
      background: rgba(255, 255, 255, 0.15);
    }

    .login-card input::placeholder {
      color: rgba(255, 255, 255, 0.5);
    }

    .options {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 14px;
      margin: 20px 0 25px;
      color: rgba(255, 255, 255, 0.8);
      flex-wrap: nowrap;
      gap: 10px;
    }

    .remember-me {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      white-space: nowrap;
    }

    .remember-me input[type="checkbox"] {
      accent-color: var(--primary);
      transform: scale(1.2);
      margin: 0;
    }

    .forgot-password {
      color: var(--primary);
      text-decoration: none;
      font-weight: 500;
      flex-shrink: 0;
      transition: all 0.3s ease;
    }

    .forgot-password:hover {
      color: #60a5fa;
      text-decoration: underline;
      transform: translateX(2px);
    }

    .login-button {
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

    .login-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(37, 117, 252, 0.5);
    }

    .login-button:active {
      transform: translateY(0);
    }

    .login-button::after {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }

    .login-button:hover::after {
      left: 100%;
    }

    .signup-link {
      margin-top: 25px;
      font-size: 15px;
      color: rgba(255, 255, 255, 0.8);
    }

    .signup-link a {
      color: var(--primary);
      text-decoration: none;
      font-weight: 600;
      margin-left: 5px;
      transition: all 0.3s ease;
    }

    .signup-link a:hover {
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

    .divider {
      display: flex;
      align-items: center;
      margin: 25px 0;
      color: rgba(255, 255, 255, 0.6);
    }

    .divider::before,
    .divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: rgba(255, 255, 255, 0.2);
    }

    .divider span {
      padding: 0 15px;
      font-size: 14px;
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

    .login-card {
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

    @media (max-width: 480px) {
      .login-container {
        padding: 15px;
      }
      
      .login-card {
        padding: 2rem 1.5rem;
      }
      
      .options {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
      }
      
      .forgot-password {
        align-self: flex-end;
      }

      .bg-shape {
        width: 250px;
        height: 250px;
      }
    }

    /* Password toggle */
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
  </style>
</head>
<body>
  <!-- Background Shapes -->
  <div class="bg-shape"></div>
  <div class="bg-shape"></div>

  <div class="login-container">
    <div class="login-card">
      <div class="logo-section">
        <img src="{{ asset('/images/logo2.png') }}" alt="SEWAQU Logo">
        <h1>SEWAQU</h1>
      </div>

      <div class="login-header">
        <h2>Welcome Back</h2>
        <p>Sign in to your account to continue</p>
      </div>

      @if (session('status'))
        <div class="status-message status-success">
          <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="status-message status-error">
          <i class="fas fa-exclamation-circle me-2"></i>
          @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      @endif

      <form action="{{ route('login') }}" method="POST" id="loginForm">
        @csrf
        
        <div class="form-group">
          <label for="email" class="form-label">
            <i class="fas fa-envelope me-2"></i>Email Address
          </label>
          <div class="input-with-icon">
            <i class="fas fa-envelope"></i>
            <input type="email" id="email" name="email" placeholder="Enter your email" required value="{{ old('email') }}">
          </div>
        </div>
        
        <div class="form-group">
          <label for="password" class="form-label">
            <i class="fas fa-lock me-2"></i>Password
          </label>
          <div class="input-with-icon">
            <i class="fas fa-lock"></i>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
            <button type="button" class="password-toggle" onclick="togglePassword()">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>

        <div class="options">
          <label class="remember-me">
            <input type="checkbox" name="remember">
            Remember me
          </label>
          <a href="{{ route('password.request') }}" class="forgot-password">Forgot Password?</a>
        </div>

        <button type="submit" class="login-button" id="loginBtn">
          <i class="fas fa-sign-in-alt me-2"></i>Sign In
        </button>
      </form>

      <div class="divider">
        <span>OR</span>
      </div>

      <div class="signup-link">
        Don't have an account? <a href="{{ route('register') }}">Sign up now</a>
      </div>
    </div>
  </div>

  <script>
    // Toggle password visibility
    function togglePassword() {
      const passwordInput = document.getElementById('password');
      const toggleIcon = document.querySelector('.password-toggle i');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
      } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
      }
    }

    // Form submission loading state
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      const loginBtn = document.getElementById('loginBtn');
      loginBtn.classList.add('btn-loading');
      loginBtn.disabled = true;
    });

    // Ensure form is properly submitted even with loading state
    document.addEventListener('DOMContentLoaded', function() {
      const form = document.getElementById('loginForm');
      const originalSubmit = form.submit;
      
      form.submit = function() {
        const loginBtn = document.getElementById('loginBtn');
        loginBtn.classList.add('btn-loading');
        loginBtn.disabled = true;
        setTimeout(() => {
          originalSubmit.call(form);
        }, 100);
      };
    });

    // Add some interactive effects
    document.querySelectorAll('.login-card input').forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'translateY(-2px)';
      });
      
      input.addEventListener('blur', function() {
        this.parentElement.style.transform = 'translateY(0)';
      });
    });
  </script>
</body>
</html>