<?php
$pageTitle = "XPopup / Примеры / History API";

ob_start();
?>
<div class="container">
    <?php print buildContentHeader(); ?>
    <?php print buildContentBreadcrumb(); ?>

    <h1>History API — уникальные URL для попапов</h1>
    <p class="lead">
        XPopup поддерживает History API: каждый попап может иметь уникальный URL.
        Это позволяет делиться ссылкой на открытое окно и использовать кнопки браузера
        «Назад»/«Вперёд» для навигации по истории попапов.
    </p>

    <div class="cards">

        <!-- Пример 1: changeUrl — изменение URL при открытии -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Изменение URL при открытии (changeUrl) <a class="anchor-link" href="#example-1">#</a></h3>
                <p class="card-text">
                    Опция <code>changeUrl: true</code> добавляет хэш в адресную строку при открытии попапа.
                    Формат хэша: <code>#xpopup=type:inline,content:...,skin:...</code>.
                </p>
                <p class="card-text">
                    <strong>Попробуйте:</strong> откройте попап и посмотрите на адресную строку браузера.
                    Скопируйте URL и откройте в новой вкладке — попап откроется автоматически.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-history-1">Открыть (changeUrl: true)</button>
                    <button class="btn btn-xs btn-secondary b-xpopup-trigger-history-1b">Открыть (changeUrl: false)</button>
                </div>
                <div class="alert alert-info mt-2">
                    <strong>Сравните:</strong> первая кнопка меняет URL, вторая — нет.
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-history-1").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'С changeUrl',
                            changeUrl: true,
                            content: '#history-content-1'
                        }, this);
                    });
                    $(".b-xpopup-trigger-history-1b").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'Без changeUrl',
                            changeUrl: false,
                            content: '#history-content-1'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'changeUrl: true', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'С changeUrl',
    changeUrl: true,          // меняет URL при открытии
    content: '#history-content-1'
});
                    `);
                    printCodeSnippet('text', 'Пример URL в браузере', `
https://example.com/page#xpopup=type:inline,content:%23history-content-1,headerCaption:Заголовок
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 2: changeUrlHistory — сохранение в истории браузера -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Сохранение в истории браузера (changeUrlHistory) <a class="anchor-link" href="#example-2">#</a></h3>
                <p class="card-text">
                    Опция <code>changeUrlHistory: true</code> сохраняет изменения URL в истории браузера.
                    Это позволяет использовать кнопки «Назад»/«Вперёд» для управления попапами.
                </p>
                <p class="card-text">
                    <strong>Попробуйте:</strong> откройте несколько попапов последовательно, затем
                    нажимайте «Назад» и «Вперёд» в браузере — попапы будут открываться и закрываться.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-history-2">Открыть окно 1</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-history-2").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'Окно с историей',
                            changeUrl: true,
                            changeUrlHistory: true,
                            content: '#history-content-2-step1'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'changeUrlHistory: true', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Окно с историей',
    changeUrl: true,
    changeUrlHistory: true,   // сохраняет в истории браузера
    content: '#history-content-2-step1'
});
                    `);
                    printCodeSnippet('html', 'Кнопка в контенте (шаг 1→2)', `
<button class="btn btn-primary" onclick="$.xpopup.open({
    type:'inline',
    headerCaption:'Окно 2',
    changeUrl:true,
    changeUrlHistory:true,
    backBtn:true,
    content:'#history-content-2-step2'
}, this)">Открыть окно 2</button>
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 3: Цепочка попапов с историей -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Цепочка попапов с историей <a class="anchor-link" href="#example-3">#</a></h3>
                <p class="card-text">
                    При совместном использовании <code>changeUrlHistory</code> и <code>backBtn</code>
                    работает как кнопка «Назад» в шапке, так и кнопка браузера.
                </p>
                <p class="card-text">
                    <strong>Попробуйте:</strong> откройте цепочку из 3 окон. Возвращайтесь как через
                    кнопку «Назад» в шапке, так и через кнопку браузера. История сохраняется для каждого окна.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-history-3">Начать цепочку</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-history-3").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'Шаг 1: Начало',
                            changeUrl: true,
                            changeUrlHistory: true,
                            content: '#history-content-3-step1'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Цепочка с историей', `
// Шаг 1
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Шаг 1: Начало',
    changeUrl: true,
    changeUrlHistory: true,
    content: '#history-content-3-step1'
});

