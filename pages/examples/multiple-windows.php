<?php
$pageTitle = "XPopup / Примеры / Несколько окон и кнопка Назад";

ob_start();
?>
<div>
	<h1>Несколько окон, кнопка «Назад» и цепочки окон</h1>
	<p class="lead">
		XPopup поддерживает открытие нескольких окон в одном боксе. Можно создавать цепочки
		окон, где каждое следующее открывается поверх предыдущего. Кнопка «Назад» позволяет
		вернуться к родительскому окну.
	</p>
	<p class="lead">
		Опция <code>boxId</code> открывает окно в отдельном независимом боксе.
		Специальное значение <code>boxId: 'next'</code> создаёт новый бокс поверх всех
		существующих — знать и хранить его числовой id не нужно.
	</p>

	<div class="cards">

		<!-- ============================================================ -->
		<!-- Пример 0: Второе окно поверх первого (отдельный boxId)       -->
		<!-- ============================================================ -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">
					Второе окно поверх первого (boxId)
					<a class="anchor-link" href="#example-0">#</a>
				</h3>
				<p class="card-text">
					Опция <code>boxId</code> открывает окно в <strong>отдельном боксе</strong>.
					Два бокса существуют параллельно — закройте верхний, нижний останется.
					Окна в разных боксах не связаны цепочкой, кнопка «Назад» отсутствует.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-0">
						Открыть первое окно
					</button>
				</div>
			</div>

			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-multi-0").click(function() {
						XPopup.open({
							headerCaption: 'Окно 0: Выбор действия',
							content: '#multi-content-0-1'
						}, this);
					});
				});
			</script>

			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Открытие первого окна (без boxId)', `
XPopup.open({
    headerCaption: 'Окно 0: Выбор действия',
    content: '#multi-content-0-1'
});
					`);
					printCodeSnippet('html', 'Кнопка в контенте первого окна', `
<button class="btn btn-primary" onclick="XPopup.open({
    type:'inline',
    headerCaption:'Окно 1: Выбор действия',
    backBtn:false,
    boxId: 2,
    content:'#multi-content-0-2'
}, this)">Показать детали!</button>
					`);
					printCodeSnippet('text', 'Пояснение', `
Первый вызов XPopup.open() — без boxId → бокс создаётся автоматически (boxId=1).
Второй вызов — с boxId: 2 → создаётся новый бокс поверх первого.
Кнопка «Назад» скрыта (backBtn:false), так как боксы не связаны.
					`);
				</script>
			</div>
		</div>


		<!-- ============================================================ -->
		<!-- Пример 0-A: Несколько независимых боксов                     -->
		<!-- ============================================================ -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">
					Несколько независимых боксов
					<a class="anchor-link" href="#example-0a">#</a>
				</h3>
				<p class="card-text">
					Три бокса с разными <code>boxId</code> и разными скинами.
					Откройте все три — они существуют параллельно.
					Закрытие одного не влияет на остальные.
				</p>
				<div style="display:flex;flex-wrap:wrap;gap:8px;">
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-box1">
						Бокс 1 (default)
					</button>
					<button class="btn btn-xs btn-success b-xpopup-trigger-multi-box2">
						Бокс 2 (vk)
					</button>
					<button class="btn btn-xs btn-dark b-xpopup-trigger-multi-box3">
						Бокс 3 (ios dark)
					</button>
				</div>
			</div>

			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-multi-box1").click(function() {
						XPopup.open({
							type: 'inline',
							boxId: 1,
							headerCaption: 'Бокс 1 — Default',
							content: '#multi-content-box1'
						}, this);
					});
					$(".b-xpopup-trigger-multi-box2").click(function() {
						XPopup.open({
							type: 'inline',
							boxId: 2,
							skin: 'vk',
							headerCaption: 'Бокс 2 — VK',
							content: '#multi-content-box2'
						}, this);
					});
					$(".b-xpopup-trigger-multi-box3").click(function() {
						XPopup.open({
							type: 'inline',
							boxId: 3,
							skin: 'ios',
							darkMode: 'dark',
							headerCaption: 'Бокс 3 — iOS Dark',
							content: '#multi-content-box3'
						}, this);
					});
				});
			</script>

			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Три независимых бокса', `
