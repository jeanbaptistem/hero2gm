
<?php if ($question > 18) { ?>
	<div class=" media well">
		<div class="media-body">
			<div class="entete-aside">
				<h3 class="media-heading">Fiche d'identité</h3>
				<?php /* Image de l'adolescent */ ?>
				<img class="img-thumbnail" alt="<?php echo $joueur['nom_hero']?>" src="img/portraits/<?php echo$joueur['portrait']; ?>">
				<?php /* fin Image de l'adolescent */ ?>
			</div>
			<dl>
				<dt>Nom</dt>
				<dd><?php echo $joueur['nom_hero']; ?></dd>
				<dt>Date de naissance</dt>
				<dd><?php echo IntlDateFormatter::formatObject(new DateTime($joueur['date']), 'd MMMM y', 'fr_FR'); ?>	</dd>
				<dt>Lieu de résidence</dt>
				<dd><?php echo $joueur['lieu']; ?></dd>
				<dt>Situation professionnelle en 1939</dt>
				<dd><?php echo $joueur['prof_hero']; ?></dd>
				<dt>Professions des parents en 1939</dt>
				<dd><?php echo $joueur['prof_parents']; ?></dd>
			</dl>
		</div>
	</div>
<?php } ?>


