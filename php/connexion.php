<?php
include('admin/config.php');
include('include/tentatives.php');
refuser_autre_site();

$id=trim((string) ($_POST['id'] ?? ''));
// htmlspecialchars fait partie des mots de passe déjà enregistrés
$pass=htmlspecialchars(trim((string) ($_POST['password'] ?? '')));
$_SESSION['identifiant_saisi']=$id;

$_SESSION['errChamp']=((!$id)or(!$pass))?'Veuillez remplir tous les champs.':'';
$_SESSION['errId']='';
$_SESSION['errMdp']='';

if (est_bloque($id)) {
	$_SESSION['errMdp']='Trop d\'essais. Merci d\'attendre cinq minutes.';
	header('Location: index.php#connect');
	exit;
}

$req = $db->prepare("SELECT id, mdp, question FROM joueur WHERE identifiant=? ORDER BY id");
$req->execute(array($id));
$joueurs = $req->fetchAll();

// Quelques anciens joueurs partagent le même identifiant
foreach ($joueurs as $joueur) {
	// L'ancien SHA-1 est conservé à l'intérieur du nouveau hachage
	if (password_verify(sha1($pass), $joueur['mdp'])) {
		oublier_echecs($id);
		ouvrir_session($joueur['id'], $id);
		header('Location: '.(($joueur['question'] == 1)?'jeu.php':'histoire.php'));
		exit;
	}
}

if ($joueurs) {
	noter_echec($id);
	$_SESSION['errMdp']='Le mot de passe entré est incorrect.';
}
else {
	$_SESSION['errId']='Erreur d\'identifiant.';
}
header('Location: index.php#connect');
