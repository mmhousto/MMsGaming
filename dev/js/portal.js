/* Developer portal helpers: the order form's service picker, the
   authenticator QR code (settings) and the "Copy prompt" button (admin). */
(function () {
  'use strict';

  // New order: adjust the date and notes fields to the chosen service.
  var form = document.querySelector('form[action="order-new.php"]');
  if (form) {
    var $ = function (sel) { return form.querySelector(sel); };
    var submit = $('[data-submit-label]');
    var update = function () {
      var picked = form.querySelector('input[name="service"]:checked');
      if (!picked) return;
      var dates = picked.getAttribute('data-dates');
      var quote = picked.getAttribute('data-quote') === '1';
      var needs = ' ' + (picked.getAttribute('data-needs') || '') + ' ';
      var cut = picked.value === 'trailer-cut';
      var page = picked.value === 'showcase-page';
      $('[data-date-name]').textContent = picked.getAttribute('data-date-label');
      $('[data-date-hint]').textContent = {
        week: 'One post a day for 7 days from this date (America/Chicago time).',
        month: 'One post a day for 30 days from this date (America/Chicago time).',
        delivery: 'When you’d like the finished work (at least 3 days away).',
        target: 'Optional: when you need it done or launch.'
      }[dates] || (page
        ? 'The day your page goes live on mms-gaming.com (America/Chicago time).'
        : 'The day your posts go live (America/Chicago time).');
      $('[data-store-hint]').textContent = needs.indexOf(' store ') >= 0
        ? 'Required: your Steam, itch.io or other store page.'
        : 'Steam, itch.io, App Store, Google Play… Optional';
      $('[data-kit-hint]').textContent = needs.indexOf(' kit ') >= 0
        ? 'A press kit page, Google Drive, Dropbox…'
        : 'Optional: a press kit page, Google Drive, Dropbox…';
      $('[data-trailer-label]').textContent = cut ? 'Footage or trailers to cut from' : 'Gameplay trailers';
      $('[data-trailer-hint]').textContent = needs.indexOf(' trailer ') >= 0
        ? 'YouTube, Vimeo, Steam or Google Drive links. Up to 3'
        : 'Optional: YouTube, Vimeo or Steam links. Up to 3';
      $('[data-details-label]').textContent = quote ? 'What do you need?' : (picked.value === 'press-kit-lite' ? 'About your game' : 'Notes for us');
      $('[data-details-hint]').textContent = quote
        ? 'Platforms, features, deadlines, budget… the more we know, the better the quote.'
        : (picked.value === 'press-kit-lite'
          ? 'Description, release date, platforms, price, genre, features and where to find screenshots.'
          : (page
            ? 'Other stores or sites where your game can be played or bought (one per line), your social links, and anything to mention or avoid.'
            : 'Optional: anything to mention or avoid, your X handle, hashtags…'));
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
