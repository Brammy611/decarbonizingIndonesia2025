<?php
require_once '../config/database.php';
session_start();

// Check if already logged in
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: ../registration.php");
    exit;
}

// Initialize variables
$email = $password = "";
$email_err = $password_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('CSRF token validation failed');
    }

    // Check database connection
    if (!$link) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Validate email
    if(empty(trim($_POST["email"]))){
        $email_err = "Please enter email.";
    } else{
        $email = trim($_POST["email"]);
    }
    
    // Validate password
    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter your password.";
    } else{
        $password = trim($_POST["password"]);
    }
    
    // Validate credentials
    if(empty($email_err) && empty($password_err)){
        $sql = "SELECT id, name, email, password FROM users WHERE email = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            $param_email = $email;
            
            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_store_result($stmt);
                
                if(mysqli_stmt_num_rows($stmt) == 1){
                    mysqli_stmt_bind_result($stmt, $id, $name, $email, $hashed_password);
                    if(mysqli_stmt_fetch($stmt)){
                        if(password_verify($password, $hashed_password)){
                            // Password is correct, start a new session
                            session_start();
                            
                            // Store data in session variables
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["name"] = $name;
                            $_SESSION["email"] = $email;
                            
                            // Redirect user to welcome page
                            header("location: ../index.php");
                            exit();
                        } else{
                            $_SESSION['login_err'] = "Invalid email or password.";
                        }
                    }
                } else{
                    $_SESSION['login_err'] = "Invalid email or password.";
                }
            } else{
                $_SESSION['login_err'] = "Oops! Something went wrong. Please try again later.";
            }

            mysqli_stmt_close($stmt);
        }
    }
    
    // If there are errors, redirect back to login page
    if(!empty($email_err) || !empty($password_err)){
        $_SESSION['login_errors'] = [
            'email_err' => $email_err,
            'password_err' => $password_err
        ];
        $_SESSION['login_old_input'] = ['email' => $email];
    }
    
    header("location: ../login.php");
    exit();
    
    mysqli_close($link);
}
?>