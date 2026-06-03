<?php
// imposto il JSON come formato di risposta
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Authorization, Content-Type");

// recuora il persorso, se non lo trova lo calcola
$percorso = $_SERVER['PATH_INFO'] ?? '';
if (empty($percorso)) {
    $percorso = str_replace($_SERVER['SCRIPT_NAME'], '', $_SERVER['REQUEST_URI']);
}
$percorso = explode('?', $percorso)[0];

// in base alla scelta il Gateway decide che fare
switch ($percorso) {
    
    // nessun controllo
    case '/login':
        require 'api_utenti.php';
        break;

    //richiede autenticazione tramite token
    case '/tutti':
    case '/squadra':
    case '/moderni':
        
        // legge tutti glie headers e cerca l'header 'Authorization' inviato dal frontend
        $headers = getallheaders();
        $auth_header = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        // controllo se il token è assente o errato
        if ($auth_header !== "Bearer token-segreto-5A") {
            http_response_code(401); // 401 Unauthorized
            echo json_encode(["errore" => "Accesso negato. Token mancante o non valido."]);
            exit; 
        }

        // se il token valido, passa il controllo al microservizio dei dati
        require 'api_sport.php';
        break;

    // 3. Rotta NON TROVATA
    default:
        http_response_code(404); // 404 Not Found
        echo json_encode(["errore" => "Rotta sconosciuta."]);
        break;
}
?>