// Бокс 1 — стандартный
XPopup.open({
    type: 'inline',
    boxId: 1,
    headerCaption: 'Бокс 1 — Default',
    content: '#content-box1'
});

// Бокс 2 — скин VK
XPopup.open({
    type: 'inline',
    boxId: 2,
    skin: 'vk',
    headerCaption: 'Бокс 2 — VK',
    content: '#content-box2'
});

// Бокс 3 — тёмный iOS
XPopup.open({
    type: 'inline',
    boxId: 3,
    skin: 'ios',
    darkMode: 'dark',
    headerCaption: 'Бокс 3 — iOS Dark',
    content: '#content-box3'
});
					`);
				</script>
			</div>
		</div>


		<!-- ============================================================ -->
		<!-- Пример 0-B: Изолированный бокс с цепочкой внутри             -->
		<!-- ============================================================ -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">
					Изолированный бокс с цепочкой окон
					<a class="anchor-link" href="#example-0b">#</a>
				</h3>
				<p class="card-text">
					В отдельном боксе (<code>boxId: 10</code>) открывается цепочка из трёх окон.
					Кнопка «Назад» работает внутри бокса. Основной бокс (без boxId) не затрагивается.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-box-chain">
						Открыть мастер настройки
					</button>
				</div>
			</div>

			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-multi-box-chain").click(function() {
						XPopup.open({
							type: 'inline',
							// boxId: 10,
							skin: 'material3',
							headerCaption: 'Мастер настройки (1/3)',
							content: '#multi-content-box-chain-1'
						}, this);
					});
				});
			</script>

			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Цепочка в отдельном боксе', `
// Шаг 1 — открываем бокс
XPopup.open({
    type: 'inline',
    boxId: 10,
    skin: 'material3',
    headerCaption: 'Мастер настройки (1/3)',
    content: '#step-1'
});

// Шаг 2 — вложенное окно (в контенте шага 1)
XPopup.open({
    type: 'inline',
    headerCaption: 'Мастер настройки (2/3)',
    backBtn: true,
    content: '#step-2'
}, this);

// Шаг 3 — ещё одно вложенное окно
XPopup.open({
    type: 'inline',
    headerCaption: 'Мастер настройки (3/3)',
    backBtn: true,
    content: '#step-3'
}, this);
					`);
				</script>
			</div>
		</div>


		<!-- ============================================================ -->
		<!-- Пример 0-C: Новый бокс поверх активного (boxId: 'next')       -->
		<!-- ============================================================ -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">
					Новый бокс поверх текущего (boxId: 'next')
					<a class="anchor-link" href="#example-0c">#</a>
				</h3>
				<p class="card-text">
					Специальное значение <code>boxId: 'next'</code> открывает окно в новом
					независимом боксе поверх уже открытых. Числовой id знать не нужно:
					XPopup выбирает id выше всех существующих — обычно это
					<code>активный id + 1</code>. Нажмите кнопку несколько раз, чтобы открыть
					несколько боксов.
				</p>
				<p class="card-text">
					Дочерние окна без <code>boxId</code> остаются в том же боксе:
					<code>'next'</code> действует только на окно, в опциях которого передан.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-next">
						Открыть ещё один бокс поверх текущего
					</button>
				</div>
			</div>

			<script>
				$(document).ready(function() {
					// Копируем HTML, чтобы у каждого нового бокса был свой контент:
					// один и тот же inline-селектор нельзя показывать в двух окнах сразу.
					const nextBoxHtml = $('#multi-content-next').html();
					const nextChildHtml = $('#multi-content-next-child').html();

					$(".b-xpopup-trigger-multi-next").click(function() {
						XPopup.open({
							type: 'inline',
							boxId: 'next',
							headerCaption: 'Новый бокс поверх текущего',
							html: nextBoxHtml
						}, this);
					});

					$(document).on('click', '.js-multi-next-child', function() {
						XPopup.open({
							type: 'inline',
							headerCaption: 'Вложенное окно в том же боксе',
							backBtn: true,
							html: nextChildHtml
						}, this);
					});
				});
			</script>

			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Новый независимый бокс поверх текущего', `
