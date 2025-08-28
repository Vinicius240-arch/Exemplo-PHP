<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>while</h1>
    <ul>
        <?php
            $cont = 0;
            while($cont <= 10) {
            echo "<li>" . ($cont * 2) . "</li>";
            $cont++;
         }
        
        ?>
    </ul>
    <h1>do...while</h1>
    <ul>
        <?php
          $cont2 = 0;
          do {
            echo "<li>" . ($cont2 * 2) . "</li>";
            $cont2++;
          } while ($cont2 <= 10);
        ?>
    </ul>
    <h1>for</h1>
    <ul>
        <?php
           for($cont3 = 0;$cont3 <= 10;$cont3++) {
            echo "<li>" . ($cont3 * 2) . "</li>";
           } 
        ?>
    </ul>
    <h1>foreach</h1>
    <?php $furtas = ['maça', 'banana', 'laranja']; ?>
    <ul>
        <?php
        foreach($frutas as $f) {
            echo "<ili>" . $f . "</ili>"; 
        }
            ?>
    </ul>

    
</body>
</html>