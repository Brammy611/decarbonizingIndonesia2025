<?php
session_start();
require_once '../vendor/autoload.php';
require_once '../config/database.php'; // Untuk koneksi DB
require_once '../config/google_auth.php'; // Untuk GOOGLE_CLIENT_ID, dll.

$client = new Google_Client();
$client->setClientId(GOOGLE_CLIENT_ID);
$client->setClientSecret(GOOGLE_CLIENT_SECRET);
$client->setRedirectUri(GOOGLE_REDIRECT_URI);
$client->addScope("email");
$client->addScope("profile");

if (isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    if (!isset($token['error'])) {
        $client->setAccessToken($token['access_token']);

        // Dapatkan info profil pengguna
        $google_oauth = new Google_Service_Oauth2($client);
        $google_account_info = $google_oauth->userinfo->get();

        $google_id = $google_account_info->id;
        $email = $google_account_info->email;
        $name = $google_account_info->name;
        // $picture = $google_account_info->picture;

        // Cek apakah pengguna sudah ada di database
        $sql = "SELECT id, name, email FROM users WHERE google_id = ? OR email = ?"; // Bisa juga cek email jika google_id belum ada
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ss", $google_id, $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) == 1) {
                // Pengguna sudah ada, login
                mysqli_stmt_bind_result($stmt, $id, $db_name, $db_email);
                mysqli_stmt_fetch($stmt);

                $_SESSION["loggedin"] = true;
                $_SESSION["id"] = $id;
                $_SESSION["name"] = $db_name; // atau $name dari google
                $_SESSION["email"] = $db_email; // atau $email dari google

                // Update google_id jika login via email dan google_id kosong
                if(empty($row['google_id'])){
                    $update_sql = "UPDATE users SET google_id = ? WHERE email = ?";
                    if($update_stmt = mysqli_prepare($link, $update_sql)){
                        mysqli_stmt_bind_param($update_stmt, "ss", $google_id, $email);
                        mysqli_stmt_execute($update_stmt);
                        mysqli_stmt_close($update_stmt);
                    }
                }

            } else {
                // Pengguna belum ada, daftarkan
                $insert_sql = "INSERT INTO users (name, email, google_id, password) VALUES (?, ?, ?, NULL)"; // Password bisa NULL untuk Google Auth
                if ($insert_stmt = mysqli_prepare($link, $insert_sql)) {
                    mysqli_stmt_bind_param($insert_stmt, "sss", $name, $email, $google_id);
                    if (mysqli_stmt_execute($insert_stmt)) {
                        $_SESSION["loggedin"] = true;
                        $_SESSION["id"] = mysqli_insert_id($link); // Dapatkan ID pengguna baru
                        $_SESSION["name"] = $name;
                        $_SESSION["email"] = $email;
                    } else {
                        // Gagal mendaftarkan, mungkin tampilkan error
                        $_SESSION["login_error"] = "Could not register your Google account. Please try again.";
                        header("location: ../login.php");
                        exit;
                    }
                    mysqli_stmt_close($insert_stmt);
                }
            }
            mysqli_stmt_close($stmt);
            header("location: ../home.php"); // Arahkan ke halaman utama setelah login/register
            exit;
        }
    } else {
        // Error saat mengambil token
        $_SESSION["login_error"] = "Google authentication failed: " . htmlspecialchars($token['error_description']);
        header("location: ../login.php");
        exit;
    }
} else {
    // Tidak ada 'code', mungkin akses langsung atau error dari Google
    // Redirect ke halaman login atau tampilkan error
    header("location: ../login.php");
    exit;
}
mysqli_close($link);
?>