#!/usr/local/bin/php
<?
$pc= "on1300";
$tmp = file_get_contents("files11-2.php");
$tmp = str_replace("XX",$pc,$tmp);
$h = fopen ("files11.php","w");
fwrite($h,$tmp);
fclose($h);
$bat="scp files11.php $pc@$pc:/home/$pc/Dlo/";
exec($bat);
$bat="ssh $pc@$pc chmod 777 /home/$pc/Dlo/files11.php";
exec($bat);
$bat="ssh $pc@$pc /home/$pc/Dlo/files11.php";
exec($bat);
?>
