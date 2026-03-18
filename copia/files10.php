#!/usr/local/bin/php
<?
//------- Variables de Conexion
$host = "localhost";
$db = "pos";
$user = "as01";
$passw = "alfutbol";
//Conexion
$connection = pg_connect ("host=$host dbname=$db user=$user password=$passw");
for($i=4001;$i<=5000;$i++)
{
	$query = "INSERT INTO pvpawdfj VALUES ($i);";
	$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));	
}
pg_close($connection);
?>
