<?php //góra strony z szablonu
include _ROOT_PATH.'/templates/top.php';
?>

<h3>Logowanie do aplikacji – Praca mechaniczna</h3>

<form action="<?php print(_APP_ROOT); ?>/app/security/login.php" method="post">
	<div class="row gtr-50">
		<div class="col-6 col-12-small">
			<label for="id_login">login: </label>
			<input id="id_login" type="text" name="login" placeholder="login" value="<?php out($form['login']); ?>" />
		</div>
		<div class="col-6 col-12-small">
			<label for="id_pass">pass: </label>
			<input id="id_pass" type="password" name="pass" placeholder="hasło" />
		</div>
		<div class="col-12">
			<ul class="actions">
				<li><input type="submit" class="style1" value="zaloguj" /></li>
			</ul>
		</div>
	</div>
</form>

<div class="messages">

<?php
//wyświetlenie listy błędów, jeśli istnieją
if (isset($messages)) {
	if (count($messages) > 0) {
		echo '<h4>Wystąpiły błędy: </h4>';
		echo '<ol class="err">';
		foreach ($messages as $key => $msg) {
			echo '<li>'.$msg.'</li>';
		}
		echo '</ol>';
	}
}
?>

</div>

<?php //dół strony z szablonu
include _ROOT_PATH.'/templates/bottom.php';
?>
