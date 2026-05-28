<?php
$pageTitle = "XPopup / Примеры / Inlines, Forms";

ob_start();
?>
<div class="container">
	<?php print buildContentHeader(); ?>
	<?php print buildContentBreadcrumb(); ?>

	<h1>Отображение Inline-контента</h1>
	<p class="lead">
		Примеры в этом разделе демонстрируют, как показать в xpopup-окне контент, который уже содержится на
		текущей странице.
	</p>

	<div class="cards">

		<!-- Example 1 card-->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Простой Inline-content <a class="anchor-link" href="#example-1">#</a>
				</h3>
				<p class="card-text">
					Задача: показать в xpopup-окне небольшой текстовый контент,
					который содержится в скрытом элементе с <code>id="example1_code-text"</code>.
				</p>
				<div>
					<a class="b-xpopup-trigger-example1 btn btn-primary" data-xpopup-close-btn-type='outside'
						data-xpopup-content="#example1_example-text" href="javascript:void(0)">Показать
						xpopup-окно</a>
				</div>
			</div>


			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-example1").xpopup();
				});
			</script>

			<div class="card-code" id="example1_code">
				<script>
					printCodeSnippet('html', 'Код триггера', `
						<a class="b-xpopup-trigger-example1 btn btn-primary" data-xpopup-content="#example1_example-text" href="javascript:void(0)">Показать xpopup-окно</a>
					`);
					printCodeSnippet('html', 'Код, который нужно показать в xpopup-окне', `
						<div id="example1_example-text" style="display:none;">
							<div>
								<h2>История вычислительной техники</h2>
								...
							</div>
						</div>
						`);
					printCodeSnippet('javascript', 'Активация триггера', `
						$(document).ready(function () {
							$(".b-xpopup-trigger-example1").xpopup();
						});
						`);
				</script>
			</div>

		</div>

		<!-- Example 2 card-->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Сложный Inline-content <a class="anchor-link" href="#example-2">#</a>
				</h3>
				<p class="card-text">
					Задача: показать в xpopup-окне сложный текстовый контент,
					который содержится в скрытом элементе с <code>id="example2_code-text"</code>.
				</p>
				<div>
					<a class="b-xpopup-trigger-example2 btn btn-primary"
						data-xpopup-content="#example2_example-text" href="javascript:void(0)">Показать
						xpopup-окно</a>
				</div>
			</div>

			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-example2").xpopup();
				});
			</script>

			<div class='card-code' id="example2_code">
				<script>
					printCodeSnippet('html', 'Код триггера', `
						<a class="b-xpopup-trigger-example2 btn btn-primary" data-xpopup-content="#example2_example-text" href="javascript:void(0)">Показать xpopup-окно</a>
						`);
					printCodeSnippet('html', 'Код, который нужно показать в xpopup-окне', `
						<div id="example2_example-text" style="display:none;">
							<div>
								<h2>История вычислительной техники</h2>
								...
							</div>
						</div>
						`);
					printCodeSnippet('javascript', 'Активация триггера', `
						$(document).ready(function () {
							$(".b-xpopup-trigger-example2").xpopup();
						});
						`);
				</script>
			</div>
		</div>

		<!-- Example 3 card-->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Inline-content, содержащий форму <a class="anchor-link"
						href="#example-3">#</a></h3>
				<p class="card-text">
					Задача: показать в popup-окне сложный текстовый контент с формой,
					который содержится в скрытом элементе с <code>id="example3_code-text"</code>.
				</p>
				<div>
					<a class="b-xpopup-trigger-example3 btn btn-primary"
						data-xpopup-content="#example3_example-text" href="javascript:void(0)"
						data-xpopup-type="inline">Показать окно</a>
				</div>
			</div>

			<script>
				$(document).ready(function() {
					//Передадим в опциях настройки размеров окна
					$(".b-xpopup-trigger-example3").xpopup({
						maxWidth: 350,
					});
				});
			</script>

			<div class='card-code' id="example2_code">
				<script>
					printCodeSnippet('html', 'Код триггера', `
						<a class="b-xpopup-trigger-example3 btn btn-primary"
								data-xpopup-content="#example3_example-text" href="javascript:void(0)"
								data-xpopup-type="inline">Показать окно</a>	
						`);
					printCodeSnippet('html', 'Код, который нужно показать в xpopup-окне', `
						<div id="example3_example-text" style="display:none;">
							<form class="form-signin">
								...
							</form>
						</div>
						`);
					printCodeSnippet('javascript', 'Активация триггера', `
							$(".b-xpopup-trigger-example3").xpopup({
								maxWidth: 350,
							});
						`);
				</script>
			</div>
		</div>
	</div>


