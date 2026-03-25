<?php
session_start();

$emailErr = $passErr = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    if (empty($email)) {
        $emailErr = "Email is required";
    }

    if (empty($password)) {
        $passErr = "Password is required";
    }

    if (empty($emailErr) && empty($passErr)) {

        if ($email == "emo332996@gmail.com" && $password == "Abc123") {
            $_SESSION["email_login"] = $email;
            $_SESSION["pass_login"] = $password;
            header("Location: profile.php");
            exit();
        } else {
            $_SESSION["message"] = "Wrong Email or Password";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<style>
body {
    min-height: 100vh;
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    display: flex;
    align-items: center;
    font-family: 'Segoe UI', Tahoma;
}

/* الكارت */
.login-box {
    background: white;
    padding: 50px;
    border-radius: 15px;
    width: 100%;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    animation: fadeIn 0.7s ease-in-out;
}

/* عنوان */
.login-box h3 {
    font-weight: bold;
    margin-bottom: 25px;
}

/* الانبوت */
input {
    border: none !important;
    border-bottom: 2px solid #ddd !important;
    border-radius: 0 !important;
    transition: 0.3s;
}

input:focus {
    border-bottom: 2px solid #4e73df !important;
    box-shadow: none !important;
}

/* زرار */
.btn-custom {
    background: linear-gradient(45deg, #4e73df, #1cc88a);
    color: white;
    border: none;
    border-radius: 30px;
    padding: 12px;
    font-weight: bold;
    transition: 0.3s;
}

.btn-custom:hover {
    transform: scale(1.05);
    opacity: 0.9;
}

/* انيميشن */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* رسائل الخطأ */
small {
    display: block;
    text-align: left;
    margin-top: -10px;
    margin-bottom: 10px;
}
</style>

</head>

<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-6">

            <div class="login-box text-center">

                <h3>Welcome Back 👋</h3>

                <?php
                if (isset($_SESSION["message"])) {
                    echo "<div class='alert alert-danger'>" . $_SESSION["message"] . "</div>";
                    unset($_SESSION["message"]);
                }
                ?>

                <form method="post">

                    <input type="text" name="email"
                    value="<?php echo htmlspecialchars($email); ?>"
                    class="form-control mb-3"
                    placeholder="Enter your email">

                    <small class="text-danger"><?php echo $emailErr; ?></small>

                    <input type="password" name="password"
                    class="form-control mb-3"
                    placeholder="Enter your password">

                    <small class="text-danger"><?php echo $passErr; ?></small>

                    <button class="btn btn-custom btn-block mt-3">Login</button>

                </form>

            </div>

        </div>
    </div>
</div>

</body>
</html>