<?php
session_start();

$error = "";
$success = "";
$name = $email = $password = $confirm = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name     = trim($_POST["name"]);
  $email    = trim($_POST["email"]);
  $password = $_POST["password"];
  $confirm  = $_POST["confirm"];

  if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
    $error = "Please fill in all fields";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Invalid email format";
  } elseif (!preg_match("/^[A-Z][a-z]{2}[0-9]/", $password)) {
    $error = "Password must start with uppercase, 2 lowercase letters, then a digit (e.g. Abc1...)";
  } elseif ($password !== $confirm) {
    $error = "Passwords do not match";
  } else {
    // هنا تقدر تضيف logic الـ DB
    $success = "Account created successfully!";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    :root {
      --bg: #0b0c10;
      --card: #13141a;
      --border: rgba(255, 255, 255, 0.07);
      --accent: #c9a96e;
      --accent2: #e8c99a;
      --text: #f0ece4;
      --muted: #7a7670;
      --error: #e05c5c;
      --success: #6ec99a;
      --input-bg: rgba(255, 255, 255, 0.04);
    }

    body {
      min-height: 100vh;
      background-color: var(--bg);
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'DM Sans', sans-serif;
      padding: 2rem 1.5rem;
      position: relative;
      overflow-x: hidden;
    }

    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background:
        radial-gradient(ellipse 70% 55% at 80% 90%, rgba(201, 169, 110, 0.07) 0%, transparent 55%),
        radial-gradient(ellipse 55% 45% at 15% 10%, rgba(201, 169, 110, 0.05) 0%, transparent 50%);
      pointer-events: none;
    }

    body::after {
      content: '';
      position: fixed;
      inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
      opacity: 0.4;
      pointer-events: none;
    }

    .wrapper {
      width: 100%;
      max-width: 440px;
      position: relative;
      z-index: 1;
      animation: fadeUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(28px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .deco-top {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 2.2rem;
      animation: fadeUp 0.8s 0.05s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .deco-top span {
      height: 1px;
      flex: 1;
      background: linear-gradient(to right, transparent, var(--accent), transparent);
    }

    .deco-top .diamond {
      width: 8px;
      height: 8px;
      background: var(--accent);
      transform: rotate(45deg);
      flex-shrink: 0;
    }

    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 4px;
      padding: 2.6rem 2.4rem 2.4rem;
      position: relative;
      box-shadow:
        0 0 0 1px rgba(201, 169, 110, 0.04),
        0 40px 80px rgba(0, 0, 0, 0.6),
        inset 0 1px 0 rgba(255, 255, 255, 0.04);
    }

    .card::before,
    .card::after {
      content: '';
      position: absolute;
      width: 18px;
      height: 18px;
      border-color: var(--accent);
      border-style: solid;
    }

    .card::before {
      top: -1px;
      left: -1px;
      border-width: 2px 0 0 2px;
    }

    .card::after {
      bottom: -1px;
      right: -1px;
      border-width: 0 2px 2px 0;
    }

    /* Progress steps */
    .steps {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0;
      margin-bottom: 2rem;
      animation: fadeUp 0.8s 0.1s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .step {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
    }

    .step-circle {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      border: 1px solid var(--border);
      background: var(--input-bg);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.72rem;
      color: var(--muted);
      font-weight: 500;
      transition: all 0.3s;
    }

    .step.active .step-circle {
      background: rgba(201, 169, 110, 0.15);
      border-color: var(--accent);
      color: var(--accent);
    }

    .step-label {
      font-size: 0.65rem;
      color: var(--muted);
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }

    .step.active .step-label {
      color: var(--accent);
    }

    .step-line {
      width: 48px;
      height: 1px;
      background: var(--border);
      margin: 0 6px;
      margin-bottom: 18px;
    }

    .brand {
      text-align: center;
      margin-bottom: 1.8rem;
    }

    .brand-icon {
      width: 48px;
      height: 48px;
      margin: 0 auto 1rem;
      border: 1px solid var(--border);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(201, 169, 110, 0.08);
      animation: fadeUp 0.8s 0.15s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .brand-icon svg {
      width: 22px;
      height: 22px;
      stroke: var(--accent);
      fill: none;
      stroke-width: 1.5;
      stroke-linecap: round;
    }

    h1 {
      font-family: 'Playfair Display', serif;
      font-size: 1.65rem;
      color: var(--text);
      font-weight: 400;
      letter-spacing: 0.02em;
      animation: fadeUp 0.8s 0.2s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .subtitle {
      font-size: 0.78rem;
      color: var(--muted);
      letter-spacing: 0.1em;
      text-transform: uppercase;
      margin-top: 4px;
      animation: fadeUp 0.8s 0.22s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    /* Alert */
    .alert {
      font-size: 0.82rem;
      padding: 0.75rem 1rem;
      border-radius: 3px;
      margin-bottom: 1.4rem;
      display: flex;
      align-items: flex-start;
      gap: 8px;
      animation: fadeUp 0.4s cubic-bezier(0.22, 1, 0.36, 1) both;
      line-height: 1.5;
    }

    .alert svg {
      width: 16px;
      height: 16px;
      fill: none;
      stroke-width: 2;
      stroke-linecap: round;
      flex-shrink: 0;
      margin-top: 1px;
    }

    .alert-error {
      background: rgba(224, 92, 92, 0.1);
      border: 1px solid rgba(224, 92, 92, 0.25);
      border-left: 3px solid var(--error);
      color: #f08080;
    }

    .alert-error svg {
      stroke: var(--error);
    }

    .alert-success {
      background: rgba(110, 201, 154, 0.1);
      border: 1px solid rgba(110, 201, 154, 0.25);
      border-left: 3px solid var(--success);
      color: #80e0aa;
    }

    .alert-success svg {
      stroke: var(--success);
    }

    /* Row layout */
    .row {
      display: flex;
      gap: 1rem;
    }

    .row .field {
      flex: 1;
    }

    /* Fields */
    .field {
      margin-bottom: 1.1rem;
      animation: fadeUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .field:nth-child(1) {
      animation-delay: 0.28s;
    }

    .field:nth-child(2) {
      animation-delay: 0.32s;
    }

    .field:nth-child(3) {
      animation-delay: 0.36s;
    }

    .field:nth-child(4) {
      animation-delay: 0.40s;
    }

    label {
      display: block;
      font-size: 0.72rem;
      color: var(--muted);
      letter-spacing: 0.1em;
      text-transform: uppercase;
      margin-bottom: 7px;
    }

    .input-wrap {
      position: relative;
    }

    .input-wrap .icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      display: flex;
    }

    .input-wrap .icon svg {
      width: 15px;
      height: 15px;
      stroke: var(--muted);
      fill: none;
      stroke-width: 1.5;
      stroke-linecap: round;
      transition: stroke 0.2s;
    }

    .input-wrap:focus-within .icon svg {
      stroke: var(--accent);
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      background: var(--input-bg);
      border: 1px solid var(--border);
      border-radius: 3px;
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      font-size: 0.88rem;
      padding: 0.72rem 1rem 0.72rem 2.65rem;
      transition: border-color 0.25s, box-shadow 0.25s, background 0.25s;
      outline: none;
      -webkit-appearance: none;
    }

    input::placeholder {
      color: rgba(122, 118, 112, 0.45);
    }

    input:focus {
      border-color: rgba(201, 169, 110, 0.4);
      background: rgba(201, 169, 110, 0.03);
      box-shadow: 0 0 0 3px rgba(201, 169, 110, 0.08);
    }

    /* Password strength */
    .strength-bar {
      display: flex;
      gap: 4px;
      margin-top: 7px;
    }

    .strength-bar span {
      flex: 1;
      height: 3px;
      border-radius: 2px;
      background: var(--border);
      transition: background 0.3s;
    }

    .strength-label {
      font-size: 0.68rem;
      color: var(--muted);
      margin-top: 4px;
      letter-spacing: 0.06em;
      min-height: 16px;
    }

    .toggle-pw {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      cursor: pointer;
      padding: 0;
      display: flex;
    }

    .toggle-pw svg {
      width: 15px;
      height: 15px;
      stroke: var(--muted);
      fill: none;
      stroke-width: 1.5;
      stroke-linecap: round;
      transition: stroke 0.2s;
    }

    .toggle-pw:hover svg {
      stroke: var(--accent);
    }

    /* Terms */
    .terms {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      margin: 1.4rem 0 1.6rem;
      animation: fadeUp 0.8s 0.44s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .terms input[type="checkbox"] {
      display: none;
    }

    .terms .checkmark {
      width: 16px;
      height: 16px;
      border: 1px solid var(--border);
      border-radius: 2px;
      background: var(--input-bg);
      cursor: pointer;
      flex-shrink: 0;
      margin-top: 2px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: border-color 0.2s, background 0.2s;
    }

    .terms input[type="checkbox"]:checked+.checkmark {
      background: rgba(201, 169, 110, 0.15);
      border-color: var(--accent);
    }

    .terms input[type="checkbox"]:checked+.checkmark::after {
      content: '';
      width: 8px;
      height: 5px;
      border-left: 1.5px solid var(--accent);
      border-bottom: 1.5px solid var(--accent);
      transform: rotate(-45deg) translateY(-1px);
      display: block;
    }

    .terms p {
      font-size: 0.78rem;
      color: var(--muted);
      line-height: 1.5;
    }

    .terms a {
      color: var(--accent);
      text-decoration: none;
    }

    .terms a:hover {
      text-decoration: underline;
    }

    .btn-register {
      width: 100%;
      background: linear-gradient(135deg, var(--accent) 0%, var(--accent2) 100%);
      border: none;
      color: #0b0c10;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.84rem;
      font-weight: 600;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      padding: 0.85rem 1rem;
      border-radius: 3px;
      cursor: pointer;
      position: relative;
      overflow: hidden;
      transition: opacity 0.2s, transform 0.2s, box-shadow 0.3s;
      box-shadow: 0 4px 20px rgba(201, 169, 110, 0.2);
      animation: fadeUp 0.8s 0.48s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .btn-register::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.15), transparent);
      opacity: 0;
      transition: opacity 0.3s;
    }

    .btn-register:hover {
      box-shadow: 0 6px 28px rgba(201, 169, 110, 0.35);
      transform: translateY(-1px);
    }

    .btn-register:hover::before {
      opacity: 1;
    }

    .btn-register:active {
      transform: translateY(0);
    }

    .login-link {
      text-align: center;
      font-size: 0.82rem;
      color: var(--muted);
      margin-top: 1.4rem;
      animation: fadeUp 0.8s 0.52s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .login-link a {
      color: var(--accent);
      text-decoration: none;
      font-weight: 500;
      transition: opacity 0.2s;
    }

    .login-link a:hover {
      opacity: 0.75;
    }
  </style>
</head>

<body>

  <div class="wrapper">
    <div class="deco-top">
      <span></span>
      <div class="diamond"></div><span></span>
    </div>

    <div class="card">

      <!-- Steps indicator -->
      <div class="steps">
        <div class="step active">
          <div class="step-circle">1</div>
          <span class="step-label">Account</span>
        </div>
        <div class="step-line"></div>
        <div class="step">
          <div class="step-circle">2</div>
          <span class="step-label">Profile</span>
        </div>
        <div class="step-line"></div>
        <div class="step">
          <div class="step-circle">3</div>
          <span class="step-label">Done</span>
        </div>
      </div>

      <div class="brand">
        <div class="brand-icon">
          <svg viewBox="0 0 24 24">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
            <circle cx="12" cy="7" r="4" />
          </svg>
        </div>
        <h1>Create Account</h1>
        <p class="subtitle">Join us today</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error">
          <svg viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="8" x2="12" y2="12" />
            <line x1="12" y1="16" x2="12.01" y2="16" />
          </svg>
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($success)): ?>
        <div class="alert alert-success">
          <svg viewBox="0 0 24 24">
            <polyline points="20 6 9 17 4 12" />
          </svg>
          <?php echo htmlspecialchars($success); ?>
        </div>
      <?php endif; ?>

      <form method="post" autocomplete="off">

        <div class="field">
          <label for="name">Full Name</label>
          <div class="input-wrap">
            <span class="icon">
              <svg viewBox="0 0 24 24">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                <circle cx="12" cy="7" r="4" />
              </svg>
            </span>
            <input type="text" id="name" name="name"
              value="<?php echo htmlspecialchars($name); ?>"
              placeholder="John Doe">
          </div>
        </div>

        <div class="field">
          <label for="email">Email Address</label>
          <div class="input-wrap">
            <span class="icon">
              <svg viewBox="0 0 24 24">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                <polyline points="22,6 12,13 2,6" />
              </svg>
            </span>
            <input type="email" id="email" name="email"
              value="<?php echo htmlspecialchars($email); ?>"
              placeholder="you@example.com">
          </div>
        </div>

        <div class="field">
          <label for="password">Password</label>
          <div class="input-wrap">
            <span class="icon">
              <svg viewBox="0 0 24 24">
                <rect x="3" y="11" width="18" height="11" rx="2" />
                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
              </svg>
            </span>
            <input type="password" id="password" name="password"
              placeholder="••••••••"
              oninput="checkStrength(this.value)">
            <button type="button" class="toggle-pw" onclick="togglePw('password',this)">
              <svg viewBox="0 0 24 24">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                <circle cx="12" cy="12" r="3" />
              </svg>
            </button>
          </div>
          <div class="strength-bar">
            <span id="s1"></span><span id="s2"></span><span id="s3"></span><span id="s4"></span>
          </div>
          <p class="strength-label" id="strength-label"></p>
        </div>

        <div class="field">
          <label for="confirm">Confirm Password</label>
          <div class="input-wrap">
            <span class="icon">
              <svg viewBox="0 0 24 24">
                <rect x="3" y="11" width="18" height="11" rx="2" />
                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
              </svg>
            </span>
            <input type="password" id="confirm" name="confirm" placeholder="••••••••">
            <button type="button" class="toggle-pw" onclick="togglePw('confirm',this)">
              <svg viewBox="0 0 24 24">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                <circle cx="12" cy="12" r="3" />
              </svg>
            </button>
          </div>
        </div>

        <div class="terms">
          <input type="checkbox" id="terms" name="terms">
          <label class="checkmark" for="terms"></label>
          <p>I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></p>
        </div>

        <button type="submit" class="btn-register">Create Account</button>

      </form>

      <p class="login-link">Already have an account? <a href="login_3.php">Sign in</a></p>
    </div>
  </div>

  <script>
    function togglePw(id, btn) {
      const input = document.getElementById(id);
      const isHidden = input.type === 'password';
      input.type = isHidden ? 'text' : 'password';
      btn.querySelector('svg').innerHTML = isHidden ?
        '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>' :
        '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
    }

    function checkStrength(val) {
      const bars = [s1, s2, s3, s4];
      const label = document.getElementById('strength-label');
      const colors = ['#e05c5c', '#e0a05c', '#c9a96e', '#6ec99a'];
      const labels = ['Weak', 'Fair', 'Good', 'Strong'];
      let score = 0;
      if (val.length >= 6) score++;
      if (val.length >= 10) score++;
      if (/[A-Z]/.test(val) && /[0-9]/.test(val)) score++;
      if (/[^A-Za-z0-9]/.test(val)) score++;
      bars.forEach((b, i) => {
        b.style.background = i < score ? colors[score - 1] : 'var(--border)';
      });
      label.textContent = val.length ? labels[score - 1] || '' : '';
      label.style.color = val.length && score ? colors[score - 1] : 'var(--muted)';
    }
  </script>

</body>

</html>