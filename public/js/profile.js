(function () {
  var TF = window.TaskFlow;
  if (!TF || !TF.modal) return;

  // Delete modal validation fail aana thirumba open
  if (TF.reopenProfileModal) TF.modal.open(TF.reopenProfileModal);
})();