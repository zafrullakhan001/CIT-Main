/* CraniumIT — apply saved theme before paint to avoid flash */
(function () {
  "use strict";
  var KEY = "cit-theme";
  var MOTION_KEY = "cit-hero-motion";
  var theme = "night";
  var motion = "on";
  try {
    var saved = localStorage.getItem(KEY);
    if (saved === "day" || saved === "night") {
      theme = saved;
    } else if (
      window.matchMedia &&
      window.matchMedia("(prefers-color-scheme: light)").matches
    ) {
      theme = "day";
    }
    var savedMotion = localStorage.getItem(MOTION_KEY);
    if (savedMotion === "on" || savedMotion === "off") {
      motion = savedMotion;
    } else if (
      window.matchMedia &&
      window.matchMedia("(prefers-reduced-motion: reduce)").matches
    ) {
      motion = "off";
    }
  } catch (e) {
    /* storage blocked — keep defaults */
  }
  document.documentElement.setAttribute("data-theme", theme);
  document.documentElement.setAttribute("data-hero-motion", motion);
  var meta = document.querySelector('meta[name="theme-color"]');
  if (meta) {
    meta.setAttribute("content", theme === "day" ? "#f6f8fc" : "#040814");
  }
})();
