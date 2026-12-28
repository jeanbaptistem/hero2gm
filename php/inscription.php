<?php
include('admin/config.php');
refuser_autre_site();

$nom=trim((string) ($_POST['nom'] ?? '')); $_SESSION['nom_util']=$nom;
$prenom=trim((string) ($_POST['prenom'] ?? '')); $_SESSION['prenom_util']=$prenom;
$id=trim((string) ($_POST['id'] ?? '')); $_SESSION['identifiant_saisi']=$id;
$pass_new=htmlspecialchars(trim((string) ($_POST['password'] ?? '')));
$controle=(string) ($_POST['controle'] ?? '');

// Vérification des champs
$_SESSION['errChamp']=((!$nom)or(!$prenom)or(!$id)or(!$pass_new)or(!$controle))?'Veuillez remplir tous les champs.':'';
if ((mb_strlen($id)>25)or(mb_strlen($nom)>255)or(mb_strlen($prenom)>255)) {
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

$req = $db->prepare("INSERT INTO joueur (nom_util,prenom_util,identifiant,mdp,date_inscrip)
	VALUES (?,?,?,?,NOW()) RETURNING id");
$req->execute(array($nom, $prenom, $id, password_hash(sha1($pass_new), PASSWORD_DEFAULT)));
ouvrir_session($req->fetchColumn(), $id);
header('Location: jeu.php');
