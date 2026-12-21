<?php
$pageTitle = "XPopup / Примеры / OPTIONS";

ob_start();
?>
<div>
	<h1>Интерактивный конструктор popup-окна</h1>
	<p class="lead">
		В этом разделе вы можете поэкспериментировать с различными опциями отображения Xpopup-окна.
	</p>

	<div class="cards">

		<!-- Example 2 card-->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Показать AJAX с доп. настройками отображения <a class="anchor-link"
						href="#example-2">#</a></h3>
				<div>
					<fieldset class="form-group">
						<legend>Настройки отображения окон</legend>

						<div class="form-row">
							<div class="col form-group">
								<label>Box Animation</label>
								<select id="example2_boxAnimation" class="form-control">
									<option value="false">false</option>
									<option value="true">true</option>
								</select>
							</div>
							<div class="col form-group">
								<label>Box Animation Open</label>
								<select id="example2_boxAnimationOpen" class="form-control">
									<option value="fade-in">fade-in</option>
									<option value="slide-down">slide-down</option>
									<option value="zoom-in">zoom-in</option>
									<option value="zoom-out">zoom-out</option>
								</select>
							</div>
							<div class="col form-group">
								<label>Box Animation Close</label>
								<select id="example2_boxAnimationClose" class="form-control">
									<option value="fade-out">fade-out</option>
									<option value="slide-up">slide-up</option>
									<option value="zoom-out">zoom-out</option>
								</select>
							</div>
							<div class="col form-group">
								<label>Resize Animation</label>
								<select id="example2_resizeAnimation" class="form-control">
									<option value="true">true</option>
									<option value="false">false</option>
								</select>
							</div>
							<div class="col form-group">
								<label>BG Animation</label>
								<select id="example2_bgAnimation" class="form-control">
									<option value="true">true</option>
									<option value="false">false</option>
								</select>
							</div>
							<div class="col form-group">
								<label>BG Blur</label>
								<select id="example2_bgBlur" class="form-control">
									<option value="true">true</option>
									<option value="false">false</option>
								</select>
							</div>
						</div>

						<div class="form-row">
							<div class="col form-group">
								<label>BodyScrollable</label>
								<select id="example2_bodyScrollable" class="form-control">
									<option value="false">false</option>
									<option value="true">true</option>
								</select>
							</div>
							<div class="col form-group">
								<label>Skin</label>
								<select id="example2_skin" class="form-control">
									<option value="default">Default (базовый светлый скин)</option>
									<option value="default-dark">Default dark (базовый тёмный скин)</option>
									<option value="ya">Yandex (Yandex)</option>
									<option value="gos">GosUslugi (GosUslugi)</option>
									<option value="ios">iOS (iOS)</option>
									<option value="material3">Material3 (Material3)</option>
									<option value="vk">VK (ВКонтакте)</option>
									<option value="strong">Strong (светлый строгий)</option>
									<option value="lite">Lite (лёгкий - без фона и отступов))</option>
								</select>
							</div>
							<div class="col form-group">
								<label>SkinMod</label>
								<select id="example2_skinMod" class="form-control">
									<option value="-">-- Not Selected --</option>
									<option value="no-border">no-border</option>
									<option value="with-border">with-border</option>
									<option value="big-padding">big-padding</option>
									<option value="header-center">header-center</option>
									<option value="header-uppecase">header-uppecase</option>
									<option value="header-bold">header-bold</option>
									<option value="grey-content">grey-content</option>
								</select>
							</div>
						</div>

						<div class="form-row">
							<div class="col form-group">
								<label>HeaderHide</label>
								<select id="example2_headerHide" class="form-control">
									<option value="false">false (Не скрывать)</option>
									<option value="true">true (Скрывать)</option>
								</select>
							</div>
							<div class="col form-group">
								<label>Header Caption</label>
								<input type="text" value="Header Caption" id="example2_headerCaption"
									class="form-control" />
							</div>
							<div class="col form-group">
								<label>Header Subcaption</label>
								<input type="text" value="Header Subcaption" id="example2_headerSubcaption"
									class="form-control" />
							</div>
							<div class="col form-group">
								<label>HeaderSticked</label>
								<select id="example2_headerSticked" class="form-control">
									<option value="false">false (Not sticked)</option>
									<option value="true">true (Sticked)</option>
								</select>
							</div>
						</div>

						<div class="form-row">
							<div class="col form-group">
								<label>Modal</label>
								<select id="example2_modal" class="form-control">
									<option value="false">false (Not modal)</option>
									<option value="true">true (Modal)</option>
								</select>
							</div>
							<div class="col form-group">
								<label>CloseOnContentClick</label>
								<select id="example2_closeOnContentClick" class="form-control">
									<option value="false">false (Not close)</option>
									<option value="true">true (Close)</option>
								</select>
							</div>
							<div class="col form-group">
								<label>closeOnBgClick</label>
								<select id="example2_closeOnBgClick" class="form-control">
									<option value="true">true (Close)</option>
									<option value="false">false (Not close)</option>
								</select>
							</div>
							<div class="col form-group">
								<label>closeBtnType</label>
								<select id="example2_closeBtnType" class="form-control">
									<option value="auto">Auto (inside если есть header или контент маленький, outside если полноэкранный режим)</option>
									<option value="inside">Inside (Внутри контейнера, в правом верхнем углу)</option>
									<option value="outside">Outside (Снаружи контейнера, рядом с правым верхним углом)</option>
									<option value="screen">Screen (Фиксированно в правом верхнем углу экрана)</option>
									<option value="none">None (Скрыта)</option>
								</select>
							</div>
						</div>

						<div class="form-group">
							<label>SizeMode</label>
							<select id="example2_sizeMode" class="form-control">
								<option value="auto">Auto</option>
								<option value="strict">Strict</option>
								<option value="screen">Screen</option>
							</select>
						</div>
						<div class="form-row">
							<div class="form-group col">
								<label>Width</label>
								<input type="text" value="800" id="example2_width" class="form-control" />
							</div>
							<div class="form-group col">
								<label>MinWidth</label>
								<input type="text" value="800" id="example2_minWidth" class="form-control" />
							</div>
							<div class="form-group col">
								<label>MaxWidth</label>
								<input type="text" value="800" id="example2_maxWidth" class="form-control" />
							</div>
						</div>
						<div class="form-row">
							<div class="form-group col">
								<label>Height</label>
								<input type="text" value="" id="example2_height" class="form-control" />
							</div>
							<div class="form-group col">
								<label>MinHeight</label>
								<input type="text" value="80%" id="example2_minHeight" class="form-control" />
							</div>
							<div class="form-group col">
								<label>MaxHeight</label>
								<input type="text" value="" id="example2_maxHeight" class="form-control" />
							</div>
						</div>

					</fieldset>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-2" data-xpopup-type="ajax"
						href="data/ajax-content-1.php">Показать xpopup-окно</a>
				</div>

			</div>

			<script>
				$(".b-xpopup-trigger-2").click(function() {
					const options = buildResultOptions();
					console.log(options)
					$.xpopup.open(options, this);
					return false;
				});

				function buildResultOptions() {
					const options = {};
					const paramsMap = {
						bodyScrollable: 'boolean', //разрешить ли прокрутку контента страницы (содержимое body) при открытом popop-окне

						skin: 'string',
						skinMod: 'string',
						extraClass: 'string', //позволяет добавить любые доп.классы 
						preloader: 'boolean',

						// Анимация бокса
						boxAnimation: 'boolean',
						boxAnimationOpen: 'string',
						boxAnimationClose: 'string',
						resizeAnimation: 'boolean',

						// Анимация фона
						bgAnimation: 'boolean',
						bgBlur: 'boolean',

						closeOnContentClick: 'boolean',
						closeOnBgClick: 'boolean',
						closeBtnType: 'string', //'auto','outside','inside','none'
						closeOnEsc: 'boolean',
						modal: 'boolean',

						headerCaption: 'string',
						headerSubcaption: 'string',
						headerSticked: 'boolean', //Если true, то header окна будет залипать при соприкосновении с верхней границей окна
						headerIconClass: 'string',
						headerIconUrl: 'string',
						headerIconLink: 'string',
						headerHide: 'boolean', //true (скрыть шапку), false (не скрывать шапку)
						headerActionsSelector: 'string',
						headerActions: 'object',
						headerActionsHide: 'boolean', //true (скрыть действия в шапке), false (не скрывать действия в шапке)
						footerActions: 'object',
						footerActionsHide: 'boolean',
						backBtn: 'boolean',

						// Галерея и изображения
						galleryLoop: 'boolean', // только для галереи изображений: зацикливание листания
						imageShareAction: 'string',
						imageDownloadAction: 'string',
						imageZoomScale: 'integer', // кратность зума: 2, 3; false/<=1 — отключить
						imageZoomTrigger: 'string', // 'click' | 'dblclick' | 'none'
						imageZoomAction: 'string', // 'auto' | 'none'

						sizeMode: 'string', //'auto', 'strict', 'screen' (на весь экран без отступов и скруглений)
						height: 'string',
						minHeight: 'string',
						maxHeight: 'string',
						width: 'string',
						minWidth: 'string',
						maxWidth: 'string',

						changeUrl: 'boolean', //Если true, то при открытии xpopup-окна будет изменяться URL в адресной строке браузера
						changeUrlHistory: 'boolean', //Eсли true, то изменения URL будут сохраняться и отслежаваться через history api. 

						tClose: 'Close',
						tError: 'Не удалось загрузить: %url%'
					};
					Object.keys(paramsMap).forEach((key) => {
						const $el = $('#example2_' + key);
						if ($el.size() && $el.val() !== '-') {
							let val = $el.val();

							const type = paramsMap[key];
							if (type == 'boolean') {
								if (val == 'true')
									options[key] = true;
								else if (val == 'false')
									options[key] = false;
							} else if (type == 'integer') {
								options[key] = parseInt(val);
							} else {
								options[key] = val;
							}
						}
					});
					const sOptions = JSON.stringify(options, null, '  ');
					console.log('Опции окна:', sOptions);

					return options;
				}
			</script>

			<div class="card-code" id="example2_code">
				<script>
					const options = buildResultOptions();
					const sOptions = JSON.stringify(options, null, '  ');

					printCodeSnippet('javascript', 'Опции окна (пока не обновляется!)', `${sOptions}`);
					printCodeSnippet('javascript', 'Активация триггера', `
						$(".b-xpopup-trigger-2").click(function(){
							const options = buildResultOptions();
							console.log(options)
							$.xpopup.open(options, this);
							return false;
						});
					`);
				</script>

			</div>

		</div><!-- /.card -->

	</div><!-- /.cards -->


</div>
<?php

$pageBody = ob_get_clean();
