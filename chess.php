<!DOCTYPE html>
<html>

<style>

        table {
            width: 270px;
            border-collapse: collapse;
            border: 1px solid black;     
        }

        td {
            height: 30px;
            width: 30px;
        }

</style>

<body>

    <table>

        <?php
            for ($row = 1; $row <= 8; $row++) {
                echo "<tr>";
                for ($column = 1; $column <= 8; $column++) {
                    $color = $row + $column;
                    if ($color % 2 == 0) {
                        echo "<td bgcolor=#ffffff></td>";
                    } else {
                        echo "<td bgcolor=#000000></td>";
                    }
                }
                echo "</tr>";
            }
        ?>
        
    </table>

    <p>programmed by Pryncess Zanette C. Pinto <strong>>:)</strong></p>  
   

</body>


</html>