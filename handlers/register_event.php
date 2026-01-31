<?php
require_once '../config/database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['register_error'] = 'Invalid form submission.';
        header('Location: ../register.php');
        exit();
    }

    // Collect form data
    $team_name = mysqli_real_escape_string($link, $_POST['team_name']);
    $university = mysqli_real_escape_string($link, $_POST['university_name']);
    $leader_major = mysqli_real_escape_string($link, $_POST['leader_major']);
    $leader_name = mysqli_real_escape_string($link, $_POST['leader_name']);
    $leader_gender = mysqli_real_escape_string($link, $_POST['leader_gender']);
    $leader_phone = mysqli_real_escape_string($link, $_POST['leader_phone']);
    $leader_email = mysqli_real_escape_string($link, $_POST['leader_email']);
    $leader_id = mysqli_real_escape_string($link, $_POST['leader_student_id']);
    $event_type = mysqli_real_escape_string($link, $_POST['event_type']);
    $member1_name = mysqli_real_escape_string($link, $_POST['member1_name']);
    $member1_gender = mysqli_real_escape_string($link, $_POST['member1_gender']);
    $member1_student_id = mysqli_real_escape_string($link, $_POST['member1_student_id']);
    $member2_name = mysqli_real_escape_string($link, $_POST['member2_name']);
    $member2_gender = mysqli_real_escape_string($link, $_POST['member2_gender']);
    $member2_student_id = mysqli_real_escape_string($link, $_POST['member2_student_id']);
    $agreed_terms = isset($_POST['agreed_terms']) ? 1 : 0;

    // Handle file uploads
    $follow_proof = mysqli_real_escape_string($link, $_POST['follow_proof']);
    $twibbon_proof = mysqli_real_escape_string($link, $_POST['twibbon_proof']);
    
    // if(isset($_FILES['follow_proof']) && $_FILES['follow_proof']['error'] == 0) {
    //     $follow_proof = uploadFile($_FILES['follow_proof'], 'follow_proof');
    // }
    
    // if(isset($_FILES['twibbon_proof']) && $_FILES['twibbon_proof']['error'] == 0) {
    //     $twibbon_proof = uploadFile($_FILES['twibbon_proof'], 'twibbon_proof');
    // }

    // Insert into database
    $sql = "INSERT INTO event_registrations (
    team_name, university_name, leader_major, leader_name, leader_gender,
    leader_phone, leader_email, leader_student_id,
    member1_name, member1_gender, member1_student_id,
    member2_name, member2_gender, member2_student_id,
    event_type, proof_follow_path, proof_twibbon_path,
    agreed_terms
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "sssssssssssssssssi",
            $team_name, $university, $leader_major, $leader_name, $leader_gender,
            $leader_phone, $leader_email, $leader_id,
            $member1_name, $member1_gender, $member1_student_id,
            $member2_name, $member2_gender, $member2_student_id,
            $event_type, $follow_proof, $twibbon_proof,
            $agreed_terms
        );


        if(mysqli_stmt_execute($stmt)) {
            $_SESSION['register_success'] = "Registration successful! We will contact you soon.";
            header("Location: ../register.php");
            exit();
        } else {
            $_SESSION['register_error'] = "Error during registration. Please try again.";
            header("Location: ../register.php");
            exit();
        }
        mysqli_stmt_close($stmt);
    }
}

function uploadFile($file, $prefix) {
    $target_dir = "../uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $new_filename = $prefix . "_" . time() . "." . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $new_filename;
    }
    return '';
}
?>