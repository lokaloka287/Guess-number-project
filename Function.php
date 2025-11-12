<?php
function check_guess($guess) {
    $correct = 7;
    if ($guess < $correct) {
        echo "Trop bas !";
    } elseif ($guess > $correct) {
        echo "Trop haut !";
    } else {
        echo "Bravo ! Tu as deviné le bon nombre !";
    }
}
?>
