(function () {
  var initial = window.AUTHOR_POSTS_INITIAL || 6;
  var batch = window.AUTHOR_POSTS_BATCH || 4;
  var total = window.AUTHOR_POSTS_TOTAL || 0;
  var btn = document.getElementById('author-posts-load-more');
  var items = document.querySelectorAll('.author-post-item');
  var shown = initial;

  if (!btn || !items.length) return;

  function updateButton() {
    if (shown >= total) {
      btn.closest('.author-posts-load-wrap').style.display = 'none';
    }
  }

  btn.addEventListener('click', function () {
    var end = Math.min(shown + batch, total);
    for (var i = shown; i < end; i++) {
      var el = items[i];
      if (el) {
        el.classList.remove('author-post-item--hidden');
      }
    }
    shown = end;
    updateButton();
  });

  updateButton();
})();
