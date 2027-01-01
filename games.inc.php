<?php 
require_once "config.php";


function getSelectedGame($link, $gid) {
    $sql = "SELECT * FROM games WHERE gid = ?";
    $result = db_query($link, $sql, [$gid]);
    while ($row = mysqli_fetch_assoc($result)) {
        echo $row['SRC']."</div>
        <br/>
        <!-- LikeBtn.com BEGIN -->
        <span class='likebtn-wrapper' data-theme='drop' data-ef_voting='wobble'></span>
        <!-- LikeBtn.com END -->
        <br>
";
        $multiplayer = stripos((string) $row['genre'], 'Multiplayer') !== false;
        $details = [
            'title' => $row['title'],
            'heading' => 'Play ' . preg_replace('/ with friends$/i', '', $row['title']) . ($multiplayer ? ' with Friends' : ' for Free'),
            'description' => game_html_paragraphs($row['Description']),
            'how_to_play' => game_html_paragraphs($row['HowToPlay']),
            'controls' => game_html_control_groups($row['Controls']),
            'tips' => game_html_paragraphs($row['Tips']),
            'credits' => '',
        ];
        include __DIR__ . '/templates/game-details.php';
      }
}




?>