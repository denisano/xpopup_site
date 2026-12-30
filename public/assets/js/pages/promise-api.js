$(document).ready(function () {
	var $log = $("#promise-demo-log");

	function log(message) {
		if (!$log.length) return;
		var time = new Date().toLocaleTimeString("ru-RU");
		$log.append(([$log.text().trim() ? "\n" : "", "[" + time + "] " + message].join("")));
		$log.scrollTop($log[0].scrollHeight);
	}

	$(document).on("click", ".js-promise-reset", function () {
		$log.text("");
	});

	$(document).on("click", ".js-promise-open", async function () {
		log("openHandle(): открываем окно…");
		var win = XPopup.openHandle({
			type: "inline",
			content: "#promise-demo-content",
			headerCaption: "Окно с handle",
			width: 460
		}, this);

		if (!win) {
			log("не удалось открыть окно");
			return;
		}

		log("handle.id = " + win.id + ", boxId = " + win.boxId);
		win.closed.then(function (info) {
			log("closed: reason=" + info.reason + ", id=" + info.id);
		});

		try {
			await win.ready;
			log("ready: окно готово к взаимодействию");
			if (win.isOpen()) {
				win.update({ headerCaption: "Обновлено из handle" });
				log("handle.update({ headerCaption }) выполнен");
			}
		} catch (e) {
			log("ready отклонён: " + e.message);
		}
	});

	$(document).on("click", ".js-promise-async", async function () {
		log("openAsync(): ожидаем готовность…");
		try {
			var win = await XPopup.openAsync({
				type: "inline",
				content: "#promise-demo-content",
				headerCaption: "Окно из openAsync()",
				width: 460
			}, this);
			log("openAsync: получен handle id=" + win.id);
			win.closed.then(function (info) {
				log("closed: reason=" + info.reason);
			});
		} catch (e) {
			log("openAsync отклонён: " + e.message);
		}
	});
});
