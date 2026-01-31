document.addEventListener('DOMContentLoaded', function () {
    const loginForm = document.getElementById('loginForm');
    const signupForm = document.getElementById('signupForm');
    const googleLoginButton = document.getElementById('googleLogin'); // Di login.html
    const googleSignupButton = document.getElementById('googleSignup'); // Di signup.html

    if (loginForm) {
        // Logika form login manual bisa ditambahkan di sini jika perlu validasi sisi klien
        // atau AJAX submission, tapi action form sudah mengarah ke PHP handler.
    }

    if (signupForm) {
        // Logika form signup manual
    }

    // Fungsi untuk mengarahkan ke proses otentikasi Google
    function redirectToGoogleAuth() {
        // Arahkan ke skrip PHP yang akan membuat URL otorisasi Google
        // Ganti 'your-project-name' dengan nama direktori proyek Anda
        window.location.href = 'handlers/google_auth_redirect.php';
    }

    if (googleLoginButton) {
        googleLoginButton.addEventListener('click', redirectToGoogleAuth);
    }

    if (googleSignupButton) {
        googleSignupButton.addEventListener('click', redirectToGoogleAuth);
    }

    // Untuk menampilkan pesan error dari session PHP di halaman signup
    // Anda perlu menambahkan elemen di signup.html untuk menampilkan error ini
    // Contoh: <div id="nameError" class="text-danger"></div>
    // Lalu di PHP handler signup.php, jika ada error, simpan di $_SESSION
    // dan di signup.php (halaman), cek session dan tampilkan.
    // Atau, Anda bisa juga menangani ini via JavaScript jika melakukan submit AJAX.

    // Contoh sederhana menampilkan pesan sukses/error dari query string (jika Anda redirect dengan parameter)
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');
    const msg = urlParams.get('msg');

    if (status === 'success_signup' && msg) {
        alert(decodeURIComponent(msg)); // Tampilkan pesan sukses signup
    } else if (status === 'error_login' && msg) {
        const loginErrorDiv = document.getElementById('loginErrorDisplay'); // Anda perlu elemen ini di login.html
        if(loginErrorDiv) loginErrorDiv.textContent = decodeURIComponent(msg);
    }

});