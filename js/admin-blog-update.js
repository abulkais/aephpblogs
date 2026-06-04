(function () {
  var editor = new Jodit('#editor', { height: 400 });
  var form = document.getElementById('update-blog-form');
  var slug = form.getAttribute('data-slug');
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

  if (Array.isArray(window.INITIAL_FAQS) && window.INITIAL_FAQS.length) {
    window.INITIAL_FAQS.forEach(function (faq) {
      faqList.appendChild(createFaqItem(faq.question || '', faq.answer || ''));
    });
  }

  if (addFaqBtn) {
    addFaqBtn.addEventListener('click', function () {
      faqList.appendChild(createFaqItem('', ''));
    });
  }

  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    var fd = new FormData(form);

    if (!fd.get('author_id')) {
      alert('Please select an author');
      return;
    }

    var bannerImage = form.querySelector('[name=bannerImage]').files[0];
    var imageUrl = null;

    if (bannerImage) {
      var bFd = new FormData(); bFd.append('bannerImage', bannerImage);
      var bRes = await fetch(window.API_BASE + '/upload', { method: 'POST', body: bFd });
      if (bRes.ok) {
        imageUrl = (await bRes.json()).imageUrl;
      } else {
        alert('Failed to upload banner image');
        return;
      }
    }

    var payload = {
      title: fd.get('title'),
      keywords: fd.get('keywords'),
      description: fd.get('description'),
      url: fd.get('url'),
      category: fd.get('category'),
      author_id: fd.get('author_id'),
      authorName: fd.get('authorName'),
      author_short_description: fd.get('author_short_description'),
      author_long_description: fd.get('author_long_description'),
      author_linkedin_url: fd.get('author_linkedin_url'),
      authorImg: fd.get('authorImg'),
      content: editor.value,
      faqs: JSON.stringify(collectFaqs()),
    };
    if (imageUrl) payload.bannerImage = imageUrl;
    var res = await fetch(window.API_BASE + '/posts/' + encodeURIComponent(slug), {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
    });
    if (res.ok) {
      alert('Post updated successfully');
      window.location.reload();
    } else {
      var msg = 'Failed to update post';
      try {
        var err = await res.json();
        if (err && err.error) msg = err.error;
      } catch (_) {}
      alert(msg);
    }
  });
})();
