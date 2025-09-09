<?php
// filepath: c:\Users\Choudjay\Desktop\SITEGYMPLUS\contact.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);

    $to = "gymplus77@gmail.com";
    $subject = "Nouveau message depuis le site GYM PLUS";
    $body = "Nom: $nom\nEmail: $email\nMessage:\n$message";
    $headers = "From: $email\r\nReply-To: $email\r\n";

    if (mail($to, $subject, $body, $headers)) {
        echo "<p>Merci, votre message a bien été envoyé !</p>";
    } else {
        echo "<p>Erreur lors de l'envoi. Veuillez réessayer.</p>";
    }
}
?>