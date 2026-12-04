(function () {
  function isTyping(el) {
    if (!el) return false;
    var tag = el.tagName;
    return tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || el.isContentEditable;
  }

  document.addEventListener('keydown', function (e) {
    if (e.ctrlKey || e.metaKey || e.altKey || e.shiftKey) return;
    if (isTyping(e.target)) return;
    if (document.querySelector('.modal.open')) return;

    var key = e.key.toLowerCase();

    if (key === 'n') {
      e.preventDefault();
      var create = document.querySelector('[data-task-create]');
      if (create) {
        create.click();
      } else {
        var meta = document.querySelector('meta[name="tasks-url"]');
        if (meta) window.location.href = meta.getAttribute('content') + '#new';
      }
    } else if (key === '/') {
      var search =
        document.querySelector('#filterForm input[name="search"]') ||
        document.querySelector('.search-box input');
      if (search) {
        e.preventDefault();
        search.focus();
        search.select();
      }
    } else if (key === 't') {
      var toggleBtn = document.getElementById('themeToggle');
      if (toggleBtn) toggleBtn.click();
    }
  });
})();