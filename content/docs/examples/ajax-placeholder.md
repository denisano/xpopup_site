---
title: "AJAX с Placeholder'ом (скелетон-загрузка)"
metaTitle: "XPopup \/ Примеры \/ AJAX с Placeholder'ом (скелетон)"
description: "AJAX-загрузка в XPopup со скелетон-заглушкой: показ placeholder до получения ответа и сравнение с обычным спиннером."
---

@partial('ajax-placeholder/raw-2')

Как это работает
----------------

@partial('ajax-placeholder/raw-1')

Примеры использования
---------------------

@demo('ajax-placeholder/card-1')

@demo('ajax-placeholder/card-2')

@demo('ajax-placeholder/card-3')

@demo('ajax-placeholder/card-4')

@demo('ajax-placeholder/card-5')

Доступные опции для AJAX с placeholder'ом
-----------------------------------------

@partial('ajax-placeholder/raw-6')

Рекомендации по созданию скелетонов
-----------------------------------

- **Повторяйте структуру** — скелетон должен визуально соответствовать реальному контенту
- **Используйте CSS-анимацию** (пульсация, градиент) для индикации загрузки
- **Не делайте скелетон слишком детальным** — достаточно общих очертаний
- **Прячьте оригинал** — элемент-заглушка должен быть скрыт (`style="display:none;"`)
- **Тестируйте на медленных соединениях** — эффект наиболее заметен при задержках 300-1500 мс

@partial('ajax-placeholder/raw-3')

@partial('ajax-placeholder/raw-4')

@partial('ajax-placeholder/raw-5')

@partial('ajax-placeholder/raw-7')
