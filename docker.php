<?php
$output = shell_exec("docker ps --format '{{.Names}}|{{.Status}}|{{.Ports}}'");

echo "<h3>Docker Container</h3>";

foreach(explode("\n", trim($output)) as $line){
    if($line){
        list($name,$status,$port) = explode("|",$line);
        echo "<p>$name - $status ($port)</p>";
    }
}
