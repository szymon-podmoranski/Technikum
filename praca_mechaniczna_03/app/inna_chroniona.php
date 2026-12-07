<?php
require_once dirname(__FILE__).'/../config.php';

//ochrona widoku
include _ROOT_PATH.'/app/security/check.php';

//ustalenie zawartości zmiennych elementów szablonu
$page_title = 'Chroniona strona';
$page_description = 'Kolejna strona dostępna tylko dla zalogowanych użytkowników';
$page_header = 'Strona chroniona';
$page_footer = 'Praca mechaniczna – W = F * s';

//góra strony z szablonu
include _ROOT_PATH.'/templates/top.php';
?>

<h3>Chroniona strona</h3>

<p>To jest inna chroniona strona aplikacji internetowej.</p>

<p>Temat aplikacji: Praca mechaniczna – W = F * s.</p>

<p>Zalogowany użytkownik: <?php echo $role; ?></p>

<ul class="actions">
	<li><a href="<?php print(_APP_ROOT); ?>/app/praca.php" class="button style1">Powrót do obliczania pracy mechanicznej</a></li>
	<li><a href="<?php print(_APP_ROOT); ?>/app/security/logout.php" class="button style2">Wyloguj</a></li>
</ul>

<?php
//dół strony z szablonu
include _ROOT_PATH.'/templates/bottom.php';
?>
