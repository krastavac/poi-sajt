document.documentElement.classList.add('js');

// meni na telefonu
const menuBtn = document.querySelector('.menu-btn');
const nav = document.getElementById('meni');
menuBtn.addEventListener('click', () => {
  const open = menuBtn.getAttribute('aria-expanded') === 'true';
  menuBtn.setAttribute('aria-expanded', String(!open));
  nav.classList.toggle('open', !open);
});
nav.addEventListener('click', (e) => {
  if (e.target.closest('a') && menuBtn.getAttribute('aria-expanded') === 'true') {
    menuBtn.setAttribute('aria-expanded', 'false');
    nav.classList.remove('open');
  }
});

// pojavljivanje pri skrolovanju
const items = document.querySelectorAll('.reveal');
if ('IntersectionObserver' in window) {
  const io = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('in');
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });
  items.forEach((el, i) => {
    el.style.transitionDelay = `${(i % 5) * 60}ms`;
    io.observe(el);
  });
} else {
  items.forEach((el) => el.classList.add('in'));
}

// slanje formulara bez napuštanja stranice
document.querySelectorAll('[data-form]').forEach((form) => {
  const status = form.querySelector('.form-status');
  const button = form.querySelector('button[type="submit"]');
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    status.className = 'form-status';
    status.textContent = 'Šaljemo…';
    button.disabled = true;
    try {
      const res = await fetch(form.action, { method: 'POST', body: new FormData(form) });
      const data = await res.json();
      if (!data.ok) throw new Error();
      form.reset();
      status.classList.add('ok');
      status.textContent = 'Hvala! Prijava je stigla, javićemo vam se uskoro.';
    } catch {
      status.classList.add('err');
      status.textContent = 'Slanje nije uspelo. Pokušajte ponovo ili nam pišite na netamobg@gmail.com.';
    } finally {
      button.disabled = false;
    }
  });
});
