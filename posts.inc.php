<?php 
require_once "config.php";


function getPosts($link) {
    // Newest first; posts from the same day by the order they were added.
    $sql = "SELECT * FROM posts ORDER BY posted DESC, aid DESC";
    $result = mysqli_query($link, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='card'>
      <h2>".$row['title']."</h2>
      <h5>".$row['summary']."</h5><p style='color: #969696'>".$row['posted']."</p>
      <img src='".$row['image']."' style='max-width:100%;height:auto;' alt='".$row['alt']."'>
      <p><a class='read-Btn' href='".e($row['href'])."'>Read more &raquo;</a></p>
      </div>";
        
    }
}


/*
 * Sidebar card with the newest posts (same order as the blog list), leaving
 * out the post being read. Used on the blog front page and every article.
 */
function recentPostsCard($link, int $limit = 4): string
{
    $page = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $result = db_query($link, 'SELECT title, posted, image, alt, href FROM posts WHERE NOT (href = ? OR href LIKE ?) ORDER BY posted DESC, aid DESC LIMIT ?', [$page, '%/' . $page, $limit]);
    $items = '';
    while ($result && ($row = mysqli_fetch_assoc($result))) {
        $href = (string) $row['href'];
        // "Best-Io-Games.php" or "blog/Best-Io-Games.php" -> "/blog/Best-Io-Games.php"
        if (!preg_match('#^(https?:)?//|^/#', $href)) {
            $href = '/blog/' . preg_replace('#^blog/#', '', $href);
        }
        $img = (string) $row['image'];
        $items .= '<li><a class="recent-post" href="' . e($href) . '">'
            . ($img !== '' ? '<img src="' . e($img) . '" alt="' . e($row['alt'] ?: $row['title']) . '" loading="lazy">' : '')
            . '<span class="recent-post-title">' . e($row['title']) . '</span>'
            . '<span class="recent-post-date">' . e($row['posted']) . '</span></a></li>';
    }
    if ($items === '') {
        return '';
    }
    return '<div class="card recent-posts"><h3>Recent Posts</h3><ul>' . $items . '</ul>'
        . '<p class="recent-posts-more"><a href="/blog/">All posts &raquo;</a></p></div>';
}

/*
 * The article for the blog post page being viewed, found by the page's own
 * file name (posts.href is e.g. "Best-Io-Games.php" or a full address).
 * Older "Read more" buttons posted the article id instead; still accepted.
 * $notice, if given, is shown under the date in the same style, e.g. a
 * "Paid Promotional Ad" label on sponsored posts.
 */
function getArticle($link, string $notice = '') {
    if (isset($_POST['readSubmit'], $_POST['aid'])) {
        $result = db_query($link, 'SELECT * FROM posts WHERE aid = ?', [(int) $_POST['aid']]);
    } else {
        $page = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        $result = db_query($link, 'SELECT * FROM posts WHERE href = ? OR href LIKE ? LIMIT 1', [$page, '%/' . $page]);
    }
    if (!$result) {
        return;
    }
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='card'>
      <h1>".$row['title']."</h1>
      <p>Author: ".$row['author']."</p>
      <p>Posted: ".$row['posted']."</p>
      ".($notice !== '' ? "<p>".e($notice)."</p>
      " : '')."<h4>".$row['summary']."</h4>
      <img src='".$row['image']."' style='max-width:100%;height:auto;' alt='".e($row['title'])."'><br><br>
      <div class='aContent'>".$row['content']."</div>
    </div>";
        
    }
}



?>
<style>

.img {
    
}

.aContent {
    font-size: 24px;
}

.read-Btn {
       width: auto;
       height: 40px;
       font-size: 14px;
       font-weight: 400;
       border-radius: 25px;
       padding: 10px;
       margin-top: 5px;
       background-color: #333;
       opacity: 0.8;
       color: white;
       border: none;
       display: inline-block;
       text-decoration: none;
       }
.read-Btn:hover, .read-Btn:focus { color: white; text-decoration: none; }
       
.read-Btn:hover {
    opacity: 1.0;
}
</style>