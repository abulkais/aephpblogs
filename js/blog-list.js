(function () {
  var posts = window.BLOG_POSTS || [];
  var base = window.BASE_PATH || '';
  function mediaUrl(path) {
    return path || '';
  }
  var shown = Math.min(window.BLOG_SHOWN || 4, posts.length);
  var container = document.getElementById('blog-list-main');
  var loadMoreWrap = document.getElementById('load-more-wrap');
  var loadBtn = document.getElementById('load-more-blogs');
  var loading = false;

  if (!container) return;

  function escapeHtml(text) {
    var d = document.createElement('div');
    d.textContent = text == null ? '' : String(text);
    return d.innerHTML;
  }

  function buildPostHtml(post) {
    var href = base + '/' + encodeURIComponent(post.slug);
    return (
      '<a href="' + href + '">' +
      '<div class="row blogListBox"><div class="col-lg-6">' +
      '<div class="blogListImg"><img src="' + escapeHtml(mediaUrl(post.banner_image || '')) + '" alt="" loading="lazy" decoding="async" /></div>' +
      '<div class="blog_author"><div class="blog_author_i_n flex-fill d-inline-flex align-items-center">' +
      '<img src="' + escapeHtml(mediaUrl(post.authorImg || '')) + '" alt="" loading="lazy" decoding="async" onerror="this.style.display=\'none\'" />' +
      '<span>' + escapeHtml(post.authorName) + '</span></div>' +
      '<div class="blog_date">' + escapeHtml(post.createdDate || '') + ' | <span>Read More</span></div></div></div>' +
      '<div class="col-lg-6"><h2>' + escapeHtml(post.title) + '</h2><p>' + escapeHtml(post.content || '') + '</p></div></div></a>'
    );
  }

  function updateLoadMoreButton() {
    if (!loadMoreWrap) return;
    loadMoreWrap.style.display = shown < posts.length ? 'block' : 'none';
  }

  /** Append next batch only – do not replace whole list (avoids freeze + broken layout) */
  function appendNextBatch() {
    var start = shown;
    var end = Math.min(shown + 4, posts.length);
    if (start >= end) return;

    var fragment = document.createDocumentFragment();
    var temp = document.createElement('div');
    var html = '';
    for (var i = start; i < end; i++) {
      html += buildPostHtml(posts[i]);
    }
    temp.innerHTML = html;
    while (temp.firstChild) {
      fragment.appendChild(temp.firstChild);
    }
    container.appendChild(fragment);
    shown = end;
    updateLoadMoreButton();
  }

  if (loadBtn) {
    loadBtn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      if (loading || shown >= posts.length) return;

      loading = true;
      loadBtn.disabled = true;
      var oldText = loadBtn.textContent;
      loadBtn.textContent = 'Loading...';

      window.requestAnimationFrame(function () {
        try {
          appendNextBatch();
        } finally {
          loading = false;
          loadBtn.disabled = false;
          loadBtn.textContent = oldText;
        }
      });
    });
  }

  updateLoadMoreButton();

  var search = document.getElementById('blog-search');
  if (search) {
    search.addEventListener('input', function () {
      var q = search.value.toLowerCase();
      document.querySelectorAll('#trending-posts .trending_div').forEach(function (el) {
        el.style.display = (el.getAttribute('data-title') || '').indexOf(q) >= 0 ? '' : 'none';
      });
    });
  }
})();
