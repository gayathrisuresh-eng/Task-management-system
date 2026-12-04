(function () {
  var TF = (window.TaskFlow = window.TaskFlow || {});

  function getContainer() {
    var c = document.getElementById('toastContainer');
    if (!c) {
      c = document.createElement('div');
      c.id = 'toastContainer';
      c.className = 'toast-container';
      document.body.appendChild(c);
    }
    return c;
  }

  function remove(toast) {
    toast.classList.add('leaving');
    setTimeout(function () { toast.remove(); }, 300);
  }

  /**
   * TaskFlow.toast('Message', 'success' | 'error', durationMs, { label: 'Undo', onClick: fn })
   */
  TF.toast = function (message, type, duration, action) {
    type = type || 'success';
    duration = duration || 3500;

    var toast = document.createElement('div');
    toast.className = 'toast ' + (type === 'error' ? 'error' : '');
    toast.setAttribute('role', 'status');

    var icon = document.createElement('span');
    icon.className = 'toast-icon';
    icon.textContent = type === 'error' ? '!' : '\u2713';

    var text = document.createElement('span');
    text.textContent = message;

    toast.appendChild(icon);
    toast.appendChild(text);

    if (action && action.label && typeof action.onClick === 'function') {
      var act = document.createElement('button');
      act.type = 'button';
      act.className = 'toast-action';
      act.textContent = action.label;
      act.addEventListener('click', function () {
        remove(toast);
        action.onClick();
      });
      toast.appendChild(act);
    }

    var close = document.createElement('button');
    close.className = 'toast-close';
    close.type = 'button';
    close.setAttribute('aria-label', 'Close');
    close.innerHTML = '&times;';
    close.addEventListener('click', function () { remove(toast); });
    toast.appendChild(close);

    getContainer().appendChild(toast);
    setTimeout(function () { remove(toast); }, duration);
  };

  document.addEventListener('DOMContentLoaded', function () {
    var flash = document.getElementById('flashData');
    if (!flash) return;

    if (flash.dataset.success) TF.toast(flash.dataset.success, 'success');
    if (flash.dataset.error) TF.toast(flash.dataset.error, 'error');
  });
})();