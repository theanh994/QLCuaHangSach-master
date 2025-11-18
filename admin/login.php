<?php
session_start();
include('config/config.php');

if (isset($_POST['login'])) {
    $account_email = $_POST['account_email'];
    $account_password = md5($_POST['account_password']);
    $account_email = mysqli_real_escape_string($mysqli, $account_email);
    $account_password = mysqli_real_escape_string($mysqli, $account_password);

    // Truy vấn thông tin tài khoản
    $sql_account = "SELECT * FROM account WHERE account_email='$account_email' AND account_password='$account_password' AND (account_type=1 OR account_type=2 OR account_type=3)";
    $query_account = mysqli_query($mysqli, $sql_account);
    $row = mysqli_fetch_array($query_account);
    $count = mysqli_num_rows($query_account);

    if ($count > 0) {
        // Lưu thông tin tài khoản vào session
        $_SESSION['login'] = $row['account_email'];
        $_SESSION['account_id_admin'] = $row['account_id'];
        $_SESSION['account_name'] = $row['account_name'];
        $_SESSION['account_type'] = $row['account_type'];

        // Lấy và lưu title_agency vào session
        $account_id = $row['account_id'];
        $sql_title_agency = "SELECT title_agency FROM account WHERE account_id='$account_id'";
        $result = mysqli_query($mysqli, $sql_title_agency);
        if ($result) {
            $agency_row = mysqli_fetch_array($result);
            $_SESSION['title_agency'] = $agency_row['title_agency'];
        }

        header('Location: index.php');
    } else {
        echo '<script>alert("Tài khoản hoặc mật khẩu không chính xác, vui lòng nhập lại");</script>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="shortcut icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRuQv3rXbgQ79APfr4OgihaS8HeW7dVng_sXQ&s" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: url('https://source.unsplash.com/1600x900/?nature') no-repeat center center;
            background-size: cover;
        }
        .login {
            position: relative;
            width: 100%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-size: cover;
            background-position: center;
        }
        .form-box {
            position: relative;
            width: 400px;
            height: 450px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .form-value {
            width: 100%;
            padding: 40px;
        }
        form h2 {
            font-size: 2em;
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }
        .inputbox {
            position: relative;
            margin-bottom: 20px;
        }
        .inputbox ion-icon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #333;
        }
        .inputbox input {
            width: 100%;
            height: 45px;
            background: transparent;
            border: 2px solid #333;
            border-radius: 10px;
            padding: 0 15px;
            font-size: 1em;
            color: #333;
        }
        .inputbox label {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            transition: 0.3s;
            color: #333;
        }
        .inputbox input:focus ~ label,
        .inputbox input:valid ~ label {
            top: -10px;
            left: 10px;
            font-size: 0.8em;
            background: white;
            padding: 0 5px;
        }
        .forget {
            margin-bottom: 15px;
        }
        button {
            width: 100%;
            height: 45px;
            background: #333;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1em;
            color: white;
            font-weight: 600;
        }
        .register {
            text-align: center;
            margin-top: 15px;
        }
        .register a {
            color: #333;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <section class="login" style="background-image: url('assets/images/banner/2561184c0d83292e2814a8db5dfe49e1.jpg')">
        <div class="form-box">
            <div class="form-value">
                <form action="" autocomplete="on" method="POST">
                    <h2>Login ADMIN</h2>
                    <div class="inputbox">
                        <ion-icon name="mail-outline"></ion-icon>
                        <input type="email" name="account_email" required>
                        <label>Email</label>
                    </div>
                    <div class="inputbox">
                        <ion-icon name="lock-closed-outline"></ion-icon>
                        <input type="password" name="account_password" required>
                        <label>Password</label>
                    </div>
                    <div class="forget">
                        <label><input type="checkbox"> Remember Me <a href="#">Forget Password</a></label>
                    </div>
                    <button type="submit" name="login">Log in</button>
                    <div class="register">
                        <p>Don't have an account <a href="#">Register</a></p>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>

</html>