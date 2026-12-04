(function () {
  var form = document.getElementById('categoryForm');
  if (!form) return;

  var TF = window.TaskFlow;
  var title = document.getElementById('categoryModalTitle');
  var submitBtn = document.getElementById('categorySubmit');
  var methodInput = document.getElementById('categoryMethod');
  var modeInput = document.getElementById('categoryMode');
  var editIdInput = document.getElementById('categoryEditId');
  var nameInput = document.getElementById('categoryName');
  var chip = document.getElementById('catChip');
  var chipName = document.getElementById('catChipName');
  var storeUrl = form.getAttribute('data-store-url');
  var defaultColor = form.querySelector('input[name="color"]').value;

  var deleteForm = document.getElementById('deleteForm');
  var deleteName = document.getElementById('deleteName');

  function clearErrors() {
    form.querySelectorAll('.field-error').forEach(function (el) { el.remove(); });
    nameInput.classList.remove('is-invalid');
  }

  function setColor(hex) {
    var radio = form.querySelector('input[name="color"][value="' + hex + '"]');
    if (radio) radio.checked = true;
  }

  function updatePreview() {
    var checked = form.querySelector('input[name="color"]:checked');
    chip.style.setProperty('--cat', checked ? checked.value : defaultColor);
    chipName.textContent = nameInput.value.trim() || 'Category name';
  }

  function prepare(mode, id, updateUrl) {
    if (mode === 'edit') {
      title.textContent = 'Edit category';
      submitBtn.textContent = 'Save changes';
      form.action = updateUrl;
      methodInput.disabled = false;      // _method=PUT anuppum
      modeInput.value = 'edit';
      editIdInput.value = id;
    } else {
      title.textContent = 'New category';
      submitBtn.textContent = 'Create category';
      form.action = storeUrl;
      methodInput.disabled = true;       // normal POST
      modeInput.value = 'create';
      editIdInput.value = '';
    }
  }

  document.addEventListener('click', function (e) {
    // Create
    if (e.target.closest('[data-category-create]')) {
      clearErrors();
      prepare('create');
      nameInput.value = '';
      setColor(defaultColor);
      updatePreview();
      TF.modal.open('categoryModal');
      return;
    }

    // Edit
    var edit = e.target.closest('[data-category-edit]');
    if (edit) {
      clearErrors();
      prepare('edit', edit.dataset.id, edit.dataset.url);
      nameInput.value = edit.dataset.name;
      setColor(edit.dataset.color);
      updatePreview();
      TF.modal.open('categoryModal');
      return;
    }

    // Delete
    var del = e.target.closest('[data-category-delete]');
    if (del && deleteForm) {
      deleteForm.action = del.dataset.url;
      deleteName.textContent = del.dataset.name;
      TF.modal.open('deleteModal');
    }
  });

  // Live preview
  form.addEventListener('input', updatePreview);

  // Loading state
  form.addEventListener('submit', function () {
    submitBtn.classList.add('is-loading');
  });

  // Validation fail aana, modal-ah thirumba open
  var reopen = TF.reopenCategory;
  if (reopen) {
    prepare(reopen.mode, reopen.id, reopen.url);
    updatePreview();
    TF.modal.open('categoryModal');
  } else {
    updatePreview();
  }
})();