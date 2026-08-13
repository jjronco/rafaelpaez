<?php
/**
 * @version 1.0
 */

require("class.phpmailer.php");
require("class.smtp.php");

// Valores enviados desde el formulario
if (!isset($_POST["nombre"]) || !isset($_POST["email"]) || !isset($_POST["comentario"])) {
    die("Es necesario completar todos los datos del formulario.");
}
$nombre = $_POST["nombre"];
$email = $_POST["email"];
$comentario = $_POST["comentario"];

// Datos de la cuenta de correo utilizada para enviar vía SMTP
$smtpHost = "mail.rafaelpaez.com.ar";  // Dominio alternativo brindado en el email de alta 
$smtpUsuario = "consulta@rafaelpaez.com.ar";  // Mi cuenta de correo
$smtpClave = "@Cordoba223";  // Mi contraseña

// Email donde se enviarán los datos cargados en el formulario de contacto
$emailDestino = "consulta@rafaelpaez.com.ar";  // Cambia el correo de destino aquí

$mail = new PHPMailer();
$mail->IsSMTP();
$mail->SMTPAuth = true;
$mail->Port = 465;
$mail->SMTPSecure = 'ssl';
$mail->IsHTML(true);
$mail->CharSet = "utf-8";

// VALORES A MODIFICAR //
$mail->Host = $smtpHost;
$mail->Username = $smtpUsuario;
$mail->Password = $smtpClave;

$mail->From = $email; // Email desde donde envío el correo.
$mail->FromName = $nombre;
$mail->AddAddress($emailDestino); // Esta es la dirección a donde enviamos los datos del formulario

$mail->Subject = "Formulario de contacto"; // Este es el titulo del email.
$comentarioHtml = nl2br($comentario);
$mail->Body = "{$comentarioHtml} <br /><br />Formulario de contacto del Sitio Web<br />"; // Texto del email en formato HTML
$mail->AltBody = "{$comentario} \n\n"; // Texto sin formato HTML
// FIN - VALORES A MODIFICAR //

$estadoEnvio = $mail->Send();
if ($estadoEnvio) {
    header('Location: contact.php?envio=ok#contacto');
    exit();
} else {
    // Diseño mejorado para el mensaje de error
    echo '
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Error en el envío</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #f4f4f4;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .error-container {
                background-color: #fff;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                text-align: center;
                max-width: 400px;
                width: 100%;
            }
            .error-container h1 {
                color: #d9534f;
                font-size: 24px;
                margin-bottom: 10px;
            }
            .error-container p {
                color: #333;
                font-size: 16px;
                margin-bottom: 20px;
            }
            .error-container a {
                color: #5bc0de;
                text-decoration: none;
                font-weight: bold;
            }
            .error-container a:hover {
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
        <div class="error-container">
            <h1>¡Error en el envío!</h1>
            <p>Ocurrió un error inesperado al enviar el formulario. Por favor, intenta nuevamente más tarde.</p>
            <p>Si el problema persiste, puedes contactarnos directamente a <a href="mailto:rafaelpaez515@gmail.com">rafaelpaez515@gmail.com</a>.</p>
        </div>
    </body>
    </html>
    ';
}
?>