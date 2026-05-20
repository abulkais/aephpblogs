/* Navbar interactivity – ported from Navbar.jsx */
(function () {
  var navbar = document.querySelector('.navbar');
  var ham = document.getElementById('ham');
  var mobMenu = document.getElementById('mobMenu');
  var svcBtn = document.getElementById('svcBtn');
  var indBtn = document.getElementById('indBtn');
  var megaWrap = document.querySelector('.mega-wrap');
  var indWrap = document.querySelector('.ind-wrap');
  var svcTimeout, indTimeout;

  function updateDropdownPosition() {
    var strip = document.querySelector('.marquee-wrapper');
    var stripH = strip ? strip.offsetHeight : 0;
    var navH = navbar ? navbar.offsetHeight : 0;
    var top = stripH + navH - 2;
    if (megaWrap) megaWrap.style.top = top + 'px';
    if (indWrap) indWrap.style.top = top + 'px';
  }

  window.addEventListener('scroll', function () {
    if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 10);
    if (window.innerWidth > 992) updateDropdownPosition();
  });
  window.addEventListener('resize', updateDropdownPosition);
  updateDropdownPosition();

  if (ham && mobMenu) {
    ham.addEventListener('click', function () {
      ham.classList.toggle('open');
      mobMenu.classList.toggle('open');
      document.body.classList.toggle('menu-open');
    });
  }

  function openSvc() {
    if (window.innerWidth <= 992) return;
    clearTimeout(svcTimeout);
    if (megaWrap) megaWrap.classList.add('visible');
    document.querySelector('.nav-item') && document.querySelectorAll('.nav-item')[0].classList.add('open');
  }
  function closeSvc() {
    if (window.innerWidth <= 992) return;
    svcTimeout = setTimeout(function () { if (megaWrap) megaWrap.classList.remove('visible'); }, 150);
  }
  if (svcBtn) {
    svcBtn.addEventListener('mouseenter', openSvc);
    svcBtn.addEventListener('mouseleave', closeSvc);
    svcBtn.addEventListener('click', function () {
      if (window.innerWidth <= 992 && megaWrap) megaWrap.classList.toggle('visible');
    });
  }
  if (megaWrap) {
    megaWrap.addEventListener('mouseenter', openSvc);
    megaWrap.addEventListener('mouseleave', closeSvc);
  }

  document.querySelectorAll('.mob-trigger').forEach(function (btn) {
    btn.addEventListener('click', function () {
      btn.classList.toggle('open');
      var body = btn.nextElementSibling;
      if (body) body.classList.toggle('open');
    });
  });

  document.querySelectorAll('[data-open-contact]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      var root = document.getElementById('contact-modal-root');
      if (root) root.style.display = 'block';
    });
  });
})();
