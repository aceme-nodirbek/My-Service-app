(function () {
  'use strict';

  var header = document.getElementById('site-header');
  var toggle = document.querySelector('[data-nav-toggle]');

  if (header && toggle) {
    var toggleLabel = toggle.querySelector('.sr-only');

    var setNavState = function (open) {
      header.classList.toggle('is-open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (toggleLabel) {
        toggleLabel.textContent = open ? 'Menyuni yopish' : 'Menyuni ochish';
      }
    };

    toggle.addEventListener('click', function () {
      setNavState(!header.classList.contains('is-open'));
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && header.classList.contains('is-open')) {
        setNavState(false);
        toggle.focus();
      }
    });
  }

  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      var message = form.getAttribute('data-confirm');
      if (message && !window.confirm(message)) {
        event.preventDefault();
      }
    });
  });
})();
