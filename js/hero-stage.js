/* ==========================================================================
   Home hero — cursor spotlight + story slider
   ========================================================================== */
(function () {
  "use strict";

  var root = document.querySelector("[data-hero-stage]");
  if (!root) return;

  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var finePointer = window.matchMedia("(hover: hover) and (pointer: fine)").matches;

  var slides = Array.prototype.slice.call(root.querySelectorAll("[data-slide]"));
  var panels = Array.prototype.slice.call(root.querySelectorAll(".hero-stage__panels [data-panel]"));
  var dots = Array.prototype.slice.call(root.querySelectorAll("[data-hero-goto]"));
  var prevBtn = root.querySelector("[data-hero-prev]");
  var nextBtn = root.querySelector("[data-hero-next]");
  var stage = root.querySelector("[data-hero-slides]");
  var total = slides.length;
  var index = 0;
  var timer = null;
  var paused = false;
  var AUTOPLAY_MS = 12000;

  function setSlide(next) {
    if (!total) return;
    index = ((next % total) + total) % total;

    slides.forEach(function (slide, i) {
      var on = i === index;
      slide.classList.toggle("is-active", on);
      if (on) {
        slide.removeAttribute("hidden");
        slide.removeAttribute("aria-hidden");
      } else {
        slide.setAttribute("hidden", "");
        slide.setAttribute("aria-hidden", "true");
      }
    });

    panels.forEach(function (panel, i) {
      var on = panels.length > 0 && i === index % panels.length;
      panel.classList.toggle("is-active", on);
      if (on) {
        panel.removeAttribute("hidden");
        panel.removeAttribute("aria-hidden");
      } else {
        panel.setAttribute("hidden", "");
        panel.setAttribute("aria-hidden", "true");
      }
    });

    dots.forEach(function (dot, i) {
      var on = i === index;
      dot.classList.toggle("is-active", on);
      dot.setAttribute("aria-selected", on ? "true" : "false");
    });
  }

  function stopAutoplay() {
    if (timer) {
      clearInterval(timer);
      timer = null;
    }
  }

  function startAutoplay() {
    stopAutoplay();
    if (reduceMotion || paused || total < 2 || document.hidden) return;
    timer = setInterval(function () {
      setSlide(index + 1);
    }, AUTOPLAY_MS);
  }

  function pause() {
    paused = true;
    stopAutoplay();
  }

  function resume() {
    paused = false;
    startAutoplay();
  }

  if (prevBtn) {
    prevBtn.addEventListener("click", function () {
      setSlide(index - 1);
      startAutoplay();
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener("click", function () {
      setSlide(index + 1);
      startAutoplay();
    });
  }

  dots.forEach(function (dot) {
    dot.addEventListener("click", function () {
      setSlide(parseInt(dot.getAttribute("data-hero-goto"), 10) || 0);
      startAutoplay();
    });
  });

  if (stage) {
    stage.addEventListener("keydown", function (e) {
      if (e.key === "ArrowLeft") {
        e.preventDefault();
        setSlide(index - 1);
        startAutoplay();
      } else if (e.key === "ArrowRight") {
        e.preventDefault();
        setSlide(index + 1);
        startAutoplay();
      }
    });

    /* Touch swipe */
    var touchX = null;
    stage.addEventListener(
      "touchstart",
      function (e) {
        if (!e.changedTouches || !e.changedTouches.length) return;
        touchX = e.changedTouches[0].clientX;
      },
      { passive: true }
    );

    stage.addEventListener(
      "touchend",
      function (e) {
        if (touchX === null || !e.changedTouches || !e.changedTouches.length) return;
        var dx = e.changedTouches[0].clientX - touchX;
        touchX = null;
        if (Math.abs(dx) < 48) return;
        if (dx > 0) setSlide(index - 1);
        else setSlide(index + 1);
        startAutoplay();
      },
      { passive: true }
    );
  }

  root.addEventListener("pointerenter", pause);
  root.addEventListener("pointerleave", resume);
  root.addEventListener("focusin", pause);
  root.addEventListener("focusout", function (e) {
    if (!root.contains(e.relatedTarget)) resume();
  });

  document.addEventListener("visibilitychange", function () {
    if (document.hidden) stopAutoplay();
    else if (!paused) startAutoplay();
  });

  setSlide(0);
  startAutoplay();

  /* ---------- Hero motion toggle (globe + glow) ---------- */
  var MOTION_KEY = "cit-hero-motion";
  var motionToggle = document.querySelector(".motion-toggle");

  function getMotion() {
    return document.documentElement.getAttribute("data-hero-motion") === "off"
      ? "off"
      : "on";
  }

  function syncMotionToggle() {
    if (!motionToggle) return;
    var on = getMotion() === "on";
    motionToggle.setAttribute("aria-pressed", on ? "true" : "false");
    motionToggle.setAttribute(
      "aria-label",
      on ? "Turn off hero animation" : "Turn on hero animation"
    );
    motionToggle.setAttribute("title", on ? "Hero animation on" : "Hero animation off");
  }

  /* ---------- Star globe that follows the mouse + panel tilt ---------- */
  var canvas = root.querySelector(".hero__star-globe");
  if (!canvas || reduceMotion) {
    if (reduceMotion) {
      document.documentElement.setAttribute("data-hero-motion", "off");
      syncMotionToggle();
    }
    if (motionToggle) {
      motionToggle.addEventListener("click", function () {
        var next = getMotion() === "on" ? "off" : "on";
        document.documentElement.setAttribute("data-hero-motion", next);
        try {
          localStorage.setItem(MOTION_KEY, next);
        } catch (e) {
          /* storage blocked */
        }
        syncMotionToggle();
      });
      syncMotionToggle();
    }
    return;
  }

  var ctx = canvas.getContext("2d");
  if (!ctx) return;

  var dpr = Math.min(window.devicePixelRatio || 1, 2);
  var stars = [];
  var trail = [];
  var STAR_COUNT = finePointer ? 180 : 110;
  var TRAIL_MAX = 28;
  var rotY = 0.4;
  var rotX = 0.15;
  var px = 0.72;
  var py = 0.42;
  var cx = 0;
  var cy = 0;
  var targetCx = 0;
  var targetCy = 0;
  var homeCx = 0;
  var homeCy = 0;
  var hovering = false;
  var raf = 0;
  var lastTs = 0;
  var w = 0;
  var h = 0;
  var radius = 0;
  var trailTick = 0;

  function seedStars() {
    stars = [];
    var i;
    var golden = Math.PI * (3 - Math.sqrt(5));
    for (i = 0; i < STAR_COUNT; i++) {
      var y = 1 - (i / (STAR_COUNT - 1)) * 2;
      var r = Math.sqrt(Math.max(0, 1 - y * y));
      var theta = golden * i;
      stars.push({
        x: Math.cos(theta) * r,
        y: y,
        z: Math.sin(theta) * r,
        size: 0.55 + ((i * 17) % 10) * 0.11,
        twinkle: (i % 40) / 40,
        bright: i % 6 === 0
      });
    }
  }

  function resize() {
    var rect = root.getBoundingClientRect();
    w = Math.max(1, Math.floor(rect.width));
    h = Math.max(1, Math.floor(rect.height));
    canvas.width = Math.floor(w * dpr);
    canvas.height = Math.floor(h * dpr);
    canvas.style.width = w + "px";
    canvas.style.height = h + "px";
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    homeCx = w * 0.72;
    homeCy = h * 0.46;
    radius = Math.min(w, h) * (w < 960 ? 0.32 : 0.36);
    if (!hovering) {
      cx = homeCx;
      cy = homeCy;
      targetCx = homeCx;
      targetCy = homeCy;
    }
  }

  function project(x, y, z) {
    var cosY = Math.cos(rotY);
    var sinY = Math.sin(rotY);
    var cosX = Math.cos(rotX);
    var sinX = Math.sin(rotX);

    var x1 = x * cosY - z * sinY;
    var z1 = x * sinY + z * cosY;
    var y1 = y * cosX - z1 * sinX;
    var z2 = y * sinX + z1 * cosX;
    var perspective = 2.55 / (2.55 + z2);

    return {
      x: cx + x1 * radius * perspective,
      y: cy + y1 * radius * perspective,
      z: z2,
      p: perspective
    };
  }

  function isDay() {
    return document.documentElement.getAttribute("data-theme") === "day";
  }

  function stopMotion() {
    cancelAnimationFrame(raf);
    raf = 0;
    lastTs = 0;
    hovering = false;
    trail = [];
    root.classList.remove("is-pointer-lit");
    if (ctx && w && h) ctx.clearRect(0, 0, w, h);
    panels.forEach(function (panel) {
      panel.classList.remove("is-tilting");
      panel.style.transform = "";
    });
  }

  function startMotion() {
    if (raf || document.hidden || getMotion() === "off") return;
    raf = requestAnimationFrame(draw);
  }

  function applyMotion(next) {
    document.documentElement.setAttribute("data-hero-motion", next);
    try {
      localStorage.setItem(MOTION_KEY, next);
    } catch (e) {
      /* storage blocked */
    }
    syncMotionToggle();
    if (next === "off") stopMotion();
    else startMotion();
  }

  function draw(ts) {
    if (getMotion() === "off") {
      stopMotion();
      return;
    }
    raf = requestAnimationFrame(draw);
    if (!lastTs) lastTs = ts;
    var dt = Math.min(32, ts - lastTs) / 16.67;
    lastTs = ts;
    var day = isDay();

    var spin = hovering ? 0.012 : 0.004;
    if (day) spin *= 0.5;
    rotY += spin * dt;
    rotX = 0.12 + Math.sin(ts * (day ? 0.000175 : 0.00035)) * 0.08;

    var follow = hovering ? 0.14 : 0.05;
    cx += (targetCx - cx) * follow * dt;
    cy += (targetCy - cy) * follow * dt;

    if (hovering && finePointer) {
      trailTick += dt;
      if (trailTick >= 1.1) {
        trailTick = 0;
        trail.push({ x: cx, y: cy, life: 1 });
        if (trail.length > TRAIL_MAX) trail.shift();
      }
    }

    ctx.clearRect(0, 0, w, h);

    /* Soft enlightenment core under the star globe */
    var core = ctx.createRadialGradient(cx, cy, radius * 0.08, cx, cy, radius * 1.15);
    if (day) {
      core.addColorStop(0, hovering ? "rgba(0, 180, 140, 0.2)" : "rgba(0, 180, 140, 0.1)");
      core.addColorStop(0.4, "rgba(37, 99, 235, 0.08)");
      core.addColorStop(1, "rgba(0, 0, 0, 0)");
    } else {
      core.addColorStop(0, hovering ? "rgba(0, 212, 160, 0.16)" : "rgba(0, 212, 160, 0.07)");
      core.addColorStop(0.4, "rgba(37, 99, 235, 0.05)");
      core.addColorStop(1, "rgba(0, 0, 0, 0)");
    }
    ctx.fillStyle = core;
    ctx.beginPath();
    ctx.arc(cx, cy, radius * 1.15, 0, Math.PI * 2);
    ctx.fill();

    /* Mouse star trail */
    var t;
    for (t = 0; t < trail.length; t++) {
      var mote = trail[t];
      mote.life -= 0.018 * dt;
      if (mote.life <= 0) continue;
      var mAlpha = mote.life * (day ? 0.55 : 0.55);
      var mSize = 1.2 + mote.life * (day ? 2.6 : 2.4);
      var moteGlow = ctx.createRadialGradient(mote.x, mote.y, 0, mote.x, mote.y, mSize * 4);
      if (day) {
        moteGlow.addColorStop(0, "rgba(0, 180, 140, " + (mAlpha * 0.55).toFixed(3) + ")");
        moteGlow.addColorStop(1, "rgba(0, 180, 140, 0)");
      } else {
        moteGlow.addColorStop(0, "rgba(53, 230, 187, " + (mAlpha * 0.5).toFixed(3) + ")");
        moteGlow.addColorStop(1, "rgba(53, 230, 187, 0)");
      }
      ctx.fillStyle = moteGlow;
      ctx.beginPath();
      ctx.arc(mote.x, mote.y, mSize * 4, 0, Math.PI * 2);
      ctx.fill();
      ctx.fillStyle = day
        ? "rgba(20, 140, 110, " + Math.min(0.75, mAlpha + 0.1).toFixed(3) + ")"
        : "rgba(255, 255, 255, " + mAlpha.toFixed(3) + ")";
      ctx.beginPath();
      ctx.arc(mote.x, mote.y, Math.max(0.8, mSize * 0.45), 0, Math.PI * 2);
      ctx.fill();
    }
    trail = trail.filter(function (m) {
      return m.life > 0;
    });

    /* Equator ring */
    ctx.beginPath();
    for (var a = 0; a <= 64; a++) {
      var ang = (a / 64) * Math.PI * 2;
      var ring = project(Math.cos(ang), 0, Math.sin(ang));
      if (a === 0) ctx.moveTo(ring.x, ring.y);
      else ctx.lineTo(ring.x, ring.y);
    }
    if (day) {
      ctx.strokeStyle = hovering ? "rgba(0, 160, 120, 0.35)" : "rgba(0, 160, 120, 0.18)";
      ctx.lineWidth = 1.2;
    } else {
      ctx.strokeStyle = hovering ? "rgba(53, 230, 187, 0.22)" : "rgba(53, 230, 187, 0.1)";
      ctx.lineWidth = 1;
    }
    ctx.stroke();

    var tw = ts * 0.001;
    var i;
    var projected = [];

    for (i = 0; i < stars.length; i++) {
      projected.push({ s: stars[i], p: project(stars[i].x, stars[i].y, stars[i].z) });
    }

    projected.sort(function (a, b) {
      return a.p.z - b.p.z;
    });

    for (i = 0; i < projected.length; i++) {
      var item = projected[i];
      var star = item.s;
      var pt = item.p;
      if (pt.z < -0.92) continue;

      var depth = (pt.z + 1) * 0.5;
      var flicker = 0.65 + 0.35 * Math.sin(tw * 2.2 + star.twinkle * Math.PI * 2);
      var alpha = (0.28 + depth * 0.72) * flicker * (hovering ? 1 : 0.85);
      if (day) alpha = Math.min(0.75, alpha * 0.9 + 0.08);
      var size = star.size * pt.p * (0.75 + depth * 1.15) * (day ? 1.15 : 1);

      if (star.bright) {
        var glow = ctx.createRadialGradient(pt.x, pt.y, 0, pt.x, pt.y, size * (day ? 6 : 5.5));
        if (day) {
          glow.addColorStop(0, "rgba(0, 180, 140, " + (alpha * 0.45).toFixed(3) + ")");
          glow.addColorStop(1, "rgba(0, 180, 140, 0)");
        } else {
          glow.addColorStop(0, "rgba(53, 230, 187, " + (alpha * 0.5).toFixed(3) + ")");
          glow.addColorStop(1, "rgba(53, 230, 187, 0)");
        }
        ctx.fillStyle = glow;
        ctx.beginPath();
        ctx.arc(pt.x, pt.y, size * (day ? 6 : 5.5), 0, Math.PI * 2);
        ctx.fill();
      }

      if (day) {
        ctx.fillStyle =
          "rgba(" +
          Math.round(40 + depth * 40) +
          ", " +
          Math.round(150 + depth * 50) +
          ", " +
          Math.round(120 + depth * 40) +
          ", " +
          alpha.toFixed(3) +
          ")";
      } else {
        ctx.fillStyle =
          "rgba(" +
          Math.round(185 + depth * 70) +
          ", " +
          Math.round(242 + depth * 13) +
          ", " +
          Math.round(225 + depth * 30) +
          ", " +
          alpha.toFixed(3) +
          ")";
      }
      ctx.beginPath();
      ctx.arc(pt.x, pt.y, Math.max(day ? 0.85 : 0.65, size), 0, Math.PI * 2);
      ctx.fill();
    }

    /* Bright beacon at the followed centre */
    if (hovering && finePointer) {
      var beacon = ctx.createRadialGradient(cx, cy, 0, cx, cy, day ? 40 : 34);
      if (day) {
        beacon.addColorStop(0, "rgba(255, 255, 255, 0.85)");
        beacon.addColorStop(0.22, "rgba(0, 180, 140, 0.45)");
        beacon.addColorStop(0.55, "rgba(37, 99, 235, 0.12)");
        beacon.addColorStop(1, "rgba(0, 180, 140, 0)");
      } else {
        beacon.addColorStop(0, "rgba(255, 255, 255, 0.75)");
        beacon.addColorStop(0.25, "rgba(53, 230, 187, 0.45)");
        beacon.addColorStop(1, "rgba(0, 212, 160, 0)");
      }
      ctx.fillStyle = beacon;
      ctx.beginPath();
      ctx.arc(cx, cy, day ? 40 : 34, 0, Math.PI * 2);
      ctx.fill();
      ctx.fillStyle = day ? "rgba(0, 140, 110, 0.85)" : "rgba(255, 255, 255, 0.95)";
      ctx.beginPath();
      ctx.arc(cx, cy, day ? 2.5 : 2.4, 0, Math.PI * 2);
      ctx.fill();
    }
  }

  function activeTiltPanel() {
    return root.querySelector(".hero__panel.is-active");
  }

  function onPointerMove(e) {
    if (!finePointer || getMotion() === "off") return;
    var rect = root.getBoundingClientRect();
    if (!rect.width || !rect.height) return;
    px = (e.clientX - rect.left) / rect.width;
    py = (e.clientY - rect.top) / rect.height;
    hovering = true;
    root.classList.add("is-pointer-lit");
    root.style.setProperty("--hx", (px * 100).toFixed(2) + "%");
    root.style.setProperty("--hy", (py * 100).toFixed(2) + "%");

    targetCx = e.clientX - rect.left;
    targetCy = e.clientY - rect.top;

    var panel = activeTiltPanel();
    if (panel) {
      panel.classList.add("is-tilting");
      panel.style.transform =
        "perspective(1000px) rotateY(" +
        ((px - 0.5) * 8).toFixed(2) +
        "deg) rotateX(" +
        ((0.5 - py) * 8).toFixed(2) +
        "deg) translateZ(0)";
    }
  }

  function onPointerLeave() {
    hovering = false;
    root.classList.remove("is-pointer-lit");
    targetCx = homeCx;
    targetCy = homeCy;
    trail = [];
    panels.forEach(function (panel) {
      panel.classList.remove("is-tilting");
      panel.style.transform = "";
    });
  }

  seedStars();
  resize();
  window.addEventListener("resize", resize);
  if (finePointer) {
    root.addEventListener("pointermove", onPointerMove);
    root.addEventListener("pointerleave", onPointerLeave);
  }

  if (motionToggle) {
    motionToggle.addEventListener("click", function () {
      applyMotion(getMotion() === "on" ? "off" : "on");
    });
  }
  syncMotionToggle();

  if (!document.hidden && getMotion() === "on") {
    raf = requestAnimationFrame(draw);
  }

  document.addEventListener("visibilitychange", function () {
    if (document.hidden) {
      stopMotion();
    } else if (getMotion() === "on") {
      startMotion();
    }
  });
})();
