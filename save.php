<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phone = $_POST['phone'] ?? 'غير معروف';
    $password = $_POST['password'] ?? 'غير معروف';

    file_put_contents('/home/kali/Downloads/data/data.txt', $data, FILE_APPEND);
}
?>