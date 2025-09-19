<?php
require_once 'admin/classloader.php';

$user = new User();
$username = 'admin';
$email = 'admin@fiverr.com';
$password = 'admin123';
$contact_number = '1234567890';
$is_client = 1; 
$is_fiverr_administrator = 1;


if ($user->registerUser($username, $email, $password, $contact_number, $is_client, $is_fiverr_administrator)) {
    echo "Fiverr Administrator created successfully!\n";
    echo "Username: $username\n";
    echo "Email: $email\n";
    echo "Password: $password\n";
    echo "You can now login with these credentials.\n";
} else {
    echo "Failed to create fiverr administrator.\n";
}
?>
