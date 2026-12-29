<?php
 use PHPMailer\PHPMailer\PHPMailer;
 use PHPMailer\PHPMailer\Exception;

 require "phpmailer/src/Exception.php";
 require "phpmailer/src/PHPMailer.php";
 require "phpmailer/src/SMTP.php";

 $config = include __DIR__ . "/config.php";

 header('Content-Type: application/json; charset=utf-8');

 // $mailDebug = true;
  // if ($mailDebug) {
   // configuraremos $mail->SMTPDebug y Debugoutput más abajo, después de crear $mail
  // }

 if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nombre = htmlspecialchars($_POST["nombre"]);
  $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
  $asunto = htmlspecialchars($_POST["asunto"]);
  $mensaje = htmlspecialchars($_POST["mensaje"]);

  $mail = new PHPMailer(true);

  // if (isset($mailDebug) && $mailDebug) {
  //  $mail->SMTPDebug = 2;
  //  $mail->Debugoutput = function($str, $level) {
  //   file_put_contents(__DIR__ . '/smtp_debug.log', date('[Y-m-d H:i:s] '). $str . PHP_EOL, FILE_APPEND);
  //  };
  // }

  try {
   $mail->isSMTP();
   $mail->Host = $config["SMTP_HOST"];
   $mail->SMTPAuth = true;
   $mail->Username = $config["SMTP_USER"];
   $mail->Password = $config["SMTP_PASS"];
   $mail->SMTPSecure = $config["SMTP_SECURE"];
   $mail->Port = $config["SMTP_PORT"];

   $mail->setFrom($config["FROM_EMAIL"], $config["FROM_NAME"]);
   $mail->addAddress($config["TO_EMAIL"], $config["TO_NAME"]);
   $mail->addReplyTo($email, $nombre);

   $mail->Subject = "Formulario - Correo de contacto";

   $mail->isHTML(true);
   $mail->Body = "
    <h2>Nuevo mensaje recibido:</h2>
    <p><strong>Nombre:</strong> $nombre</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>Asunto:</strong> $asunto</p>
    <p><strong>Mensaje:</strong> $mensaje</p>
   ";

   $mail->send();

   echo json_encode(["status" => "success", "message" => "Correo enviado correctamente"]);
  } catch (Exception $e) {
   // echo json_encode(["status" => "error", "message" => "Error al enviar el correo: {$mail->ErrorInfo}"]);
   echo json_encode(["status" => "error", "message" => "Error al enviar el correo"]);
  }
 } else {
  echo json_encode(["status" => "error", "message" => "Método no permitido"]);
 }
?>