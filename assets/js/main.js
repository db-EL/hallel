window.addEventListener('DOMContentLoaded', ()=>{
  document.documentElement.classList.add('js-ready');
const APP_URL = window.APP_URL || '';

const toggle = document.querySelector('.nav-toggle');
const nav = document.querySelector('.site-nav');
if (toggle && nav) {
  const closeNav = () => {
    nav.classList.remove('open');
    toggle.setAttribute('aria-expanded', 'false');
    document.body.classList.remove('nav-open');
  };
  toggle.addEventListener('click', (event) => {
    event.stopPropagation();
    nav.classList.toggle('open');
    const expanded = nav.classList.contains('open');
    toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    document.body.classList.toggle('nav-open', expanded);
  });
  nav.addEventListener('click', (event) => event.stopPropagation());
  document.addEventListener('click', (event) => {
    if (!nav.contains(event.target) && !toggle.contains(event.target)) {
      closeNav();
    }
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeNav();
  });
  nav.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => closeNav()));
}

const progressBar = document.querySelector('.scroll-progress-bar');
const updateProgress = () => {
  const scrollTop = window.scrollY || document.documentElement.scrollTop;
  const docHeight = document.documentElement.scrollHeight - window.innerHeight;
  const progress = docHeight > 0 ? Math.min(100, (scrollTop / docHeight) * 100) : 0;
  if (progressBar) progressBar.style.width = `${progress}%`;
};
updateProgress();
window.addEventListener('scroll', updateProgress, { passive: true });

document.querySelectorAll('.animated-btn, .engagement-pill, .social-link, .site-nav a, .instagram-like').forEach((button) => {
  button.addEventListener('pointerdown', () => button.classList.add('pressed'));
  const clear = () => button.classList.remove('pressed');
  button.addEventListener('pointerup', clear);
  button.addEventListener('pointerleave', clear);
});

document.querySelectorAll('.reveal-on-scroll, .panel, .feature-card, .service-card, .comment-card, .work-card, .stat-card').forEach((el) => {
  if (!el.classList.contains('reveal-on-scroll')) el.classList.add('reveal-on-scroll');
  if (!el.hasAttribute('data-aos')) {
    el.setAttribute('data-aos', 'fade-up');
    el.setAttribute('data-aos-duration', '800');
    el.setAttribute('data-aos-once', 'false');
  }
});
if (window.AOS) {
  AOS.init({ duration: 800, easing: 'ease-out-cubic', once: false, mirror: true, offset: 70 });
}

const videoObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    const video = entry.target;
    if (!(video instanceof HTMLVideoElement)) return;
    if (entry.isIntersecting && entry.intersectionRatio > 0.45) video.play().catch(() => {});
    else video.pause();
  });
}, { threshold: [0.15, 0.45, 0.75] });

function buildVideoTools(video) {
  if (!(video instanceof HTMLVideoElement) || video.dataset.toolsReady === '1') return;
  video.dataset.toolsReady = '1';
  const wrap = video.closest('.video-shell') || video.parentElement;
  if (!wrap) return;
  const tools = document.createElement('div');
  tools.className = 'video-tools';
  tools.innerHTML = `
    <button type="button" data-act="play">Play / Pause</button>
    <button type="button" data-act="back">-10s</button>
    <button type="button" data-act="forward">+10s</button>
    <select data-act="speed"><option value="0.75">0.75x</option><option value="1" selected>1x</option><option value="1.25">1.25x</option><option value="1.5">1.5x</option><option value="2">2x</option></select>
    <input type="range" data-act="volume" min="0" max="1" step="0.05" value="1" aria-label="Volume">
  `;
  tools.addEventListener('click', (e) => {
    const btn = e.target.closest('button');
    if (!btn) return;
    const action = btn.dataset.act;
    if (action === 'play') video.paused ? video.play().catch(() => {}) : video.pause();
    if (action === 'back') video.currentTime = Math.max(0, video.currentTime - 10);
    if (action === 'forward') video.currentTime = Math.min(video.duration || Number.MAX_SAFE_INTEGER, video.currentTime + 10);
  });
  tools.querySelector('[data-act="speed"]').addEventListener('change', (e) => video.playbackRate = parseFloat(e.target.value || '1'));
  tools.querySelector('[data-act="volume"]').addEventListener('input', (e) => video.volume = parseFloat(e.target.value || '1'));
  wrap.appendChild(tools);
}

