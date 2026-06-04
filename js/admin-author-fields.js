(function () {
  var select = document.getElementById('author_select');
  if (!select) return;

  var preview = document.getElementById('author_post_preview');
  var hidName = document.getElementById('hid_authorName');
  var hidShort = document.getElementById('hid_author_short');
  var hidLong = document.getElementById('hid_author_long');
  var hidLinkedin = document.getElementById('hid_author_linkedin');
  var hidImg = document.getElementById('hid_authorImg');
  var authorsById = {};

  if (Array.isArray(window.AUTHORS_LIST)) {
    window.AUTHORS_LIST.forEach(function (a) {
      authorsById[String(a.id)] = a;
    });
  }

  function mediaSrc(path) {
    if (!path) return '';
    if (/^https?:\/\//i.test(path)) return path;
    return (window.SITE_URL || window.BASE_PATH || '') + path;
  }

  function escapeHtml(s) {
    var d = document.createElement('div');
    d.textContent = s || '';
    return d.innerHTML;
  }

  function renderPreview(a) {
    if (!a || !preview) return;
    var img = a.profile_image
      ? '<img class="admin-author-preview__photo" src="' + escapeHtml(mediaSrc(a.profile_image)) + '" alt="" />'
      : '';
    var bio = (a.long_description || '').trim();
    if (bio.length > 180) bio = bio.slice(0, 177) + '…';
    preview.className = 'admin-author-preview';
    preview.innerHTML =
      '<div class="admin-author-preview__inner">' +
      img +
      '<div><p class="admin-author-preview__name">' + escapeHtml(a.name) + '</p>' +
      (a.short_description ? '<p class="admin-author-preview__role">' + escapeHtml(a.short_description) + '</p>' : '') +
      (bio ? '<p class="admin-author-preview__bio">' + escapeHtml(bio) + '</p>' : '') +
      '</div></div>';
  }

  function clearPreview() {
    if (!preview) return;
    preview.className = 'admin-author-preview admin-author-preview--empty';
    preview.textContent = 'Select an author to see preview';
  }

  function applyAuthor(id) {
    var a = authorsById[String(id)];
    if (!a) {
      clearPreview();
      if (hidName) hidName.value = '';
      if (hidShort) hidShort.value = '';
      if (hidLong) hidLong.value = '';
      if (hidLinkedin) hidLinkedin.value = '';
      if (hidImg) hidImg.value = '';
      return;
    }
    if (hidName) hidName.value = a.name || '';
    if (hidShort) hidShort.value = a.short_description || '';
    if (hidLong) hidLong.value = a.long_description || '';
    if (hidLinkedin) hidLinkedin.value = a.linkedin_url || '';
    if (hidImg) hidImg.value = a.profile_image || '';
    renderPreview(a);
  }

  select.addEventListener('change', function () {
    applyAuthor(select.value);
  });

  if (select.value) {
    applyAuthor(select.value);
  }
})();
