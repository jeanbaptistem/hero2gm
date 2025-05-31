<?php
include('admin/config.php');

// modification de la table joueur en fonction du choix effectué
$id=$_SESSION['identifiant'];
$_SESSION['reinit']=true;			// permettra d'afficher une alerte certifiant que les données du joueur sont réinitialisées

$query = "UPDATE joueur 
	SET question= :question, 
		nom_hero= :nom_hero,
		portrait= :portrait,
		HF= :HF,
		date= :date,
		lieu= :lieu,
		prof_hero= :prof_hero,
		prof_parents= :prof_parents,
		preoccupation= :preoccupation,
		decision39= :decision39,
		decision40= :decision40,
		decision41= :decision41,
		decision42= :decision42,
		decision43= :decision43,
		decision44= :decision44,
		decision45= :decision45
	WHERE joueur.identifiant= :identifiant"; 
$query_params = array(
			'question' => 1,
			'nom_hero' => NULL,
			'portrait' => NULL,
			'HF' => NULL,
			'date' => NULL,
			'lieu' => NULL,
			'prof_hero' => NULL,
			'prof_parents' => NULL,
			'preoccupation' => NULL,
			'decision39' => NULL,
			'decision40' => NULL,
			'decision41' => NULL,
			'decision42' => NULL,
			'decision43' => NULL,
			'decision44' => NULL,
			'decision45' => NULL,			
			'identifiant' => $id); 
try { 
	$req = $db->prepare($query); 
    $req->execute($query_params); 
} 
catch(PDOException $ex){ die("Failed to run query joueur_reinit: " . $ex->getMessage()); }
$req->closeCursor();

header('Location: jeu.php');
?>

