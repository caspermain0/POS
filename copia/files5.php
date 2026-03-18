#!/usr/local/bin/php
<?
//------- Variables de Conexion
$host = "192.168.7.1";
$db = "pos";
$user = "as01";
$passw = "alfutbol";
//Conexion
$connection = pg_connect ("host=$host dbname=$db user=$user password=$passw");
$arch=file("/home/on0700/pvmgbd07.pln");
for($a=0;$a<count($arch);$a++)
{
	$pos = strrpos($arch[$a],',');
	$talla=substr($arch[$a],$pos+1,5);
	$talla=rtrim($talla);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$cgrabo=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$valor=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$cant=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$desc=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$ref=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$prov=substr($arch[$a],$pos+1);
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$tmp=substr($arch[$a],0,$pos);
	$arch[$a]=$tmp;
	$pos = strrpos($arch[$a],',');
	$caja=substr($arch[$a],0,$pos);
	$no=$a+1;
	$tmp=$no.",".$prov.",".$ref.",".$desc.",".$cant.",".$valor.",".$talla.",".$caja.",0\n";
	$h = fopen ('restem2/contenido',"a");
	fwrite($h,$tmp);
	fclose($h);
}
$query = "COPY pvmg0002 FROM '/srv/www/htdocs/pos/restem2/contenido' USING DELIMITERS ',';";
$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
pg_close($connection);
?>
