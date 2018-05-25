<?php
require './calculator.php';
require './numbers.php';

$mycalc = new MyCalculator($iNumA, $iNumB); 
$iResult = $mycalc-> add();

echo "Hi, i'm a small calculator!<br>
        I'm still learning how to add two numbers so don't be evil with me :(<br><br>
        Let's see if I can add $iNumA to $iNumB...<br>
        Here you are => the result is $iResult!";