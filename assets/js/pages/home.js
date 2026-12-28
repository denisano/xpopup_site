// Функция для открытия галереи: кадры собираются из группы триггеров
function openQuickGallery() {
    var triggerEl = document.querySelector('#quick-gallery-content .b-xpopup-gallery');
    if (!triggerEl) return;
    XPopup.open({
        type: 'image',
    }, triggerEl);
}
