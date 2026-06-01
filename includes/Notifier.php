<?php
final class Notifier
{
    public static function sendEmail(string $to, string $subject, string $body): bool
    {
        $config = require __DIR__ . '/../config/app.php';

        if (class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = $config['mail']['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $config['mail']['username'];
            $mail->Password = $config['mail']['password'];
            $mail->Port = $config['mail']['port'];
            $mail->setFrom($config['mail']['from_email'], $config['mail']['from_name']);
            $mail->addAddress($to);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;
            return $mail->send();
        }

        return mail($to, $subject, strip_tags($body), 'Content-Type: text/html; charset=UTF-8');
    }

    public static function sendSms(string $phone, string $message): bool
    {
        $config = require __DIR__ . '/../config/app.php';
        $sms = $config['sms'];

        if ($sms['provider'] === 'twilio') {
            $url = "https://api.twilio.com/2010-04-01/Accounts/{$sms['twilio_sid']}/Messages.json";
            $payload = http_build_query(['From' => $sms['twilio_from'], 'To' => $phone, 'Body' => $message]);
            $headers = ['Content-Type: application/x-www-form-urlencoded'];
            $auth = base64_encode($sms['twilio_sid'] . ':' . $sms['twilio_token']);
            $headers[] = 'Authorization: Basic ' . $auth;
        } else {
            $url = 'https://www.fast2sms.com/dev/bulkV2';
            $payload = http_build_query(['route' => 'q', 'message' => $message, 'language' => 'english', 'numbers' => $phone]);
            $headers = ['authorization: ' . $sms['fast2sms_key'], 'Content-Type: application/x-www-form-urlencoded'];
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 15,
        ]);
        curl_exec($ch);
        $ok = curl_getinfo($ch, CURLINFO_HTTP_CODE) < 400;
        curl_close($ch);
        return $ok;
    }
}

