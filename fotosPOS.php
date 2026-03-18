#!/usr/local/bin/php
<?
//------- Variables de Conexion
$host = "localhost";
$db = "pos";
$user = "aa01";
$passw = "3107777";
//Conexion
$connection = pg_connect ("host=$host dbname=$db user=$user password=$passw");
$query = "select f1,f4 from pvpr0001 order by f1";
$result = pg_query($connection, $query) or die("Error in query: $query".pg_last_error($connection));
$rows = pg_num_rows($result);
for($i=0;$i<$rows;$i++)
{
	$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
	$f1 = $row['f1'];
	$f4 = $row['f4'];
	if(!file_exists("/srv/www/htdocs/pos/fotos/$f4.jpeg"))
	{
		echo "$f4.jpeg\n";
	}
}
pg_close($connection);
?>
