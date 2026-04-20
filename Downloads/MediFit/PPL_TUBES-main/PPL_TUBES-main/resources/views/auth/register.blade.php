<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediFit - Create Account</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #f7f9fb;
            --brand-color: #0d6b67;
            --text-dark: #1e293b;
            --text-gray: #64748b;
            --error-color: #ef4444;
        }

        body, html {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .main-container {
            width: 100%;
            max-width: 480px;
            padding: 40px;
        }

        .header-top {
            text-align: center;
            font-weight: 800;
            font-size: 18px;
            color: var(--text-dark);
            margin-bottom: 40px;
            letter-spacing: -0.5px;
        }

        .step-text {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-gray);
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .progress-bar-container {
            width: 100%;
            height: 4px;
            background-color: #e2e8f0;
            border-radius: 2px;
            margin-bottom: 32px;
            overflow: hidden;
        }

        .progress-bar-fill {
            width: 50%;
            height: 100%;
            background-color: var(--brand-color);
        }

        .page-title {
            font-size: 32px;
            font-weight: 800;
            color: var(--text-dark);
            margin: 0 0 12px;
            letter-spacing: -1px;
        }

        .page-subtitle {
            font-size: 15px;
            color: var(--text-gray);
            margin: 0 0 40px;
        }

        .input-group {
            margin-bottom: 28px;
            position: relative;
        }

        .input-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 12px;
        }

        .input-wrapper {
            position: relative;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 8px;
            transition: border-color 0.3s;
        }

        .input-wrapper:focus-within {
            border-bottom-color: var(--brand-color);
        }

        .input-wrapper input {
            border: none;
            background: transparent;
            font-size: 16px;
            color: var(--text-dark);
            width: 100%;
            outline: none;
            font-family: inherit;
        }

        .input-wrapper input::placeholder {
            color: #94a3b8;
        }

        .icon-eye {
            position: absolute;
            right: 0;
            bottom: 8px;
            width: 20px;
            height: 20px;
            stroke: #94a3b8;
            cursor: pointer;
        }

        .error-message {
            color: var(--error-color);
            font-size: 12px;
            margin-top: 6px;
            display: block;
        }

        .btn-submit {
            width: 100%;
            background-color: var(--brand-color);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 16px;
            font-size: 16px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.2s ease;
        }

        .btn-submit:hover {
            background-color: #0a5a56;
            transform: translateY(-1px);
        }

        .btn-submit svg {
            width: 18px;
            height: 18px;
            margin-left: 8px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
        }

        .footer-links {
            text-align: center;
            margin-top: 32px;
            font-size: 14px;
            color: var(--text-gray);
        }

        .footer-links a {
            color: var(--brand-color);
            text-decoration: none;
            font-weight: 600;
            margin-left: 4px;
        }

        .bottom-text {
            text-align: center;
            font-size: 10px;
            font-weight: 700;
            color: #94a3b8;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .bottom-text svg {
            width: 12px;
            height: 12px;
            margin-right: 6px;
        }

    </style>
</head>
<body>

    <div class="main-container">
        
        <div class="header-top">The Essential Care</div>

        <div class="step-text">STEP 1 OF 2</div>
        <div class="progress-bar-container">
            <div class="progress-bar-fill"></div>
        </div>

        <h1 class="page-title">Create Account</h1>
        <p class="page-subtitle">Let's start with your basic information.</p>

        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <!-- Full Name -->
            <div class="input-group">
                <label>Full Name</label>
                <div class="input-wrapper">
                    <input type="text" name="name" placeholder="Dr. Jordan Henderson" value="{{ old('name') }}" required>
                </div>
                @error('name') <span class="error-message">{{ $message }}</span> @enderror
            </div>

            <!-- Phone Number -->
            <div class="input-group">
                <label>Phone Number</label>
                <div class="input-wrapper">
                    <input type="tel" name="phone_number" placeholder="+1 (555) 000-0000" value="{{ old('phone_number') }}" required>
                </div>
                @error('phone_number') <span class="error-message">{{ $message }}</span> @enderror
            </div>

            <!-- Password -->
            <div class="input-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <input type="password" name="password" id="password" placeholder="••••••••" required>
                    <svg class="icon-eye" onclick="togglePassword('password')" viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </div>
                @error('password') <span class="error-message">{{ $message }}</span> @enderror
            </div>

            <!-- Confirm Password -->
            <div class="input-group">
                <label>Confirm Password</label>
                <div class="input-wrapper">
                    <input type="password" name="password_confirmation" id="password_confirmation" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                Next
                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </button>

        </form>

        <div class="footer-links">
            Already have an account? <a href="/">Sign In</a>
        </div>

        <div class="bottom-text">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                <path d="M9 12l2 2 4-4"></path>
            </svg>
            CLINICAL GRADE SECURITY
        </div>

    </div>

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
            } else {
                input.type = "password";
            }
        }
    </script>
</body>
</html>
