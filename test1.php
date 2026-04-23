<html>
    hello
    <?php
        echo "<br>hello world";
        echo "<br>._DIR_;"
        
        $t = date("H");
        echo $t."<br>";

        if($t < "18") {
            echo "Have a good day!";
        } else {
            echo "Have a good night!";
        }
    ?>
</html>