</div><!-- /.cards -->


<!-- Examples content -->

<div id="example1_example-text" style="display:none;">
	<h3>История астрономии</h3>
	<p>
		Материал из Википедии — свободной энциклопедии
	</p>
	<p>
		Астрономия — наука о движении и свойствах небесных тел — является одной из древнейших естественных наук.

		На ранних этапах своего развития составляла единое целое с астрологией; окончательное разделение научной
		астрономии и астрологии произошло в Европе эпохи Возрождения.

		Другие теории, исследующие внеземные объекты (астрофизика, космология и др.) также ранее рассматривались
		как часть астрономии, но в XX веке они выделились как отдельные науки.
	</p>
	<a href="javascript:void(0)" class="b-xpopup-action b-xpopup-action_type_close btn btn-success">Закрыть</a>
</div>


<div id="example2_example-text" style="display:none;">
	<div>
		<h2>История вычислительной техники</h2>

		<a class="b-xpopup-trigger" data-xpopup-content="#example2_example-text2"
			href="javascript:void(0)">Показать
			другой
			inline-content</a>

		<p>Материал из Википедии — свободной энциклопедии</p>
		<p>
			<a href="https://www.wikipedia.org/portal/wikipedia.org/assets/img/Wikipedia-logo-v2.png"
				target="_blank">
				<img src="https://www.wikipedia.org/portal/wikipedia.org/assets/img/Wikipedia-logo-v2.png" />
			</a>
			Вычислительная техника является важнейшим компонентом процесса вычислений и обработки данных.
			Первыми
			приспособлениями для вычислений были, вероятно, всем известные счётные палочки, которые и сегодня
			используются
			в начальных классах многих школ для обучения счёту. Развиваясь, эти приспособления становились более
			сложными,
			например, такими как финикийские глиняные фигурки, также предназначаемые для наглядного
			представления
			количества считаемых предметов. Такими приспособлениями, похоже, пользовались торговцы и счетоводы
			того
			времени.
		</p>
		<p>
			Постепенно из простейших приспособлений для счёта рождались всё более и более сложные устройства:
			абак
			(счёты), логарифмическая линейка, арифмометр, компьютер. Несмотря на простоту ранних вычислительных
			устройств,
			опытный счетовод может получить результат при помощи простых счётов даже быстрее, чем нерасторопный
			владелец
			современного калькулятора. Естественно, производительность и скорость счёта современных
			вычислительных
			устройств уже давно превосходят возможности самого выдающегося расчётчика-человека.
		</p>
		<p>Материал из Википедии — свободной энциклопедии</p>
		<p>
			Вычислительная техника является важнейшим компонентом процесса вычислений и обработки данных.
			Первыми
			приспособлениями для вычислений были, вероятно, всем известные счётные палочки, которые и сегодня
			используются
			в начальных классах многих школ для обучения счёту. Развиваясь, эти приспособления становились более
			сложными,
			например, такими как финикийские глиняные фигурки, также предназначаемые для наглядного
			представления
			количества считаемых предметов. Такими приспособлениями, похоже, пользовались торговцы и счетоводы
			того
			времени.
		</p>
		<p>
			Постепенно из простейших приспособлений для счёта рождались всё более и более сложные устройства:
			абак
			(счёты), логарифмическая линейка, арифмометр, компьютер. Несмотря на простоту ранних вычислительных
			устройств,
			опытный счетовод может получить результат при помощи простых счётов даже быстрее, чем нерасторопный
			владелец
			современного калькулятора. Естественно, производительность и скорость счёта современных
			вычислительных
			устройств уже давно превосходят возможности самого выдающегося расчётчика-человека.
		</p>
		<p>Материал из Википедии — свободной энциклопедии</p>
		<p>
			Вычислительная техника является важнейшим компонентом процесса вычислений и обработки данных.
			Первыми
			приспособлениями для вычислений были, вероятно, всем известные счётные палочки, которые и сегодня
			используются
			в начальных классах многих школ для обучения счёту. Развиваясь, эти приспособления становились более
			сложными,
			например, такими как финикийские глиняные фигурки, также предназначаемые для наглядного
			представления
			количества считаемых предметов. Такими приспособлениями, похоже, пользовались торговцы и счетоводы
			того
			времени.
		</p>
		<p>
			Постепенно из простейших приспособлений для счёта рождались всё более и более сложные устройства:
			абак
			(счёты), логарифмическая линейка, арифмометр, компьютер. Несмотря на простоту ранних вычислительных
			устройств,
			опытный счетовод может получить результат при помощи простых счётов даже быстрее, чем нерасторопный
			владелец
			современного калькулятора. Естественно, производительность и скорость счёта современных
			вычислительных
			устройств уже давно превосходят возможности самого выдающегося расчётчика-человека.
		</p>
		<p>Материал из Википедии — свободной энциклопедии</p>
		<p>
			Вычислительная техника является важнейшим компонентом процесса вычислений и обработки данных.
			Первыми
			приспособлениями для вычислений были, вероятно, всем известные счётные палочки, которые и сегодня
			используются
			в начальных классах многих школ для обучения счёту. Развиваясь, эти приспособления становились более
			сложными,
			например, такими как финикийские глиняные фигурки, также предназначаемые для наглядного
			представления
			количества считаемых предметов. Такими приспособлениями, похоже, пользовались торговцы и счетоводы
			того
			времени.
		</p>
		<p>
			Постепенно из простейших приспособлений для счёта рождались всё более и более сложные устройства:
			абак
			(счёты), логарифмическая линейка, арифмометр, компьютер. Несмотря на простоту ранних вычислительных
			устройств,
			опытный счетовод может получить результат при помощи простых счётов даже быстрее, чем нерасторопный
			владелец
			современного калькулятора. Естественно, производительность и скорость счёта современных
			вычислительных
			устройств уже давно превосходят возможности самого выдающегося расчётчика-человека.
		</p>

	</div>
