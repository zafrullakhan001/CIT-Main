/* ==========================================================================
   CraniumIT — Site Interactions (Mission-Control)
   ========================================================================== */
(function () {
  "use strict";

  /* ---------- Sticky header shadow ---------- */
  var header = document.querySelector(".header");
  var toTop = document.querySelector(".to-top");

  function onScroll() {
    var y = window.scrollY || window.pageYOffset;
    if (header) header.classList.toggle("is-scrolled", y > 20);
    if (toTop) toTop.classList.toggle("is-visible", y > 500);
  }
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  /* ---------- Mobile navigation ---------- */
  var burger = document.querySelector(".nav-burger");
  var nav = document.querySelector(".nav");

  function closeNav() {
    if (!nav || !burger) return;
    nav.classList.remove("is-open");
    burger.classList.remove("is-open");
    burger.setAttribute("aria-expanded", "false");
  }

  if (burger && nav) {
    burger.addEventListener("click", function () {
      var open = nav.classList.toggle("is-open");
      burger.classList.toggle("is-open", open);
      burger.setAttribute("aria-expanded", open ? "true" : "false");
    });

    nav.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", function () {
        if (link.classList.contains("nav__trigger") && window.matchMedia("(max-width: 960px)").matches) {
          return;
        }
        closeNav();
      });
    });

    document.addEventListener("click", function (e) {
      if (
        nav.classList.contains("is-open") &&
        !nav.contains(e.target) &&
        !burger.contains(e.target)
      ) {
        closeNav();
      }
    });
  }

  /* ---------- Mega-menu / dropdown interactions ---------- */
  var navItems = Array.prototype.slice.call(document.querySelectorAll(".nav__item"));

  function closeAllMenus(exceptItem) {
    navItems.forEach(function (other) {
      if (other === exceptItem) return;
      other.classList.remove("is-open");
      var t = other.querySelector(":scope > .nav__link, :scope > button.nav__link");
      if (t) t.setAttribute("aria-expanded", "false");
    });
  }

  navItems.forEach(function (item) {
    var trigger = item.querySelector(":scope > .nav__link, :scope > button.nav__link");
    var panel = item.querySelector(".dropdown, .mega");
    if (!trigger || !panel) return;
    var openedByHoverAt = 0;
    var leaveTimer = null;

    trigger.setAttribute("aria-haspopup", "true");
    if (!trigger.hasAttribute("aria-expanded")) {
      trigger.setAttribute("aria-expanded", "false");
    }

    function clearLeaveTimer() {
      if (leaveTimer) {
        window.clearTimeout(leaveTimer);
        leaveTimer = null;
      }
    }

    function setOpen(open) {
      if (open) closeAllMenus(item);
      item.classList.toggle("is-open", open);
      trigger.setAttribute("aria-expanded", open ? "true" : "false");
    }

    trigger.addEventListener("click", function (e) {
      var isMobile = window.matchMedia("(max-width: 960px)").matches;
      if (trigger.tagName === "BUTTON" || isMobile) {
        e.preventDefault();
        clearLeaveTimer();
        if (!isMobile && item.classList.contains("is-open") && Date.now() - openedByHoverAt < 400) {
          return;
        }
        var nextOpen = !item.classList.contains("is-open");
        setOpen(nextOpen);
        if (!nextOpen && document.activeElement === trigger) {
          trigger.blur();
        }
      }
    });

    item.addEventListener("mouseenter", function () {
      if (window.matchMedia("(hover: hover) and (pointer: fine) and (min-width: 961px)").matches) {
        clearLeaveTimer();
        if (!item.classList.contains("is-open")) {
          openedByHoverAt = Date.now();
        }
        setOpen(true);
      }
    });
    item.addEventListener("mouseleave", function () {
      if (window.matchMedia("(hover: hover) and (pointer: fine) and (min-width: 961px)").matches) {
        clearLeaveTimer();
        leaveTimer = window.setTimeout(function () {
          leaveTimer = null;
          setOpen(false);
          if (item.contains(document.activeElement)) {
            document.activeElement.blur();
          }
        }, 160);
      }
    });
  });

  document.addEventListener("click", function (e) {
    if (!e.target.closest(".nav__item")) {
      closeAllMenus(null);
    }
  });

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      var openItem = document.querySelector(".nav__item.is-open");
      closeAllMenus(null);
      if (openItem) {
        var t = openItem.querySelector(":scope > .nav__link, :scope > button.nav__link");
        if (t && itemContainsFocus(openItem)) t.focus();
        if (t && document.activeElement === t) t.blur();
      }
      closeNav();
    }
  });

  function itemContainsFocus(el) {
    return el && document.activeElement && el.contains(document.activeElement);
  }

  /* ---------- Back to top ---------- */
  if (toTop) {
    toTop.addEventListener("click", function () {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }

  /* ---------- Scroll reveal ---------- */
  var revealEls = document.querySelectorAll(".reveal");
  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  if ("IntersectionObserver" in window && revealEls.length && !reduceMotion) {
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: "0px 0px -40px 0px" }
    );

    revealEls.forEach(function (el, i) {
      el.style.transitionDelay = (i % 6) * 60 + "ms";
      observer.observe(el);
    });
  } else {
    revealEls.forEach(function (el) {
      el.classList.add("is-visible");
    });
  }

  /* ---------- Count-up stats ---------- */
  var counters = document.querySelectorAll("[data-count]");

  function animateCount(el) {
    var target = parseFloat(el.getAttribute("data-count"));
    var suffix = el.getAttribute("data-suffix") || "";
    var duration = 1400;
    var start = null;

    function step(ts) {
      if (!start) start = ts;
      var progress = Math.min((ts - start) / duration, 1);
      var eased = 1 - Math.pow(1 - progress, 3);
      var value = Math.floor(eased * target);
      el.textContent = value + suffix;
      if (progress < 1) requestAnimationFrame(step);
      else el.textContent = target + suffix;
    }
    requestAnimationFrame(step);
  }

  if ("IntersectionObserver" in window && counters.length) {
    var cObserver = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            animateCount(entry.target);
            cObserver.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.5 }
    );
    counters.forEach(function (c) {
      cObserver.observe(c);
    });
  }

  /* ---------- Product tabs ---------- */
  var tabRoot = document.querySelector("[data-product-tabs]");
  if (tabRoot) {
    var buttons = tabRoot.querySelectorAll("[data-tab]");
    var panels = tabRoot.querySelectorAll("[data-panel]");

    function activateTab(id) {
      buttons.forEach(function (btn) {
        var on = btn.getAttribute("data-tab") === id;
        btn.classList.toggle("is-active", on);
        btn.setAttribute("aria-selected", on ? "true" : "false");
      });
      panels.forEach(function (panel) {
        var on = panel.getAttribute("data-panel") === id;
        panel.classList.toggle("is-active", on);
        if (on) panel.removeAttribute("hidden");
        else panel.setAttribute("hidden", "");
      });
    }

    buttons.forEach(function (btn) {
      btn.addEventListener("click", function () {
        activateTab(btn.getAttribute("data-tab"));
      });
    });

    var initial = tabRoot.querySelector(".product-tabs__btn.is-active");
    activateTab(initial ? initial.getAttribute("data-tab") : buttons[0].getAttribute("data-tab"));
  }

  /* ---------- Fit selector ---------- */
  var fit = document.querySelector("[data-fit-selector]");
  if (fit) {
    var result = fit.querySelector("[data-fit-result]");
    var map = {
      healthcare: {
        title: "AI CMMS Platform",
        blurb: "Maintenance, calibration, recalls and CVE triage for clinical engineering and facilities.",
        href: "cmms.html"
      },
      enterprise: {
        title: "LinkNest",
        blurb: "One curated, permissioned and health-checked front door for every internal application URL.",
        href: "linknest.html"
      },
      developers: {
        title: "Mercury Mail Server",
        blurb: "A complete local SMTP, POP3 and IMAP stack for development, QA, labs and training.",
        href: "mercury.html"
      },
      browsers: {
        title: "Browser Launcher Pro",
        blurb: "Launch, version-track and update Windows and WSL browsers from one local control panel.",
        href: "browser-launcher.html"
      },
      security: {
        title: "SSL Forge",
        blurb: "Generate, inspect, validate and govern certificates without private keys leaving the browser.",
        href: "ssl-forge.html"
      },
      screenshare: {
        title: "RelayDesk",
        blurb: "Free encrypted remote screen sharing with a room code, host approval, and optional quantum-safe layer.",
        href: "relaydesk.html"
      }
    };

    fit.querySelectorAll("[data-fit]").forEach(function (btn) {
      btn.addEventListener("click", function () {
        fit.querySelectorAll("[data-fit]").forEach(function (b) {
          b.classList.remove("is-active");
        });
        btn.classList.add("is-active");
        var pick = map[btn.getAttribute("data-fit")];
        if (result && pick) {
          result.innerHTML =
            "<strong>" + pick.title + "</strong>" +
            "<p>" + pick.blurb + "</p>" +
            '<a class="btn btn--accent btn--sm" href="' + pick.href + '">Explore ' + pick.title + "</a>";
          result.hidden = false;
        }
      });
    });
  }

  /* ---------- Contact form (client-side demo) ---------- */
  var form = document.querySelector("[data-contact-form]");

  if (form) {
    var params = new URLSearchParams(window.location.search);
    var productKey = (params.get("product") || "").toLowerCase().replace(/[^a-z]/g, "");
    var plan = (params.get("plan") || "").replace(/[^A-Za-z0-9 +.-]/g, "").trim();
    var service = form.querySelector("[name='service']");
    var message = form.querySelector("[name='message']");

    var productMap = {
      mercury: "Mercury Mail Server",
      linknest: "LinkNest / Application Portal",
      browserlauncher: "Browser Launcher Pro",
      cmms: "CMMS / Maintenance Management",
      sslforge: "SSL Forge",
      relaydesk: "RelayDesk"
    };
    var productName = productMap[productKey];

    if (productName) {
      if (service) service.value = productName;
      if (message && !message.value) {
        message.value = "I am interested in " + productName +
          (plan ? " (" + plan + " plan)" : "") + ". Please send a quote.";
      }
    } else if (plan) {
      if (service) service.value = "CMMS / Maintenance Management";
      if (message && !message.value) {
        message.value = "I am interested in the CMMS " + plan + " plan. Please send a quote.";
      }
    }

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var honeypot = form.querySelector("[name='website']");
      if (honeypot && honeypot.value) {
        return;
      }

      var alertBox = form.querySelector(".form-alert");
      var submitBtn = form.querySelector("button[type='submit']");

      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = "Sending…";
      }

      setTimeout(function () {
        if (alertBox) {
          alertBox.textContent =
            "Thank you! Your message has been received. Our team will get back to you within one business day.";
          alertBox.classList.add("is-visible");
        }
        form.reset();
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = "Send message";
        }
      }, 700);
    });
  }

  /* ---------- Footer year ---------- */
  document.querySelectorAll("[data-year]").forEach(function (el) {
    el.textContent = new Date().getFullYear();
  });

  /* ---------- Day / night theme toggle ---------- */
  var THEME_KEY = "cit-theme";
  var themeToggle = document.querySelector(".theme-toggle");

  function getTheme() {
    return document.documentElement.getAttribute("data-theme") === "day"
      ? "day"
      : "night";
  }

  function applyTheme(theme) {
    document.documentElement.setAttribute("data-theme", theme);
    try {
      localStorage.setItem(THEME_KEY, theme);
    } catch (e) {
      /* storage blocked */
    }
    var meta = document.querySelector('meta[name="theme-color"]');
    if (meta) {
      meta.setAttribute("content", theme === "day" ? "#f6f8fc" : "#040814");
    }
    if (themeToggle) {
      var isDay = theme === "day";
      themeToggle.setAttribute("aria-pressed", isDay ? "true" : "false");
      themeToggle.setAttribute(
        "aria-label",
        isDay ? "Switch to night mode" : "Switch to day mode"
      );
    }
  }

  applyTheme(getTheme());

  if (themeToggle) {
    themeToggle.addEventListener("click", function () {
      applyTheme(getTheme() === "day" ? "night" : "day");
    });
  }
})();
