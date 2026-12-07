<!DOCTYPE HTML>
<html lang="pl">
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
		<meta name="description" content="<?php out($page_description); if (!isset($page_description)) {  ?> Opis domyślny ... <?php } ?>" />
		<title><?php out($page_title); if (empty($page_title)) {  ?> Tytuł domyślny ... <?php } ?></title>
		<link rel="stylesheet" href="<?php print(_APP_URL); ?>/assets/css/main.css" />
		<link rel="stylesheet" href="<?php print(_APP_URL); ?>/css/style.css" />
	</head>
	<body class="no-sidebar is-preload">
		<div id="page-wrapper">

			<!-- Header -->
				<section id="header" class="wrapper">

					<!-- Logo -->
						<div id="logo">
							<h1><a href="<?php print(_APP_URL); ?>">Praca mechaniczna</a></h1>
							<p><?php out($page_header); if (!isset($page_header)) {  ?> Podtytuł domyślny ... <?php } ?></p>
						</div>

					<!-- Nav -->
						<nav id="nav">
							<ul>
								<li><a href="<?php print(_APP_ROOT); ?>/app/praca.php">Oblicz pracę</a></li>
								<li><a href="<?php print(_APP_ROOT); ?>/app/inna_chroniona.php">Kolejna chroniona strona</a></li>
								<li><a href="<?php print(_APP_ROOT); ?>/app/security/logout.php">Wyloguj</a></li>
							</ul>
						</nav>

				</section>

			<!-- Main -->
				<div id="main" class="wrapper style2">
					<div class="title"><?php out($page_title); if (empty($page_title)) {  ?> Tytuł domyślny ... <?php } ?></div>
					<div class="container">

						<!-- Content -->
							<div id="content">
								<article class="box post">
