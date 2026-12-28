<?php
//Récupération des données relatives aux choix proposés

$query = "SELECT x.redir redir,
			x.id id,
			x.cdb cdb,
			x.hf choixhf,
			x.texte choixtexte,
			n.hf comhf,
			n.texte comtexte
			FROM choix x LEFT JOIN commun n ON x.apres=n.numero WHERE x.quest= ?";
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
	if (!$choix['choixhf'] or $choix['choixhf']==$HF) {?>
	<div class="col-lg-12">
		<article class="choix jumbotron text-justify ">
			
			<?php echo '<p>'.$choix['redir'].'</p>'.$choix['choixtexte'];
			echo (!$choix['comhf'] or $choix['comhf']==$HF)? $choix['comtexte']:'';?>
			
			<?php /* insertion d'images s'il y en a */ ?>
			<?php if (isset($image)) {
				foreach ($image as $img)
				{
				echo ($img['choix']==$choix['redir'])? '<div class="img-choix"><figure><img class="rounded img-fluid d-block " src="'.$img['fichier'].'"><figcaption>'.$img['legende'].'</figcaption></figure></div>':'';
			}}
				?>
			<?php /* fin insertion image */ ?>
			<?php //gestion du carnet de bord pour quelques redirections
			if ($choix['cdb']>0) { ?>
				<div class="cdb jumbotron">
					<h3><i class="fa fa-book fa-lg"></i> Carnet de bord</h3>
					<?php $query2 = "SELECT b.texte texte, c.texte texte_avant 
						FROM cdb b INNER JOIN commun c ON b.avant=c.numero WHERE b.numero= ?";
					$query2_params=array($choix['cdb']);
					try { 
						$req2 = $db->prepare($query2); 
						$req2->execute($query2_params); 
					} 
					catch(PDOException $ex){ die("Failed to run query: " . $ex->getMessage()); }
					while ($res = $req2->fetch()) {
						echo $res['texte_avant'].$res['texte'];
					}
					$req2->closeCursor(); ?>
				</div>
			<?php } ?>
			<a class="btn btn-primary d-block btn-block" 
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

