$(document).ready(function () {
	$(document).on("click", ".js-drawer-demo", function () {
		var $btn = $(this);
		var position = $btn.data("position") || "right";
		var content = $btn.data("content");
		var caption = $btn.data("caption") || "Панель";
		var width = parseInt($btn.data("width"), 10);

		var options = {
			type: "inline",
			content: content,
			headerCaption: caption,
			position: position,
			closeBtnType: "inside",
			skin: "default",
			darkMode: "auto"
		};

		if (position === "left" || position === "right") {
			options.width = width || 340;
		} else {
			options.maxHeight = position === "bottom" ? "80vh" : "70vh";
		}

		XPopup.open(options, this);
	});
});
