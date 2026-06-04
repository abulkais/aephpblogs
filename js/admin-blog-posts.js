(function () {
  var editor = new Jodit('#editor', { height: 400, placeholder: 'Add Contents...' });
  var faqList = document.getElementById('faq-list');
  var addFaqBtn = document.getElementById('add-faq-btn');

  function createFaqItem(question, answer) {
    var row = document.createElement('div');
    row.className = 'card p-2 mb-2 faq-item';
    row.innerHTML =
      '<div class="form-group mb-2">' +
      '<label class="mb-1">Question</label>' +
      '<input type="text" class="form-control faq-question" placeholder="Enter FAQ question" />' +
      '</div>' +
      '<div class="form-group mb-2">' +
      '<label class="mb-1">Answer</label>' +
      '<textarea class="form-control faq-answer" rows="3" placeholder="Enter FAQ answer"></textarea>' +
      '</div>' +
      '<div class="text-right"><button type="button" class="btn btn-sm btn-outline-danger faq-remove">Remove</button></div>';
    row.querySelector('.faq-question').value = question || '';
    row.querySelector('.faq-answer').value = answer || '';
    row.querySelector('.faq-remove').addEventListener('click', function () {
      row.remove();
    });
    return row;
  }

  function collectFaqs() {
    var items = [];
    faqList.querySelectorAll('.faq-item').forEach(function (el) {
      var question = (el.querySelector('.faq-question').value || '').trim();
      var answer = (el.querySelector('.faq-answer').value || '').trim();
      if (question && answer) {
        items.push({ question: question, answer: answer });
      }
    });
    return items;
  }

  if (addFaqBtn) {
    addFaqBtn.addEventListener('click', function () {
      faqList.appendChild(createFaqItem('', ''));
    });
  }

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
    var authorId = fd.get('author_id');
    if (!banner) { alert('Banner image required'); return; }
    if (!authorId) { alert('Please select an author'); return; }
    if (!fd.get('authorImg')) { alert('Selected author has no profile image. Add one in Authors.'); return; }
    try {
      var bFd = new FormData(); bFd.append('bannerImage', banner);
      var bRes = await fetch(window.API_BASE + '/upload', { method: 'POST', body: bFd });
      var bJson = await bRes.json();
      var payload = {
        title: fd.get('title'),
        keywords: fd.get('keywords'),
        description: fd.get('description'),
        url: fd.get('url'),
        category: fd.get('category'),
        author_id: authorId,
        authorName: fd.get('authorName'),
        author_short_description: fd.get('author_short_description'),
        author_long_description: fd.get('author_long_description'),
        author_linkedin_url: fd.get('author_linkedin_url'),
        authorImg: fd.get('authorImg'),
        content: editor.value,
        faqs: JSON.stringify(collectFaqs()),
        bannerImage: bJson.imageUrl,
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
