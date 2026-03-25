<?php
session_start();

$error = "";
$email = $password = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST["email"];
  $password = $_POST["password"];

  if (empty($email) && empty($password)) {
    $error = "Fill all the fields";
  } else {
    if (empty($email)) {
      $error = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $error = "Invalid email format";
    } elseif (empty($password)) {
      $error = "Password is required";
    } elseif (!preg_match("/^[A-Z][a-z]{2}[0-9]/", $password)) {
      $error = "Invalid password format";
    }
  }

  if (empty($error)) {
    if ($email == "emo332996@gmail.com" && $password == "Abc123") {
      $_SESSION["email_login"] = $email;
      $_SESSION["pass_login"] = $password;
      header("Location: profile.php");
      exit();
    } else {
      $_SESSION["message"] = "Your Account Not in DB";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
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
      --input-bg: rgba(255, 255, 255, 0.04);
    }

    body {
      min-height: 100vh;
      background-color: var(--bg);
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'DM Sans', sans-serif;
      overflow: hidden;
      position: relative;
    }

    /* Atmospheric background */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background:
        radial-gradient(ellipse 80% 60% at 20% 80%, rgba(201, 169, 110, 0.08) 0%, transparent 60%),
        radial-gradient(ellipse 60% 50% at 80% 20%, rgba(201, 169, 110, 0.05) 0%, transparent 50%);
      pointer-events: none;
    }

    /* Noise texture */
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
      max-width: 420px;
      padding: 1.5rem;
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

    /* Decorative line */
    .deco-top {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 2.5rem;
      animation: fadeUp 0.8s 0.1s cubic-bezier(0.22, 1, 0.36, 1) both;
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
      padding: 2.8rem 2.5rem 2.5rem;
      position: relative;
      box-shadow:
        0 0 0 1px rgba(201, 169, 110, 0.05),
        0 40px 80px rgba(0, 0, 0, 0.6),
        inset 0 1px 0 rgba(255, 255, 255, 0.04);
    }

    /* Corner accents */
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

    .brand {
      text-align: center;
      margin-bottom: 2rem;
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
      font-size: 1.75rem;
      color: var(--text);
      font-weight: 400;
      letter-spacing: 0.02em;
      animation: fadeUp 0.8s 0.2s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .subtitle {
      font-size: 0.78rem;
      color: var(--muted);
      letter-spacing: 0.12em;
      text-transform: uppercase;
      margin-top: 4px;
      animation: fadeUp 0.8s 0.25s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    /* Alert */
    .alert {
      background: rgba(224, 92, 92, 0.1);
      border: 1px solid rgba(224, 92, 92, 0.25);
      border-left: 3px solid var(--error);
      color: #f08080;
      font-size: 0.82rem;
      padding: 0.75rem 1rem;
      border-radius: 3px;
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: 8px;
      animation: fadeUp 0.4s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .alert svg {
      width: 16px;
      height: 16px;
      stroke: var(--error);
      fill: none;
      stroke-width: 2;
      stroke-linecap: round;
      flex-shrink: 0;
    }

    /* Fields */
    .field {
      margin-bottom: 1.2rem;
      animation: fadeUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .field:nth-child(1) {
      animation-delay: 0.3s;
    }

    .field:nth-child(2) {
      animation-delay: 0.35s;
    }

    label {
      display: block;
      font-size: 0.72rem;
      color: var(--muted);
      letter-spacing: 0.1em;
      text-transform: uppercase;
      margin-bottom: 8px;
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
      width: 16px;
      height: 16px;
      stroke: var(--muted);
      fill: none;
      stroke-width: 1.5;
      stroke-linecap: round;
      transition: stroke 0.2s;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      background: var(--input-bg);
      border: 1px solid var(--border);
      border-radius: 3px;
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      font-size: 0.9rem;
      padding: 0.75rem 1rem 0.75rem 2.75rem;
      transition: border-color 0.25s, box-shadow 0.25s, background 0.25s;
      outline: none;
      -webkit-appearance: none;
    }

    input[type="text"]::placeholder,
    input[type="password"]::placeholder {
      color: rgba(122, 118, 112, 0.5);
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
      border-color: rgba(201, 169, 110, 0.4);
      background: rgba(201, 169, 110, 0.03);
      box-shadow: 0 0 0 3px rgba(201, 169, 110, 0.08);
    }

    input[type="text"]:focus~.icon svg,
    input[type="password"]:focus~.icon svg {
      stroke: var(--accent);
    }

    /* Focus-within trick for icon color */
    .input-wrap:focus-within .icon svg {
      stroke: var(--accent);
    }

    /* Toggle password */
    .toggle-pw {
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      cursor: pointer;
      padding: 0;
      display: flex;
    }

    .toggle-pw svg {
      width: 16px;
      height: 16px;
      stroke: var(--muted);
      fill: none;
      stroke-width: 1.5;
      stroke-linecap: round;
      transition: stroke 0.2s;
    }

    .toggle-pw:hover svg {
      stroke: var(--accent);
    }

    .form-footer {
      text-align: right;
      margin-bottom: 1.8rem;
      animation: fadeUp 0.8s 0.4s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .form-footer a {
      font-size: 0.78rem;
      color: var(--muted);
      text-decoration: none;
      transition: color 0.2s;
    }

    .form-footer a:hover {
      color: var(--accent);
    }

    /* Submit button */
    .btn-login {
      width: 100%;
      background: linear-gradient(135deg, var(--accent) 0%, var(--accent2) 100%);
      border: none;
      color: #0b0c10;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.85rem;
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
      animation: fadeUp 0.8s 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .btn-login::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.15), transparent);
      opacity: 0;
      transition: opacity 0.3s;
    }

    .btn-login:hover {
      box-shadow: 0 6px 28px rgba(201, 169, 110, 0.35);
      transform: translateY(-1px);
    }

    .btn-login:hover::before {
      opacity: 1;
    }

    .btn-login:active {
      transform: translateY(0);
    }

    .divider {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 1.8rem 0 1.2rem;
      animation: fadeUp 0.8s 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .divider span {
      flex: 1;
      height: 1px;
      background: var(--border);
    }

    .divider p {
      font-size: 0.72rem;
      color: var(--muted);
      letter-spacing: 0.06em;
    }

    .register-link {
      text-align: center;
      font-size: 0.82rem;
      color: var(--muted);
      animation: fadeUp 0.8s 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .register-link a {
      color: var(--accent);
      text-decoration: none;
      font-weight: 500;
      transition: opacity 0.2s;
    }

    .register-link a:hover {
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
      <div class="brand">
        <div class="brand-icon">
          <svg viewBox="0 0 24 24">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z" />
            <path d="M12 7v5l3 3" />
          </svg>
        </div>
        <h1>Welcome Back</h1>
        <p class="subtitle">Sign in to continue</p>
      </div>

      <?php
      if (isset($_SESSION["message"])) {
        echo '<div class="alert"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>' . htmlspecialchars($_SESSION["message"]) . '</div>';
        unset($_SESSION["message"]);
      }
      if (!empty($error)) {
        echo '<div class="alert"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>' . htmlspecialchars($error) . '</div>';
      }
      ?>

      <form method="post" autocomplete="off">

        <div class="field">
          <label for="email">Email Address</label>
          <div class="input-wrap">
            <span class="icon">
              <svg viewBox="0 0 24 24">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                <polyline points="22,6 12,13 2,6" />
              </svg>
            </span>
            <input type="text" id="email" name="email"
              value="<?php echo htmlspecialchars($email); ?>"
              placeholder="you@example.com">
          </div>
        </div>

        <div class="field">
          <label for="password">Password</label>
          <div class="input-wrap">
            <span class="icon">
              <svg viewBox="0 0 24 24">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
              </svg>
            </span>
            <input type="password" id="password" name="password" placeholder="••••••••">
            <button type="button" class="toggle-pw" onclick="togglePw(this)" aria-label="Toggle password">
              <svg viewBox="0 0 24 24">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                <circle cx="12" cy="12" r="3" />
              </svg>
            </button>
          </div>
        </div>

        <div class="form-footer">
          <a href="#">Forgot password?</a>
        </div>

        <button type="submit" class="btn-login">Sign In</button>

      </form>

      <div class="divider"><span></span>
        <p>New here?</p><span></span>
      </div>
      <p class="register-link">Don't have an account? <a href="#">Create one</a></p>
    </div>

  </div>

  <script>
    function togglePw(btn) {
      const input = document.getElementById('password');
      const isHidden = input.type === 'password';
      input.type = isHidden ? 'text' : 'password';
      btn.querySelector('svg').innerHTML = isHidden ?
        '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>' :
        '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
    }
  </script>

</body>

</html>