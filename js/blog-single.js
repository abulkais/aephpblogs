(function () {
  document.querySelectorAll('.faq-toggle').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var open = btn.getAttribute('aria-expanded') === 'true';
      document.querySelectorAll('.faq-toggle').forEach(function (b) {
        b.setAttribute('aria-expanded', 'false');
        b.parentElement.querySelector('.accordion-content').style.maxHeight = null;
      });
      if (!open) {
        btn.setAttribute('aria-expanded', 'true');
        var content = btn.parentElement.querySelector('.accordion-content');
        if (content) content.style.maxHeight = content.scrollHeight + 'px';
      }
    });
  });

  document.querySelectorAll('.toc-link').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.getAttribute('data-target');
      var el = document.getElementById(id);
      if (!el) return;
      var offset = 100;
      window.scrollTo({ top: el.getBoundingClientRect().top + window.pageYOffset - offset, behavior: 'smooth' });
      document.querySelectorAll('.toc-item').forEach(function (li) { li.classList.remove('active'); });
      btn.closest('.toc-item').classList.add('active');
    });
  });

  var search = document.getElementById('blog-search');
  if (search) {
    search.addEventListener('input', function () {
      var q = search.value.toLowerCase();
      document.querySelectorAll('#related-posts .trending_div').forEach(function (el) {
        el.style.display = (el.getAttribute('data-title') || '').indexOf(q) >= 0 ? '' : 'none';
      });
    });
  }

  if (window.SHOW_POS_MODAL) {
    setTimeout(function () {
      var m = document.getElementById('popupModal');
      if (m && window.innerWidth > 500) m.style.display = 'block';
    }, 5000);
  }
  var closePos = document.getElementById('pos-popup-close');
  if (closePos) closePos.addEventListener('click', function () {
    var m = document.getElementById('popupModal');
    if (m) m.style.display = 'none';
  });
})();
