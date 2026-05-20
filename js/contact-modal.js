(function () {
  var root = document.getElementById('contact-modal-root');
  var closeBtn = document.getElementById('contact-modal-close');
  var form = document.getElementById('contact-modal-form');
  if (!root) return;

  function open() {
    root.style.display = 'block';
    document.body.style.overflow = 'hidden';
  }

  function close() {
    root.style.display = 'none';
    document.body.style.overflow = '';
    document.body.classList.remove('modal-open');
  }

  /* Only quote / form triggers – NOT Load More or other .btn-primary buttons */
  var triggers = document.querySelectorAll(
    '[data-target="#form_modal"], .mm-cta-btn, .nav-actions .btn-primary, .ind-cta-btn.btn-primary'
  );

  triggers.forEach(function (el) {
    if (el.id === 'load-more-blogs' || el.closest('#load-more-wrap')) {
      return;
    }
    el.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      open();
    });
  });

  if (closeBtn) closeBtn.addEventListener('click', close);
  root.addEventListener('click', function (e) {
    if (e.target === root) close();
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && root.style.display === 'block') close();
  });

  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var fd = new FormData(form);
      var payload = {};
      fd.forEach(function (v, k) { payload[k] = v; });
      fetch((window.BASE_PATH || '') + '/api/send-email', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
      })
        .then(function () {
          alert('Form submitted successfully');
          form.reset();
          close();
        })
        .catch(function () {
          alert('Something went wrong');
        });
    });
  }
})();