// Шаг 2 (из контента шага 1)
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Шаг 2: Продолжение',
    changeUrl: true,
    changeUrlHistory: true,
    backBtn: true,
    content: '#history-content-3-step2'
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 4: Прямая ссылка на попап -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Прямая ссылка на попап <a class="anchor-link" href="#example-4">#</a></h3>
                <p class="card-text">
                    Вы можете создать прямую ссылку на попап, просто указав правильный хэш в URL.
                    При загрузке страницы XPopup автоматически откроет попап.
                </p>
                <p class="card-text">
                    <strong>Пример прямой ссылки:</strong>
                </p>
                <div class="alert alert-secondary">
                    <code id="direct-link-example">#xpopup=type:inline,content:%23direct-link-content,headerCaption:Прямая ссылка,skin:default</code>
                </div>
                <p>
                    <a class="btn btn-xs btn-primary" id="direct-link-btn" href="#">Открыть по прямой ссылке</a>
                </p>
            </div>
            <script>
                $(document).ready(function() {
                    $("#direct-link-btn").click(function(e) {
                        e.preventDefault();
                        // Эмулируем переход по прямой ссылке
                        window.location.hash = 'xpopup=type:inline,content:%23direct-link-content,headerCaption:Прямая ссылка';
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('html', 'Прямая ссылка', `
<a href="#xpopup=type:inline,content:%23direct-link-content,headerCaption:Прямая ссылка">
    Открыть попап
</a>
                    `);
                    printCodeSnippet('text', 'Формат хэша', `
#xpopup=опция1:значение1,опция2:значение2,опция3:значение3
                    `);
                    printCodeSnippet('javascript', 'Программная установка хэша', `
// Открыть попап через хэш
window.location.hash = 'xpopup=type:inline,content:%23my-content,headerCaption:Привет';

// Закрыть попап — убрать хэш
window.location.hash = '';
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 5: Все параметры History API -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Все параметры History API <a class="anchor-link" href="#example-5">#</a></h3>
                <p class="card-text">
                    Обзор всех опций, связанных с History API.
                </p>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>Опция</th>
                                <th>Тип</th>
                                <th>По умолчанию</th>
                                <th>Описание</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><code>changeUrl</code></td>
                                <td>boolean</td>
                                <td><code>false</code></td>
                                <td>Менять URL при открытии попапа. Добавляет хэш <code>#xpopup=...</code></td>
                            </tr>
                            <tr>
                                <td><code>changeUrlHistory</code></td>
                                <td>boolean</td>
                                <td><code>false</code></td>
                                <td>Сохранять изменения URL в истории браузера.
                                    Требует <code>changeUrl: true</code>.
                                    Включает поддержку кнопок «Назад»/«Вперёд» браузера.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="alert alert-warning mt-2">
                    <strong>Важно:</strong> при использовании <code>changeUrlHistory: true</code>
                    URL каждого попапа сохраняется в истории браузера. При большом количестве
                    открытий это может засорить историю.
                </div>
            </div>
        </div>

    </div><!-- /.cards -->

    <!-- ============================================================ -->
    <!-- Скрытый контент для примеров -->
    <!-- ============================================================ -->

    <div id="history-content-1" style="display:none;">
        <div>
            <p>Это попап с <code>changeUrl: true</code>.</p>
            <p>Обратите внимание: URL в адресной строке изменился.</p>
            <p>Скопируйте этот URL и откройте в новой вкладке — вы увидите то же окно.</p>
        </div>
    </div>

    <div id="history-content-2-step1" style="display:none;">
        <div>
            <p><strong>Окно 1.</strong> Это окно добавлено в историю браузера.</p>
            <p>Теперь у вас работает кнопка «Назад» в браузере.</p>
            <button class="btn btn-primary" onclick="$.xpopup.open({
                    type:'inline',
                    headerCaption:'Окно 2',
                    changeUrl:true,
                    changeUrlHistory:true,
                    backBtn:true,
                    content:'#history-content-2-step2'
                }, this)">Открыть окно 2</button>
        </div>
    </div>

    <div id="history-content-2-step2" style="display:none;">
        <div>
            <p><strong>Окно 2.</strong> В истории браузера теперь две записи.</p>
            <p>Нажмите «Назад» в браузере — вы вернётесь к Окну 1.</p>
            <p>Нажмите «Вперёд» — снова Окно 2.</p>
        </div>
    </div>

    <div id="history-content-3-step1" style="display:none;">
        <div>
            <p><strong>Шаг 1 из 3.</strong> Начало цепочки с историей.</p>
            <button class="btn btn-primary" onclick="$.xpopup.open({
                    type:'inline',
                    headerCaption:'Шаг 2: Продолжение',
                    changeUrl:true,
                    changeUrlHistory:true,
                    backBtn:true,
                    content:'#history-content-3-step2'
                }, this)">Далее (шаг 2)</button>
        </div>
    </div>

    <div id="history-content-3-step2" style="display:none;">
        <div>
            <p><strong>Шаг 2 из 3.</strong> Продолжаем.</p>
            <button class="btn btn-success" onclick="$.xpopup.open({
                    type:'inline',
                    headerCaption:'Шаг 3: Завершение',
                    changeUrl:true,
                    changeUrlHistory:true,
                    backBtn:true,
                    content:'#history-content-3-step3'
                }, this)">Завершить (шаг 3)</button>
        </div>
    </div>

    <div id="history-content-3-step3" style="display:none;">
        <div>
            <p><strong>Шаг 3 из 3.</strong> Готово!</p>
            <p>Теперь нажимайте «Назад» в браузере — вы пройдёте по цепочке в обратном порядке.</p>
        </div>
    </div>

    <div id="direct-link-content" style="display:none;">
        <div>
            <p>Этот попап открыт по прямой ссылке!</p>
            <p>URL содержит все параметры для открытия этого окна.</p>
            <p>Поделитесь ссылкой с коллегой — он увидит тот же попап.</p>
        </div>
    </div>

</div>
<?php
$pageBody = ob_get_clean();
