// INB SCHOOL SYSTEM — front-end helpers
document.addEventListener('click', function (e) {
  // Close mobile nav after clicking a link
  if (e.target.closest('.nav ul a')) {
    document.getElementById('nav')?.classList.remove('open');
  }
});

// Smooth active-shadow on nav when scrolled
window.addEventListener('scroll', function () {
  const nav = document.getElementById('nav');
  if (!nav) return;
  nav.style.boxShadow = window.scrollY > 10 ? '0 6px 24px rgba(31,111,224,.10)' : 'none';
});

// FAQ accordion
document.addEventListener('click', function (e) {
  const q = e.target.closest('.faq-q');
  if (q) q.parentElement.classList.toggle('open');
});

// Pricing cards — total = per-student rate × population × months (with "save more" discounts)
document.querySelectorAll('.pcard').forEach(function (card) {
  var basePrice = parseFloat(card.dataset.price) || 0;
  var basePop = parseInt(card.dataset.pop, 10) || 1;
  var rate = basePrice / basePop;               // per student, per month
  var months = 1;
  var amtVal = card.querySelector('.amt-val');
  var period = card.querySelector('.amt-period');
  var popInput = card.querySelector('.pop-input');
  var discounts = { 1: 0, 3: 0.05, 6: 0.10, 9: 0.15, 12: 0.20 };

  function recalc() {
    var pop = parseInt(popInput.value, 10) || 0;
    var d = discounts[months] || 0;
    var total = rate * pop * months * (1 - d);
    amtVal.textContent = total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    period.textContent = months === 1 ? 'PER MONTH'
      : (months === 12 ? 'FOR 1 YEAR' + (d ? ' · SAVE ' + (d * 100) + '%' : '')
        : 'FOR ' + months + ' MONTHS' + (d ? ' · SAVE ' + (d * 100) + '%' : ''));
  }

  card.querySelectorAll('.dur').forEach(function (btn) {
    btn.addEventListener('click', function () {
      card.querySelectorAll('.dur').forEach(function (x) { x.classList.remove('active'); });
      btn.classList.add('active');
      months = parseInt(btn.dataset.months, 10) || 1;
      recalc();
    });
  });
  popInput.addEventListener('input', recalc);
  recalc();
});

// Hero slider (auto-rotating carousel)
(function () {
  const slider = document.getElementById('heroSlider');
  if (!slider) return;
  const slides = slider.querySelectorAll('.slide');
  const dots = slider.querySelectorAll('.dot');
  let index = 0, timer = null;
  const INTERVAL = 6000;

  function show(n) {
    index = (n + slides.length) % slides.length;
    slides.forEach((s, x) => s.classList.toggle('active', x === index));
    dots.forEach((d, x) => d.classList.toggle('active', x === index));
  }
  const next = () => show(index + 1);
  const prev = () => show(index - 1);
  const start = () => { timer = setInterval(next, INTERVAL); };
  const restart = () => { clearInterval(timer); start(); };

  slider.querySelector('#slideNext').addEventListener('click', () => { next(); restart(); });
  slider.querySelector('#slidePrev').addEventListener('click', () => { prev(); restart(); });
  dots.forEach(d => d.addEventListener('click', () => { show(+d.dataset.index); restart(); }));

  // Pause on hover, resume on leave
  slider.addEventListener('mouseenter', () => clearInterval(timer));
  slider.addEventListener('mouseleave', start);

  start();
})();
