<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau</title>
    <style>
        table {
            border: 3px solid #2c3e50;
            border-collapse: collapse;
            margin: 30px auto;
        }
        td {
            border: 1px solid #999;
            padding: 10px 14px;
            text-align: center;
        }
    </style>
</head>
<body>
    <table border="1">
        <?php
        $color1 = "#F60ABF";
        $color2 = "#0ABFF6";

        for ($i = 1; $i < 10; $i++) {
            echo "<tr>";

            for ($j = 1; $j < 10; $j++) {

                // 1. Coin (1,1) → fond color1, contenu vide
                // 2. En-têtes (1re ligne ou 1re colonne) → fond color1
                // 3. Lignes impaires → fond color2
                // 4. Sinon → fond par défaut
                $bg      = ($i == 1 && $j == 1) ? $color1 : (($i == 1 || $j == 1)  ? $color1 : (($i % 2 == 1) ? $color2 : ''));

                $content = ($i == 1 && $j == 1) ? '' : $i * $j;

                echo "<td" . ($bg ? " style='background: $bg;'" : '') . ">$content</td>";
            }

            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>