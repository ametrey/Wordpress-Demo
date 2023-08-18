<?php 
function firstFunction() {
    echo "<p>Title My Portfolio</p>";
}

firstFunction();
function echoName($name){
    echo "<p>Hi, the name is: $name </p>";
}

echoName("Aye");
echoName("Ayita");
?>

<h1><?php bloginfo('name'); ?></h1>
<p><?php bloginfo('description') ?></p>

<?php

    $myName = "Aye"

?>

<p>Hi, my name is <?php echo $myName; ?> </p>

<?php

    $names = array("Aye", "Fla", "Teresa", "Lily");
    $count = 0;

    while($count < count($names)) {
        echo "<li>Hi, my name is echo $names[$count]</li>";
        $count++;
    }

?>

<p>Hi, my name is <?php echo $names[3]; ?> </p>

<?php 


?>