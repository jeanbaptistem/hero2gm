<form method="post" action="connexion.php">
	<fieldset>
	<?php /* Identifiant */ ?>
		<div class="form-group row">
			<label class="col-md-4 control-label" for="username">Identifiant</label>  
			<div class="col-md-6">
				<input id="id" name="id" class="form-control" type="text"
				<?php echo (isset($_SESSION['identifiant_saisi']))? 'value="'.e($_SESSION['identifiant_saisi']).'"':'placeholder="Id"';?> maxlength="25">
			</div>
		</div>
	<?php /* Mot de passe */ ?>
		<div class="form-group row">
			<label class="col-md-4 control-label" for="password">Mot de passe</label>
			<div class="col-md-6">
				<input id="password" name="password" value="" placeholder='Mot de passe' class="form-control" type="password">
			</div>
		</div>
	<?php /* Bouton de validation */ ?>
		<div class="form-group text-center">
			<button type="submit" class="btn btn-primary ">Et hop&nbsp;! Je me connecte</button>
		</div>
		
	<?php /* Alerte si problème */ ?>
		<?php if ((isset($_SESSION['errMdp'])) and (isset($_SESSION['errId'])) and (isset($_SESSION['errChamp']))){
			if ($_SESSION['errMdp'] or $_SESSION['errId']){ ?>
			<div class="col-md-10 mx-auto alert alert-danger text-start">
				<p>	
					<?php echo (!empty($_SESSION['errChamp']))?$_SESSION['errChamp']."</br>":"";?>
					<?php echo (!empty($_SESSION['errId']))?$_SESSION['errId']."</br>":"";?>
					<?php echo (!empty($_SESSION['errMdp']))?$_SESSION['errMdp']:""; ?>
				</p>
			</div>
		<?php }} ?>
	</fieldset>
</form>