// HTML можно брать из скрытого шаблона; копия нужна, чтобы
// повторное открытие не забирало контент у предыдущего бокса
const nextBoxHtml = $('#details').html();

XPopup.open({
    type: 'inline',
    boxId: 'next', // новый бокс поверх всех существующих
    headerCaption: 'Новый бокс',
    html: nextBoxHtml
});
					`);
					printCodeSnippet('javascript', 'Дочернее окно остаётся в том же боксе', `
// Без boxId — откроется в текущем активном боксе
XPopup.open({
    type: 'inline',
    headerCaption: 'Дочернее окно',
    backBtn: true,
    content: '#details-step-2'
}, this);
					`);
					printCodeSnippet('text', 'Как выбирается id нового бокса', `
'next' разрешается один раз при открытии в конкретный числовой boxId:
максимум из существующих числовых id (и активного) + 1; если боксов нет — 1.
Обычно это активный + 1, но новый бокс всегда оказывается выше остальных по z-index.
Дочерние окна без boxId остаются в этом же боксе.
В update() и методах поиска boxId — точный идентификатор; 'next' там не разрешается.
					`);
				</script>
			</div>
		</div>


		<!-- ============================================================ -->
		<!-- Пример 1: Цепочка из двух окон                               -->
		<!-- ============================================================ -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">
					Цепочка из двух окон
					<a class="anchor-link" href="#example-1">#</a>
				</h3>
				<p class="card-text">
					Откройте первое окно. Внутри него нажмите кнопку, чтобы открыть второе окно
					поверх первого. Во втором окне появится кнопка «Назад» для возврата.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-1">
						Открыть первое окно
					</button>
				</div>
			</div>

			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-multi-1").click(function() {
						XPopup.open({
							type: 'inline',
							headerCaption: 'Окно 1: Выбор действия',
							content: '#multi-content-1'
						}, this);
					});
				});
			</script>

			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Открытие первого окна', `
XPopup.open({
    type: 'inline',
    headerCaption: 'Окно 1: Выбор действия',
    content: '#multi-content-1'
});
					`);
					printCodeSnippet('html', 'Кнопка в контенте первого окна', `
<button class="btn btn-primary" onclick="XPopup.open({
    type:'inline',
    headerCaption:'Окно 2: Детали',
    backBtn:true,
    content:'#multi-content-2'
}, this)">Показать детали</button>
					`);
				</script>
			</div>
		</div>


		<!-- ============================================================ -->
		<!-- Пример 2: Цепочка из трёх окон (мастер)                      -->
		<!-- ============================================================ -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">
					Цепочка из трёх окон (пошаговый мастер)
					<a class="anchor-link" href="#example-2">#</a>
				</h3>
				<p class="card-text">
					Три окна последовательно. Кнопка «Назад» позволяет вернуться на шаг назад.
					Кнопка «Закрыть» в любом окне закроет всю цепочку.
				</p>
				<p class="card-text">
					<strong>Попробуйте:</strong> откройте все три окна и нажимайте «Назад»
					для пошагового возврата.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-2">
						Начать (шаг 1 из 3)
					</button>
				</div>
			</div>

			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-multi-2").click(function() {
						XPopup.open({
							type: 'inline',
							skin: 'default',
							headerCaption: 'Шаг 1: Приветствие',
							content: '#multi-content-2-step1'
						}, this);
					});
				});
			</script>

			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Шаг 1 (начало мастера)', `
