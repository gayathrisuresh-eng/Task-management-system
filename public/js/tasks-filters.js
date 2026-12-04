(function () {
  var form = document.getElementById('filterForm');
  if (!form) return;

  var search = form.querySelector('input[name="search"]');
  var timer = null;
  var FOCUS_KEY = 'tf-search-focus';

  // Empty fields submit aagaama disable
  function cleanup() {
    form.querySelectorAll('input[name], select[name]').forEach(function (el) {
      if (el.value === '') el.disabled = true;
    });
  }

  function go() {
    cleanup();
    form.submit();
  }

  // Enter key
  form.addEventListener('submit', cleanup);

  // 1. Selects
  form.querySelectorAll('[data-autosubmit]').forEach(function (el) {
    el.addEventListener('change', go);
  });

  // 2. Search debounce
  if (search) {
    search.addEventListener('input', function () {
      clearTimeout(timer);
      try { sessionStorage.setItem(FOCUS_KEY, '1'); } catch (e) {}
      timer = setTimeout(go, 450);
    });

    // 3. Search-ku piragu focus thirumba
    var shouldFocus = false;
    try {
      shouldFocus = sessionStorage.getItem(FOCUS_KEY) === '1';
      sessionStorage.removeItem(FOCUS_KEY);
    } catch (e) {}

    if (shouldFocus) {
      search.focus();
      var len = search.value.length;
      search.setSelectionRange(len, len);
    }
  }

  // Back button-la vandha, disabled fields thirumba enable
  window.addEventListener('pageshow', function () {
    form.querySelectorAll('[disabled]').forEach(function (el) { el.disabled = false; });
  });
})();