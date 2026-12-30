<?php
include('admin/config.php');
refuser_autre_site();

$id=trim((string) ($_POST['id'] ?? '')); $_SESSION['identifiant_saisi']=$id;
$pass_new=htmlspecialchars(trim((string) ($_POST['password'] ?? '')));
$controle=(string) ($_POST['controle'] ?? '');

// Vérification des champs
$_SESSION['errChamp']=((!$id)or(!$pass_new)or(!$controle))?'Veuillez remplir tous les champs.':'';
if (mb_strlen($id)>25) {
	$_SESSION['errChamp']='L\'identifiant est limité à 25 caractères.';
}
$_SESSION['errControle']=(intval($controle)!==($_SESSION['controle'] ?? null))?'Vérifiez votre calcul.':'';

// On vérifie si l'identifiant est déjà utilisé
$req = $db->prepare("SELECT 1 FROM joueur WHERE identifiant=?");
$req->execute(array($id));
$_SESSION['errId']=($req->fetch())?'Cet identifiant est déjà utilisé, merci d\'en utiliser un autre.':'';

if ($_SESSION['errChamp'].$_SESSION['errControle'].$_SESSION['errId']) {
	header('Location: index.php#connect');
	exit;
}

$req = $db->prepare("INSERT INTO joueur (identifiant,mdp,date_inscrip)
	VALUES (?,?,NOW()) RETURNING id");
$req->execute(array($id, password_hash(sha1($pass_new), PASSWORD_DEFAULT)));
ouvrir_session($req->fetchColumn(), $id);
header('Location: jeu.php');
