/* =============================================================
   BATALHÃO GER / 2ª RPM / PMMG
   Interactions & Animations
   ============================================================= */

(() => {
  'use strict';

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isCoarse = window.matchMedia('(pointer: coarse)').matches;

  /* ---------- 1. Live Clock (BRT) ---------- */
  const clockEl = document.getElementById('liveClock');
  const yearEl = document.getElementById('year');
  if (yearEl) yearEl.textContent = new Date().getFullYear();

  function updateClock() {
    if (!clockEl) return;
    const now = new Date();
    const opts = {
      hour: '2-digit', minute: '2-digit', second: '2-digit',
      hour12: false, timeZone: 'America/Sao_Paulo'
    };
    const t = new Intl.DateTimeFormat('pt-BR', opts).format(now);
    clockEl.textContent = `${t} BRT`;
  }
  updateClock();
  setInterval(updateClock, 1000);

  /* ---------- 2. Navbar scroll state ---------- */
  const navbar = document.getElementById('navbar');
  function handleScroll() {
    if (!navbar) return;
    if (window.scrollY > 24) navbar.classList.add('is-scrolled');
    else navbar.classList.remove('is-scrolled');
  }
  window.addEventListener('scroll', handleScroll, { passive: true });
  handleScroll();

  /* ---------- 3. Custom cursor ---------- */
  if (!isCoarse && !prefersReduced) {
    const cursor = document.querySelector('.cursor');
    if (cursor) {
      const dot = cursor.querySelector('.cursor__dot');
      const ring = cursor.querySelector('.cursor__ring');
      let mx = window.innerWidth / 2, my = window.innerHeight / 2;
      let rx = mx, ry = my;

      window.addEventListener('mousemove', e => {
        mx = e.clientX; my = e.clientY;
        dot.style.transform = `translate(${mx}px, ${my}px) translate(-50%, -50%)`;
      }, { passive: true });

      function raf() {
        rx += (mx - rx) * 0.18;
        ry += (my - ry) * 0.18;
        ring.style.transform = `translate(${rx}px, ${ry}px) translate(-50%, -50%)`;
        requestAnimationFrame(raf);
      }
      raf();

      const hoverables = document.querySelectorAll('a, button, [data-magnetic]');
      hoverables.forEach(el => {
        el.addEventListener('mouseenter', () => cursor.classList.add('is-hover'));
        el.addEventListener('mouseleave', () => cursor.classList.remove('is-hover'));
      });
    }
  }

  /* ---------- 4. Magnetic effect on buttons ---------- */
  if (!isCoarse && !prefersReduced) {
    const magnets = document.querySelectorAll('[data-magnetic]');
    magnets.forEach(m => {
      const strength = 0.28;
      m.addEventListener('mousemove', e => {
        const rect = m.getBoundingClientRect();
        const x = e.clientX - rect.left - rect.width / 2;
        const y = e.clientY - rect.top - rect.height / 2;
        m.style.transform = `translate(${x * strength}px, ${y * strength}px)`;
      });
      m.addEventListener('mouseleave', () => {
        m.style.transform = '';
      });
    });
  }

  /* ---------- 5. Reveal on scroll (IntersectionObserver) ---------- */
  const revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const obs = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const delay = parseInt(entry.target.dataset.delay || '0', 10);
          setTimeout(() => entry.target.classList.add('is-visible'), delay);
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
    revealEls.forEach(el => obs.observe(el));
  } else {
    revealEls.forEach(el => el.classList.add('is-visible'));
  }

  /* ---------- 6. Scramble text on hero title ---------- */
  if (!prefersReduced) {
    const SCR = '!<>-_\\/[]{}—=+*^?#________';
    class Scrambler {
      constructor(el) {
        this.el = el;
        this.target = el.dataset.scramble || el.textContent;
        this.queue = [];
        this.frameRequest = 0;
        this.frame = 0;
        this.resolve = null;
      }
      run() {
        const oldText = '';
        const newText = this.target;
        const length = Math.max(oldText.length, newText.length);
        const promise = new Promise(res => (this.resolve = res));
        this.queue = [];
        for (let i = 0; i < length; i++) {
          const from = oldText[i] || '';
          const to = newText[i] || '';
          const start = Math.floor(Math.random() * 40);
          const end = start + Math.floor(Math.random() * 40);
          this.queue.push({ from, to, start, end });
        }
        cancelAnimationFrame(this.frameRequest);
        this.frame = 0;
        this.update();
        return promise;
      }
      update() {
        let output = '';
        let complete = 0;
        for (let i = 0; i < this.queue.length; i++) {
          const { from, to, start, end } = this.queue[i];
          let char = this.queue[i].char;
          if (this.frame >= end) {
            complete++;
            output += to;
          } else if (this.frame >= start) {
            if (!char || Math.random() < 0.28) {
              char = SCR[Math.floor(Math.random() * SCR.length)];
              this.queue[i].char = char;
            }
            output += `<span style="color:var(--khaki-400)">${char}</span>`;
          } else {
            output += from;
          }
        }
        this.el.innerHTML = output;
        if (complete === this.queue.length) {
          this.resolve();
          this.el.textContent = this.target;
        } else {
          this.frameRequest = requestAnimationFrame(() => this.update());
          this.frame++;
        }
      }
    }

    const titles = document.querySelectorAll('[data-scramble]');
    let startedScramble = false;
    function triggerScramble() {
      if (startedScramble) return;
      startedScramble = true;
      titles.forEach((el, i) => {
        setTimeout(() => new Scrambler(el).run(), i * 220);
      });
    }
    // start once hero comes into view (which it does immediately)
    setTimeout(triggerScramble, 350);
  }

  /* ---------- 7. KPI count-up ---------- */
  if (!prefersReduced && 'IntersectionObserver' in window) {
    const counters = document.querySelectorAll('[data-count]');
    const cObs = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const target = parseInt(el.dataset.count, 10);
        const duration = 1400;
        const start = performance.now();
        const initial = 0;
        function tick(now) {
          const t = Math.min((now - start) / duration, 1);
          // easeOutCubic
          const eased = 1 - Math.pow(1 - t, 3);
          el.textContent = Math.round(initial + (target - initial) * eased);
          if (t < 1) requestAnimationFrame(tick);
          else el.textContent = target;
        }
        requestAnimationFrame(tick);
        cObs.unobserve(el);
      });
    }, { threshold: 0.5 });
    counters.forEach(c => cObs.observe(c));
  }

  /* ---------- 8. Hero particle canvas ---------- */
  if (!prefersReduced) {
    const canvas = document.getElementById('heroCanvas');
    if (canvas) {
      const ctx = canvas.getContext('2d');
      let w = 0, h = 0, dpr = Math.min(window.devicePixelRatio || 1, 2);
      let particles = [];
      let nodes = [];
      const KHAKI = 'rgba(157, 139, 92, ';

      function resize() {
        const rect = canvas.getBoundingClientRect();
        w = rect.width; h = rect.height;
        canvas.width = w * dpr; canvas.height = h * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        initParticles();
      }

      function initParticles() {
        particles = [];
        const count = Math.max(20, Math.floor((w * h) / 28000));
        for (let i = 0; i < count; i++) {
          particles.push({
            x: Math.random() * w,
            y: Math.random() * h,
            vx: (Math.random() - 0.5) * 0.25,
            vy: (Math.random() - 0.5) * 0.25,
            r: Math.random() * 1.4 + 0.4,
            a: Math.random() * 0.6 + 0.2
          });
        }
      }

      function step() {
        ctx.clearRect(0, 0, w, h);

        // moving particles
        for (let i = 0; i < particles.length; i++) {
          const p = particles[i];
          p.x += p.vx; p.y += p.vy;
          if (p.x < 0 || p.x > w) p.vx *= -1;
          if (p.y < 0 || p.y > h) p.vy *= -1;

          ctx.beginPath();
          ctx.fillStyle = KHAKI + p.a + ')';
          ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
          ctx.fill();
        }

        // connecting lines
        for (let i = 0; i < particles.length; i++) {
          for (let j = i + 1; j < particles.length; j++) {
            const a = particles[i], b = particles[j];
            const dx = a.x - b.x, dy = a.y - b.y;
            const dist = Math.sqrt(dx * dx + dy * dy);
            if (dist < 140) {
              ctx.beginPath();
              ctx.strokeStyle = KHAKI + (0.12 * (1 - dist / 140)) + ')';
              ctx.lineWidth = 0.6;
              ctx.moveTo(a.x, a.y);
              ctx.lineTo(b.x, b.y);
              ctx.stroke();
            }
          }
        }

        requestAnimationFrame(step);
      }

      window.addEventListener('resize', resize);
      resize();
      step();
    }
  }

  /* ---------- 9. Parallax hero image on mouse move ---------- */
  if (!isCoarse && !prefersReduced) {
    const heroImg = document.querySelector('.hero__image img');
    if (heroImg) {
      let rx = 0, ry = 0, tx = 0, ty = 0;
      window.addEventListener('mousemove', e => {
        const cx = window.innerWidth / 2;
        const cy = window.innerHeight / 2;
        tx = (e.clientX - cx) / cx;
        ty = (e.clientY - cy) / cy;
      }, { passive: true });
      function loop() {
        rx += (tx - rx) * 0.05;
        ry += (ty - ry) * 0.05;
        heroImg.style.transform = `scale(1.1) translate(${rx * -14}px, ${ry * -14}px)`;
        requestAnimationFrame(loop);
      }
      loop();
    }
  }

  /* ---------- 10. Smooth scroll for anchor links ---------- */
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const id = a.getAttribute('href');
      if (id.length < 2) return;
      const target = document.querySelector(id);
      if (!target) return;
      e.preventDefault();
      const y = target.getBoundingClientRect().top + window.scrollY - 60;
      window.scrollTo({ top: y, behavior: prefersReduced ? 'auto' : 'smooth' });
    });
  });

})();
