#!/usr/local/bin/php
<?
include('func.php');
$connection = @pg_connect ("host=on0600 dbname=pos user='aa01' password=3107777");
if(!$connection)
{
	echo "NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR\n";
}
else
{
	$arch=file("pvmgct06");
	
	for($a=0;$a<count($arch);$a++)
	{
	      $dat=explode(",",$arch[$a]);
	      $f1=$dat[0];
	      $f2=$dat[1];
	      $f3=$dat[2];
	      $f4=$dat[3];
	      $f5=$dat[4];
	      $f6=$dat[5];
	      $f7='y';
	      $f8=$dat[7];
	      $f9=$dat[8];
	      $f10=0;
	      $f11=0;
	      $f12=365;
	      $f13='n';
	      $query = "INSERT INTO pvmg0001 (f1,f2,f3,f4,f5,f6,f7,f8,f9,f10,f11,f12,f13)";
	      $result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
	
	      
	}
	
	$arch2=file("pvmgbd06");
      
	
}
function fecha($a)
{
	$h=substr($a,5,2).substr($a,8,2).substr($a,0,4);
	return $h;
}
?>
