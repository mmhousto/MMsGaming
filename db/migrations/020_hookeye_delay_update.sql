/*
 * 020: Hookeye was delayed after the December indie preview went live.
 * Its Steam page now lists Q1 2027. This updates that post's text in place,
 * so its posted date does not change. Safe to run more than once.
 * Run in phpMyAdmin (SQL tab) after merging.
 */
UPDATE posts SET content = REPLACE(content, '<li><a href="#hookeye">Hookeye</a>: December (demo available)</li>', '<li><a href="#hookeye">Hookeye</a>: delayed to Q1 2027 (demo available)</li>')
WHERE href = 'Indie-Games-December-2026.php';

UPDATE posts SET content = REPLACE(content, '<li><strong>Release:</strong> December (exact date to be announced)</li>', '<li><strong>Release:</strong> Delayed to Q1 2027</li>')
WHERE href = 'Indie-Games-December-2026.php';

UPDATE posts SET content = REPLACE(content, 'the free demo is a great way to see if you have the nerve for it.</p>', 'the free demo is a great way to see if you have the nerve for it.</p>\n<div class="post-tip"><p><strong>Update:</strong> Hookeye has been delayed since we published this article. Its Steam page now lists Q1 2027, and the free demo is still available.</p></div>')
WHERE href = 'Indie-Games-December-2026.php'
  AND content NOT LIKE '%has been delayed since we published%';

/* Check: should show 1 (the update note is now in the post) */
SELECT (content LIKE '%Delayed to Q1 2027%') AS updated FROM posts WHERE href = 'Indie-Games-December-2026.php';
