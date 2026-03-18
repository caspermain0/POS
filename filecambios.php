#!/usr/local/bin/php
<?
$lista = shell_exec("ls -1 bar*");
$files = explode("\n",$lista);	
for($i=0;$i<count($files)-1;$i++)
{
	$tmp = file_get_contents($files[$i]);
	
	$tmp = str_replace("\$HTTP_SESSION_VARS","\$_SESSION",$tmp);
	$h = fopen ($files[$i],"w");
	fwrite($h,$tmp);
	fclose($h);
		
}
?>
