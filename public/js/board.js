(function () {
  var TF = window.TaskFlow;
  var board = document.getElementById('board');
  if (!board || !TF || !TF.api) return;

  var dragged = null;

  function colOf(el) { return el.closest('.board-col'); }

  function adjustCount(col, delta) {
    var list = col.querySelector('.board-list');
    var total = Math.max(0, parseInt(list.dataset.total || '0', 10) + delta);
    list.dataset.total = String(total);

    var badge = col.querySelector('[data-col-count]');
    if (badge) badge.textContent = total;
  }

  function syncEmpty() {
    board.querySelectorAll('.board-col').forEach(function (col) {
      var empty = col.querySelector('.board-empty');
      if (empty) empty.hidden = col.querySelector('.board-card') !== null;
    });
  }

  function clearHighlights() {
    board.querySelectorAll('.drop-target').forEach(function (el) { el.classList.remove('drop-target'); });
  }

  function applyServer(card, task) {
    card.classList.toggle('is-done', task.is_done);
    var due = card.querySelector('[data-due]');
    if (due) due.classList.toggle('overdue', task.is_overdue);
  }

  function move(card, newStatus) {
    var from = colOf(card);
    var to = board.querySelector('.board-col[data-status="' + newStatus + '"]');
    if (!from || !to || from === to || card.dataset.busy === '1') return;
    card.dataset.busy = '1';

    var oldStatus = from.dataset.status;
    var nextSibling = card.nextElementSibling; // rollback position

    // Optimistic move
    to.querySelector('.board-list').prepend(card);
    card.classList.toggle('is-done', newStatus === 'done');
    adjustCount(from, -1);
    adjustCount(to, +1);
    syncEmpty();

    TF.api(card.dataset.url, { method: 'PATCH', body: { status: newStatus } })
      .then(function (data) {
        applyServer(card, data.task);
        TF.toast(data.message, 'success', 4500, {
          label: 'Undo',
          onClick: function () { move(card, oldStatus); }
        });
      })
      .catch(function (err) {
        // Rollback
        from.querySelector('.board-list').insertBefore(card, nextSibling);
        card.classList.toggle('is-done', oldStatus === 'done');
        adjustCount(from, +1);
        adjustCount(to, -1);
        syncEmpty();
        TF.toast(TF.errorMessage(err), 'error');
      })
      .finally(function () {
        card.dataset.busy = '0';
      });
  }

  /* ---------- Drag and drop ---------- */
  board.addEventListener('dragstart', function (e) {
    var card = e.target.closest ? e.target.closest('.board-card') : null;
    if (!card) return;

    dragged = card;
    card.classList.add('dragging');
    e.dataTransfer.effectAllowed = 'move';
    e.dataTransfer.setData('text/plain', card.dataset.id); // Firefox-ku venum
  });

  board.addEventListener('dragend', function () {
    if (dragged) dragged.classList.remove('dragging');
    dragged = null;
    clearHighlights();
  });

  board.addEventListener('dragover', function (e) {
    var col = e.target.closest('.board-col');
    if (!col || !dragged) return;

    e.preventDefault(); // idhu illana drop allow aagaadhu
    e.dataTransfer.dropEffect = 'move';

    if (!col.classList.contains('drop-target')) {
      clearHighlights();
      col.classList.add('drop-target');
    }
  });

  board.addEventListener('dragleave', function (e) {
    var col = e.target.closest('.board-col');
    if (col && !col.contains(e.relatedTarget)) col.classList.remove('drop-target');
  });

  board.addEventListener('drop', function (e) {
    var col = e.target.closest('.board-col');
    if (!col || !dragged) return;

    e.preventDefault();
    clearHighlights();
    move(dragged, col.dataset.status);
  });

  /* ---------- Touch / keyboard fallback ---------- */
  board.addEventListener('change', function (e) {
    var select = e.target.closest ? e.target.closest('.move-select') : null;
    if (!select) return;

    var card = select.closest('.board-card');
    var value = select.value;
    select.value = '';
    if (card && value) move(card, value);
  });

  /* ---------- Category filter ---------- */
  var filter = document.getElementById('boardFilter');
  if (filter) {
    filter.querySelectorAll('[data-autosubmit]').forEach(function (el) {
      el.addEventListener('change', function () {
        if (el.value === '') el.disabled = true; // clean URL
        filter.submit();
      });
    });
  }
})();