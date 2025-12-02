<?php
// reservar.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Recoger datos del formulario
    $room = strip_tags($_POST['room_name']);
    $checkin = strip_tags($_POST['checkin']);
    $checkout = strip_tags($_POST['checkout']);
    $name = strip_tags($_POST['name']);
    $lastname = strip_tags($_POST['lastname']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone = strip_tags($_POST['phone']);
    $payment = strip_tags($_POST['payment_method']);
    $total = strip_tags($_POST['total_price']);

    // 2. Configurar correos de destino
    $toHotel = "vladezrafael14@gmail.com"; // TU CORREO PRINCIPAL
    $subjectHotel = "Nueva Solicitud de Reserva - " . $name . " " . $lastname;

    // 3. Crear mensaje para el HOTEL
    $messageHotel = "
    <html>
    <head><title>Nueva Reserva Web</title></head>
    <body>
        <h2>¡Nueva Solicitud de Reserva!</h2>
        <p><strong>Cliente:</strong> $name $lastname</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Teléfono:</strong> $phone</p>
        <hr>
        <h3>Detalles de la Reserva:</h3>
        <p><strong>Habitación:</strong> $room</p>
        <p><strong>Llegada:</strong> $checkin</p>
        <p><strong>Salida:</strong> $checkout</p>
        <p><strong>Total Estimado:</strong> $$total MXN</p>
        <p><strong>Método de Pago Preferido:</strong> $payment</p>
        <br>
        <p><em>Por favor contacta al cliente para confirmar el pago.</em></p>
    </body>
    </html>
    ";

    // 4. Crear mensaje para el CLIENTE (Confirmación)
    $subjectClient = "Recibimos tu solicitud - Hotel BAMBUVILLAS";
    $messageClient = "
    <html>
    <head><title>Confirmación de Solicitud</title></head>
    <body>
        <h2>Hola $name,</h2>
        <p>Hemos recibido tu solicitud de reserva para la <strong>$room</strong>.</p>
        <p>Fechas: Del $checkin al $checkout.</p>
        <p>Total a confirmar: $$total MXN</p>
        <br>
        <p>En breve nos pondremos en contacto contigo para proporcionarte los datos de pago ($payment) y confirmar tu estancia.</p>
        <br>
        <p>Atentamente,<br>Equipo Bambuvillas</p>
    </body>
    </html>
    ";

    // 5. Cabeceras para enviar HTML
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: bambuvillaswellnes.com" . "\r\n"; // Asegúrate que este dominio coincida con tu hostinger si es posible

    // 6. Enviar los correos
    mail($toHotel, $subjectHotel, $messageHotel, $headers);
    mail($email, $subjectClient, $messageClient, $headers);

    echo "Success";
} else {
    echo "Error";
}
?>