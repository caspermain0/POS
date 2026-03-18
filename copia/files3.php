#!/usr/local/bin/php
<?
//------- Variables de Conexion
$host = "192.168.1.8";
$db = "pos";
$user = "as01";
$passw = "alfutbol";
//Conexion
$connection = @pg_connect ("host=$host dbname=$db user=$user password=$passw");
$extras=file("archivos/extras");
for($a=0;$a<count($extras);$a++)
{
	$pos = strrpos($extras[$a],',');
	$tmp=substr($extras[$a],0,$pos);
	$extras[$a]=$tmp;
	$pos = strrpos($extras[$a],',');
	$tmp=substr($extras[$a],0,$pos);
	$extras[$a]=$tmp;
	$pos = strrpos($extras[$a],',');
	$tmp=substr($extras[$a],0,$pos);
	$extras[$a]=$tmp;
	$pos = strrpos($extras[$a],',');
	$tmp=substr($extras[$a],0,$pos);
	$extras[$a]=$tmp;
	$pos = strrpos($extras[$a],',');
	$eccosto=substr($extras[$a],$pos+1);
	$tmp=substr($extras[$a],0,$pos);
	$extras[$a]=$tmp;
	$pos = strrpos($extras[$a],',');
	$ecargo=substr($extras[$a],$pos+1);
	$tmp=substr($extras[$a],0,$pos);
	$extras[$a]=$tmp;
	$pos = strrpos($extras[$a],',');
	$ced=substr($extras[$a],$pos+1);
	$tmp=substr($extras[$a],0,$pos);
	$extras[$a]=$tmp;
	$pos = strrpos($extras[$a],',');
	$enombres=substr($extras[$a],$pos+1);
	$ecodigo=substr($extras[$a],0,$pos);
	switch($ecargo)
	{
		case 'VEN':
			$cargo=34;
			break;
		case 'EMP':
			$cargo=12;
			break;
		case 'CAJ':
			$cargo=5;
			break;
		case 'VIG':
			$cargo=29;
			break;
	}
	$ced=str_replace("-","",$ced);
	$datos=explode(" ",$enombres);
	if($datos[1]=="X")
	{
		$datos[1]="";
	}
	$ape=$datos[0]." ".$datos[1];
	$nom=$datos[2]." ".$datos[3];
	$query2 = "INSERT INTO pvpr0005 VALUES ('$ecodigo','$nom','$ape','$ced','$cargo','$eccosto')";
	$result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
}
pg_close($connection);
?>
