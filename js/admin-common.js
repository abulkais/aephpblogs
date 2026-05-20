(function () {
  var logoutLink = document.getElementById('admin-logout-link');
  if (logoutLink) {
    logoutLink.addEventListener('click', function (e) {
      e.preventDefault();
      if (window.confirm('Are you sure you want to log out?')) {
        window.location.href = (window.BASE_PATH || '') + '/admin/logout.php';
      }
    });
  }
})();
