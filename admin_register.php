<?php
require_once __DIR__ . '/admin/classloader.php';

if (isset($_POST['insertNewAdminBtn'])) {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $contact_number = htmlspecialchars(trim($_POST['contact_number']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {
        if ($password == $confirm_password) {
            if (!$userObj->usernameExists($username)) {
                if ($userObj->registerUser($username, $email, $password, $contact_number, 1, 1)) {
                    $_SESSION['message'] = "Fiverr Administrator created successfully!";
                    $_SESSION['status'] = '200';
                    header("Location: login.php");
                } else {
                    $_SESSION['message'] = "An error occurred with the query!";
                    $_SESSION['status'] = '400';
                    header("Location: admin_register.php");
                }
            } else {
                $_SESSION['message'] = $username . " as username is already taken";
                $_SESSION['status'] = '400';
                header("Location: admin_register.php");
            }
        } else {
            $_SESSION['message'] = "Please make sure both passwords are equal";
            $_SESSION['status'] = '400';
            header("Location: admin_register.php");
        }
    } else {
        $_SESSION['message'] = "Please make sure there are no empty input fields";
        $_SESSION['status'] = '400';
        header("Location: admin_register.php");
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: "Arial";
            background-image: url("https://images.unsplash.com/photo-1501504905252-473c47e087f8?q=80&w=1074&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D");
        }
    </style>
    <title>Fiverr | Admin Registration</title>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 p-5">
                <div class="card shadow">
                    <div class="card-header bg-warning">
                        <h2><i class="fas fa-crown"></i> Fiverr Administrator Registration</h2>
                    </div>
                    <form method="POST">
                        <div class="card-body">
                            <?php  
                            if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
                                if ($_SESSION['status'] == "200") {
                                    echo "<div class='alert alert-success'>{$_SESSION['message']}</div>";
                                } else {
                                    echo "<div class='alert alert-danger'>{$_SESSION['message']}</div>"; 
                                }
                            }
                            unset($_SESSION['message']);
                            unset($_SESSION['status']);
                            ?>
                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" class="form-control" name="username" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="contact_number">Contact Number</label>
                                <input type="text" class="form-control" name="contact_number" required>
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <div class="form-group">
                                <label for="confirm_password">Confirm Password</label>
                                <input type="password" class="form-control" name="confirm_password" required>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-700 space-x-3">
                                    <a href="login.php" class="underline hover:text-black">Back to Login</a>
                                    <span class="text-gray-400">|</span>
                                    <a href="client/register.php" class="underline hover:text-black">Register as Client</a>
                                    <span class="text-gray-400">|</span>
                                    <a href="freelancer/register.php" class="underline hover:text-black">Register as Freelancer</a>
                                    <input type="submit" class="btn btn-warning float-right mt-4 mb-4" name="insertNewAdminBtn" value="Create Admin Account">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
