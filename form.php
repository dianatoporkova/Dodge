<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $message = trim($_POST["message"]);
    $to = "dianatoporkova309@gmail.com";

    $email_subject = "Новое сообщение с сайта Dodge | " . $subject;

    $email_body = "Поступило новое сообщение с сайта Dodge.\n\n";
    $email_body .= "ФИО: " . $name . "\n";
    $email_body .= "Email: " . $email . "\n";
    $email_body .= "Телефон: " . $phone . "\n";
    $email_body .= "Сообщение:\n" . $message . "\n";

    $headers = "From: " . $email . "\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    if (mail($to, $email_subject, $email_body, $headers)) {
        header("Location: dodge.html?status=success");
        exit();
    } else {
        header("Location: dodge.html?status=error");
        exit();
    }
} else {
    header("Location: dodge.html");
    exit();
}
?>