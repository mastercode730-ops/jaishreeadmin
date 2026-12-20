<!DOCTYPE html>
<html lang="en">

<head>
  <title>AGNI BABA — Admin Portal Login</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <link rel="icon" href="<?php echo base_url('assets/images/casino-logo.png?v=2'); ?>" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html, body {
      min-height: 100vh;
      font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background-color: #070b14;
      color: #f8fafc;
      -webkit-font-smoothing: antialiased;
    }

    .auth-shell {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      position: relative;
      overflow: hidden;
      background:
        radial-gradient(circle at 18% 20%, rgba(245, 183, 0, 0.14) 0%, transparent 45%),
        radial-gradient(circle at 82% 80%, rgba(16, 185, 129, 0.1) 0%, transparent 45%),
        linear-gradient(155deg, #070b14 0%, #0f172a 55%, #090d16 100%);
    }

    .auth-wrapper {
      width: 100%;
      max-width: 920px;
      display: grid;
      grid-template-columns: 1fr 1.05fr;
      background: rgba(15, 23, 42, 0.88);
      border: 1px solid rgba(245, 183, 0, 0.22);
      border-radius: 22px;
      overflow: hidden;
      box-shadow: 0 28px 65px rgba(0, 0, 0, 0.55), 0 0 0 1px rgba(255, 255, 255, 0.04) inset;
      backdrop-filter: blur(14px);
    }

    /* Left Brand Showcase (Desktop / Tablet) */
    .brand-panel {
      background: linear-gradient(160deg, #0b1120 0%, #162033 100%);
      padding: 44px 36px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      border-right: 1px solid rgba(255, 255, 255, 0.07);
      position: relative;
    }

    .brand-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 12px;
      border-radius: 999px;
      background: rgba(245, 183, 0, 0.12);
      border: 1px solid rgba(245, 183, 0, 0.35);
      color: #f5b700;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.9px;
      text-transform: uppercase;
      width: fit-content;
    }

    .brand-center {
      text-align: center;
      margin: 28px 0;
    }

    .brand-logo-ring {
      width: 122px;
      height: 122px;
      margin: 0 auto 18px;
      border-radius: 50%;
      padding: 5px;
      background: linear-gradient(135deg, #f5b700, #f59e0b, #fbbf24);
      box-shadow: 0 0 36px rgba(245, 183, 0, 0.28);
    }

    .brand-logo-ring img {
      width: 100%;
      height: 100%;
      border-radius: 50%;
      object-fit: cover;
      background: #ffffff;
      display: block;
    }

    .brand-title {
      font-size: 26px;
      font-weight: 800;
      letter-spacing: 1.4px;
      color: #ffffff;
      text-transform: uppercase;
    }

    .brand-sub {
      font-size: 13px;
      color: #94a3b8;
      margin-top: 8px;
      line-height: 1.55;
    }

    .brand-features {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-top: 12px;
    }

    .feature-chip {
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid rgba(255, 255, 255, 0.07);
      border-radius: 10px;
      padding: 10px 12px;
      font-size: 11.5px;
      color: #cbd5e1;
      display: flex;
      align-items: center;
      gap: 8px;
      font-weight: 500;
    }

    .feature-chip i {
      color: #f5b700;
      font-size: 13px;
    }

    /* Right Form Panel */
    .form-panel {
      padding: 44px 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background: #0f172a;
    }

    .mobile-brand {
      display: none;
      text-align: center;
      margin-bottom: 22px;
    }

    .mobile-brand img {
      width: 82px;
      height: 82px;
      border-radius: 50%;
      border: 3px solid #f5b700;
      background: #ffffff;
      object-fit: cover;
      margin-bottom: 10px;
      box-shadow: 0 0 22px rgba(245, 183, 0, 0.25);
    }

    .mobile-brand h2 {
      font-size: 20px;
      font-weight: 800;
      letter-spacing: 1.2px;
      color: #f5b700;
      text-transform: uppercase;
    }

    .form-heading {
      font-size: 22px;
      font-weight: 700;
      color: #ffffff;
      margin-bottom: 6px;
    }

    .form-subheading {
      font-size: 13px;
      color: #94a3b8;
      margin-bottom: 24px;
    }

    .alert-box {
      background: rgba(239, 68, 68, 0.14);
      border: 1px solid rgba(239, 68, 68, 0.45);
      color: #fca5a5;
      border-radius: 10px;
      padding: 11px 14px;
      font-size: 13px;
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .field-group {
      margin-bottom: 18px;
    }

    .field-label {
      display: block;
      font-size: 12.5px;
      font-weight: 600;
      color: #cbd5e1;
      margin-bottom: 7px;
    }

    .input-wrap {
      position: relative;
      display: flex;
      align-items: center;
    }

    .input-icon {
      position: absolute;
      left: 14px;
      color: #64748b;
      font-size: 14px;
      pointer-events: none;
      transition: color 0.15s ease;
    }

    .field-input {
      width: 100%;
      height: 48px;
      padding: 0 44px 0 42px;
      border-radius: 12px;
      border: 1.5px solid #26334a;
      background: #0b1120;
      color: #ffffff;
      font-size: 14px;
      font-family: inherit;
      outline: none;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .field-input::placeholder {
      color: #64748b;
    }

    .field-input:focus {
      border-color: #f5b700;
      box-shadow: 0 0 0 3px rgba(245, 183, 0, 0.14);
    }

    .field-input:focus + .input-icon,
    .input-wrap:focus-within .input-icon {
      color: #f5b700;
    }

    .toggle-pass {
      position: absolute;
      right: 12px;
      background: none;
      border: none;
      color: #64748b;
      cursor: pointer;
      padding: 6px;
      font-size: 14px;
      transition: color 0.15s ease;
    }

    .toggle-pass:hover {
      color: #f5b700;
    }

    label.error {
      display: block;
      color: #f87171;
      font-size: 12px;
      margin-top: 6px;
      font-weight: 500;
    }

    .submit-btn {
      width: 100%;
      height: 48px;
      margin-top: 8px;
      border: none;
      border-radius: 12px;
      background: linear-gradient(135deg, #f5b700 0%, #d99b00 100%);
      color: #0b1120;
      font-size: 15px;
      font-weight: 800;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      box-shadow: 0 8px 20px rgba(245, 183, 0, 0.25);
      transition: transform 0.12s ease, filter 0.15s ease;
    }

    .submit-btn:hover {
      filter: brightness(1.07);
    }

    .submit-btn:active {
      transform: scale(0.985);
    }

    .submit-btn:disabled {
      opacity: 0.7;
      cursor: not-allowed;
    }

    .form-footer {
      margin-top: 22px;
      padding-top: 16px;
      border-top: 1px solid rgba(255, 255, 255, 0.07);
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 11.5px;
      color: #64748b;
    }

    .secure-tag {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      color: #34d399;
      font-weight: 600;
    }

    /* Tablet & Mobile Responsive */
    @media (max-width: 820px) {
      .auth-wrapper {
        max-width: 440px;
        grid-template-columns: 1fr;
      }
      .brand-panel {
        display: none;
      }
      .mobile-brand {
        display: block;
      }
      .form-panel {
        padding: 32px 24px;
      }
    }

    @media (max-width: 420px) {
      .auth-shell {
        padding: 14px;
      }
      .form-panel {
        padding: 26px 18px;
      }
      .form-heading {
        font-size: 19px;
      }
    }
  </style>
</head>

<body>
  <main class="auth-shell">
    <div class="auth-wrapper">
      <!-- Left Showcase Panel (Desktop) -->
      <section class="brand-panel">
        <span class="brand-badge">
          <i class="fa-solid fa-shield-halved"></i> Secured Admin Console
        </span>

        <div class="brand-center">
          <div class="brand-logo-ring">
            <img src="<?php echo base_url('assets/images/casino-logo.png?v=2'); ?>" alt="AGNI BABA Logo">
          </div>
          <h1 class="brand-title">AGNI BABA</h1>
          <p class="brand-sub">
            Centralized Management for Live Markets, Jantri Exposure, Instant Result Payouts, Deposits &amp; Push Alerts.
          </p>
        </div>

        <div class="brand-features">
          <div class="feature-chip"><i class="fa-solid fa-bolt"></i> Live Jantri</div>
          <div class="feature-chip"><i class="fa-solid fa-trophy"></i> Auto Payouts</div>
          <div class="feature-chip"><i class="fa-solid fa-wallet"></i> Wallet Control</div>
          <div class="feature-chip"><i class="fa-solid fa-bell"></i> Push Alerts</div>
        </div>
      </section>

      <!-- Right Login Form -->
      <section class="form-panel">
        <div class="mobile-brand">
          <img src="<?php echo base_url('assets/images/casino-logo.png?v=2'); ?>" alt="AGNI BABA Logo">
          <h2>AGNI BABA</h2>
        </div>

        <h2 class="form-heading">Welcome Back</h2>
        <p class="form-subheading">Sign in with your administrator or agent credentials.</p>

        <?php if ($this->session->flashdata('error')) : ?>
          <div class="alert-box" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span><?= htmlspecialchars($this->session->flashdata('error')); ?></span>
          </div>
        <?php endif; ?>

        <form method="post" action="<?php echo base_url(); ?>" id="admin_form" novalidate>
          <div class="field-group">
            <label class="field-label" for="typeEmailX-2">Email Address</label>
            <div class="input-wrap">
              <i class="fa-regular fa-envelope input-icon"></i>
              <input
                type="email"
                id="typeEmailX-2"
                name="email"
                class="field-input"
                placeholder="admin@jaishreematka.com"
                autocomplete="username"
                required
              />
            </div>
          </div>

          <div class="field-group">
            <label class="field-label" for="typePasswordX-2">Password</label>
            <div class="input-wrap">
              <i class="fa-solid fa-lock input-icon"></i>
              <input
                type="password"
                id="typePasswordX-2"
                name="password"
                class="field-input"
                placeholder="Enter your password"
                autocomplete="current-password"
                required
              />
              <button type="button" class="toggle-pass" id="togglePassBtn" aria-label="Show password">
                <i class="fa-regular fa-eye"></i>
              </button>
            </div>
          </div>

          <button type="submit" name="submit" value="Login" class="submit-btn" id="loginSubmitBtn">
            <i class="fa-solid fa-right-to-bracket"></i> Sign In to Panel
          </button>
        </form>

        <div class="form-footer">
          <span class="secure-tag"><i class="fa-solid fa-lock"></i> SSL Encrypted</span>
          <span>&copy; <?php echo date('Y'); ?> AGNI BABA</span>
        </div>
      </section>
    </div>
  </main>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
  <script>
    (function () {
      var passInput = document.getElementById('typePasswordX-2');
      var toggleBtn = document.getElementById('togglePassBtn');
      toggleBtn.addEventListener('click', function () {
        var isPass = passInput.type === 'password';
        passInput.type = isPass ? 'text' : 'password';
        toggleBtn.innerHTML = isPass
          ? '<i class="fa-regular fa-eye-slash"></i>'
          : '<i class="fa-regular fa-eye"></i>';
      });

      jQuery('#admin_form').validate({
        errorPlacement: function (error, element) {
          error.insertAfter(element.closest('.input-wrap'));
        },
        rules: {
          email: { required: true, email: true },
          password: { required: true, minlength: 6 }
        },
        messages: {
          email: {
            required: 'Please enter your email address.',
            email: 'Please enter a valid email address.'
          },
          password: {
            required: 'Please enter your admin password.',
            minlength: 'Password must be at least 6 characters.'
          }
        },
        submitHandler: function (form) {
          var btn = document.getElementById('loginSubmitBtn');
          btn.disabled = true;
          btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Signing In...';
          form.submit();
        }
      });
    })();
  </script>
</body>

</html>
