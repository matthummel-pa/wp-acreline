(function () {
  var root = document.querySelector('.cobble-admin');
  if (!root || !window.acrelineSupport) {
    return;
  }

  function pane() {
    return document.getElementById('acreline-support-pane');
  }

  function setCurrent(topic) {
    root.querySelectorAll('[data-acreline-topic]').forEach(function (link) {
      if (link.getAttribute('data-acreline-topic') === topic) {
        link.setAttribute('aria-current', 'page');
      } else {
        link.removeAttribute('aria-current');
      }
    });
  }

  function show(data, push) {
    var box = pane();
    if (!box || !data) {
      return;
    }
    var title = document.getElementById('acreline-support-title');
    var content = document.getElementById('acreline-support-content');
    var status = document.getElementById('acreline-support-status');
    if (title) {
      title.textContent = data.title || acrelineSupport.overview;
      title.focus();
    }
    if (content) {
      content.innerHTML = data.html || '';
    }
    box.setAttribute('data-topic', data.topic || '');
    setCurrent(data.topic || '');
    if (status) {
      status.textContent = data.title || '';
    }
    if (push && data.url && window.history && window.history.pushState) {
      window.history.pushState({ topic: data.topic || '' }, '', data.url);
    }
  }

  function load(topic, push) {
    var box = pane();
    var status = document.getElementById('acreline-support-status');
    if (!box) {
      return;
    }
    if (status) {
      status.textContent = acrelineSupport.loading;
    }
    var body = new window.FormData();
    body.append('action', 'ks_support_topic');
    body.append('nonce', acrelineSupport.nonce);
    body.append('topic', topic || '');
    window.fetch(acrelineSupport.ajaxUrl, {
      method: 'POST',
      credentials: 'same-origin',
      body: body
    }).then(function (response) {
      return response.json();
    }).then(function (payload) {
      if (!payload || !payload.success) {
        window.location.reload();
        return;
      }
      show(payload.data, push);
    }).catch(function () {
      window.location.reload();
    });
  }

  root.addEventListener('click', function (event) {
    var link = event.target.closest('[data-acreline-topic]');
    if (!link || !pane() || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
      return;
    }
    event.preventDefault();
    load(link.getAttribute('data-acreline-topic') || '', true);
  });

  window.addEventListener('popstate', function () {
    var params = new URLSearchParams(window.location.search);
    if ((params.get('tab') || '') !== 'support') {
      window.location.reload();
      return;
    }
    load(params.get('topic') || '', false);
  });
}());
