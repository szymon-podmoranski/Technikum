<?php
//Tu już nie ładujemy konfiguracji - sam widok nie będzie już punktem wejścia do aplikacji.
//Wszystkie żądania idą do kontrolera, a kontroler wywołuje skrypt widoku.

//góra strony z szablonu
include _ROOT_PATH.'/templates/top.php';
?>

<h3>Praca mechaniczna</h3>

<form action="<?php print(_APP_ROOT); ?>/app/praca.php" method="post">
	<div class="row gtr-50">
		<div class="col-6 col-12-small">
			<label for="id_sila">Siła (N): </label>
			<input id="id_sila" type="text" name="sila" placeholder="siła F" value="<?php out($sila) ?>" />
		</div>
		<div class="col-6 col-12-small">
			<label for="id_droga">Droga (m): </label>
			<input id="id_droga" type="text" name="droga" placeholder="droga s" value="<?php out($droga) ?>" />
		</div>
		<div class="col-12">
			<ul class="actions">
				<li><input type="submit" class="style1" value="Oblicz" /></li>
			</ul>
		</div>
	</div>
</form>

<div class="messages">

<?php
//wyświeltenie listy błędów, jeśli istnieją
if (isset($messages)) {
	if (count ( $messages ) > 0) {
		echo '<h4>Wystąpiły błędy: </h4>';
		echo '<ol class="err">';
		foreach ( $messages as $key => $msg ) {
			echo '<li>'.$msg.'</li>';
		}
		echo '</ol>';
	}
}
?>

<?php if (isset($praca)){ ?>
	<h4>Wynik</h4>
	<p class="res">
<?php echo 'Praca mechaniczna: '.$praca.' J'; ?>
	</p>
<?php } ?>

</div>

<?php
//dół strony z szablonu
include _ROOT_PATH.'/templates/bottom.php';
?>
