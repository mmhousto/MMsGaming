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
        <div class='desc-box'>;
          <h1><strong>Play ".$row['title']." with Friends</strong></h1>
          <p style='text-align: left;'>".$row['Description']."</p>
          <h2><strong>How to play ".$row['title']."</strong></h2>
          <p style='text-align: left;''>".$row['HowToPlay']."</p>
          <h2><strong>".$row['title']." Controls</strong></h2>
          ".$row['Controls']."
          <h3><strong>".$row['title']." Tips</strong></h3>
          <p>".$row['Tips']."</p>
        </div>";
      }
}




?>