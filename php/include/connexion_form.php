<form class="form-horizontal" method="post" action="connexion.php">
	<fieldset>
	<!-- Identifiant-->
		<div class="form-group">
			<label class="col-sm-4 col-sm-offet-2 control-label" for="username">Identifiant</label>  
			<div class="col-sm-6">
				<input id="id" name="id" class="form-control input-md" type="text"
				<?php echo (isset($_SESSION['identifiant']))? "value=".$_SESSION['identifiant']:"placeholder=Id";?>>
			</div>
		</div>
	<!-- Mot de passe-->
		<div class="form-group">
			<label class="col-sm-4 col-sm-offet-2 control-label" for="password">Mot de passe</label>
			<div class="col-sm-6">
				<input id="password" name="password" value="" placeholder='Mot de passe' class="form-control input-md" type="password">
			</div>
		</div>
	<!-- Bouton de validation-->
		<div class="form-group">
			<button type="submit" class="btn btn-primary ">Et hop ! Je me connecte</button>
		</div>
		
	<!-- Alerte si problème -->
		<?php if ((isset($_SESSION['errMdp'])) and (isset($_SESSION['errId'])) and (isset($_SESSION['errChamp']))){
			if ($_SESSION['errMdp'] or $_SESSION['errId']){ ?>
			<div class="col-sm-10 com-sm-offset-2 alert alert-danger text-left">
				<p>	
					<?php echo (!empty($_SESSION['errChamp']))?$_SESSION['errChamp']."</br>":"";?>
					<?php echo (!empty($_SESSION['errId']))?$_SESSION['errId']."</br>":"";?>
					<?php echo (!empty($_SESSION['errMdp']))?$_SESSION['errMdp']:""; ?>
				</p>
			</div>
		<?php }} ?>
	</fieldset>
</form>

