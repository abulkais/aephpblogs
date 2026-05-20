(function () {
  var editor = new Jodit('#editor', { height: 400, placeholder: 'Add Contents...' });
  var title = document.getElementById('title');
  var url = document.getElementById('url');
  if (title && url) {
    title.addEventListener('input', function () {
      url.value = title.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
    });
  }
  document.getElementById('add-blog-form').addEventListener('submit', async function (e) {
    e.preventDefault();
    var form = e.target;
    var fd = new FormData(form);
    var banner = form.querySelector('[name=bannerImage]').files[0];
    var author = form.querySelector('[name=authorImg]').files[0];
    if (!banner || !author) { alert('Images required'); return; }
    try {
      var bFd = new FormData(); bFd.append('bannerImage', banner);
      var bRes = await fetch(window.API_BASE + '/upload', { method: 'POST', body: bFd });
      var bJson = await bRes.json();
      var aFd = new FormData(); aFd.append('authorImg', author);
      var aRes = await fetch(window.API_BASE + '/upload/author', { method: 'POST', body: aFd });
      var aJson = await aRes.json();
      var payload = {
        title: fd.get('title'),
        keywords: fd.get('keywords'),
        description: fd.get('description'),
        url: fd.get('url'),
        category: fd.get('category'),
        authorName: fd.get('authorName'),
        content: editor.value,
        bannerImage: bJson.imageUrl,
        authorImg: aJson.imageUrl,
      };
      var res = await fetch(window.API_BASE + '/posts', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
      });
      if (res.status === 409) { alert('URL already exists'); return; }
      if (!res.ok) throw new Error('Failed');
      alert('Blog posted successfully');
      form.reset();
      editor.value = '';
    } catch (err) {
      alert('Error posting blog');
    }
  });
})();