XPopup.open({
    type: 'inline',
    headerCaption: 'Шаг 1: Приветствие',
    content: '#multi-content-2-step1'
});
					`);
					printCodeSnippet('html', 'Кнопка «Далее» (шаг 1 → шаг 2)', `
<button onclick="XPopup.open({
    type:'inline',
    headerCaption:'Шаг 2: Подтверждение',
    backBtn:true,
    content:'#multi-content-2-step2'
}, this)">Далее</button>
					`);
					printCodeSnippet('html', 'Кнопка «Завершить» (шаг 2 → шаг 3)', `
<button onclick="XPopup.open({
    type:'inline',
    headerCaption:'Шаг 3: Завершение',
    backBtn:true,
    content:'#multi-content-2-step3'
}, this)">Завершить</button>
					`);
				</script>
			</div>
		</div>


		<!-- ============================================================ -->
		<!-- Пример 3: Модальная цепочка                                  -->
		<!-- ============================================================ -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">
					Модальная цепочка (нельзя закрыть кликом на фон)
					<a class="anchor-link" href="#example-3">#</a>
				</h3>
				<p class="card-text">
					Все окна в цепочке модальные (<code>modal: true</code>).
					Их нельзя закрыть кликом на фон или клавишей Esc — только через кнопки.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-3">
						Открыть модальное окно
					</button>
				</div>
			</div>

			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-multi-3").click(function() {
						XPopup.open({
							type: 'inline',
							modal: true,
							headerCaption: 'Подтверждение действия',
							content: '#multi-content-3-step1'
						}, this);
					});
				});
			</script>

			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Модальное окно с подтверждением', `
XPopup.open({
    type: 'inline',
    modal: true,           // модальное — нельзя закрыть кликом на фон
    headerCaption: 'Подтверждение действия',
    content: '#multi-content-3-step1'
});
					`);
					printCodeSnippet('html', 'Кнопки в модальном окне', `
<button class="btn btn-danger" onclick="XPopup.open({
    type:'inline',
    modal:true,
    headerCaption:'Действие выполнено',
    backBtn:true,
    footerActions:[{xtype:'close', text:'OK', classes:'btn btn-success'}],
    content:'#multi-content-3-step2'
}, this)">Да, удалить</button>
<button class="btn btn-secondary" onclick="XPopup.close('win')">Отмена</button>
					`);
				</script>
			</div>
		</div>


		<!-- ============================================================ -->
		<!-- Пример 4: Кнопка «Назад» в разных скинах                     -->
		<!-- ============================================================ -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">
					Кнопка «Назад» в разных скинах
					<a class="anchor-link" href="#example-4">#</a>
				</h3>
				<p class="card-text">
					Кнопка «Назад» автоматически подстраивается под цветовую схему скина.
					Сравните, как она выглядит в разных скинах.
				</p>
				<div style="display:flex;flex-wrap:wrap;gap:8px;">
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-4a">
						VK скин
					</button>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-4b">
						Strong скин
					</button>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-4c">
						Default скин
					</button>
				</div>
			</div>

			<script>
				$(document).ready(function() {
					function openSkinChain(skin) {
						XPopup.open({
							type: 'inline',
							skin: skin,
							headerCaption: skin + ' — Окно 1',
							content: '#multi-content-4'
						});
					}
					$(".b-xpopup-trigger-multi-4a").click(function() {
						openSkinChain('vk');
					});
					$(".b-xpopup-trigger-multi-4b").click(function() {
						openSkinChain('strong');
					});
					$(".b-xpopup-trigger-multi-4c").click(function() {
						openSkinChain('default');
					});
				});
			</script>

			<div class="card-code">
				<script>
					printCodeSnippet('html', 'Кнопка в контенте (любой скин)', `
