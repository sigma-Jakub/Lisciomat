<?php
    session_start();

    function validateData(){
        $playerOne = filter_input(INPUT_POST, "playerone", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $playerTwo = filter_input(INPUT_POST, "playertwo", FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        if(empty($playerOne) || empty($playerTwo)){
            return "<p class='error'>Podaj imiona obu graczy!</p>";
        } else {
            $_SESSION["playerOne"] = $playerOne;
            $_SESSION["playerTwo"] = $playerTwo;
            header("Location: game.php");
            exit();
        }
    }

    $errorMessage = "";
    
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $errorMessage = validateData();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liściomat | Uderz Oponenta!</title>
    <link rel="icon" type="image/png" href="images/leaf.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Silkscreen:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles/general.css">
    <link rel="stylesheet" href="styles/index.css">
</head>
<body>
    <div class="title-container">
        <h1>Li<span class="pol-s">S<span class="kreska">´</span></span>ciomat</h1>
        <p class="game-subtitle">Uderz oponenta!</p>
    </div>
    <div class="main-container">
        <img src="images/leaf.png" alt="leaf" class="main-image">
        <form action="<?php echo $_SERVER["PHP_SELF"] ?>" method="POST">
            <div class="player-container">
                <label for="playerone">Gracz 1</label>
                <input type="text" name="playerone" id="playerone" maxlength="16">
            </div>
            <div class="player-container">
                <label for="playertwo">Gracz 2</label>
                <input type="text" name="playertwo" id="playertwo" maxlength="16">
            </div>
            <div class="submit-container">
                <input type="submit" name="submit" id="submit" value="START">
            </div>
            <div>
                <?php if(!empty($errorMessage)){
                    echo $errorMessage;
                }
                ?>
            </div>
        </form>
    </div>
</body>
</html>