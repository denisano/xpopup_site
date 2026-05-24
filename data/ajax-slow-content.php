<!-- Этот файл имитирует медленную загрузку -->
<!-- В реальном проекте задержка будет зависеть от сервера -->

<div style="padding: 30px; text-align: center;">
    <p>Этот контент загрузился с задержкой.</p>
    <p>В реальном приложении здесь будет настоящий контент.</p>
    <hr>
    <p class="text-muted small">
        Параметр <code>delay</code> в URL указывает на искусственную задержку (мс)
        для демонстрации эффекта.
    </p>
</div>

<script>
    // Парсим параметр delay из URL (для демонстрации)
    (function() {
        const urlParams = new URLSearchParams(window.location.search);
        const delay = parseInt(urlParams.get('delay')) || 0;
        
        if (delay > 0) {
            // Показываем спиннер на время задержки
            document.body.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;min-height:300px;"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></div>';
            
            setTimeout(() => {
                // Перезагружаем без параметра delay
                window.location.search = '';
            }, delay);
        }
    })();
</script>