</div>

<div id="example2_example-text2" style="display:none;">

	<div>
		<h2>Что такое Big Data?</h2>

		<p>
			Единого толкования понятия Big Data не существует, в ходе технологического развития эксперты
			предлагали разные
			определения. Чаще всего говорят о наборах данных такого размера, что обычное программное обеспечение
			не
			способно справиться с их сбором, хранением, управлением и обработкой. Выделяют структурированные,
			полуструктурированные и неструктурированные наборы данных, объем которых измеряется в терабайтах и
			зеттабайтах. Новые возможности анализа подобных массивов оказывают огромное влияние на многие сферы
			жизни,
			включая государственное управление, бизнес, здравоохранение и т.д.

			Другими словами, Big Data можно трактовать, как совокупность методов хранения, обработки и анализа
			данных и
			последующего принятия решений.

			Подробнее на РБК:
			https://www.rbc.ru/trends/innovation/5d6c020b9a7947a740fea65c
		</p>

	</div>
</div>


<div id="example3_example-text" style="display:none;">
	<form class="form-signin">
		<h1 class="h3 mb-3 font-weight-normal">Please sign in</h1>
		<div class="form-group">
			<label for="inputEmail" class="sr-only">Email address</label>
			<input type="email" id="inputEmail" class="form-control" placeholder="Email address" required=""
				autofocus="">
		</div>
		<div class="form-group">
			<label for="inputPassword" class="sr-only">Password</label>
			<input type="password" id="inputPassword" class="form-control" placeholder="Password" required="">
		</div>
		<div class="form-group">
			<div class="form-check">
				<input class="form-check-input" type="checkbox" value="" id="defaultCheck1">
				<label class="form-check-label" for="defaultCheck1">
					Запомнить меня
				</label>
			</div>
		</div>
		<button class="btn btn-lg btn-primary btn-block" type="submit">Sign in</button>
	</form>
</div>

</div>
<?php

$pageBody = ob_get_clean();
