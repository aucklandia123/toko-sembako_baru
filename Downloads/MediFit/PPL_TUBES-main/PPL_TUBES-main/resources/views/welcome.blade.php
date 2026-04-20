<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediFit - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #f3f5f6;
            --brand-color: #0d6b67;
            --text-dark: #2d3748;
            --text-gray: #718096;
            --ring-color: rgba(255, 255, 255, 0.5);
        }

        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        /* Ambient Background Rings */
        .bg-rings {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background-color: #ffffff;
            z-index: 0;
            filter: blur(8px);
            box-shadow: 
                0 0 0 50px rgba(255, 255, 255, 0.4),
                0 0 0 100px rgba(255, 255, 255, 0.2),
                0 0 0 160px rgba(255, 255, 255, 0.1);
            opacity: 0.8;
        }

        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 400px;
            padding: 0 32px;
            text-align: center;
        }

        .logo-box {
            width: 56px;
            height: 56px;
            background-color: #e3ecee;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        .logo-box svg {
            width: 26px;
            height: 26px;
            stroke: var(--brand-color);
        }

        .brand-title {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-dark);
            margin: 0 0 6px;
            letter-spacing: -0.5px;
        }

        .brand-subtitle {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-gray);
            margin: 0 0 48px;
        }

        .welcome-title {
            font-size: 32px;
            font-weight: 800;
            color: var(--text-dark);
            margin: 0 0 40px;
            letter-spacing: -1px;
        }

        .input-group {
            text-align: left;
            margin-bottom: 28px;
            position: relative;
        }

        .input-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: var(--text-gray);
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .input-wrapper {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #dcdfe3;
            padding-bottom: 8px;
            transition: border-color 0.3s;
        }

        .input-wrapper:focus-within {
            border-bottom-color: var(--brand-color);
        }

        .input-wrapper svg {
            width: 20px;
            height: 20px;
            stroke: var(--text-gray);
            margin-right: 14px;
            flex-shrink: 0;
            stroke-width: 1.5;
        }

        .input-wrapper input {
            border: none;
            background: transparent;
            font-size: 16px;
            font-weight: 500;
            color: var(--text-dark);
            width: 100%;
            outline: none;
            font-family: inherit;
        }
        
        .input-wrapper input::placeholder {
            color: #a0aec0;
            font-weight: 400;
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
            margin-top: 40px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(13, 107, 103, 0.2);
        }

        .btn-submit:hover {
            background-color: #0a5a56;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(13, 107, 103, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 24px;
            font-size: 13px;
        }

        .footer-links a {
            color: var(--text-gray);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .footer-links a.create-account {
            color: var(--brand-color);
            font-weight: 600;
        }

        .footer-links a:hover {
            color: var(--text-dark);
        }

        .footer-links a.create-account:hover {
            color: #0a5a56;
        }

        .dot-separator {
            width: 3px;
            height: 3px;
            background-color: #cbd5e0;
            border-radius: 50%;
            margin: 0 10px;
            opacity: 0.6;
        }

        .bottom-text {
            position: absolute;
            bottom: 30px;
            left: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            font-weight: 600;
            color: #a0aec0;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

    <div class="bg-rings"></div>

    <div class="login-container">
        <!-- Logo -->
        <div class="logo-box">
            <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 8H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V10a2 2 0 0 0-2-2z" stroke-width="2.5"></path>
                <path d="M16 8V6a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2" stroke-width="2.5"></path>
                <line x1="12" y1="12" x2="12" y2="16" stroke-width="2.5"></line>
                <line x1="10" y1="14" x2="14" y2="14" stroke-width="2.5"></line>
            </svg>
        </div>
        
        <h1 class="brand-title">MediFit</h1>
        <p class="brand-subtitle">Your health, simplified.</p>

        <h2 class="welcome-title">Welcome to MediFit</h2>

        <form action="#" method="POST">
            <!-- Phone Number Input -->
            <div class="input-group">
                <label>Phone Number</label>
                <div class="input-wrapper">
                    <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                    <input type="tel" placeholder="+1 (555) 000-0000" required>
                </div>
            </div>

            <!-- Password Input -->
            <div class="input-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a4 4 0 0 1 8 0v4"></path>
                    </svg>
                    <input type="password" placeholder="••••••••" required>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-submit">
                Sign In
                <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </button>

            <!-- Footer Links -->
            <div class="footer-links">
                <a href="#">Forgot Password?</a>
                <div class="dot-separator"></div>
                <a href="#" class="create-account">Create an account</a>
            </div>
        </form>
    </div>

    <!-- Bottom Text -->
    <div class="bottom-text">
        SECURE CLINICAL ENVIRONMENT V2.4.0
    </div>

</body>
</html>
