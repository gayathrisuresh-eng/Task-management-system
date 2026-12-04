(function () {
  var TF = window.TaskFlow;
  var list = document.querySelector('.task-rows');
  if (!list || !TF || !TF.api) return;

  var CHECK_ICON = '<svg class="icon" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>';
  var BADGE_CLASSES = ['badge-neutral', 'badge-info', 'badge-success'];

  function setDone(row, done) {
    var btn = row.querySelector('.task-check-btn');
    row.classList.toggle('is-done', done);
    btn.classList.toggle('done', done);
    btn.innerHTML = done ? CHECK_ICON : '';
  }

  function setBadge(row, label, badgeClass) {
    var badge = row.querySelector('[data-status-badge]');
    if (!badge) return;
    BADGE_CLASSES.forEach(function (c) { badge.classList.remove(c); });
    badge.classList.add(badgeClass);
    badge.textContent = label;
  }

  function setOverdue(row, overdue) {
    var due = row.querySelector('[data-due]');
    if (due) due.classList.toggle('overdue', overdue);

    var chip = row.querySelector('[data-overdue-badge]');
    if (chip) chip.hidden = !overdue;
  }

  function applyServer(row, task) {
    setDone(row, task.is_done);
    setBadge(row, task.status_label, task.status_badge);
    setOverdue(row, task.is_overdue);

    var edit = row.querySelector('[data-task-edit]');
    if (edit) edit.dataset.status = task.status;
  }

  function updateStats(stats) {
    document.querySelectorAll('[data-stat="open"]').forEach(function (el) { el.textContent = stats.open; });
    document.querySelectorAll('[data-stat="done"]').forEach(function (el) { el.textContent = stats.done; });

    ['all', 'todo', 'in_progress', 'done'].forEach(function (key) {
      document.querySelectorAll('[data-tab-count="' + key + '"]').forEach(function (el) {
        el.textContent = stats[key];
      });
    });
  }

  // Active filter-ku match aagala na row-ah remove pannum
  function leaveIfFiltered(row, task) {
    var statusFilter = list.dataset.statusFilter || '';
    var dueFilter = list.dataset.dueFilter || '';

    var gone =
      (statusFilter !== '' && statusFilter !== task.status) ||
      (task.is_done && (dueFilter === 'overdue' || dueFilter === 'week'));

    if (!gone) return;

    row.classList.add('is-leaving');
    setTimeout(function () {
      row.remove();
      if (!list.querySelector('.task-row')) window.location.reload();
    }, 300);
  }

  function toggle(form) {
    var row = form.closest('.task-row');
    if (!row || row.dataset.busy === '1') return;
    row.dataset.busy = '1';

    var btn = row.querySelector('.task-check-btn');
    var badge = row.querySelector('[data-status-badge]');
    var before = {
      done: row.classList.contains('is-done'),
      label: badge ? badge.textContent : '',
      cls: badge ? badge.className : ''
    };

    // Optimistic update
    var willBeDone = !before.done;
    setDone(row, willBeDone);
    setBadge(row, willBeDone ? 'Done' : 'To Do', willBeDone ? 'badge-success' : 'badge-neutral');
    btn.classList.add('is-busy');

    TF.api(form.action, { method: 'PATCH' })
      .then(function (data) {
        applyServer(row, data.task);
        updateStats(data.stats);
        leaveIfFiltered(row, data.task);

        TF.toast(data.message, 'success', 5000, {
          label: 'Undo',
          onClick: function () {
            if (document.body.contains(form)) {
              toggle(form);
            } else {
              TF.api(form.action, { method: 'PATCH' })
                .then(function () { window.location.reload(); })
                .catch(function (err) { TF.toast(TF.errorMessage(err), 'error'); });
            }
          }
        });
      })
      .catch(function (err) {
        // Rollback
        setDone(row, before.done);
        if (badge) {
          badge.className = before.cls;
          badge.textContent = before.label;
        }
        TF.toast(TF.errorMessage(err), 'error');
      })
      .finally(function () {
        row.dataset.busy = '0';
        btn.classList.remove('is-busy');
      });
  }

  // Event delegation: rows dynamic-ah maarinaalum work aagum
  list.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form.matches || !form.matches('[data-toggle-form]')) return;
    e.preventDefault();
    toggle(form);
  });
})();