(function () {
  var apiBase = window.API_BASE || '';
  var tbody = document.getElementById('blog-table-body');
  var searchInput = document.getElementById('blog-search-admin');
  var pageSizeSelect = document.getElementById('pagination-count');
  if (!tbody) return;

  var allRows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));

  function applyFilters() {
    var q = (searchInput && searchInput.value || '').toLowerCase().trim();
    var limit = parseInt(pageSizeSelect && pageSizeSelect.value, 10) || 10;
    var shown = 0;
    allRows.forEach(function (row) {
      var title = row.getAttribute('data-title') || '';
      var match = q === '' || title.indexOf(q) >= 0;
      if (match && (limit >= 99999 || shown < limit)) {
        row.style.display = '';
        shown++;
      } else {
        row.style.display = 'none';
      }
    });
    renumber();
  }

  function renumber() {
    var n = 0;
    allRows.forEach(function (row) {
      if (row.style.display !== 'none') {
        n++;
        var cell = row.querySelector('.row-num');
        if (cell) cell.textContent = String(n);
      }
    });
  }

  if (searchInput) {
    searchInput.addEventListener('input', applyFilters);
  }
  if (pageSizeSelect) {
    pageSizeSelect.addEventListener('change', applyFilters);
  }
  applyFilters();

  tbody.addEventListener('click', function (e) {
    var toggleBtn = e.target.closest('.btn-toggle-status');
    var deleteBtn = e.target.closest('.btn-delete-post');

    if (toggleBtn) {
      e.preventDefault();
      var slug = toggleBtn.getAttribute('data-slug');
      fetch(apiBase + '/posts/' + encodeURIComponent(slug) + '/toggle-status', { method: 'PUT' })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          var row = toggleBtn.closest('tr');
          var status = data.status || 'enabled';
          row.setAttribute('data-status', status);
          toggleBtn.className = 'btn btn-' + (status === 'disabled' ? 'danger' : 'success') + ' btn-sm mr-1 admin-action-btn btn-toggle-status';
          toggleBtn.title = status === 'disabled' ? 'Enable post' : 'Disable post';
          var icon = toggleBtn.querySelector('.bi');
          if (icon) {
            icon.className = 'bi ' + (status === 'disabled' ? 'bi-eye-slash-fill' : 'bi-globe2');
          }
          alert(status === 'enabled' ? 'Post has been enabled' : 'Post has been disabled');
        })
        .catch(function () { alert('Failed to toggle blog status'); });
    }

    if (deleteBtn) {
      e.preventDefault();
      var delSlug = deleteBtn.getAttribute('data-slug');
      if (!window.confirm('Are you sure you want to delete this post?')) return;
      fetch(apiBase + '/posts/' + encodeURIComponent(delSlug), { method: 'DELETE' })
        .then(function (r) {
          if (!r.ok) throw new Error('delete failed');
          var row = deleteBtn.closest('tr');
          row.parentNode.removeChild(row);
          allRows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
          applyFilters();
          alert('Post deleted successfully');
        })
        .catch(function () { alert('Failed to delete post'); });
    }
  });
})();
