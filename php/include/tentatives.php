<?php
// Ten wrong passwords block a username for five minutes. Not per IP address: a whole class shares one.
// Kept in the temporary folder of the server, which works because the site runs on a single dyno.
const TENTATIVES_MAX = 10;
const TENTATIVES_DUREE = 300;

function fichier_tentatives($identifiant)
{
    return sys_get_temp_dir() . '/connexion-' . hash('sha256', $identifiant);
}

function est_bloque($identifiant)
{
    $fichier = fichier_tentatives($identifiant);
    clearstatcache();
    if (!is_file($fichier)) {
        return false;
    }
    if (filemtime($fichier) < time() - TENTATIVES_DUREE) {
        unlink($fichier);
        return false;
    }
    return filesize($fichier) >= TENTATIVES_MAX;
}

function noter_echec($identifiant)
{
    file_put_contents(fichier_tentatives($identifiant), 'x', FILE_APPEND | LOCK_EX);
}

function oublier_echecs($identifiant)
{
    @unlink(fichier_tentatives($identifiant));
}
