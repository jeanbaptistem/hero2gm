<?php 
include('admin/config.php');
     
$nom=htmlspecialchars(trim($_POST['nom'])); $_SESSION['nom_util']=$nom;
$prenom=htmlspecialchars(trim($_POST['prenom'])); $_SESSION['prenom_util']=$prenom;
$id=trim($_POST['id']); $_SESSION['identifiant']=$id;
$pass_new=htmlspecialchars(trim($_POST['password']));
$controle=intval(htmlspecialchars($_POST['controle']));

		
// Vérification des champs 
$_SESSION['errChamp']=((!$nom)or(!$prenom)or(!$id)or(!$pass_new)or(!$_POST['controle']))?'Veuillez remplir tous les champs.':'';
$_SESSION['errControle']=($controle!==$_SESSION['controle'])?'Vérifiez votre calcul.':'';
			
// On vérifie si l'identifiant est déjà utilisé
$query = "SELECT 1 FROM joueur WHERE identifiant=?"; 
$query_params = array($id); 
try { 
	$req = $db->prepare($query); 
    $req->execute($query_params); 
} 
catch(PDOException $ex){ die("Failed to run query joueur_inscription: " . $ex->getMessage()); } 
$row = $req->fetch();
$_SESSION['errId']=($row)?'Cet identifiant est déjà utilisé, merci d\'en utiliser un autre.':'';
$req-> closeCursor();     
    
	
if (empty($_SESSION['errChamp'].$_SESSION['errControle'].$_SESSION['errId'])){
	//les paramètres d'inscription sont corrects
	
	// Ajout d'une ligne à la table joueur 
    $query = "INSERT INTO joueur (nom_util,prenom_util,identifiant,mdp,date_inscrip) 
		VALUES (:nom,:prenom,:id,:mdp,NOW())"; 
         
    // Sécurités
	$passhache=password_hash(sha1($pass_new), PASSWORD_DEFAULT);
    $query_params = array(
		':nom' => $nom,
		':prenom'=> $prenom,
		':id'=>$id,
		':mdp'=>$passhache,
		);
    try {  
        $stmt = $db->prepare($query); 
        $result = $stmt->execute($query_params);
		$stmt-> closeCursor();
    } 
    catch(PDOException $ex){ die("Failed to run query joueur_inscription: " . $ex->getMessage()); }
	$_SESSION['connect']=true;
    header('Location: jeu.php'); 
    die('Redirecting to index.php#connect');
}
else {
	//les paramètres d'inscription sont incorrects
	header('Location: index.php#connect');
	die('Redirecting to index.php#connect');
} 
?>




