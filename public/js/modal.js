(function () {
  var TF = (window.TaskFlow = window.TaskFlow || {});
  var lastFocused = null;

  function open(id) {
    var modal = document.getElementById(id);
    if (!modal) return;

    lastFocused = document.activeElement;
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('modal-open');

    var auto = modal.querySelector('[data-autofocus]');
    if (auto) setTimeout(function () { auto.focus(); }, 60);
  }

  function close(modal) {
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');

    if (!document.querySelector('.modal.open')) {
      document.body.classList.remove('modal-open');
    }
    if (lastFocused && lastFocused.focus) lastFocused.focus();
  }

  function closeAll() {
    document.querySelectorAll('.modal.open').forEach(close);
  }

  TF.modal = { open: open, close: close, closeAll: closeAll };

  // Generic triggers
  document.addEventListener('click', function (e) {
    var opener = e.target.closest('[data-modal-open]');
    if (opener) {
      open(opener.getAttribute('data-modal-open'));
      return;
    }

    var closer = e.target.closest('[data-modal-close]');
    if (closer) {
      var modal = closer.closest('.modal');
      if (modal) close(modal);
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeAll();
  });
})();