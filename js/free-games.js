// Free Games pages (templates/free-games-page.php): search, sorting, and
// showing long lists a part at a time. Without JavaScript every game is listed.
(function () {
  'use strict';
  var PAGE_SIZE = 30;
  var grid = document.getElementById('fg-grid');
  var search = document.getElementById('fg-search');
  var sort = document.getElementById('fg-sort');
  var status = document.getElementById('fg-status');
  var more = document.getElementById('fg-more');

  var games = Array.prototype.map.call(grid.children, function (item) {
    return {
      item: item,
      name: item.querySelector('.fg-name').textContent,
      text: item.textContent.toLowerCase()
    };
  });
  if (!games.length) return;
  var byName = games.slice().sort(function (a, b) {
    return a.name.localeCompare(b.name, 'en', { numeric: true });
  });
  var limit = PAGE_SIZE;

  function show() {
    var words = search.value.toLowerCase().split(/\s+/).filter(Boolean);
    var found = 0;
    (sort.value === 'name' ? byName : games).forEach(function (game) {
      var match = words.every(function (word) { return game.text.indexOf(word) !== -1; });
      if (match) found++;
      game.item.hidden = !match || found > limit;
      grid.appendChild(game.item);
    });
    more.hidden = found <= limit;
    if (!words.length) status.textContent = '';
    else if (!found) status.textContent = 'No games match your search.';
    else status.textContent = found + (found === 1 ? ' game found.' : ' games found.');
  }

  function restart() { limit = PAGE_SIZE; show(); }
  search.addEventListener('input', restart);
  sort.addEventListener('change', restart);
  more.addEventListener('click', function () {
    var firstNew = grid.querySelectorAll('.fg-item:not([hidden])').length;
    limit += PAGE_SIZE;
    show();
    // Keep keyboard users where the new games start.
    grid.querySelectorAll('.fg-item:not([hidden]) .fg-card')[firstNew].focus();
  });

  document.getElementById('fg-tools').hidden = false;
  show();
})();

// The small-screen menu button (templates/menu.php).
function myFunction() {
  document.getElementById('myTopnav').classList.toggle('responsive');
}
