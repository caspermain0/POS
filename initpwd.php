#!/usr/local/bin/php
<?
//------- Variables de Conexion
$host = "localhost";
$db = "pos";
$user = "as01";
$passw = "alfutbol";
//Conexion
$connection = pg_connect ("host=$host dbname=$db user=$user password=$passw");
for($i=1;$i<=4000;$i++)
{
	$tmp=$i.",ONLY\n";
	$h = fopen ('restem2/passwd',"a");
	fwrite($h,$tmp);
	fclose($h);
	$tmp=$i.",0,0,n\n";
	$h = fopen ('restem2/ubica',"a");
	fwrite($h,$tmp);
	fclose($h);
}
$query = "COPY pvpawdfj FROM '/srv/www/htdocs/pos/restem2/passwd' USING DELIMITERS ',';";
$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
$query = "COPY pvprub01 FROM '/srv/www/htdocs/pos/restem2/ubica' USING DELIMITERS ',';";
$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
$bat="rm /srv/www/htdocs/pos/restem2/passwd";
exec($bat);
$bat="rm /srv/www/htdocs/pos/restem2/ubica";
exec($bat);
$dia=date("d",time());
$mes=date("m",time());
$ano=date("Y",time());
$dia--;
if($dia==0)
{
	$dia=31;
	$mes--;
	if($mes==0)
	{
		$mes=12;
		$ano--;
	}
	while(!checkdate($mes,$dia,$ano))
	{
		$dia--;
	}
}
$fec=$ano."-".$mes."-".$dia;
$query2 = "INSERT INTO pvcv0001 VALUES ('0',(SELECT max(f1) FROM pvct0000),'2000-01-01','$fec','0','0','0','0')";
$result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
$fec=date("Y-m-d",time());
$query2 = "INSERT INTO pvcv0001 VALUES (nextval('pvcv0001_f1_seq'),(SELECT max(f1) FROM pvct0000),'$fec','2000-01-01','0','0','0','0')";
$result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
pg_close($connection);
?>
