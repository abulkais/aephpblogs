(function () {
  var editor = new Jodit('#editor', { height: 400 });
  var form = document.getElementById('update-blog-form');
  var slug = form.getAttribute('data-slug');
  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    var fd = new FormData(form);
    var bannerImage = form.querySelector('[name=bannerImage]').files[0];
    var imageUrl = null;
    if (bannerImage) {
      var bFd = new FormData(); bFd.append('bannerImage', bannerImage);
      var bRes = await fetch(window.API_BASE + '/upload', { method: 'POST', body: bFd });
      imageUrl = (await bRes.json()).imageUrl;
    }
    var payload = {
      title: fd.get('title'),
      keywords: fd.get('keywords'),
      description: fd.get('description'),
      url: form.querySelector('[readonly]').value,
      content: editor.value,
    };
    if (imageUrl) payload.bannerImage = imageUrl;
    var res = await fetch(window.API_BASE + '/posts/' + encodeURIComponent(slug), {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
    });
    if (res.ok) alert('Post updated successfully');
    else alert('Failed to update post');
  });
})();
