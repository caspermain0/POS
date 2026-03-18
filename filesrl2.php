#!/usr/local/bin/php
<?
//------- Variables de Conexion
$host = "localhost";
$db = "pos";
$user = "as01";
$passw = "alfutbol";
$cod = 1773;
//Conexion
$cambios=0;
$connection = pg_connect ("host=$host dbname=$db user=$user password=$passw");
$query = "SELECT f2 FROM pvpr0002 where f3=$cod  group by f2";
$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
$rows = pg_num_rows($result);
for($i=0;$i<$rows;$i++)
{
	$row = pg_fetch_array($result, $i , PGSQL_ASSOC);
	$dia=$row['f2'];
	$query2 = "SELECT * FROM pvpr0002 where f3=$cod and f2='$dia' order by f5";
	$result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados");
	$rows2 = pg_num_rows($result2);
	
	$row2 = pg_fetch_array($result2, 0 , PGSQL_ASSOC);
	if($row2['f5']<'11:00:00')
	{
		$j=$rows2-1;
		$row3 = pg_fetch_array($result2, $j , PGSQL_ASSOC);
		if($row2['f5']<'09:50:00')
		{
			if(($row3['f6']>='19:30:00')and($row3['f6']<'19:45:00'))
                        {
                                $f1=$row3['f1'];
                                $query3 = "UPDATE pvpr0002 set f6=f6 - interval '20 minutes' where f1=$f1;";
                                $result3 = pg_query($connection, $query3) or die("No tiene acceso a esto o datos duplicados");
                                echo $row2['f5']." ".$row3['f6']." *1*1 ".$query3."\n";
                                $cambios++;
                        }elseif(($row3['f6']>='19:45:00')and($row3['f6']<'20:00:00')){
				$f1=$row3['f1'];
				$query3 = "UPDATE pvpr0002 set f6=f6 - interval '40 minutes' where f1=$f1;";
				$result3 = pg_query($connection, $query3) or die("No tiene acceso a esto o datos duplicados");
				echo $row2['f5']." ".$row3['f6']." *1*2 ".$query3."\n";
				$cambios++;
			}elseif($row3['f6']>='20:00:00'){
                                $f1=$row3['f1'];
                                $query3 = "UPDATE pvpr0002 set f6=f6 - interval '1 hour' where f1=$f1;";
                                $result3 = pg_query($connection, $query3) or die("No tiene acceso a esto o datos duplicados");
                                echo $row2['f5']." ".$row3['f6']." *1*3 ".$query3."\n";
                                $cambios++;
                        }
		}else{
			if(($row3['f6']>='20:30:00')and($row3['f6']<'20:45:00'))
                        {
                                $f1=$row3['f1'];
                                $query3 = "UPDATE pvpr0002 set f6=f6 - interval '20 minutes' where f1=$f1;";     
                                $result3 = pg_query($connection, $query3) or die("No tiene acceso a esto o datos duplicados");
                                echo $row2['f5']." ".$row3['f6']." *2*1 ".$query3."\n";
                                $cambios++;
                        }elseif(($row3['f6']>='20:45:00')and($row3['f6']<'21:00:00')){
                                $f1=$row3['f1'];
                                $query3 = "UPDATE pvpr0002 set f6=f6 - interval '40 minutes' where f1=$f1;";
                                $result3 = pg_query($connection, $query3) or die("No tiene acceso a esto o datos duplicados");
                                echo $row2['f5']." ".$row3['f6']." *2*2 ".$query3."\n";
                                $cambios++;
                        }elseif($row3['f6']>='21:00:00'){
                                $f1=$row3['f1'];
                                $query3 = "UPDATE pvpr0002 set f6=f6 - interval '1 hour' where f1=$f1;";
                                $result3 = pg_query($connection, $query3) or die("No tiene acceso a esto o datos duplicados");
                                echo $row2['f5']." ".$row3['f6']." *2*3 ".$query3."\n";
                                $cambios++;
                        }
		}
		
	}
}
echo "Se hicieron $cambios cambios\n";
$query3 = "UPDATE pvpr0002 set f3=1669 where f3=$cod;";
$result3 = pg_query($connection, $query3) or die("No tiene acceso a esto o datos duplicados");



pg_close($connection);

?>
