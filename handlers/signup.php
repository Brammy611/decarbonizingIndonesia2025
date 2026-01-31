<?php
require_once '../config/database.php';
session_start();

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data
}

// Check database connection
if (!$link) {
    die("Connection failed: " . mysqli_connect_error())
}

// Validate CSRF token
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('CSRF token validation failed')
    }

    $name = $email = $password = $confirm_password = "";
    $name_err = $email_err = $password_err = $confirm_password_err = "";

    // Validate name
    if(empty(trim($_POST["name"]))){
        $name_err = "Please enter your name."
    } else{
        $name = sanitize_input($_POST["name"])
    }

    // Validate email
    if(empty(trim($_POST["email"]))){
        $email_err = "Please enter an email.";
    } else{
        $email_input = sanitize_input($_POST["email"]);
        if(!filter_var($email_input, FILTER_VALIDATE_EMAIL)){
            $email_err = "Invalid email format.";
        } else{
            $sql = "SELECT id FROM users WHERE email = ?";
            if($stmt = mysqli_prepare($link, $sql)){
                mysqli_stmt_bind_param($stmt, "s", $param_email);
                $param_email = $email_input;
                if(mysqli_stmt_execute($stmt)){
                    mysqli_stmt_store_result($stmt);
                    if(mysqli_stmt_num_rows($stmt) == 1){
                        $email_err = "This email is already taken.";
                    } else{
                        $email = $email_input;
                    }
                } else{
                    $_SESSION['signup_err'] = "Oops! Something went wrong. Please try again later.";
                    header("location: ../signup.php");
                    exit();
                }
                mysqli_stmt_close($stmt);
            }
        }
    }

    // Validate password
    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter a password.";
    } elseif(strlen(trim($_POST["password"])) < 8){
        $password_err = "Password must have at least 8 characters.";
    } elseif(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/", trim($_POST["password"]))){
        $password_err = "Password must contain at least one uppercase letter, one lowercase letter, and one number.";
    } else{
        $password = trim($_POST["password"]);
    }

    // Validate confirm password
    if(empty(trim($_POST["confirm_password"]))){
        $confirm_password_err = "Please confirm password.";
    } else{
        $confirm_password = trim($_POST["confirm_password"]);
        if(empty($password_err) && ($password != $confirm_password)){
            $confirm_password_err = "Password did not match.";
        }
    }

    // Check input errors before inserting into database
    if(empty($name_err) && empty($email_err) && empty($password_err) && empty($confirm_password_err)){
        $sql = "INSERT INTO users (name, email, password, created_at) VALUES (?, ?, ?, NOW())";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "sss", $param_name, $param_email, $param_password);
            $param_name = $name;
            $param_email = $email;
            $param_password = password_hash($password, PASSWORD_DEFAULT);

            if(mysqli_stmt_execute($stmt)){
                $_SESSION['signup_success'] = "Registration successful! Please login.";
                header("location: ../login.php");
                exit();
            } else{
                $_SESSION['signup_err'] = "Something went wrong. Please try again later.";
                header("location: ../signup.php");
                exit();
            }
            mysqli_stmt_close($stmt);
        }
    } else {
        $_SESSION['signup_errors'] = [
            'name_err' => $name_err,
            'email_err' => $email_err,
            'password_err' => $password_err,
            'confirm_password_err' => $confirm_password_err
        ];
        $_SESSION['signup_old_input'] = $_POST;
        header("location: ../signup.php");
        exit();
    }
    
    mysqli_close($link);
}
?>