function initOwls() {
  if (!window.jQuery || !jQuery.fn.owlCarousel) return;
  jQuery('.media-owl').each(function () {
    const $el = jQuery(this);
    if ($el.hasClass('owl-loaded')) return;
    $el.owlCarousel({
      items: 1,
      loop: false,
      nav: true,
      dots: false,
      autoplay: false,
      smartSpeed: 450,
      mouseDrag: true,
      touchDrag: true,
      pullDrag: true,
      lazyLoad: true,
      navText: ['<i class="fa-solid fa-chevron-left"></i>', '<i class="fa-solid fa-chevron-right"></i>']
    });
    $el.on('initialized.owl.carousel translated.owl.carousel', function () {
      $el.find('video').each(function () {
        this.pause();
        videoObserver.observe(this);
        buildVideoTools(this);
      });
      const current = $el.find('.owl-item.active video').get(0);
      if (current) current.play().catch(() => {});
    });
  });
}

function syncImagePreviewPosition(targetKey) {
  const preview = document.querySelector(`.live-image-preview[data-preview-target="${targetKey}"]`);
  const x = document.querySelector(`[data-position-control="${targetKey}"][data-axis="x"]`);
  const y = document.querySelector(`[data-position-control="${targetKey}"][data-axis="y"]`);
  const zoom = document.querySelector(`[data-position-control="${targetKey}"][data-axis="zoom"]`);
  if (!preview || !x || !y) return;
  preview.style.objectPosition = `${x.value}% ${y.value}%`;
  if (zoom) preview.style.transform = `scale(${parseFloat(zoom.value || '100') / 100})`;
}

document.querySelectorAll('[data-preview-input]').forEach((input) => {
  input.addEventListener('change', () => {
    const key = input.dataset.previewInput;
    const preview = document.querySelector(`.live-image-preview[data-preview-target="${key}"]`);
    const file = input.files && input.files[0];
    if (!preview || !file) return;
    const reader = new FileReader();
    reader.onload = (event) => { preview.src = event.target?.result || preview.src; };
    reader.readAsDataURL(file);
  });
});

document.querySelectorAll('[data-position-control]').forEach((control) => {
  syncImagePreviewPosition(control.dataset.positionControl);
  control.addEventListener('input', () => syncImagePreviewPosition(control.dataset.positionControl));
});

document.addEventListener('click', async (e) => {
  const workBtn = e.target.closest('.work-like-btn');
  const serviceBtn = e.target.closest('.service-like-btn');
  const btn = workBtn || serviceBtn;
  if (!btn) return;
  const csrfToken = btn.dataset.csrfToken;
  if (!csrfToken) return;
  const body = new URLSearchParams({ csrf_token: csrfToken });
  let endpoint = '';
  if (workBtn) { endpoint = 'toggle-like.php'; body.append('work_id', workBtn.dataset.workId); }
  if (serviceBtn) { endpoint = 'toggle-service-like.php'; body.append('service_id', serviceBtn.dataset.serviceId); }
  try {
    const res = await fetch(`${APP_URL}/api/${endpoint}`, { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' }, body });
    const data = await res.json();
    if (!data || !data.ok) return;
    const icon = btn.querySelector('i');
    const count = btn.querySelector('.count');
    btn.classList.toggle('liked', !!data.liked);
    if (icon) icon.className = data.liked ? 'fa-solid fa-heart' : 'fa-regular fa-heart';
    if (count) count.textContent = data.count ?? count.textContent;
  } catch (_) {}
});

window.addEventListener('load', initOwls);

});
