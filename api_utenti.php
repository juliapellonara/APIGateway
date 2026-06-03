<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // leggo i dati inviati dal frontend in formato JSON
    $dati_ricevuti = json_decode(file_get_contents("php://input"), true);
    
    //controllo se sono vuoti
    $username = $dati_ricevuti['username'] ?? '';
    $password = $dati_ricevuti['password'] ?? '';

    // controllo credenziali inserite
    if ($username === "admin" && $password === "password123") {
        http_response_code(200);
        echo json_encode([
            "messaggio" => "Login effettuato con successo!",
            "token" => "token-segreto-5A", //token simulato per far capire che l'utente si è già loggato
            "utente" => [
                "username" => "admin",
                "ruolo" => "Amministratore"
            ]
        ]);
    } else {
        http_response_code(401);
        echo json_encode(["errore" => "Credenziali errate"]);
    }
    exit;
}

http_response_code(405);
echo json_encode(["errore" => "Metodo POST per login"]);
exit;
?>