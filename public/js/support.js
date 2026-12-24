(function () {
  /* Guest login pop-up when a guest clicks the support robot. */
  var robot = document.querySelector('[data-support-robot]');
  var loginModal = document.querySelector('[data-support-login-modal]');

  if (robot && robot.dataset.auth === '0' && loginModal) {
    var openLogin = function () {
      loginModal.hidden = false;
      var loginLink = loginModal.querySelector('a');
      if (loginLink) loginLink.focus();
    };

    var closeLogin = function () {
      loginModal.hidden = true;
      robot.focus();
    };

    robot.addEventListener('click', function (event) {
      event.preventDefault();
      openLogin();
    });

    loginModal.querySelectorAll('[data-support-login-cancel]').forEach(function (element) {
      element.addEventListener('click', closeLogin);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !loginModal.hidden) {
        closeLogin();
      }
    });
  }

  var meta = document.querySelector('meta[name="csrf-token"]');
  var csrf = meta ? meta.getAttribute('content') : '';

  /* Profile chat history: open the messages pop-up. */
  var chatOpeners = document.querySelectorAll('[data-chat-open]');

  chatOpeners.forEach(function (opener) {
    opener.addEventListener('click', function () {
      var target = document.getElementById(opener.dataset.chatTarget || '');
      if (!target) return;

      target.hidden = false;
    });
  });

  document.querySelectorAll('[data-chat-close]').forEach(function (element) {
    element.addEventListener('click', function () {
      var modal = element.closest('.support-modal');
      if (modal) modal.hidden = true;
    });
  });

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;
    document.querySelectorAll('.support-modal').forEach(function (modal) {
      if (!modal.hidden) modal.hidden = true;
    });
  });

  var root = document.querySelector('[data-support-chat]');
  if (!root) return;

  var messagesEl = root.querySelector('[data-support-messages]');
  var form = root.querySelector('[data-support-form]');
  var input = root.querySelector('[data-support-input]');
  var imageInput = root.querySelector('[data-support-image]');
  var sendBtn = root.querySelector('[data-support-send]');
  var noticeEl = root.querySelector('[data-support-notice]');
  var confirmEl = document.querySelector('[data-support-confirm]');

  var isAuth = root.dataset.auth === '1';
  var lastCount = -1;
  var sending = false;
  var pendingText = '';
  var pendingFile = null;

  var senderLabels = {
    user: 'شما',
    admin: 'تیم پشتیبانی',
  };

  function showNotice(text) {
    if (!noticeEl) return;
    noticeEl.hidden = false;
    noticeEl.textContent = text;
  }

  function buildBubble(message) {
    var sender = message.sender || 'admin';
    var bubble = document.createElement('div');
    bubble.className = 'support-bubble support-bubble--' + sender;

    var metaEl = document.createElement('span');
    metaEl.className = 'support-bubble__meta';
    metaEl.textContent = message.sender_label || senderLabels[sender] || 'تیم پشتیبانی';
    bubble.appendChild(metaEl);

    if (message.body) {
      var body = document.createElement('p');
      body.textContent = message.body;
      bubble.appendChild(body);
    }

    if (message.image_url) {
      var link = document.createElement('a');
      link.href = message.image_url;
      link.target = '_blank';
      link.rel = 'noopener';
      link.className = 'support-bubble__image';

      var image = document.createElement('img');
      image.src = message.image_url;
      image.alt = 'تصویر پیام';
      link.appendChild(image);
      bubble.appendChild(link);
    }

    var time = document.createElement('time');
    time.textContent = message.time || '';
    bubble.appendChild(time);

    return bubble;
  }

  function renderMessages(list) {
    if (lastCount === list.length) return;
    lastCount = list.length;
    messagesEl.textContent = '';

    if (!list.length) {
      var empty = document.createElement('div');
      empty.className = 'support-chat-empty';
      var hello = document.createElement('p');
      hello.textContent = 'سلام! 👋 چطور می‌توانیم کمکتان کنیم؟';
      var hint = document.createElement('p');
      hint.textContent = 'پیام خود را بنویسید تا تیم پشتیبانی پاسخ دهد.';
      empty.appendChild(hello);
      empty.appendChild(hint);
      messagesEl.appendChild(empty);
      return;
    }

    list.forEach(function (message) {
      messagesEl.appendChild(buildBubble(message));
    });

    messagesEl.scrollTop = messagesEl.scrollHeight;
  }

  function loadMessages() {
    return fetch(root.dataset.messagesUrl, {
      headers: { Accept: 'application/json' },
      credentials: 'same-origin',
    })
      .then(function (response) {
        return response.ok ? response.json() : null;
      })
      .then(function (data) {
        if (!data) return;
        renderMessages(data.messages || []);
      })
      .catch(function () {});
  }

  function errorText(data) {
    if (data && data.errors) {
      var keys = Object.keys(data.errors);
      if (keys.length && data.errors[keys[0]] && data.errors[keys[0]][0]) {
        return data.errors[keys[0]][0];
      }
    }
    return (data && data.message) || 'پیام ارسال نشد.';
  }

  function sendMessage(text, file) {
    sending = true;
    sendBtn.disabled = true;
    input.value = '';
    if (imageInput) imageInput.value = '';
    if (noticeEl) noticeEl.hidden = true;

    var payload = new FormData();
    if (text) payload.append('message', text);
    if (file) payload.append('image', file);

    fetch(root.dataset.storeUrl, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        Accept: 'application/json',
        'X-CSRF-TOKEN': csrf,
      },
      body: payload,
    })
      .then(function (response) {
        return response.json().then(function (data) {
          return { ok: response.ok, data: data };
        });
      })
      .then(function (result) {
        sending = false;
        sendBtn.disabled = false;

        if (!result.ok) {
          showNotice(errorText(result.data));
          input.value = text;
          return;
        }

        lastCount = -1;
        renderMessages(result.data.messages || []);
        input.focus();
      })
      .catch(function () {
        sending = false;
        sendBtn.disabled = false;
        showNotice('ارتباط برقرار نشد. دوباره تلاش کنید.');
      });
  }

  function openConfirm(text, file) {
    if (!confirmEl) {
      sendMessage(text, file);
      return;
    }
    pendingText = text;
    pendingFile = file;
    confirmEl.hidden = false;
    var okBtn = confirmEl.querySelector('[data-support-confirm-ok]');
    if (okBtn) okBtn.focus();
  }

  function closeConfirm() {
    if (!confirmEl) return;
    confirmEl.hidden = true;
    pendingText = '';
    pendingFile = null;
  }

  if (confirmEl) {
    var confirmOk = confirmEl.querySelector('[data-support-confirm-ok]');
    if (confirmOk) {
      confirmOk.addEventListener('click', function () {
        var text = pendingText;
        var file = pendingFile;
        closeConfirm();
        if (text || file) sendMessage(text, file);
      });
    }

    confirmEl.querySelectorAll('[data-support-confirm-cancel]').forEach(function (element) {
      element.addEventListener('click', function () {
        closeConfirm();
        if (input) input.focus();
      });
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !confirmEl.hidden) {
        closeConfirm();
        if (input) input.focus();
      }
    });
  }

  if (form) {
    form.addEventListener('submit', function (event) {
      event.preventDefault();

      if (!isAuth) return;

      var text = input.value.trim();
      var file = imageInput && imageInput.files.length ? imageInput.files[0] : null;

      if ((!text && !file) || sending) return;

      openConfirm(text, file);
    });
  }

  if (input) {
    input.addEventListener('keydown', function (event) {
      if (event.key === 'Enter' && !event.shiftKey) {
        event.preventDefault();
        if (form) form.requestSubmit();
      }
    });
  }

  loadMessages();
  setInterval(loadMessages, 5000);
})();
