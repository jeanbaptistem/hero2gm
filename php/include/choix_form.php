<?php
//Récupération des données relatives aux choix proposés

$query = "SELECT x.Redir Redir,
			x.id id,
			x.CdB CdB,
			x.HF choixHF,
			x.Texte choixTexte,
			n.HF comHF,
			n.Texte comTexte
			FROM choix x LEFT JOIN commun n ON x.Apres=n.numero WHERE x.Quest= ?";
$query_params = array($question);
try { 
	$req = $db->prepare($query); 
    $req->execute($query_params); 
} 
catch(PDOException $ex){ die("Failed to run query choix_form: " . $ex->getMessage()); } 
//Traitement de l'affichage des choix (deux maxi par ligne pour les ordinateurs)
?>
<section class="row">
<?php	while($choix = $req->fetch()) {
	if (!$choix['choixHF'] or $choix['choixHF']==$HF) {?>
	<div class="col-md-12">
		<article class="choix jumbotron text-justify ">
			
			<?php echo '<p>'.$choix['Redir'].'</p>'.$choix['choixTexte'];
			echo (!$choix['comHF'] or $choix['comHF']==$HF)? $choix['comTexte']:'';?>
			
			<!-- insertion d'images s'il y en a -->
			<?php if (isset($image)) {
				foreach ($image as $img)
				{
				echo ($img['choix']==$choix['Redir'])? '<div class="img-choix"><figure><img class="img-rounded img-responsive " src="'.$img['fichier'].'"><figcaption>'.$img['legende'].'</figcaption></figure></div>':'';
			}}
				?>
			<!-- fin insertion image -->
			<?php //gestion du carnet de bord pour quelques redirections
			if ($choix['CdB']>0) { ?>
				<div class="cdb jumbotron">
					<h3><i class="fa fa-book fa-lg"></i> Carnet de bord</h3>
					<?php $query2 = "SELECT b.Texte texte, 
						c.Texte texteAvant 
						FROM cdb b INNER JOIN commun c ON b.Avant=c.numero WHERE b.numero= ?";
					$query2_params=array($choix['CdB']);
					try { 
						$req2 = $db->prepare($query2); 
						$req2->execute($query2_params); 
					} 
					catch(PDOException $ex){ die("Failed to run query: " . $ex->getMessage()); }
					while ($res = $req2->fetch()) {
						echo $res['texteAvant'].$res['texte'];
					}
					$req2->closeCursor(); ?>
				</div>
			<?php } ?>
			<a class="btn btn-primary btn-md btn-block" 
				href="choix.php?id=<?php echo $choix['id']?>" role="button">
				<p><i class="fa fa-check fa-lg"></i></p>
			</a>
			
		</article>
	</div>
<?php }} ?>
</section>

<?php
$req->closeCursor();

?>

