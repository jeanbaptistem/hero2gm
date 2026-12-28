<?php
// Started by every page. Errors go to the log: their text can reveal the server and the database.
set_exception_handler(function ($erreur) {
    error_log($erreur);
    while (ob_get_level()) {
        ob_end_clean();
    }
    http_response_code(500);
    die('Une erreur est survenue. Merci de réessayer.');
});

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => getenv('DYNO') !== false,
    'use_strict_mode' => true,
]);

function e($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8', false);
}

function ouvrir_session($id, $identifiant)
{
    session_regenerate_id(true);
    $_SESSION['connect'] = true;
    $_SESSION['joueur_id'] = $id;
    $_SESSION['identifiant'] = $identifiant;
}

function exiger_connexion()
{
    if (!isset($_SESSION['joueur_id'])) {
        header('Location: index.php#connect');
        exit;
    }
}

// Another site must not be able to log a player in, or to change a game, through a link or a form.
function refuser_autre_site()
{
    if (($_SERVER['HTTP_SEC_FETCH_SITE'] ?? '') === 'cross-site') {
        header('Location: index.php');
        exit;
    }
}
