document.documentElement.classList.add('js');
const menu = document.querySelector('.menu');
menu.onclick = () => menu.setAttribute('aria-expanded', document.getElementById('nav').classList.toggle('open'));
const slides = document.querySelectorAll('.slide'), dots = document.querySelectorAll('.dots button');
if (slides.length) {
  let i = 0, timer;
  const show = n => { i = n % slides.length; slides.forEach((s, k) => s.classList.toggle('on', k === i)); dots.forEach((d, k) => d.classList.toggle('on', k === i)); };
  const play = () => { clearInterval(timer); if (!matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(() => show(i + 1), 5000); };
  dots.forEach((d, k) => d.onclick = () => { show(k); play(); });
  show(0); play();
}
document.querySelectorAll('#nav a').forEach(a => a.addEventListener('click', () => { document.getElementById('nav').classList.remove('open'); menu.setAttribute('aria-expanded', 'false'); }));