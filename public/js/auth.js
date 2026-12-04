(function () {
  // 1. Show / hide password
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = document.getElementById(btn.getAttribute('data-toggle-password'));
      if (!input) return;

      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.classList.toggle('active', show);
      btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
  });

  // 2. Password strength meter
  var pw = document.getElementById('password');
  var meter = document.getElementById('strength');
  var strengthText = document.getElementById('strengthText');

  function evaluate(value) {
    if (!value) return -1;
    if (value.length < 8) return 0;

    var score = 1;
    if (/[a-z]/.test(value) && /[A-Z]/.test(value)) score++;
    if (/\d/.test(value)) score++;
    if (/[^A-Za-z0-9]/.test(value)) score++;
    return score; // 1 to 4
  }

  if (pw && meter) {
    var labels = ['Too short (min 8)', 'Weak', 'Fair', 'Good', 'Strong'];

    pw.addEventListener('input', function () {
      var level = evaluate(pw.value);
      if (level < 0) {
        meter.removeAttribute('data-level');
        strengthText.textContent = '';
      } else {
        meter.setAttribute('data-level', level);
        strengthText.textContent = labels[level];
      }
    });
  }

  // 3. Confirm password live match
  var pw2 = document.getElementById('password_confirmation');
  var hint = document.getElementById('matchHint');

  function checkMatch() {
    if (!pw2 || !hint) return;
    if (!pw2.value) {
      hint.textContent = '';
      hint.className = 'match-hint';
      return;
    }
    var ok = pw.value === pw2.value;
    hint.textContent = ok ? 'Passwords match \u2713' : 'Passwords match aagala';
    hint.className = 'match-hint ' + (ok ? 'ok' : 'bad');
  }

  if (pw && pw2) {
    pw.addEventListener('input', checkMatch);
    pw2.addEventListener('input', checkMatch);
  }

  // 4. Loading state on submit
  document.querySelectorAll('form.auth-form').forEach(function (form) {
    form.addEventListener('submit', function () {
      var btn = form.querySelector('button[type="submit"]');
      if (!btn || !btn.dataset.loading) return;
      btn.classList.add('is-loading');
      btn.textContent = btn.dataset.loading;
    });
  });
})();