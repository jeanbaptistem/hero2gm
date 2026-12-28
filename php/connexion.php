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
	// L'ancien SHA-1 est conservé à l'intérieur du nouveau hachage
	if (password_verify(sha1($pass), $row['mdp'])) {
		// Le mot de passe est correct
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