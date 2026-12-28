<?php 
include('admin/config.php');
$id=htmlspecialchars(trim($_POST['id'])); $_SESSION['identifiant']=$id;	
$pass=htmlspecialchars(trim($_POST['password']));


// Vérification des champs 
$_SESSION['errChamp']=((!$id)or(!$pass))?'Veuillez remplir tous les champs.':'';  

// On vérifie si l'identifiant existe
$query = "SELECT * FROM joueur WHERE identifiant=?"; 
$query_params = array($id); 
try { 
	$req = $db->prepare($query); 
    $req->execute($query_params); 
} 
catch(PDOException $ex){ die("Failed to run query: " . $ex->getMessage()); } 
$row = $req->fetch();
$_SESSION['errId']=(!$row)?'Erreur d\'identifiant.':'';
$req-> closeCursor();
// On vérifie si le mot de passe est correct
$_SESSION['errMdp']='';
if ($row){
	$empreinte=sha1($pass);
	// Anciens comptes : SHA-1 sans sel, remplacé à la première connexion
	$ancien=hash_equals($row['mdp'], $empreinte);
	if ($ancien or password_verify($empreinte, $row['mdp'])) {
		// Le mot de passe est correct	
		if ($ancien or password_needs_rehash($row['mdp'], PASSWORD_DEFAULT)) {
			$req = $db->prepare("UPDATE joueur SET mdp=? WHERE id=?");
			$req->execute(array(password_hash($empreinte, PASSWORD_DEFAULT), $row['id']));
		}
		$_SESSION['connect']=true;
		//$_SESSION['nom_util']=$row['nom_util'];
		//$_SESSION['prenom_util']=$row['prenom_util'];
		if ($row['question'] == 1) {
			header('Location: jeu.php');
		}
		else {
			header('Location: histoire.php');
		}
		die('Redirecting to index.php#connect');
	}
	else {
		$_SESSION['errMdp']='Le mot de passe entré est incorrect.';
		header('Location: index.php#connect');
	}
}
else {
	header('Location: index.php#connect');
}