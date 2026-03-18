#!/usr/local/bin/php
<?
//------- Variables de Conexion
$host = "192.168.1.8";
$db = "pos";
$user = "as01";
$passw = "alfutbol";
//Conexion
$connection = pg_connect ("host=$host dbname=$db user=$user password=$passw");
$query = "SELECT * FROM fijos ORDER BY f1";
$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
$rows = pg_num_rows($result);
for($i=0;$i<$rows;$i++)
{
	$row = pg_fetch_array($result,$i , PGSQL_ASSOC);
	$tmp=$row['f1'].",".$row['f2'].",".$row['f3'].",".$row['f4'].",".$row['f5']."\n";
	$h = fopen ('archivos/personal',"a");
	fwrite($h,$tmp);
	fclose($h);
}
$query = "SELECT * FROM pvsc0001 ORDER BY f1";
$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
$rows = pg_num_rows($result);
for($i=0;$i<$rows;$i++)
{
	$row = pg_fetch_array($result,$i , PGSQL_ASSOC);
	$tmp=$row['f1'].",".$row['f2']."\n";
	$h = fopen ('archivos/seccion',"a");
	fwrite($h,$tmp);
	fclose($h);
}
pg_close($connection);
?>
