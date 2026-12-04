(function () {
  var form = document.getElementById('taskForm');
  if (!form) return;

  var TF = window.TaskFlow;
  var storeUrl = form.getAttribute('data-store-url');

  var modalTitle = document.getElementById('taskModalTitle');
  var submitBtn = document.getElementById('taskSubmit');
  var methodInput = document.getElementById('taskMethod');
  var modeInput = document.getElementById('taskMode');
  var editIdInput = document.getElementById('taskEditId');

  var fTitle = document.getElementById('taskTitle');
  var fDescription = document.getElementById('taskDescription');
  var fCategory = document.getElementById('taskCategory');
  var fStatus = document.getElementById('taskStatus');
  var fDue = document.getElementById('taskDue');

  var deleteForm = document.getElementById('deleteForm');
  var deleteName = document.getElementById('deleteName');

  var DEFAULTS = {
    title: '',
    description: '',
    category: '',
    priority: 'medium',
    status: 'todo',
    due: ''
  };

  function clearErrors() {
    form.querySelectorAll('.field-error').forEach(function (el) { el.remove(); });
    form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
  }

  function setPriority(value) {
    var radio = form.querySelector('input[name="priority"][value="' + value + '"]');
    if (radio) radio.checked = true;
  }

  function fill(values) {
    fTitle.value = values.title;
    fDescription.value = values.description;
    fCategory.value = values.category || '';
    fStatus.value = values.status;
    fDue.value = values.due;
    setPriority(values.priority);
  }

  function prepare(mode, id, updateUrl) {
    if (mode === 'edit') {
      modalTitle.textContent = 'Edit task';
      submitBtn.textContent = 'Save changes';
      form.action = updateUrl;
      methodInput.disabled = false;
      modeInput.value = 'edit';
      editIdInput.value = id;
    } else {
      modalTitle.textContent = 'New task';
      submitBtn.textContent = 'Create task';
      form.action = storeUrl;
      methodInput.disabled = true;
      modeInput.value = 'create';
      editIdInput.value = '';
    }
  }

  document.addEventListener('click', function (e) {
    // Create
    if (e.target.closest('[data-task-create]')) {
      clearErrors();
      prepare('create');
      fill(DEFAULTS);
      TF.modal.open('taskModal');
      return;
    }

    // Edit
    var edit = e.target.closest('[data-task-edit]');
    if (edit) {
      var d = edit.dataset;
      clearErrors();
      prepare('edit', d.id, d.url);
      fill({
        title: d.title,
        description: d.description,
        category: d.category,
        priority: d.priority,
        status: d.status,
        due: d.due
      });
      TF.modal.open('taskModal');
      return;
    }

    // Delete
    var del = e.target.closest('[data-task-delete]');
    if (del && deleteForm) {
      deleteForm.action = del.dataset.url;
      deleteName.textContent = del.dataset.title;
      TF.modal.open('deleteModal');
    }
  });

  form.addEventListener('submit', function () {
    submitBtn.classList.add('is-loading');
  });

  // Validation fail aana, modal thirumba open (old input already form-la irukku)
  var reopen = TF.reopenTask;
  if (reopen) {
    prepare(reopen.mode, reopen.id, reopen.url);
    TF.modal.open('taskModal');
  }
  // "/tasks#new" illa "/tasks#new-in_progress" (Dashboard / Board-la irundhu)
  var hashMatch = window.location.hash.match(/^#new(?:-(todo|in_progress|done))?$/);
  if (hashMatch && !TF.reopenTask) {
    clearErrors();
    prepare('create');
    fill(DEFAULTS);
    if (hashMatch[1]) fStatus.value = hashMatch[1];
    TF.modal.open('taskModal');
    history.replaceState(null, '', window.location.pathname + window.location.search);
  }
})();