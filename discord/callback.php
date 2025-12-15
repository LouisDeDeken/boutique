<?php
session_start();

// Discord OAuth2 settings
$client_id = '1450054104394240181';
$client_secret = 'kl6xSRPddDI6fPASgzmBjRndJgZhAql0';
$redirect_uri = 'http://localhost/boutique/discord/callback.php';

// Si on a reçu le code après connexion
if (isset($_GET['code'])) {
    $code = $_GET['code'];

    // Échange du code contre un token
    $token_url = "https://discord.com/api/oauth2/token";
    $data = [
        "client_id" => $client_id,
        "client_secret" => $client_secret,
        "grant_type" => "authorization_code",
        "code" => $code,
        "redirect_uri" => $redirect_uri,
        "scope" => "identify email"
    ];

    $options = [
        "http" => [
            "header"  => "Content-type: application/x-www-form-urlencoded\r\n",
            "method"  => "POST",
            "content" => http_build_query($data),
        ],
    ];

    $context  = stream_context_create($options);
    $response = file_get_contents($token_url, false, $context);
    $token = json_decode($response, true);

    // Récupération des informations utilisateur
    $user_url = "https://discord.com/api/users/@me";
    $opts = [
        "http" => [
            "header" => "Authorization: Bearer " . $token['access_token'],
            "method" => "GET"
        ]
    ];
    $ctx = stream_context_create($opts);
    $user = json_decode(file_get_contents($user_url, false, $ctx), true);

    // Stockage dans la session
    $_SESSION['discord_user'] = $user;

    // Redirection vers la page d'accueil ou tableau de bord
    header("Location: index.php");
    exit;
} else {
    // Pas de code, erreur ou accès direct
    header("Location: http://localhost/boutique");
}