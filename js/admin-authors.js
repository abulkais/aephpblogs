(function () {
  var form = document.getElementById('author-form');
  var authorId = document.getElementById('author_id');
  var nameInput = document.getElementById('author_name');
  var slugInput = document.getElementById('author_slug');
  var shortInput = document.getElementById('author_short');
  var longInput = document.getElementById('author_long');
  var linkedinInput = document.getElementById('author_linkedin');
  var imageInput = document.getElementById('author_image');
  var ogImageInput = document.getElementById('author_og_image');
  var metaTitleInput = document.getElementById('author_meta_title');
  var metaDescInput = document.getElementById('author_meta_description');
  var schemaInput = document.getElementById('author_schema');
  var preview = document.getElementById('author_image_preview');
  var ogPreview = document.getElementById('author_og_image_preview');
  var submitBtn = document.getElementById('author_submit_btn');
  var resetBtn = document.getElementById('author_reset_btn');

  var imgRequiredMark = document.getElementById('img-required-mark');

  function mediaSrc(path) {
    if (!path) return '';
    if (/^https?:\/\//i.test(path)) return path;
    return (window.SITE_URL || window.BASE_PATH || '') + path;
  }

  function clearForm() {
    authorId.value = '';
    form.reset();
    preview.innerHTML = '';
    if (ogPreview) ogPreview.innerHTML = '';
    if (metaTitleInput) metaTitleInput.value = '';
    if (metaDescInput) metaDescInput.value = '';
    if (schemaInput) schemaInput.value = '';
    submitBtn.textContent = 'Save Author';
    imageInput.setAttribute('required', 'required');
    if (imgRequiredMark) imgRequiredMark.style.display = '';
  }

  function fillForm(author) {
    authorId.value = author.id;
    nameInput.value = author.name || '';
    slugInput.value = author.slug || '';
    shortInput.value = author.short_description || '';
    longInput.value = author.long_description || '';
    linkedinInput.value = author.linkedin_url || '';
    if (metaTitleInput) metaTitleInput.value = author.meta_title || '';
    if (metaDescInput) metaDescInput.value = author.meta_description || '';
    if (schemaInput) schemaInput.value = author.schema_markup || '';
    preview.innerHTML = author.profile_image
      ? '<img src="' + mediaSrc(author.profile_image) + '" alt="" class="admin-author-preview__photo" style="width:96px;height:96px" />'
      : '';
    if (ogPreview) {
      ogPreview.innerHTML = author.og_image
        ? '<img src="' + mediaSrc(author.og_image) + '" alt="" class="admin-author-preview__photo" style="max-width:200px;height:auto" />'
        : '';
    }
    submitBtn.textContent = 'Update Author';
    imageInput.removeAttribute('required');
    if (imgRequiredMark) imgRequiredMark.style.display = 'none';
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  if (nameInput && slugInput) {
    nameInput.addEventListener('input', function () {
      if (!authorId.value && !slugInput.value.trim()) {
        slugInput.placeholder = nameInput.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
      }
    });
  }

  resetBtn.addEventListener('click', clearForm);

  document.querySelectorAll('.author-edit').forEach(function (btn) {
    btn.addEventListener('click', function () {
      try {
        fillForm(JSON.parse(btn.getAttribute('data-author')));
      } catch (_) {
        alert('Could not load author');
      }
    });
  });

  document.getElementById('authors-table-body').addEventListener('click', async function (e) {
    var del = e.target.closest('.author-delete');
    if (!del) return;
    if (!confirm('Delete this author? Posts will keep manual author text but lose the link.')) return;
    var id = del.getAttribute('data-id');
    var res = await fetch(window.API_BASE + '/authors/' + id, { method: 'DELETE' });
    if (res.ok) location.reload();
    else alert('Failed to delete author');
  });

  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    var fd = new FormData(form);
    var id = authorId.value;
    var url = window.API_BASE + '/authors';
    var method = 'POST';
    if (id) {
      url += '/' + id;
      fd.append('_method', 'PUT');
      if (!imageInput.files[0]) {
        fd.delete('profile_image');
      }
      if (ogImageInput && !ogImageInput.files[0]) {
        fd.delete('og_image');
      }
    } else if (!imageInput.files[0]) {
      alert('Profile image (webp) is required for new authors');
      return;
    }
    var res = await fetch(url, { method: method, body: fd });
    if (res.ok) {
      alert(id ? 'Author updated' : 'Author created');
      location.reload();
    } else {
      var msg = 'Failed to save author';
      try {
        var err = await res.json();
        if (err && err.error) msg = err.error;
      } catch (_) {}
      alert(msg);
    }
  });
})();
