/* Acreline demo bar: color styles and the close button. No build step.
   A picked style uses the same storage key as the theme chip (ks-color-scheme). */
(function () {
  var root = document.documentElement;
  var bar = document.getElementById("acdb");
  if (!bar) return;

  var schemes = (window.ACRELINE && window.ACRELINE.schemes) || {};
  var buttons = bar.querySelectorAll("[data-set-theme]");

  function applyScheme(key) {
    var scheme = schemes[key];
    if (!scheme) return;
    root.setAttribute("data-scheme", key);
    var tag = document.getElementById("keystone-scheme-preview");
    if (!tag) {
      tag = document.createElement("style");
      tag.id = "keystone-scheme-preview";
      document.head.appendChild(tag);
    }
    tag.textContent = scheme.css || "";
    Array.prototype.forEach.call(buttons, function (btn) {
      btn.setAttribute("aria-pressed", String(btn.getAttribute("data-set-theme") === key));
    });
    var chipButtons = document.querySelectorAll("#styleSwitcher [data-scheme]");
    Array.prototype.forEach.call(chipButtons, function (btn) {
      btn.setAttribute("aria-pressed", String(btn.getAttribute("data-scheme") === key));
    });
    try {
      window.localStorage.setItem("ks-color-scheme", key);
    } catch (e) {}
  }

  document.addEventListener("acreline:ready", function () {
    schemes = (window.ACRELINE && window.ACRELINE.schemes) || schemes;
  });

  Array.prototype.forEach.call(buttons, function (btn) {
    btn.addEventListener("click", function () {
      applyScheme(btn.getAttribute("data-set-theme"));
    });
  });

  var close = bar.querySelector("[data-demobar-close]");
  if (close) {
    close.addEventListener("click", function () {
      bar.hidden = true;
      try {
        sessionStorage.setItem("ks-demobar", "hidden");
      } catch (e) {}
    });
  }
})();
