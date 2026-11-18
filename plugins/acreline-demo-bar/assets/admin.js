(function () {
  var choose = document.getElementById("acdb-photo-choose");
  var clear = document.getElementById("acdb-photo-clear");
  var input = document.getElementById("acdb-photo");
  var preview = document.getElementById("acdb-photo-preview");
  if (!choose || !input || !preview || !window.wp || !wp.media) return;

  var frame = null;
  choose.addEventListener("click", function (event) {
    event.preventDefault();
    if (!frame) {
      frame = wp.media({ title: "Photo", button: { text: "Use this photo" }, multiple: false });
      frame.on("select", function () {
        var attachment = frame.state().get("selection").first().toJSON();
        input.value = String(attachment.id || "");
        var url = (attachment.sizes && attachment.sizes.thumbnail && attachment.sizes.thumbnail.url) || attachment.url || "";
        preview.replaceChildren();
        if (url) {
          var img = document.createElement("img");
          img.src = url;
          img.alt = "";
          img.width = 48;
          img.height = 48;
          img.style.borderRadius = "50%";
          img.style.verticalAlign = "middle";
          preview.appendChild(img);
        }
      });
    }
    frame.open();
  });

  if (clear) {
    clear.addEventListener("click", function (event) {
      event.preventDefault();
      input.value = "";
      preview.replaceChildren();
    });
  }
})();
