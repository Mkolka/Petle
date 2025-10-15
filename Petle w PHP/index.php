<!DOCTYPE html>
<html lang="pl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Pętle w PHP</title>
    </head>
    <body>
        
        <h2>1) Pętla while od -3 do -7</h2>

        <?php
            $i = -3;
            while ($i>=-7){
                echo "<p>Liczba: $i</p>";
                $i--;
            }
        ?>

        <hr>

        <h2>2) Pętla for -5 paragrfów</h2>

        <?php
            for($j=1;$j<=5;$j++){
                echo"<p>To jest paragraf numer $j</p>";
            }
        ?>
    </body>
</html>