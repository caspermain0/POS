<?
include('func.php');
$ames = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("en","fb","mr","ab","my","jn","jl","ag","sp","oc","nv","dc");
$sid=$HTTP_GET_VARS["sid"];
$g1=$HTTP_GET_VARS["g1"];
session_id($sid);
session_start();
$c1=$HTTP_SESSION_VARS["c1"];
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="RETRANSMISION DE VENTAS";
vinculos($t);
if(!$connection)
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
	?></BODY>
	</HTML>
	<?
}
else
{
	$d1=$_POST["d1"];//DIA
	$d2=$_POST["d2"];//MES
	$d3=$_POST["d3"];//ANO
	$d4=$_POST["d4"];//CLAVE
	$tmp=$d3."-".$d2."-".$d1;
	$query = "SELECT f3 FROM pvct0002 WHERE f1='$tmp'";
	$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
	$rows = pg_num_rows($result);
	$row = ($rows!=0)?pg_fetch_array($result,0, PGSQL_ASSOC):"";
	if(($rows==0)or($row['f3']=="2000-01-01"))
	{
		$tm="ESE DIA NO HA SIDO TRANSMITIDO POR LO TANTO NO PUEDE SER RETRANSMITIDO";
	}else{
		almacen();
		$alm=cadena($alm,2);
		$cla=((date("Y",time())*360)+(date("m",time())*30*date("d",time()))).$alm;
		if($d4==$cla)
		{
			$bat="rm /srv/www/htdocs/pos/restem1/*";
			exec($bat);
			$aa=substr($d3,2,2);
			$fec=$d3."-".$d2."-".$d1;
			archivo1();
			fileper();
			$dia=$d1;
			$mes=$d2;
			$ano=$d3;
			$f1=$ano."-".$mes."-1";
			$f2=$ano."-".$mes."-".$dia;
			filecuadre(1);
			filevol();
			if($dia<=6)
			{
				$mes--;
				if($mes==0)
				{
					$mes=12;
					$ano--;
					$aa=substr($ano,2,2);
				}
				$f1=$ano."-".$mes."-1";
				$d=31;
				while(!checkdate($mes,$d,$ano))
				{
					$d--;
				}
				$f2=$ano."-".$mes."-".$d;
				$mes=cadena($mes,2);
				filecuadre(0);
				filevol();
			}
			$fecha=$fec;
			$dia=$d1;
			$mes=$d2;
			$ano=$d3;
			fileven();
			filenec();
			$ht=date("H:m:i",time());
			$dia=cadena($d1,2);
			$mes=cadena($d2,2);
			$aa=substr($d3,2,2);
			$bat="cp /srv/www/htdocs/pos/pos004/m1".$mes.$dia.$aa.".".$alm." /srv/www/htdocs/pos/restem1/";
			exec($bat);
			$bat="cp /srv/www/htdocs/pos/pos004/m2".$mes.$dia.$aa.".".$alm." /srv/www/htdocs/pos/restem1/";
			exec($bat);
			$bat="cp /srv/www/htdocs/pos/pos004/m3".$mes.$dia.$aa.".".$alm." /srv/www/htdocs/pos/restem1/";
			exec($bat);
			$fec=date("Y-m-d",time());
			$query = "UPDATE pvct0002 SET f3='$fec',f4=$c1,f5='$ht' WHERE f1='$fecha'";
			$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
			$query = "UPDATE pvcv0001 SET f8='2' WHERE f8=1";
			$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
			$tmp = "ping -c 1 -w 1 www.almacenesonly.com";
			$bat = shell_exec($tmp);
			$lineas = explode("\n",$bat);
			if(count($lineas)==7)
			{
				$uspc= userpc();
				$bat = "sudo -u ".$uspc." scp restem1/* cm01@www.almacenesonly.com:/home/cm01/Dlo/restem1/";
				exec($bat);
				$tm="SE PREPARO Y SE ENVIO A LA OFICINA NUEVAMENTE LA INFORMACION DE ".$ames[$d2-1]." ".$d1." DE ".$d3;
			}else{
				$tm="SE PREPARO NUEVAMENTE LA INFORMACION DE ".$ames[$d2-1]." ".$d1." DE ".$d3." PERO NO PUDO SER ENVIADA A LA OFICINA";
			}
			$tm2="";
		}else{
			$tm="NO DIGITO CORRECTAMENTE LA CLAVE";
			$tm2="<META http-equiv=\"refresh\" content=\"5; URL=posxtra1.php?sid=".$sid."\">";
		}
	}
	pg_close($connection);	
	echo $tm2;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
	<?impdat($tm,4,1);?>
	</BODY>
	</HTML>
	<?
	
}
function filecuadre($a)
{
	global $mes,$alm,$aa,$f1,$f2,$connection;
	$file="restem1/pvcv".$mes.$aa.".".$alm;
	$query = "SELECT * FROM pvcv0001 WHERE f3>='$f1' AND f3<='$f2' ORDER BY f1 ";
	$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
	$rows = pg_num_rows($result);
	for($i=0;$i<$rows-$a;$i++)
	{
		$row = pg_fetch_array($result,$i, PGSQL_ASSOC);
		$idcv=$row['f1'];
		$dini=cadena(substr($row['f3'],8,2),2);
		$dfin=cadena(substr($row['f4'],8,2),2);
		$feci=$row['f3'];
		$fecf=$row['f4'];
		$tmp="S,".$dini.",".$dfin;
		$query2 = "SELECT * FROM pvmv0001 WHERE f13=$idcv ORDER BY f1";
		$result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
		$rows2 = pg_num_rows($result2);
		$query3 = "SELECT * FROM pvmv0003 WHERE f8=$idcv ORDER BY f1";
		$result3 = pg_query($connection, $query3) or die("Error in query: $query." . pg_last_error($connection));
		$rows3 = pg_num_rows($result3);
		$k=0;
		for($j=0;$j<30;$j++)
		{
			if($k<$rows2)
			{
				$row2 = pg_fetch_array($result2,$k,PGSQL_ASSOC);
				$tmp.=",".number_format($row2['f10'],0,"","");
			}else{
				$h=$k-$rows2;
				if($h<$rows3)
				{
					$row3 = pg_fetch_array($result3,$h,PGSQL_ASSOC);
					$tmp.=",".number_format($row3['f5'],0,"","");
				}else{
					$tmp.=",0";
				}
			}
			$k++;
		}
		$query2 = "SELECT * FROM pvcv0006 WHERE f4='$idcv'";
		$result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
		$rows2 = pg_num_rows($result2);
		for($j=0;$j<25;$j++)
		{
			if($j<$rows2)
			{
				$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
				$tmp.=",".number_format($row2['f2'],0,"","");
			}else{
				$tmp.=",0";
			}
		}
		$query2 = "SELECT pvcv0004.f3 AS f3,pvcv0002.f2 AS f2 FROM pvcv0004,pvcv0002 WHERE pvcv0004.f6='$idcv' AND pvcv0004.f5=pvcv0002.f1 AND pvcv0002.f5>'$feci'";
		$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
		$rows2 = pg_num_rows($result2);
		for($j=0;$j<25;$j++)
		{
			if($j<$rows2)
			{
				$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
				$tmp.=",".number_format($row2['f3'],0,"","");
			}else{
				$tmp.=",0";
			}
		}
		for($j=0;$j<25;$j++)
		{
			if($j<$rows2)
			{
				$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
				$tmp.=",".$row2['f2'];
			}else{
				$tmp.=",0";
			}
		}
		$query2 = "SELECT * FROM pvcv0008 WHERE f6='$idcv' AND f4='B'";
		$result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
		$rows2 = pg_num_rows($result2);
		for($j=0;$j<20;$j++)
		{
			if($j<$rows2)
			{
				$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
				$desc=str_replace(","," ",$row2['f2']);
				$tmp.=",".$desc;
			}else{
				$tmp.=",";
			}
		}
		for($j=0;$j<20;$j++)
		{
			if($j<$rows2)
			{
				$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
				$tmp.=",".number_format($row2['f3'],0,"","");
			}else{
				$tmp.=",0";
			}
		}
		$query2 = "SELECT * FROM pvcv0008 WHERE f6='$idcv' AND f4='O'";
		$result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
		$rows2 = pg_num_rows($result2);
		for($j=0;$j<5;$j++)
		{
			if($j<$rows2)
			{
				$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
				$tmp.=",".number_format($row2['f3'],0,"","");
			}else{
				$tmp.=",0";
			}
		}
		$query2 = "SELECT * FROM pvcv0009 WHERE f4='$idcv'";
		$result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
		$rows2 = pg_num_rows($result2);
		for($j=0;$j<30;$j++)
		{
			if($j<$rows2)
			{
				$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
				$tmp.=",".number_format($row2['f2'],0,"","");
			}else{
				$tmp.=",0";
			}
		}
		$tmdi=substr($fecf,8,2)+1;
		$tmme=substr($fecf,5,2);
		$tman=substr($fecf,0,4);
		if(!checkdate($tmme,$tmdi,$tman))
		{
			$tmdi=1;
			$tmme++;
			if(!checkdate($tmme,$tmdi,$an))
			{
				$tmme=1;
				$tman++;
			}
		}
		$fecf2=$tman."-".$tmme."-".$tmdi;

		$query2 = "SELECT * FROM pvcv0002 WHERE f5>'$feci' AND f5<='$fecf2' ORDER BY f5";
		//$query2 = "SELECT * FROM pvcv0002 WHERE NOT f6=0 AND f5>'$feci' AND f5<='$fecf2'";
		$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
		$rows2 = pg_num_rows($result2);
		$j=0;
		$k=0;
		while($j<5)
		{
			if($k<$rows2)
			{
				$row2 = pg_fetch_array($result2,$k,PGSQL_ASSOC);
				if($row2['f6']==0)
				{
					$id=$row2['f1'];
					$query3 = "SELECT * FROM pvcv0004 WHERE f5='$id' AND NOT f6='$idcv'";
					$result3 = pg_query($connection, $query3) or die("No tiene acceso a borrar esta informacion");
					$rows3 = pg_num_rows($result3);
					if($rows3!=0)
					{
						$tmp.=",".number_format($row2['f4'],0,"","");
						$j++;
					}
				}else{
					$tmp.=",".number_format($row2['f4'],0,"","");
					$j++;
				}
				$k++;
			}else{
				$tmp.=",0";
				$j++;
			}
		}
		$query2 = "SELECT * FROM pvcv0005 WHERE f3 AND f5='$idcv'";
		$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
		$rows2 = pg_num_rows($result2);
		for($j=0;$j<10;$j++)
		{
			if($j<$rows2)
			{
				$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
				$tmp.=",".number_format($row2['f2'],0,"","");
			}else{
				$tmp.=",0";
			}
		}
		$query2 = "SELECT pvcv0004.f3 AS f3,pvcv0002.f2 AS f2 FROM pvcv0004,pvcv0002 WHERE pvcv0004.f6='$idcv' AND pvcv0004.f5=pvcv0002.f1 AND pvcv0002.f5<='$feci'";
		$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
		$rows2 = pg_num_rows($result2);
		for($j=0;$j<20;$j++)
		{
			if($j<$rows2)
			{
				$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
				$tmp.=",".number_format($row2['f3'],0,"","");
			}else{
				$tmp.=",0";
			}
		}
		for($j=0;$j<20;$j++)
		{
			if($j<$rows2)
			{
				$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
				$tmp.=",".$row2['f2'];
			}else{
				$tmp.=",0";
			}
		}
		$query2 = "SELECT * FROM pvcv0005 WHERE NOT f3 AND f5='$idcv'";
		$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
		$rows2 = pg_num_rows($result2);
		for($j=0;$j<10;$j++)
		{
			if($j<$rows2)
			{
				$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
				$tmp.=",".number_format($row2['f2'],0,"","");
			}else{
				$tmp.=",0";
			}
		}
		$query2 = "SELECT * FROM pvcv0008 WHERE f6='$idcv' AND f4='D'";
		$result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
		$rows2 = pg_num_rows($result2);
		for($j=0;$j<5;$j++)
		{
			if($j<$rows2)
			{
				$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
				$desc=str_replace(","," ",$row2['f2']);
				$tmp.=",".$desc;
			}else{
				$tmp.=",";
			}
		}
		for($j=0;$j<5;$j++)
		{
			if($j<$rows2)
			{
				$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
				$tmp.=",".number_format($row2['f3'],0,"","");
			}else{
				$tmp.=",0";
			}
		}
		$env="N";
		if($row['f8']==2)
		{
			$env="S";
		}
		$tmp.=",".number_format($row['f5'],0,"","").",".number_format($row['f6'],0,"","").",".number_format($row['f7'],0,"","").",".$env.",\n";
		$h = fopen ($file,"a");
		fwrite($h,$tmp);
		fclose($h);
	}
}
function archivo1()
{
	global $connection,$aa,$alm;
	$query = "SELECT * FROM pvct0001 ORDER BY f1";
	$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
	$rows = pg_num_rows($result);
	for($i=0;$i<$rows;$i++)
	{
		$row = pg_fetch_array($result,$i , PGSQL_ASSOC);
		$caj=$row['f1'];
		$alm=$row['f2'];
		$caj=cadena($caj,2);
		$alm=cadena($alm,2);
		$file="restem1/pv".$caj.$alm.$aa;
  		$ftmp1="20".$aa."-01-01";
		$ftmp2="20".$aa."-12-31";
		$query2 = "SELECT * FROM pvmv0001 WHERE f3=$caj AND f4>='$ftmp1' AND f4<='$ftmp2' ORDER BY f4";
		$result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
		$rows2 = pg_num_rows($result2);
		$k=0;
		for($j=1;$j<=372;$j++)
		{
			$tmp="0,0,0,N,,,0,0,0,0,0,\n";
			if($k<$rows2)
			{
				$row2 = pg_fetch_array($result2,$k,PGSQL_ASSOC);
				$d=substr($row2['f4'],8,2);
				$m=substr($row2['f4'],5,2);
				$a=substr($row2['f4'],2,2);
				$f=$m.$d.$a;
				$pos=(($m-1)*31)+$d;
				if($pos==$j)
				{
					$k++;
					$mar="C";
					if($row2['f7']=="00:00:00")
					{
						$mar="A";
					}
					$tmp=$alm.",".$caj.",".$f.",".$mar.",".$row2['f6'].",".$row2['f7'].",".$row2['f8'].",".$row2['f9'].",0,".number_format($row2['f10'],0,"","").",".$row2['f11'].",\n";
				}
			}
			$h = fopen ($file,"a");
			fwrite($h,$tmp);
			fclose($h);
		}
	}
}
function filevol()
{
	global $mes,$alm,$aa,$f1,$f2,$connection;
	$mes=cadena($mes,2);
	$file="restem1/pvc1".$mes.$aa.".".$alm;
	$query = "SELECT * FROM pvmv0003 WHERE f4>='$f1' AND f4<='$f2' ORDER BY f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	$j=0;
	for($i=1;$i<=31;$i++)
	{
		$tmp="";
		for($k=1;$k<=10;$k++)
		{
			if($j<$rows)
			{
				$row = pg_fetch_array($result,$j , PGSQL_ASSOC);
				if($i==substr($row['f4'],8,2))
				{
					if($k==10)
					{
						$ventot=$row['f5'];
						$j++;
						$row2 = pg_fetch_array($result,$j , PGSQL_ASSOC);
						while($i==substr($row2['f4'],8,2))
						{
							$ventot+=$row2['f5'];
							$j++;
							$row2 = pg_fetch_array($result,$j , PGSQL_ASSOC);
						}
						$tmp.=$row['f3'].",".number_format($ventot,0,"","").",".$row['f7'].",".$row['f6'].",";
					}else{
						$tmp.=$row['f3'].",".number_format($row['f5'],0,"","").",".$row['f7'].",".$row['f6'].",";
						$j++;
					}
				}else{
					$tmp.="0,0,0,0,";
				}
			}else{
				$tmp.="0,0,0,0,";
			}
		}
		$tmp.="S,\n";
		$h = fopen ($file,"a");
		fwrite($h,$tmp);
		fclose($h);
	}
}
function fileper()
{
	global $alm,$connection;
	$file="restem1/nopr28".$alm;
	$query = "SELECT * FROM pvprub01 WHERE NOT f2=0 ORDER BY f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	for($i=0;$i<$rows;$i++)
	{
		$row = pg_fetch_array($result, $i , PGSQL_ASSOC);
		$tmp=$row['f1'].",".$row['f2'].",".$row['f3'].",\n";
		$h = fopen ($file,"a");
		fwrite($h,$tmp);
		fclose($h);
	}
	$file="restem1/impuact".$alm;
	$query = "SELECT * FROM pvpr0004 WHERE NOT f4=0 ORDER BY f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	for($i=0;$i<$rows;$i++)
	{
		$row = pg_fetch_array($result, $i , PGSQL_ASSOC);
		$tmp=$row['f1'].",".$row['f4'].",\n";
		$h = fopen ($file,"a");
		fwrite($h,$tmp);
		fclose($h);
	}
}
function fileven()
{
	global $alm,$connection,$fecha,$mes,$dia,$mesm;
	$query = "SELECT * FROM pvmv0001 WHERE f4='$fecha' ORDER BY f3";
	$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
	$rows = pg_num_rows($result);
	for($i=0;$i<$rows;$i++)
	{
		$row = pg_fetch_array($result, $i , PGSQL_ASSOC);
		$caj=cadena($row['f3'],2);
		$dia=cadena($dia,2);
		$idven=$row['f1'];
		$file="restem1/v".$mesm[$mes-1].$dia.$alm.".".$caj;
		$query2 = "SELECT * FROM pvmv0002 WHERE f1='$idven' ORDER BY f3";
		$result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados");
		$rows2 = pg_num_rows($result2);
		for($j=0;$j<$rows2;$j++)
		{
			$row2 = pg_fetch_array($result2, $j , PGSQL_ASSOC);
			$tmp=$row2['f6'].",".$row2['f4'].",".number_format($row2['f8'],0,"","").",\n";
			$h = fopen ($file,"a");
			fwrite($h,$tmp);
			fclose($h);
		}
	}
}
function filenec()
{
	global $alm,$connection,$fecha,$mes,$dia,$aa;
	
	$tm = date("Ymd",strtotime("last Wednesday"));
	$file="posnc1/pvnc".$tm.".".$alm;
	
	$bat="cp /srv/www/htdocs/pos/".$file." /srv/www/htdocs/pos/restem1/";
	exec($bat);
}
function fecha($a)
{
	$h=substr($a,5,2).substr($a,8,2).substr($a,0,4);
	return $h;
}
?>
