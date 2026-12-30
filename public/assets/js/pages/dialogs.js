$(document).ready(function () {
	function showResult(text) {
		var $box = $("#dialogs-demo-result");
		$box.text(text).prop("hidden", false);
	}

	$(document).on("click", ".js-dialog-confirm", async function () {
		var ok = await XPopup.confirm({
			title: "Подтвердить действие?",
			message: "Нажмите «Подтвердить», чтобы вернуть true, или «Отмена» — чтобы получить false.",
			confirmText: "Подтвердить",
			cancelText: "Отмена"
		});
		showResult("XPopup.confirm() → " + ok);
	});

	$(document).on("click", ".js-dialog-danger", async function () {
		var ok = await XPopup.confirm({
			title: "Удалить файл?",
			message: "Файл будет удалён без возможности восстановления.",
			confirmText: "Удалить",
			cancelText: "Отмена",
			danger: true
		});
		showResult(ok ? "Файл удалён (confirm → true)" : "Удаление отменено (confirm → false)");
	});

	$(document).on("click", ".js-dialog-alert", async function () {
		await XPopup.alert({
			title: "Готово",
			message: "Изменения сохранены.",
			confirmText: "Понятно"
		});
		showResult("XPopup.alert() → Promise разрешён");
	});

	$(document).on("click", ".js-dialog-en", async function () {
		var ok = await XPopup.confirm({
			title: "Publish changes?",
			message: "The page will become visible to all users.",
			lang: "en"
		});
		showResult("XPopup.confirm({ lang: 'en' }) → " + ok);
	});
});
