(function () {
  var TF = (window.TaskFlow = window.TaskFlow || {});

  function csrf() {
    var meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
  }

  TF.api = function (url, options) {
    options = options || {};

    var headers = {
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': csrf()
    };

    var body = options.body;
    if (body && !(body instanceof FormData)) {
      headers['Content-Type'] = 'application/json';
      body = JSON.stringify(body);
    }

    return fetch(url, {
      method: options.method || 'GET',
      headers: headers,
      body: body,
      credentials: 'same-origin'
    }).then(function (res) {
      return res.json().catch(function () { return {}; }).then(function (data) {
        if (!res.ok) {
          var err = new Error(data.message || 'Request failed');
          err.status = res.status;
          err.data = data;
          throw err;
        }
        return data;
      });
    });
  };

  TF.errorMessage = function (err) {
    if (!err || !err.status) return 'Network problem. Internet check pannunga.';
    if (err.status === 401) return 'Login session mudinjiduchu. Marubadi login pannunga.';
    if (err.status === 403) return 'Idhu panna ungalukku permission illa.';
    if (err.status === 404) return 'Task kidaikkala.';
    if (err.status === 419) return 'Session expire aayiduchu. Page refresh pannunga.';
    if (err.status === 422 && err.data && err.data.errors) {
      var first = Object.keys(err.data.errors)[0];
      if (first) return err.data.errors[first][0];
    }
    return 'Edhoo thappu nadandhuduchu. Marubadi try pannunga.';
  };
})();