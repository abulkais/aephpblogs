(function () {
  var images = window.ALL_IMAGES || [];
  var imgBase = window.IMG_BASE || '';
  var grid = document.getElementById('image-grid');
  var loadWrap = document.getElementById('load-more-images-wrap');
  var visibleCount = 6;
  var copiedPath = null;

  function fullUrl(path) {
    if (!path) return '';
    if (path.indexOf('http') === 0) return path;
    return imgBase + path;
  }

  function copyToClipboard(path) {
    var text = fullUrl(path);
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(showCopied).catch(fallbackCopy);
    } else {
      fallbackCopy(text);
    }
  }

  function fallbackCopy(text) {
    var ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.left = '-9999px';
    document.body.appendChild(ta);
    ta.select();
    try {
      document.execCommand('copy');
      showCopied();
    } catch (e) {
      alert('Copy failed');
    }
    document.body.removeChild(ta);
  }

  function showCopied() {
    alert('URL copied to clipboard');
    document.querySelectorAll('.copy-icon').forEach(function (el) {
      var icon = el.querySelector('.bi');
      if (el.getAttribute('data-path') === copiedPath) {
        el.classList.add('copied');
        if (icon) icon.className = 'bi bi-check-lg';
      } else {
        el.classList.remove('copied');
        if (icon) icon.className = 'bi bi-clipboard';
      }
    });
    setTimeout(function () {
      copiedPath = null;
      document.querySelectorAll('.copy-icon').forEach(function (el) {
        el.classList.remove('copied');
        var icon = el.querySelector('.fa');
        if (icon) icon.className = 'bi bi-clipboard';
      });
    }, 3000);
  }

  function renderImages() {
    if (!grid) return;
    var slice = images.slice(0, visibleCount);
    var html = '';
    slice.forEach(function (image, index) {
      var path = image.image_path || '';
      html +=
        '<div class="col-lg-2">' +
        '<div class="add_img">' +
        '<img src="' + fullUrl(path) + '" alt="Uploaded ' + index + '" data-path="' + path.replace(/"/g, '&quot;') + '" class="copy-img" style="cursor:pointer" loading="lazy" />' +
        '<div class="copy-icon" data-path="' + path.replace(/"/g, '&quot;') + '" title="Copy URL">' +
        '<i class="bi bi-clipboard"></i></div></div></div>';
    });
    grid.innerHTML = html || '<p class="col-12">No images found.</p>';

    grid.querySelectorAll('.copy-img, .copy-icon').forEach(function (el) {
      el.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var wrap = el.closest('.add_img');
        var path = el.getAttribute('data-path');
        if (!path && wrap) {
          var img = wrap.querySelector('.copy-img');
          if (img) path = img.getAttribute('data-path');
        }
        if (path) {
          copiedPath = path;
          copyToClipboard(path);
        }
      });
    });

    if (loadWrap) {
      loadWrap.style.display = visibleCount < images.length ? 'block' : 'none';
    }
  }

  var loadBtn = document.getElementById('load-more-images');
  if (loadBtn) {
    loadBtn.addEventListener('click', function () {
      visibleCount += 6;
      renderImages();
    });
  }

  renderImages();

  var form = document.getElementById('body-image-form');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var fd = new FormData(form);
      fetch(window.API_BASE + '/upload-image', { method: 'POST', body: fd })
        .then(function (res) {
          if (res.ok) {
            alert('Image uploaded successfully');
            window.location.reload();
          } else {
            return res.text().then(function (t) { throw new Error(t); });
          }
        })
        .catch(function (err) {
          alert(err.message || 'Failed to upload image');
        });
    });
  }
})();
