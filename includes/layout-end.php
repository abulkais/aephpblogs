<script src="https://cdn.jsdelivr.net/npm/react-toastify@10.0.6/dist/ReactToastify.min.js"></script>
<script>
(function () {
  function openQuoteModal(e) {
    var modal = document.getElementById('form_modal');
    if (!modal) return;
    if (e) {
      e.preventDefault();
      e.stopPropagation();
    }
    if (window.jQuery && typeof jQuery.fn.modal === 'function') {
      jQuery(modal).modal('show');
      return;
    }
    modal.style.display = 'block';
    document.body.classList.add('modal-open');
  }

  document.addEventListener('click', function (e) {
    var trigger = e.target.closest('[data-target="#form_modal"], [data-toggle="modal"][data-target="#form_modal"]');
    if (!trigger) return;
    openQuoteModal(e);
  });

  document.addEventListener('DOMContentLoaded', function () {
    var closeBtn = document.getElementById('close_modal');
    var modal = document.getElementById('form_modal');
    if (closeBtn && modal && window.jQuery && typeof jQuery.fn.modal === 'function') {
      jQuery(modal).on('hidden.bs.modal', function () {
        jQuery('body').removeClass('modal-open').css('padding-right', '');
        jQuery('.modal-backdrop').remove();
      });
    }
  });
})();
</script>
</body>
</html>
