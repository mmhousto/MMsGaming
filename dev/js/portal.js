/* Developer portal helpers: the order form's service picker, the
   authenticator QR code (settings) and the "Copy prompt" button (admin). */
(function () {
  'use strict';

  // New order: adjust the date and notes fields to the chosen service.
  var form = document.querySelector('form[action="order-new.php"]');
  if (form) {
    var dateLabel = form.querySelector('[data-date-label]');
    var dateHint = form.querySelector('[data-date-hint]');
    var detailsLabel = form.querySelector('[data-details-label]');
    var detailsHint = form.querySelector('[data-details-hint]');
    var submit = form.querySelector('[data-submit-label]');
    var update = function () {
      var picked = form.querySelector('input[name="service"]:checked');
      if (!picked) return;
      var dates = picked.getAttribute('data-dates');
      var quote = picked.getAttribute('data-quote') === '1';
      if (dates === 'week') {
        dateLabel.textContent = 'First day of your week';
        dateHint.textContent = 'One post a day for 7 days from this date (America/Chicago time).';
      } else if (dates === 'target') {
        dateLabel.textContent = 'Target date';
        dateHint.textContent = 'Optional: when you need it done or launch.';
      } else {
        dateLabel.textContent = 'Go-live date';
        dateHint.textContent = 'The day your post goes live (America/Chicago time).';
      }
      detailsLabel.textContent = quote ? 'What do you need?' : 'Notes for us';
      detailsHint.textContent = quote
        ? 'Platforms, features, deadlines, budget… the more we know, the better the quote.'
        : 'Optional: anything to mention or avoid, your X handle, hashtags…';
      submit.textContent = quote ? 'Request a quote' : 'Continue to payment';
    };
    form.addEventListener('change', function (e) {
      if (e.target && e.target.name === 'service') update();
    });
    update();
  }

  // Settings: draw the authenticator QR code.
  var qr = document.querySelector('[data-qr]');
  if (qr && typeof window.qrcode === 'function') {
    var code = window.qrcode(0, 'M');
    code.addData(qr.getAttribute('data-qr'));
    code.make();
    qr.innerHTML = code.createSvgTag({ cellSize: 4, margin: 2, scalable: true });
  }

  // Admin: copy the Claude prompt.
  document.querySelectorAll('[data-copy]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var target = document.querySelector(btn.getAttribute('data-copy'));
      if (!target || !navigator.clipboard) return;
      navigator.clipboard.writeText(target.textContent).then(function () {
        var label = btn.textContent;
        btn.textContent = 'Copied';
        setTimeout(function () { btn.textContent = label; }, 1800);
      });
    });
  });
})();