<button class="btn btn-primary" onclick="XPopup.open({
    type:'inline',
    headerCaption:'Окно 2',
    backBtn:true,
    content:'#multi-content-4-back'
}, this)">Открыть окно с кнопкой Назад</button>
					`);
				</script>
			</div>
		</div>


		<!-- ============================================================ -->
		<!-- Пример 5: canBeParent = false                                -->
		<!-- ============================================================ -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">
					Запрет родительства: canBeParent
					<a class="anchor-link" href="#example-5">#</a>
				</h3>
				<p class="card-text">
					Опция <code>canBeParent: false</code> запрещает окну становиться родителем.
					Окно, открытое из такого окна, не будет иметь кнопки «Назад».
				</p>
				<p class="card-text">
					<strong>Сравните:</strong> первая кнопка — обычная цепочка,
					вторая — родительство запрещено.
				</p>
				<div style="display:flex;flex-wrap:wrap;gap:8px;">
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-5a">
						Обычная цепочка
					</button>
					<button class="btn btn-xs btn-warning b-xpopup-trigger-multi-5b">
						canBeParent: false
					</button>
				</div>
			</div>

			<script>
				$(document).ready(function() {
					// Обычная цепочка
					$(".b-xpopup-trigger-multi-5a").click(function() {
						XPopup.open({
							type: 'inline',
							headerCaption: 'Обычное родительское окно',
							canBeParent: true,
							content: '#multi-content-5a'
						}, this);
					});
					// Запрет родительства
					$(".b-xpopup-trigger-multi-5b").click(function() {
						XPopup.open({
							type: 'inline',
							headerCaption: 'Окно без родительства',
							canBeParent: false,
							content: '#multi-content-5b'
						}, this);
					});
				});
			</script>

			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'canBeParent: true (по умолчанию)', `
XPopup.open({
    type: 'inline',
    headerCaption: 'Обычное родительское окно',
    canBeParent: true,
    content: '#multi-content-5a'
});
					`);
					printCodeSnippet('javascript', 'canBeParent: false', `
XPopup.open({
    type: 'inline',
    headerCaption: 'Окно без родительства',
    canBeParent: false,
    content: '#multi-content-5b'
});
					`);
				</script>
			</div>
		</div>


		<!-- ============================================================ -->
		<!-- Пример 6: Программное управление окнами                      -->
		<!-- ============================================================ -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">
					Программное управление окнами
					<a class="anchor-link" href="#example-6">#</a>
				</h3>
				<p class="card-text">
					Методы <code>XPopup</code> для программного управления.
				</p>
				<ul>
					<li><code>XPopup.close()</code> — закрыть все боксы</li>
					<li><code>XPopup.close('win')</code> — закрыть текущее окно (вернуться к родителю)</li>
					<li><code>XPopup.close('box')</code> — закрыть текущий бокс</li>
					<li><code>XPopup.close({objType:'win', objCount:2})</code> — закрыть 2 последних окна</li>
					<li><code>XPopup.back()</code> — программно нажать «Назад»</li>
					<li><code>XPopup.isOpen()</code> — проверка, открыт ли попап</li>
				</ul>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-6">
						Открыть демо управления
					</button>
				</div>
			</div>

			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-multi-6").click(function() {
						XPopup.open({
							type: 'inline',
							headerCaption: 'Управление окнами',
							content: '#multi-content-6'
						}, this);
					});
				});
			</script>

			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'API управления окнами', `
// Закрыть всё
XPopup.close();

// Закрыть текущее окно (вернуться к родителю)
XPopup.close('win');

// Закрыть текущий бокс со всеми окнами
XPopup.close('box');

// Закрыть 2 последних окна
XPopup.close({objType:'win', objCount:2});

// Программно нажать "Назад"
XPopup.back();

