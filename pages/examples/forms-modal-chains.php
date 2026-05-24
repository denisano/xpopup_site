<?php
$pageTitle = "XPopup / Примеры / Формы, Модальные окна и History API";

ob_start();
?>
<div class="container">
    <?php print buildContentHeader(); ?>
    <?php print buildContentBreadcrumb(); ?>

    <h1>Формы, Модальные цепочки и History API</h1>
    <p class="lead">
        Здесь показано, как отображать формы в XPopup, использовать флаг <code>modal: true</code> и создавать
        цепочки модальных окон. Также демонстрируется работа с History API для создания уникальных ссылок на
        открытое окно.
    </p>

    <div class="cards">

        <!-- Пример 1: Форма логина -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Форма входа в систему <a class="anchor-link" href="#example-1">#</a></h3>
                <p class="card-text">
                    Задача: показать форму входа в модальном окне.
                </p>
                <div>
                    <a class="btn btn-xs btn-primary b-xpopup-trigger-forms-1" data-xpopup-type="inline"
                        data-xpopup-modal="true" data-xpopup-header-caption="Вход в систему"
                        href="#example1-form-content">Показать форму входа</a>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-forms-1").xpopup({
                        maxWidth: 350
                    });
                });
            </script>
            <div class="card-code" id="example1_code">
                <script>
                    printCodeSnippet('html', 'Код триггера', `
<a class="btn btn-xs btn-primary b-xpopup-trigger-forms-1" 
   data-xpopup-type="inline" 
   data-xpopup-modal="true"
   data-xpopup-header-caption="Вход в систему"
   href="#example1-form-content" >Показать форму входа</a>
					`);
                    printCodeSnippet('html', 'Содержимое формы (скрыто)', `
<div id="example1-form-content" style="display:none;">
	<form class="form-signin" onsubmit="alert('Форма отправлена!'); $.xpopup.close(); return false;">
		<img class="mb-4" src="https://getbootstrap.com/docs/4.4/assets/brand/bootstrap-solid.svg" alt="" width="72" height="72">
		<h1 class="h3 mb-3 font-weight-normal">Пожалуйста, войдите</h1>
		<label for="inputEmail" class="sr-only">Email</label>
		<input type="email" id="inputEmail" class="form-control" placeholder="Email" required="" autofocus="">
		<label for="inputPassword" class="sr-only">Пароль</label>
		<input type="password" id="inputPassword" class="form-control" placeholder="Пароль" required="">
		<div class="checkbox mb-3">
			<label><input type="checkbox" value="remember-me"> Запомнить меня</label>
		</div>
		<button class="btn btn-lg btn-primary btn-block" type="submit">Войти</button>
	</form>			
</div>
					`);
                    printCodeSnippet('javascript', 'Активация с доп. опциями', `
$(".b-xpopup-trigger-forms-1").xpopup({
	maxWidth: 350 // Ограничим ширину для формы
});
					`);
                </script>
            </div>
        </div><!-- /.card -->

        <!-- Пример 2: Цепочка модальных окон -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Цепочка модальных окон (Boxes in Boxes) <a class="anchor-link"
                        href="#example-2">#</a></h3>
                <p class="card-text">
                    Задача: открыть модальное окно, внутри которого есть кнопка для открытия другого модального
                    окна поверх первого. Демонстрирует концепцию "один бокс, много окон" со вложенностью.
                </p>
                <div>
                    <a class="btn btn-xs btn-primary b-xpopup-trigger-forms-2" data-xpopup-type="inline"
                        data-xpopup-modal="true" data-xpopup-header-caption="Шаг 1: Подтверждение"
                        data-xpopup-back-btn="true" href="#example2-step1-content">Открыть первый шаг</a>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-forms-2").xpopup();
                });
            </script>
            <div class="card-code" id="example2_code">
                <script>
                    printCodeSnippet('html', 'Код триггера', `
<a class="btn btn-xs btn-primary b-xpopup-trigger-forms-2" 
   data-xpopup-type="inline" 
   data-xpopup-modal="true"
   data-xpopup-header-caption="Шаг 1: Подтверждение"
   data-xpopup-back-btn="true"
   href="#example2-step1-content" >Открыть первый шаг</a>
					`);
                    printCodeSnippet('html', 'Содержимое шагов', `
<!-- Шаг 1 -->
<div id="example2-step1-content" style="display:none;">
    <div>
        <p>Вы уверены, что хотите продолжить? Это закроет текущее окно и откроет новое поверх него.</p>
        <a class="btn btn-danger b-xpopup-action b-xpopup-action_type_open"
           data-xpopup-type="inline" 
           data-xpopup-modal="true"
           data-xpopup-header-caption="Шаг 2: Завершение"
           href="#example2-step2-content" >Да, продолжить</a>
    </div>
</div>

<!-- Шаг 2 -->
<div id="example2-step2-content" style="display:none;">
	<div>
		<p>Действие успешно выполнено! Это новое окно открылось поверх предыдущего. Нажмите кнопку «Назад» в шапке, чтобы вернуться к Шагу 1.</p>
	</div>
</div>
					`);
                    printCodeSnippet('javascript', 'Активация триггера', `
$(document).ready(function () {
	$(".b-xpopup-trigger-forms-2").xpopup();
	// Кнопка внутри контента активируется автоматически при открытии окна
});
					`);
                </script>
            </div>
        </div><!-- /.card -->

        <!-- Пример 3: History API -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Поддержка History API <a class="anchor-link" href="#example-3">#</a></h3>
                <p class="card-text">
                    Задача: включить изменение URL при открытии окна, чтобы можно было делиться ссылкой на
                    конкретное открытое окно или использовать кнопки браузера «Назад»/«Вперед» для навигации по
                    истории открытых окон.
                </p>
                <div>
                    <a class="btn btn-xs btn-primary b-xpopup-trigger-forms-3" data-xpopup-type="inline"
                        data-xpopup-change-url="true" data-xpopup-change-url-history="true"
                        data-xpopup-header-caption="Окно с History API" href="#example3-content">Открыть окно и
                        изменить URL</a>
                </div>
                <div class="alert alert-info mt-2">
                    <strong>Обратите внимание:</strong> После открытия окна URL в адресной строке браузера
                    изменится. Вы сможете скопировать эту ссылку и, открыв её в новом окне, сразу увидите это же
                    всплывающее окно. Кнопки «Назад»/«Вперед» в браузере также будут работать для управления
                    историей всплывающих окон.
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-forms-3").xpopup();
                });
            </script>
            <div class="card-code" id="example3_code">
                <script>
                    printCodeSnippet('html', 'Код триггера', `
<a class="btn btn-xs btn-primary b-xpopup-trigger-forms-3" 
   data-xpopup-type="inline" 
   data-xpopup-change-url="true"
   data-xpopup-change-url-history="true"
   data-xpopup-header-caption="Окно с History API"
   href="#example3-content" >Открыть окно и изменить URL</a>
					`);
                    printCodeSnippet('html', 'Содержимое окна', `
<div id="example3-content" style="display:none;">
	<p>Это окно открыто с уникальным URL. Вы можете скопировать адресную строку и открыть её в новой вкладке — вы увидите это же окно.</p>
	<p>Нажмите кнопку «Назад» в браузере, чтобы закрыть его, и «Вперед», чтобы открыть снова.</p>
</div>
					`);
                </script>
            </div>
        </div><!-- /.card -->

    </div><!-- /.cards -->

    <!-- Скрытый контент для примеров -->
    <div id="example1-form-content" style="display:none;">
        <form class="form-signin" onsubmit="alert('Форма отправлена!'); $.xpopup.close(); return false;">
            <img class="mb-4" src="https://getbootstrap.com/docs/4.4/assets/brand/bootstrap-solid.svg" alt=""
                width="72" height="72">
            <h1 class="h3 mb-3 font-weight-normal">Пожалуйста, войдите</h1>
            <label for="inputEmail" class="sr-only">Email</label>
            <input type="email" id="inputEmail" class="form-control" placeholder="Email" required=""
                autofocus="">
            <label for="inputPassword" class="sr-only">Пароль</label>
            <input type="password" id="inputPassword" class="form-control" placeholder="Пароль" required="">
            <div class="checkbox mb-3">
                <label><input type="checkbox" value="remember-me"> Запомнить меня</label>
            </div>
            <button class="btn btn-lg btn-primary btn-block" type="submit">Войти</button>
        </form>
    </div>

    <div id="example2-step1-content" style="display:none;">
        <div>
            <p>Вы уверены, что хотите продолжить? Это закроет текущее окно и откроет новое поверх него.</p>
            <a class="btn btn-danger b-xpopup-action b-xpopup-action_type_open" data-xpopup-type="inline"
                data-xpopup-modal="true" data-xpopup-header-caption="Шаг 2: Завершение"
                href="#example2-step2-content">Да, продолжить</a>
        </div>
    </div>
    <div id="example2-step2-content" style="display:none;">
        <div>
            <p>Действие успешно выполнено! Это новое окно открылось поверх предыдущего. Нажмите кнопку «Назад» в
                шапке, чтобы вернуться к Шагу 1.</p>
        </div>
    </div>

    <div id="example3-content" style="display:none;">
        <p>Это окно открыто с уникальным URL. Вы можете скопировать адресную строку и открыть её в новой вкладке
            — вы увидите это же окно.</p>
        <p>Нажмите кнопку «Назад» в браузере, чтобы закрыть его, и «Вперед», чтобы открыть снова.</p>
    </div>

</div>
<?php
$pageBody = ob_get_clean();
