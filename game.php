<?php
    session_start();

    if(empty($_SESSION["playerOne"]) || empty($_SESSION["playerTwo"])){
        header("Location: index.php");
    }

    $playerOne = $_SESSION["playerOne"];
    $playerTwo = $_SESSION["playerTwo"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liściomat | Wal Żeby Wygrać!</title>
    <link rel="icon" type="image/png" href="images/leaf.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Silkscreen:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles/general.css">
    <link rel="stylesheet" href="styles/game.css">
</head>
<body>
    <a href="endgame.php" class="back-container">
        <p class="back-button">wstecz</p>
    </a>
    <div class="main-container">
        <div id="player-left" class="child-container left-side">
            <div class="nickname-container">
                <?php
                    echo '<h1 class="player-text">' . $playerOne . '</h1>';
                ?>
            </div>
            <div class="score-container">
                <div id="score-left" class="score-text">0</div>
            </div>
            <div></div>
        </div>
        <div id="player-right" class="child-container right-side">
                <div class="nickname-container">
                    <?php
                        echo '<h1 class="player-text">' . $playerTwo . '</h1>';
                    ?>
                </div>
                <div class="score-container">
                    <div id="score-right" class="score-text">0</div>
                </div>
                <div></div>
            </div>
        </div>
    </div>
    <audio controls loop muted>
        <source src="sounds/music.mp3" type="audio/mpeg">
    </audio>
    <script src="scripts/scoring.js"></script>
</body>
</html>