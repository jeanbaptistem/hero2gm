<?php
include('admin/config.php');
// mise à jour des données de la table joueur selon les choix formulés dans choix_form.php

$id_choix = $_GET['id'];
$id = $_SESSION['identifiant'];
//On récupère les données de la table joueur
$query = 'SELECT * FROM joueur WHERE identifiant= ?';
$query_params = array($id);
try {
	$req = $db->prepare($query);
	$req->execute($query_params);
} catch (PDOException $ex) {
	die("Failed to run query joueur_choix: " . $ex->getMessage());
}
$joueur = $req->fetch();
$req->closeCursor();

//On récupère les données de la table decisions
$query = 'SELECT * FROM decisions WHERE id_choix= ?';
$query_params = array($id_choix);
try {
	$req = $db->prepare($query);
	$req->execute($query_params);
} catch (PDOException $ex) {
	die("Failed to run query decisions_choix: " . $ex->getMessage());
}
while ($decisions = $req->fetch()) {
	if (!($decisions['hf']) or ($decisions['hf'] == $joueur['hf'])) {
		$oldQ = $decisions['quest'];
		$newQ = $decisions['redir'];
		$decision1 = $decisions['decision1'];
		$decision2 = $decisions['decision2'];
		if ($oldQ == 88) {
			$decision1 = $decision1 . $decisions['spe1_88'] . ' ' . $joueur['nom_hero'] . $decisions['spe2_88'];
		}
	}
};
$req->closeCursor();
//mise à jour de la dernière question suivie par le joueur
//$joueur['question']
$joueur['question'] = $newQ;

// choix du sexe du héro
//$joueur['hf']
if ($oldQ == 1) {
	$joueur['hf'] = ($newQ == 2) ? "H" : "F";
}
// choix de la profession du héro en 39
//$joueur['prof_hero']
elseif ($oldQ <= 3) {
	$joueur['prof_hero'] = $decision2;
}
// choix du lieu et de la situation professionnelle des parents en 39
//$joueur['lieu']
//$joueur['prof_parent']
elseif ($oldQ <= 9) {
	switch ($oldQ) {
		case 4:
			$joueur['lieu'] = "Dans un quartier populaire du centre-ville";
			break;
		case 5:
			$joueur['lieu'] = "Dans une cité de banlieue";
			break;
		case 6:
			$joueur['lieu'] = "Dans un beau quatier du centre-ville";
			break;
		case 7:
			$joueur['lieu'] = "A la campagne";
			break;
		case 8:
			$joueur['lieu'] = "Un beau quartier du centre-ville";
			break;
		case 9:
			$joueur['lieu'] = "Un pavillon de banlieue";
			break;
	}
	$joueur['prof_parents'] = $decision2;
}
// choix des préoccupations du héro en 1939
//$joueur['preoccupation']
// en fonction de la redirection $newQ, on peut aussi à jour le nom et le portrait du héro
//$joueur['nom_hero'] et $joueur['protrait']
// détermination aléatoire d'une date de naissance en 1922
//$joueur['date']
elseif ($oldQ <= 12) {
	$joueur['preoccupation'] = $decision1 . $decision2;
	switch ($newQ) {
		case 13:
			$joueur['nom_hero'] = ($joueur['hf'] == "H") ? "Henri Paul" : "Madeleine Robinson";
			$joueur['portrait'] = ($joueur['hf'] == "H") ? "Henri_Paul.jpg" : "Madeleine_Robinson.jpg";
			break;
		case 14:
			$joueur['nom_hero'] = ($joueur['hf'] == "H") ? "Lucien Dudès" : "Jeannine Piochon";
			$joueur['portrait'] = ($joueur['hf'] == "H") ? "Lucien_Dudes.jpg" : "Jeannine_Piochon.png";
			break;
		case 15:
			$joueur['nom_hero'] = ($joueur['hf'] == "H") ? "Pierre Caron" : "Mireille Perrier";
			$joueur['portrait'] = ($joueur['hf'] == "H") ? "Pierre_Caron.jpg" : "Mireille_Perrier.jpg";
			break;
		case 16:
			$joueur['nom_hero'] = ($joueur['hf'] == "H") ? "Maurice Rajfus" : "Hélène Hascouët";
			$joueur['portrait'] = ($joueur['hf'] == "H") ? "Maurice_Rajfus.jpg" : "Helene_Hascouet.jpg";
			break;
		case 17:
			$joueur['nom_hero'] = ($joueur['hf'] == "H") ? "Lucien Lacombe" : "Louise Renault";
			$joueur['portrait'] = ($joueur['hf'] == "H") ? "Lucien_Lacombe.jpg" : "Louise_Renault.jpg";
			break;
		case 18:
			$joueur['nom_hero'] = ($joueur['hf'] == "H") ? "Yves Descend" : "Marthe Bélier";
			$joueur['portrait'] = ($joueur['hf'] == "H") ? "Yves_Descend.jpg" : "Marthe_Belier.jpg";
			break;
	}
	$joueur['date'] = date('Y-m-d', mt_rand(strtotime('1922-01-01'), strtotime('1922-12-31')));
}
// choix de la décision en 1939
//$joueur['decision39']
elseif ($oldQ <= 18) {
	$joueur['decision39'] = $decision2;
}
// décision en 1940
//$joueur['decision40']
elseif ($oldQ <= 24) {
	$joueur['decision40'] = $decision1 . $decision2;
}
// décision en 1941
//$joueur['decision41']
elseif ($oldQ <= 37) {
	$joueur['decision41'] = $decision1 . $decision2;
}
// décision en 1942
//$joueur['decision42']
elseif ($oldQ <= 52) {
	$joueur['decision42'] = $decision1 . $decision2;
}
// décision en 1943
//$joueur['decision43']
elseif ($oldQ <= 70) {
	$joueur['decision43'] = $decision1 . $decision2;
}
// décision en 1944
//$joueur['decision44']
elseif ($oldQ <= 87) {
	$joueur['decision44'] = $decision1 . $decision2;
}
// décision en 1945
//$joueur['decision45']
elseif ($oldQ <= 101) {
	$joueur['decision45'] = $decision1 . $decision2;
} else {
	$joueur['decision45'] = $joueur['decision45'] . $decision1 . $decision2;
}

// modification de la table joueur en fonction du choix effectué
$query = "UPDATE joueur 
	SET question= :question, 
		nom_hero= :nom_hero,
		portrait= :portrait,
		hf= :hf,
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
	WHERE identifiant= :identifiant";
$query_params = array(
	'question' => $joueur['question'],
	'nom_hero' => $joueur['nom_hero'],
	'portrait' => $joueur['portrait'],
	'hf' => $joueur['hf'],
	'date' => $joueur['date'],
	'lieu' => $joueur['lieu'],
	'prof_hero' => $joueur['prof_hero'],
	'prof_parents' => $joueur['prof_parents'],
	'preoccupation' => $joueur['preoccupation'],
	'decision39' => $joueur['decision39'],
	'decision40' => $joueur['decision40'],
	'decision41' => $joueur['decision41'],
	'decision42' => $joueur['decision42'],
	'decision43' => $joueur['decision43'],
	'decision44' => $joueur['decision44'],
	'decision45' => $joueur['decision45'],
	'identifiant' => $id);
try {
	$req = $db->prepare($query);
	$req->execute($query_params);
} catch (PDOException $ex) {
	die("Failed to run query joueur_choix: " . $ex->getMessage());
}
$req->closeCursor();

if ($newQ == 200) {
	header('Location: histoire.php');
} else {
	header('Location: jeu.php');
}
?>