// Проверить, открыт ли попап
if (XPopup.isOpen()) {
    console.log('Попап открыт');
}
					`);
				</script>
			</div>
		</div>

	</div><!-- /.cards -->


	<!-- ============================================================ -->
	<!-- СКРЫТЫЙ КОНТЕНТ ДЛЯ ПРИМЕРОВ                                 -->
	<!-- ============================================================ -->

	<!-- Пример 0: Второе окно поверх первого -->
	<div id="multi-content-0-1" style="display:none;">
		<div>
			<p>Вы в первом окне. Выберите действие:</p>
			<button class="btn btn-primary" onclick="XPopup.open({
					type:'inline',
					headerCaption:'Окно 1: Выбор действия',
					backBtn:false,
					boxId: 2,
					content:'#multi-content-0-2'
				}, this)">Показать детали!</button>
		</div>
	</div>

	<div id="multi-content-0-2" style="display:none;">
		<div>
			<p>Это второе окно в отдельном боксе (boxId: 2).</p>
			<p>Кнопки «Назад» нет, так как боксы не связаны.</p>
			<p>Закройте это окно — первое останется открытым.</p>
		</div>
	</div>

	<!-- Пример 0-A: Несколько независимых боксов -->
	<div id="multi-content-box1" style="display:none;">
		<div>
			<p>Это <strong>Бокс 1</strong> со скином default.</p>
			<p>Откройте другие боксы кнопками на странице — они не закроют этот.</p>
			<button class="btn btn-sm btn-primary" onclick="XPopup.open({
				type:'inline',
				headerCaption:'Вложенное окно в Боксе 1',
				backBtn:true,
				content:'#multi-content-box1-inner'
			}, this)">Открыть вложенное окно</button>
		</div>
	</div>

	<div id="multi-content-box1-inner" style="display:none;">
		<div>
			<p>Это вложенное окно в Боксе 1.</p>
			<p>Кнопка «Назад» вернёт к родительскому окну в этом же боксе.</p>
		</div>
	</div>

	<div id="multi-content-box2" style="display:none;">
		<div>
			<p>Это <strong>Бокс 2</strong> со скином VK.</p>
			<p>Он существует независимо от Бокса 1 и Бокса 3.</p>
		</div>
	</div>

	<div id="multi-content-box3" style="display:none;">
		<div>
			<p>Это <strong>Бокс 3</strong> — тёмная iOS тема.</p>
			<p>Все три бокса можно открыть одновременно.</p>
		</div>
	</div>

	<!-- Пример 0-B: Изолированный бокс с цепочкой -->
	<div id="multi-content-box-chain-1" style="display:none;">
		<div>
			<p><strong>Шаг 1 из 3.</strong> Настройка параметров профиля.</p>
			<button class="btn btn-primary" onclick="XPopup.open({
				type:'inline',
				headerCaption:'Мастер настройки (2/3)',
				backBtn:true,
				content:'#multi-content-box-chain-2'
			}, this)">Далее →</button>
		</div>
	</div>

	<div id="multi-content-box-chain-2" style="display:none;">
		<div>
			<p><strong>Шаг 2 из 3.</strong> Подтвердите выбранные настройки.</p>
			<button class="btn btn-primary" onclick="XPopup.open({
				type:'inline',
				headerCaption:'Мастер настройки (3/3)',
				backBtn:true,
				content:'#multi-content-box-chain-3'
			}, this)">Завершить →</button>
			<button class="btn btn-secondary" onclick="XPopup.close('win')">Пропустить</button>
		</div>
	</div>

	<div id="multi-content-box-chain-3" style="display:none;">
		<div>
			<p><strong>Шаг 3 из 3.</strong> Готово! Настройки сохранены.</p>
			<p>Нажмите «Назад» для возврата или закройте окно.</p>
		</div>
	</div>

	<!-- Пример 0-C: Новый бокс поверх текущего (boxId: 'next') -->
	<div id="multi-content-next" style="display:none;">
		<div>
			<p>Это новый независимый бокс, открытый через <code>boxId: 'next'</code>.</p>
			<p>Нажмите кнопку на странице ещё раз — откроется следующий бокс поверх этого.</p>
			<p>Вложенное окно ниже откроется в этом же боксе, потому что у него нет
				<code>boxId</code>.</p>
			<button type="button" class="btn btn-sm btn-primary js-multi-next-child">Открыть вложенное окно</button>
		</div>
	</div>

	<div id="multi-content-next-child" style="display:none;">
		<div>
			<p>Это дочернее окно в том же боксе.</p>
			<p>Кнопка «Назад» вернёт к родительскому окну, не создавая новый бокс.</p>
		</div>
	</div>

	<!-- Пример 1: Цепочка из двух окон -->
	<div id="multi-content-1" style="display:none;">
		<div>
			<p>Вы в первом окне. Выберите действие:</p>
			<button class="btn btn-primary" onclick="XPopup.open({
					type:'inline',
					headerCaption:'Окно 2: Детали',
					backBtn:true,
					content:'#multi-content-2'
				}, this)">Показать детали</button>
		</div>
	</div>

	<div id="multi-content-2" style="display:none;">
		<div>
			<p>Это второе окно. В шапке есть кнопка «Назад» для возврата к первому окну.</p>
			<p>Нажмите «Назад» или крестик, чтобы закрыть.</p>
		</div>
	</div>

	<!-- Пример 2: Цепочка из трёх окон (мастер) -->
	<div id="multi-content-2-step1" style="display:none;">
		<div>
			<p><strong>Шаг 1 из 3.</strong> Добро пожаловать в пошаговый мастер.</p>
			<button class="btn btn-primary" onclick="XPopup.open({
					type:'inline',
					headerCaption:'Шаг 2: Подтверждение',
					backBtn:true,
					content:'#multi-content-2-step2'
				}, this)">Далее →</button>
		</div>
	</div>

	<div id="multi-content-2-step2" style="display:none;">
		<div>
			<p><strong>Шаг 2 из 3.</strong> Подтвердите продолжение.</p>
			<button class="btn btn-success" onclick="XPopup.open({
					type:'inline',
					headerCaption:'Шаг 3: Завершение',
					backBtn:true,
					content:'#multi-content-2-step3'
				}, this)">Подтвердить и продолжить</button>
			<button class="btn btn-secondary" onclick="XPopup.close('win')">Отмена</button>
		</div>
	</div>

	<div id="multi-content-2-step3" style="display:none;">
		<div>
			<p><strong>Шаг 3 из 3.</strong> Всё готово!</p>
			<p>Нажмите «Назад» чтобы вернуться, или крестик чтобы закрыть.</p>
		</div>
	</div>

	<!-- Пример 3: Модальная цепочка -->
	<div id="multi-content-3-step1" style="display:none;">
		<div>
			<p>Вы уверены, что хотите удалить запись?</p>
			<p>Это действие нельзя отменить.</p>
			<button class="btn btn-danger" onclick="XPopup.open({
					type:'inline',
					modal:true,
					headerCaption:'Действие выполнено',
					backBtn:true,
					footerActions:[{xtype:'close', text:'OK', classes:'btn btn-success'}],
					content:'#multi-content-3-step2'
				}, this)">Да, удалить</button>
			<button class="btn btn-secondary" onclick="XPopup.close('win')">Отмена</button>
		</div>
	</div>

	<div id="multi-content-3-step2" style="display:none;">
		<div>
			<p>Запись успешно удалена.</p>
			<p>Нажмите кнопку «Назад» или «OK» для выхода.</p>
		</div>
	</div>

	<!-- Пример 4: Кнопка «Назад» в разных скинах -->
	<div id="multi-content-4" style="display:none;">
		<div>
			<p>Это первое окно. Откройте второе с кнопкой «Назад»:</p>
			<button class="btn btn-primary" onclick="XPopup.open({
					type:'inline',
					headerCaption:'Окно 2',
					backBtn:true,
					content:'#multi-content-4-back'
				}, this)">Открыть окно с кнопкой Назад</button>
		</div>
	</div>

	<div id="multi-content-4-back" style="display:none;">
		<div>
			<p>Это второе окно с кнопкой «Назад» в шапке.</p>
			<p>Цвет иконки адаптирован под текущий скин.</p>
		</div>
	</div>

	<!-- Пример 5: canBeParent = false -->
	<div id="multi-content-5a" style="display:none;">
		<div>
			<p>Это родительское окно (<code>canBeParent: true</code>).</p>
			<button class="btn btn-primary" onclick="XPopup.open({
					type:'inline',
					headerCaption:'Дочернее окно',
					backBtn:true,
					content:'#multi-content-5-child'
				}, this)">Открыть дочернее окно</button>
		</div>
	</div>

	<div id="multi-content-5b" style="display:none;">
		<div>
			<p>Это окно с <code>canBeParent: false</code>.</p>
			<p>Окно, открытое отсюда, <strong>не будет</strong> иметь кнопки «Назад».</p>
			<button class="btn btn-primary" onclick="XPopup.open({
					type:'inline',
					headerCaption:'Окно без родителя',
					backBtn:true,
					content:'#multi-content-5-orphan'
				}, this)">Открыть окно</button>
		</div>
	</div>

	<div id="multi-content-5-child" style="display:none;">
		<div>
			<p>Это дочернее окно. Кнопка «Назад» в шапке вернёт к родителю.</p>
		</div>
	</div>

	<div id="multi-content-5-orphan" style="display:none;">
		<div>
			<p>Это окно без родителя.</p>
			<p>Кнопки «Назад» нет, потому что родительское окно имеет
				<code>canBeParent: false</code>.</p>
		</div>
	</div>

	<!-- Пример 6: Программное управление -->
	<div id="multi-content-6" style="display:none;">
			<div>
				<p>Демонстрация программного управления окнами.</p>
				<div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:12px;">
					<button class="btn btn-sm btn-primary" onclick="XPopup.open({
						type:'inline',
						headerCaption:'Вложенное окно',
						backBtn:true,
						content:'#multi-content-6-inner'
					}, this)">Открыть вложенное окно</button>
				</div>
				<div style="display:flex;flex-wrap:wrap;gap:8px;">
					<button class="btn btn-sm btn-warning" onclick="XPopup.close('win')">
						Закрыть окно (close('win'))
					</button>
					<button class="btn btn-sm btn-danger" onclick="XPopup.close('box')">
						Закрыть бокс (close('box'))
					</button>
					<button class="btn btn-sm btn-dark" onclick="XPopup.close()">
						Закрыть всё (close())
					</button>
				</div>
				<p style="margin-top:12px;font-size:small;color:#666;">
					Статус: <span id="xpopup-status">закрыт</span>
				</p>
			</div>
			<script>
				// Обновление статуса (демонстрация isOpen)
				setInterval(function() {
					var statusEl = document.getElementById('xpopup-status');
					if (statusEl) {
						statusEl.textContent = XPopup.isOpen() ? 'открыт' : 'закрыт';
					}
				}, 500);
			</script>
	</div>

	<div id="multi-content-6-inner" style="display:none;">
		<div>
			<p>Вложенное окно. Доступные действия:</p>
			<div style="display:flex;flex-wrap:wrap;gap:8px;">
				<button class="btn btn-sm btn-warning" onclick="XPopup.close('win')">
					Закрыть это окно
				</button>
				<button class="btn btn-sm btn-dark" onclick="XPopup.close()">
					Закрыть всё
				</button>
			</div>
		</div>
	</div>

</div><!-- /.container -->
<?php

$pageBody = ob_get_clean();