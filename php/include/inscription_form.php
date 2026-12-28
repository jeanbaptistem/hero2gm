<form method="post" action="inscription.php">
	<fieldset>
		<div class="form-group row">
			<label class="col-md-4 control-label" for="nom">Nom</label> 
			<div class="col-md-6">
				<input id="nom" name="nom" class="form-control" type="text"
				<?php echo (isset($_SESSION['nom_util']))? 'value="'.e($_SESSION['nom_util']).'"':'placeholder="Nom"';?> maxlength="255">
			</div>
		</div>
		<div class="form-group row">
			<label class="col-md-4 control-label" for="prenom">Prénom</label> 
			<div class="col-md-6">
				<input id="prenom" name="prenom" class="form-control" type="text"
				<?php echo (isset($_SESSION['prenom_util']))? 'value="'.e($_SESSION['prenom_util']).'"':'placeholder="Prénom"';?> maxlength="255">
			</div>
		</div>
		<div class="form-group row">
			<label class="col-md-4 control-label" for="id">Identifiant</label> 
			<div class="col-md-6">
				<input id="id" name="id" class="form-control" type="text"
				<?php echo (isset($_SESSION['identifiant_saisi']))? 'value="'.e($_SESSION['identifiant_saisi']).'"':'placeholder="Id"';?> maxlength="25">
			</div>
		</div>
		<div class="form-group row">
			<label class="col-md-4 control-label" for="password">Mot de passe</label> 
			<div class="col-md-6">
				<input id="password" name="password" placeholder="Mot de passe" class="form-control" type="password">
			</div>
		</div>
		<div class="form-group row">
			<?php $a=rand(0,9); 
			$b=$a;
			while ($b==$a) {$b=rand(0,9);}
			$_SESSION['controle']=$a+$b;
			?>
			<label class="col-md-4 control-label" for="controle">
				Combien fait <?php echo $a.' + '.$b.' ?';?>
			</label> 
			<div class="col-md-6">
				<input id="controle" name="controle" class="form-control" type="controle">
			</div>
		</div>
		<div class="form-group text-center">
			<button type="submit" class="btn btn-primary ">Et hop ! Je m'inscris</button>
		</div>

		<?php if ((isset($_SESSION['errChamp'])) and (isset($_SESSION['errId'])) and (isset($_SESSION['errControle']))){
			if ($_SESSION['errChamp'] or $_SESSION['errControle'] or $_SESSION['errId']){ ?>
			<div class="col-md-10 mx-auto alert alert-danger text-start">
				<p><?php echo (!empty($_SESSION['errChamp']))?$_SESSION['errChamp']."</br>":"";?>
					<?php echo (!empty($_SESSION['errId']))?$_SESSION['errId']."</br>":"";?>
					<?php echo (!empty($_SESSION['errControle']))?$_SESSION['errControle']:""; ?>
				</p>
			</div>
		<?php }} ?>
	</fieldset>
</form>