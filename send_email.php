<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

function sendAppointmentEmail($toEmail, $toName, $appointmentDate, $reason) {
    $mail = new PHPMailer(true);

    try {
        // SERVER SMTP GMAIL
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        // GANTI DENGAN EMAIL ANDA
        $mail->Username   = '2023437202@student.uitm.edu.my';       // 👈 email Gmail anda
        $mail->Password   = 'vdlxjkvcpdlrbvbm';      // 👈 password khas (bukan password biasa)

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 465;

        // PENERIMA
        $mail->setFrom('youremail@gmail.com', 'UniHealth');
        $mail->addAddress($toEmail, $toName);

        // KANDUNGAN EMEL
        $mail->isHTML(true);
        $mail->Subject = 'Pengesahan Temujanji';
        $mail->Body    = "
            Hai <strong>$toName</strong>,<br><br>
            Temujanji anda telah direkodkan.<br>
            <strong>Tarikh:</strong> $appointmentDate<br>
            <strong>Sebab:</strong> $reason<br><br>
            Terima kasih.<br>UniHealth
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
    echo "Emel gagal dihantar. Error: {$mail->ErrorInfo}";
    return false;
}

}
