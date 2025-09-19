<?php 
require_once __DIR__ . '/freelancer/classes/Database.php';
require_once __DIR__ . '/freelancer/classes/User.php';

$user = new User();
$user->startSession();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['loginUserBtn'])) {
	$email = trim($_POST['email'] ?? '');
	$password = trim($_POST['password'] ?? '');

	if (!empty($email) && !empty($password)) {
	if ($user->loginUser($email, $password)) {
		$isClient = !empty($_SESSION['is_client']);
		
		$isAdmin = !empty($_SESSION['is_fiverr_administrator']);
		
		if ($isAdmin) {
			
			header('Location: admin/admin_dashboard.php');
		} else {
			header('Location: ' . ($isClient ? 'client/index.php' : 'freelancer/index.php'));
		}
		exit();
		} else {
			$_SESSION['message'] = 'Username/password invalid';
			$_SESSION['status'] = '400';
		}
	} else {
		$_SESSION['message'] = 'Please make sure there are no empty input fields';
		$_SESSION['status'] = '400';
	}
}?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      body {
        font-family: "Arial";
        background-image: url("https://images.unsplash.com/photo-1501504905252-473c47e087f8?q=80&w=1074&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D");
      }
    </style>
    <title>Fiverr | Login</title>
  </head>
  <body>
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-8 p-5">
          <div class="card shadow">
            <div class="card-header">
              <h2>Welcome to Fiver Login Now!</h2>
            </div>
            <form action="client/core/handleForms.php" method="POST">
              <div class="card-body">
                <?php  
                if (isset($_SESSION['message']) && isset($_SESSION['status'])) {

                  if ($_SESSION['status'] == "200") {
                    echo "<h1 style='color: green;'>{$_SESSION['message']}</h1>";
                  }

                  else {
                    echo "<h1 style='color: red;'>{$_SESSION['message']}</h1>"; 
                  }

                }
                unset($_SESSION['message']);
                unset($_SESSION['status']);
              ?>
                <div class="form-group">
                  <label for="exampleInputEmail1">Email</label>
                  <input type="email" class="form-control" name="email">
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail1">Password</label>
                  <input type="password" class="form-control" name="password">
                  
                </div>

                <div class="flex items-center justify-between">
                  <div class="text-sm text-gray-700 space-x-3">
                    <a href="client/register.php" class="underline hover:text-black">Register as Client</a>
                    <span class="text-gray-400">|</span>
                    <a href="freelancer/register.php" class="underline hover:text-black">Register as Freelancer</a>
                    <span class="text-gray-400">|</span>
                    <a href="admin_register.php" class="underline hover:text-black text-warning">Register as Admin</a>
                    <input type="submit" class="btn btn-primary float-right mt-4 mb-4" name="loginUserBtn">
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