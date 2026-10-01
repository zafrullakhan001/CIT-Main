/* ==========================================================================
   CraniumIT — Site Interactions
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

  if (burger && nav) {
    burger.addEventListener("click", function () {
      var open = nav.classList.toggle("is-open");
      burger.classList.toggle("is-open", open);
      burger.setAttribute("aria-expanded", open ? "true" : "false");
    });

    nav.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", function () {
        nav.classList.remove("is-open");
        burger.classList.remove("is-open");
        burger.setAttribute("aria-expanded", "false");
      });
    });

    document.addEventListener("click", function (e) {
      if (
        nav.classList.contains("is-open") &&
        !nav.contains(e.target) &&
        !burger.contains(e.target)
      ) {
        nav.classList.remove("is-open");
        burger.classList.remove("is-open");
        burger.setAttribute("aria-expanded", "false");
      }
    });
  }

  /* ---------- Back to top ---------- */
  if (toTop) {
    toTop.addEventListener("click", function () {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }

  /* ---------- Scroll reveal ---------- */
  var revealEls = document.querySelectorAll(".reveal");

  if ("IntersectionObserver" in window && revealEls.length) {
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

  /* ---------- Hero panel tilt (pointer parallax) ---------- */
  var tiltPanel = document.querySelector(".hero__panel");
  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var finePointer = window.matchMedia("(hover: hover) and (pointer: fine)").matches;

  if (tiltPanel && !reduceMotion && finePointer) {
    var heroSection = tiltPanel.closest(".hero") || tiltPanel.parentElement;

    heroSection.addEventListener("pointermove", function (e) {
      var rect = heroSection.getBoundingClientRect();
      var px = (e.clientX - rect.left) / rect.width - 0.5;
      var py = (e.clientY - rect.top) / rect.height - 0.5;
      tiltPanel.style.transform =
        "perspective(1000px) rotateY(" + px * 8 + "deg) rotateX(" +
        -py * 8 + "deg) translateZ(0)";
    });

    heroSection.addEventListener("pointerleave", function () {
      tiltPanel.style.transform =
        "perspective(1000px) rotateY(0deg) rotateX(0deg)";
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
      browserlauncher: "Browser Launcher Pro"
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
})();
