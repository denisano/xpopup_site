<?php
include_once "utils.php";

$page = $_GET['page'] ?? 'home';

// Разрешаем только "безопасные" имена страниц: буквы, цифры, дефис,
// подчёркивание и "/" (вложенность вида examples/ajax).
// Точки отбрасываются полностью — это исключает выход за пределы pages/.
$page = preg_replace('/[^a-z0-9_\-\/]/i', '', (string) $page);
$page = trim($page, '/');

// Старые адреса объединённых страниц ведут на актуальную страницу.
$pageAliases = [
	'examples/image-gallery-advanced' => 'examples/media',
];
if (isset($pageAliases[$page])) {
	header('Location: index.php?page=' . $pageAliases[$page], true, 302);
	exit;
}

$pagePath = "pages/$page.php";

// Неизвестная/несуществующая страница — показываем главную,
// вместо warning от include и пустого вывода.
if ($page === '' || !is_file($pagePath)) {
	$page = 'home';
	$pagePath = 'pages/home.php';
}

require $pagePath;

// Страницы обязаны задавать $pageTitle и $pageBody, но подстрахуемся,
// чтобы не получить warning на незаданных переменных.
$pageTitle ??= 'xPopup';
$pageBody ??= '';
$pageHeader ??= '';
$pageFooter ??= '';

?>
<!doctype html>
<html lang="ru">

<head>
	<title><?php print $pageTitle; ?></title>

	<meta charset="utf-8">

	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<link rel="shortcut icon" href="favicon.ico" />
	<link rel="icon" type="image/png" href="favicons/favicon-96x96.png" sizes="96x96" />
	<link rel="icon" type="image/svg+xml" href="favicons/favicon.svg" />
	<link rel="apple-touch-icon" sizes="180x180" href="favicons/apple-touch-icon.png" />
	<meta name="apple-mobile-web-app-title" content="xPopup" />
	<link rel="manifest" href="site.webmanifest" />

	<!-- Bootstrap 4 CSS -->
	<link rel="stylesheet" href="vendor/bootstrap/bootstrap.min.css">

	<!-- Prism.js CSS -->
	<link rel="stylesheet" href="vendor/prism/prism.css">
	<link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">


	<!-- Xpopup CSS -->
	<link rel="stylesheet" href="assets/xpopup/src/css/xpopup.css" />
	<link rel="stylesheet" href="assets/xpopup/src/css/xpopup-icons.css" />
	<link rel="stylesheet" href="assets/xpopup/src/css/xpopup-skins.css" />

	<!-- Examples CSS -->
	<link rel="stylesheet" href="assets/css/common.css" />
	<link rel="stylesheet" href="assets/css/top-settings-pane.css" />
	<link rel="stylesheet" href="assets/css/sidebar-nav.css" />
	<link rel="stylesheet" href="assets/css/lang-switch.css" />
	<?php foreach ($pageStyles ?? [] as $style): ?>
	<link rel="stylesheet" href="<?php print htmlspecialchars($style, ENT_QUOTES, 'UTF-8'); ?>" />
	<?php endforeach; ?>

	<!-- jQuery -->
	<script src="vendor/jquery/jquery.min.js"></script>
	<script src="vendor/bootstrap/bootstrap.min.js"></script>
	<script src="vendor/prism/prism.js"></script>

	<!-- Xpopup JS -->
	<script src="assets/xpopup/src/js/jquery.xpopup.js"></script>
	<script src="assets/xpopup/src/js/xpopup_utils.js"></script>
	<script src="assets/xpopup/src/js/xpopup_storage.js"></script>
	<script src="assets/xpopup/src/js/xpopup_window_image.js"></script>
	<script src="assets/xpopup/src/js/xpopup_window_ui.js"></script>
	<script src="assets/xpopup/src/js/xpopup_window_size.js"></script>
	<script src="assets/xpopup/src/js/xpopup_window_anim.js"></script>
	<script src="assets/xpopup/src/js/xpopup_window_ctrl.js"></script>
	<script src="assets/xpopup/src/js/xpopup_gallery.js"></script>
	<script src="assets/xpopup/src/js/xpopup_types.js"></script>
	<script src="assets/xpopup/src/js/xpopup_autorun.js"></script>

	<!-- Examples JS -->
	<script src="assets/js/common.js"></script>
	<script src="assets/js/site-init.js"></script>
	<script src="assets/js/lang-switch.js"></script>

</head>

<body style="padding-top: 0;">

	<?php include_once "includes/top-settings-pane.php"; ?>
	<?php include_once "includes/lang-switch.php"; ?>

	<br />
	<?php if (!empty($pageHeader)): ?>
		<header>
			<?php print $pageHeader; ?>
		</header>
	<?php endif; ?>
	<main class="container-fluid">
		<div class="row">
			<!-- Боковая навигация -->
			<div class="col-lg-3 col-xl-2 d-lg-block">
				<?php include_once 'includes/sidebar-nav.php'; ?>
			</div>

			<!-- Основной контент -->
			<div class="col-lg-9 col-xl-10">
				<?php print $pageBody; ?>
			</div>
		</div>
	</main>
	<?php if (!empty($pageFooter)): ?>
		<footer>
			<?php print $pageFooter; ?>
		</footer>
	<?php endif; ?>
</body>

</html>