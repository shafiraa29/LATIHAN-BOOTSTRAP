<?php
// KONEKSI DATABASE (KONEKSI SENDIRI, TIDAK DIPISAH)
$conn = mysqli_connect("localhost", "root", "", "nomnom");

if (!$conn) {
    die("Koneksi database gagal");
}

// PROSES SAAT TOMBOL SEND DIKLIK
if (isset($_POST['send'])) {

    // AMBIL DATA DARI FORM
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $mobile  = mysqli_real_escape_string($conn, $_POST['mobile']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // QUERY INSERT
    $query = "INSERT INTO contact_messages 
              (name, mobile, email, subject, message)
              VALUES 
              ('$name', '$mobile', '$email', '$subject', '$message')";

    // EKSEKUSI QUERY
    if (mysqli_query($conn, $query)) {

        // SWEETALERT BERHASIL
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <script src='https://unpkg.com/sweetalert/dist/sweetalert.min.js'></script>
        </head>
        <body>
            <script>
                swal({
                    title: 'Berhasil!',
                    text: 'Pesan kamu berhasil dikirim.',
                    icon: 'success',
                    button: 'OK'
                }).then(() => {
                    window.location.href = 'contact.php';
                });
            </script>
        </body>
        </html>
        ";

    } else {

        // SWEETALERT GAGAL
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <script src='https://unpkg.com/sweetalert/dist/sweetalert.min.js'></script>
        </head>
        <body>
            <script>
                swal({
                    title: 'Gagal!',
                    text: 'Pesan gagal dikirim ke database.',
                    icon: 'error',
                    button: 'Coba Lagi'
                }).then(() => {
                    window.history.back();
                });
            </script>
        </body>
        </html>
        ";
    }
}
?>
