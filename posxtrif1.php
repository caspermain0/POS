<?php
include('func.php');
include('.users.php');
$mesm = array("en","fb","mr","ab","my","jn","jl","ag","sp","oc","nv","dc");
$sid=$_GET["sid"];
$t="PREPARACION DE INFORMACION";
session_id($sid);
session_start();
$c1=$_SESSION["c1"];
$c3=$_SESSION["c3"];
$alm=$_SESSION["alm"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
if(!$connection)
{
  $tm2 = "NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR";
}else{
  $d1=$_GET["d1"];//FECHA
  $alm=cadena($alm,2);
  $hora=date("Hi",time());
  $ht=date("H:i:s",time());
  $bat="rm /srv/www/htdocs/pos/Onlyrec/*";
  exec($bat);
  // $d1 Fecha de la cual se va a ser la transmision
  $aa=date("y",time());
  $fec=date("Y-m-d",time());
  archivo1($connection,$aa,$alm);
  fileper($alm,$connection);
  $dia=date("d",time());
  $ano=date("Y",time());
  $mes=date("m",time());
  $f1=$ano."-".$mes."-1";
  $f2=$ano."-".$mes."-".$dia;
  filevol($mes,$alm,$aa,$f1,$f2,$connection);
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
    filevol($mes,$alm,$aa,$f1,$f2,$connection);
    $me=$mes;
    $di=$d;
    $an=$ano;
    filecuadre($me,$di,$an,$alm,$connection);	  
  }
  $fecha=$d1;//Fecha de la cual se va a hacer la transmision
  $dia=substr($fecha,8,2);
  $ano=substr($fecha,0,4);
  $mes=substr($fecha,5,2);
  $aa=substr($fecha,2,2);
  $d1=$dia;
  $d2=$mes;
  $d3=$ano;

  if($fecha==$fec)
  {
    filesmg($alm,$connection,$fecha,$mes,$dia,$aa);
  }
  fileven($alm,$connection,$fecha,$mes,$dia,$mesm);
  filecp($alm,$connection,$fecha,$mes,$dia,$mesm,$aa,$ano);
  filenec($alm,$connection,$fecha,$mes,$dia,$aa);
  
  
  $me=$mes;
  $di=$dia;
  $an=$ano;
  filecuadre($me,$di,$an,$alm,$connection);

  $dia=cadena($d1,2);
  $mes=cadena($d2,2);
  $aa=substr($d3,2,2);
  
  
  $bat="cp /srv/www/htdocs/pos/Onlycp/cp".$dia.$mes.$aa.".".$alm." /srv/www/htdocs/pos/Onlyrec/";
  exec($bat);
  
  $bat="cp /srv/www/htdocs/pos/pos004/m1".$mes.$dia.$aa.".".$alm." /srv/www/htdocs/pos/Onlyrec/";
  exec($bat);
  $bat="cp /srv/www/htdocs/pos/pos004/m2".$mes.$dia.$aa.".".$alm." /srv/www/htdocs/pos/Onlyrec/";
  exec($bat);
  $bat="cp /srv/www/htdocs/pos/pos004/m3".$mes.$dia.$aa.".".$alm." /srv/www/htdocs/pos/Onlyrec/";
  exec($bat);

  $query = "UPDATE pvct0000 SET f5='$fecha'";
  $result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
  $query = "UPDATE pvct0002 SET f3='$fec',f4=$c1,f5='$ht' WHERE f1='$fecha'";
  $result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
  $query = "UPDATE pvcv0001 SET f8='2' WHERE f8=1";
  $result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
  $query = "UPDATE pvmg0001 SET f13='n' WHERE f13";
  $result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
  
  $tmp = "ping -c 1 -w 1 fwl.almacenesonly.com";
  $bat = shell_exec($tmp);
  $lineas = explode("\n",$bat);
  if(count($lineas)==7)
  {
    $alm=$_SESSION["alm"];
    $uspc= userpc($alm);
    $bat = "sudo -u ".$uspc." scp Onlyrec/* cm01@fwl.almacenesonly.com:/home/cm01/Onlyrec/Dia/";
    exec($bat);
    //$tm1 = "<META http-equiv=\"refresh\" content=\"5; URL=posxin01.php?sid=".$sid."&e1=4\">";
    $tm1 = "<META http-equiv=\"refresh\" content=\"5; URL=posxtri2.php?sid=".$sid."&e1=1\">";
    $tm2 = "LA INFORMACION SE PREPARO CORRECTAMENTE.  Y FUE ENVIADA A LA OFICINA";
  }else{
    $tm1 = "<META http-equiv=\"refresh\" content=\"30; URL=posxin01.php?sid=".$sid."&e1=4\">";
    $tm2 = "LA INFORMACION SE PREPARO CORRECTAMENTE.  PERO NO PUDO SER ENVIADA A LA OFICINA";
  }  
  files($connection,$ldaprdn,$ldappass);  
  pg_close($connection);
}
echo $tm1;
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
impdat($tm2,5,1);
include('footer.html');
function archivo1($connection,$aa,$alm)
{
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
    $file="Onlyrec/pv".$caj.$alm.$aa;
    $ftmp1="20".$aa."-01-01";
    $ftmp2="20".$aa."-12-31";
    
    $dato =array("");
    
    $query2 = "SELECT * FROM pvmv0001 WHERE f3=$caj AND f4>='$ftmp1' AND f4<='$ftmp2' ORDER BY f4";
    $result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
    $rows2 = pg_num_rows($result2);
    for($j=0;$j<$rows2;$j++)
    {
      $row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
      $d=substr($row2['f4'],8,2);
      $m=substr($row2['f4'],5,2);
      $a=substr($row2['f4'],2,2);
      $f=$m.$d.$a;
      $pos=(($m-1)*31)+$d;      
      $mar="C";
      if($row2['f7']=="00:00:00")
      {
	$mar="A";
      }
      $dato[$pos][0]=$f;
      $dato[$pos][1]=$mar;
      $dato[$pos][2]=$row2['f6'];
      $dato[$pos][3]=$row2['f7'];
      $dato[$pos][4]=$row2['f8'];
      $dato[$pos][5]=$row2['f9'];
      $dato[$pos][6]=$row2['f10'];
      $dato[$pos][7]=$row2['f11'];
      //echo "Siii $pos $caj </br>";
      
    }
    $query2 = "SELECT * FROM pvvn0001 WHERE f3=$caj AND f4>='$ftmp1' AND f4<='$ftmp2' ORDER BY f4";
    $result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
    $rows2 = pg_num_rows($result2);
    for($j=0;$j<$rows2;$j++)
    {
      $row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
      $d=substr($row2['f4'],8,2);
      $m=substr($row2['f4'],5,2);
      $a=substr($row2['f4'],2,2);
      $f=$m.$d.$a;
      $pos=(($m-1)*31)+$d;      
      $mar="C";
      if($row2['f7']=="00:00:00")
      {
	$mar="A";
      }
      $dato[$pos][0]=$f;
      $dato[$pos][1]=$mar;
      $dato[$pos][2]=$row2['f6'];
      $dato[$pos][3]=$row2['f7'];
      $dato[$pos][4]=$row2['f8'];
      $dato[$pos][5]=$row2['f9'];
      $dato[$pos][6]=$row2['f15']-$row2['f17'];
      $dato[$pos][7]=$row2['f10'];
    }
    for($j=1;$j<=372;$j++)
    {     
      if($dato[$j][0]=="")
      {
	$tmp="0,0,0,N,,,0,0,0,0,0,\n";
      }else {
      	$tmp=$alm.",".$caj.",".$dato[$j][0].",".$dato[$j][1].",".$dato[$j][2].",".$dato[$j][3].",".$dato[$j][4].",".$dato[$j][5].",0,".number_format($dato[$j][6],0,"","").",".$dato[$j][7].",\n";
      }
      
      $h = fopen ($file,"a");
      fwrite($h,$tmp);
      fclose($h);
    }
  }
  $dato =array("");
  $file="Onlyrec/pv00".$alm.$aa;
  $ftmp1="20".$aa."-01-01";
  $ftmp2="20".$aa."-12-31";
  $query2 = "SELECT sum(f7) AS f1,f3 FROM pvvncm01 WHERE f3 BETWEEN '$ftmp1' and '$ftmp2' GROUP BY f3 ORDER BY f3";
  $result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
  $rows2 = pg_num_rows($result2);
  for($j=0;$j<$rows2;$j++)
  {
    $row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
    $d=substr($row2['f3'],8,2);
    $m=substr($row2['f3'],5,2);
    $a=substr($row2['f3'],2,2);
    $f=$m.$d.$a;
    $pos=(($m-1)*31)+$d;      
    $mar="C";
    $dato[$pos][0]=$f;
    $dato[$pos][1]=$mar;
    $dato[$pos][2]="00:00:00";
    $dato[$pos][3]="00:00:00";
    $dato[$pos][4]=1;
    $dato[$pos][5]=1;
    $dato[$pos][6]=-$row2['f1'];
    $dato[$pos][7]=0;
  }
  for($j=1;$j<=372;$j++)
  {     
    if($dato[$j][0]=="")
    {
      $tmp="0,0,0,N,,,0,0,0,0,0,\n";
    }else {
      $tmp=$alm.",0,".$dato[$j][0].",".$dato[$j][1].",".$dato[$j][2].",".$dato[$j][3].",".$dato[$j][4].",".$dato[$j][5].",0,".number_format($dato[$j][6],0,"","").",".$dato[$j][7].",\n";
    }    
    $h = fopen ($file,"a");
    fwrite($h,$tmp);
    fclose($h);
  }  
}
function filevol($mes,$alm,$aa,$f1,$f2,$connection)
{
  $mes=cadena($mes,2);
  $file="Onlyrec/pvc1".$mes.$aa.".".$alm;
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
function fileper($alm,$connection)
{
  $file="Onlyrec/nopr28".$alm;
  $query = "SELECT * FROM pvprub01 WHERE NOT f2='0' ORDER BY f1";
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
  $file="Onlyrec/impuact".$alm;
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
function fileven($alm,$connection,$fecha,$mes,$dia,$mesm)
{
  $query = "SELECT * FROM pvmv0001 WHERE f4='$fecha' ORDER BY f3";
  $result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
  $rows = pg_num_rows($result);
  for($i=0;$i<$rows;$i++)
  {
    $row = pg_fetch_array($result, $i , PGSQL_ASSOC);
    $caj=cadena($row['f3'],2);
    $dia=cadena($dia,2);
    $idven=$row['f1'];
    $file="Onlyrec/v".$mesm[$mes-1].$dia.$alm.".".$caj;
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
  $query = "SELECT * FROM pvvn0001 WHERE f4='$fecha' ORDER BY f3";
  $result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
  $rows = pg_num_rows($result);
  for($i=0;$i<$rows;$i++)
  {
    $row = pg_fetch_array($result, $i , PGSQL_ASSOC);
    $caj=cadena($row['f3'],2);
    $dia=cadena($dia,2);
    $idven=$row['f1'];
    $file="Onlyrec/v".$mesm[$mes-1].$dia.$alm.".".$caj;
    $query2 = "SELECT * FROM pvvn0003 WHERE f1 IN (SELECT f1 FROM pvvn0002 WHERE f2='$idven') ORDER BY f1,f2";
    $result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados");
    $rows2 = pg_num_rows($result2);
    for($j=0;$j<$rows2;$j++)
    {
      $row2 = pg_fetch_array($result2, $j , PGSQL_ASSOC);
      $tmp=$row2['f4'].",".$row2['f3'].",".number_format($row2['f8'],0,"","").",\n";
      $h = fopen ($file,"a");
      fwrite($h,$tmp);
      fclose($h);
    }
  }
  if($rows>0)
  {
    $ano=substr($fecha,2,2);
    $file="/srv/www/htdocs/pos/Onlyrec/vn01".$mesm[$mes-1].$dia.$ano.".".$alm;
    $query2 = "COPY (SELECT * FROM pvvn0001 WHERE f4='$fecha') TO '$file' WITH DELIMITER ';'";
    $result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados $query2");
    $file="/srv/www/htdocs/pos/Onlyrec/vn02".$mesm[$mes-1].$dia.$ano.".".$alm;
    $query2 = "COPY (SELECT * FROM pvvn0002 WHERE f2 IN (SELECT f1 FROM pvvn0001 WHERE f4='$fecha') ) TO '$file' WITH DELIMITER ';'";
    $result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados $query2");
    $file="/srv/www/htdocs/pos/Onlyrec/vn03".$mesm[$mes-1].$dia.$ano.".".$alm;
    $query2 = "COPY (SELECT * FROM pvvn0003 WHERE f1 IN (SELECT f1 FROM pvvn0002 WHERE f2 IN (SELECT f1 FROM pvvn0001 WHERE f4='$fecha') ) ) TO '$file' WITH DELIMITER ';'";
    $result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados $query2");
  }
  $query = "SELECT * FROM pvvncm02 WHERE f1 IN (SELECT f1 FROM pvvncm01 WHERE f3='$fecha') ORDER BY f1,f2";
  $result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
  $rows = pg_num_rows($result);
  $file="Onlyrec/v".$mesm[$mes-1].$dia.$alm.".00";
  for($i=0;$i<$rows;$i++)
  {
    $row = pg_fetch_array($result, $i , PGSQL_ASSOC);
    if($row['f8']>0)
    {
      $tmp=$row['f4'].",".$row['f3'].",-".number_format($row['f8'],0,"","").",\n";
      $h = fopen ($file,"a");
      fwrite($h,$tmp);
      fclose($h);
    }
  }  
  if($rows>0)
  {
    $ano=substr($fecha,2,2);
    $file="/srv/www/htdocs/pos/Onlyrec/vncm01".$mesm[$mes-1].$dia.$ano.".".$alm;
    $query2 = "COPY (SELECT * FROM pvvncm01 WHERE f3='$fecha') TO '$file' WITH DELIMITER ';'";
    $result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados $query2");
    $file="/srv/www/htdocs/pos/Onlyrec/vncm02".$mesm[$mes-1].$dia.$ano.".".$alm;
    $query2 = "COPY (SELECT * FROM pvvncm02 WHERE f1 IN (SELECT f1 FROM pvvncm01 WHERE f3='$fecha') ) TO '$file' WITH DELIMITER ';'";
    $result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados $query2");    
  }  
}
function filesmg($alm,$connection,$fecha,$mes,$dia,$aa)
{
  $file1="Onlyrec/m1".$mes.$dia.$aa.".".$alm;
  $file2="Onlyrec/m2".$mes.$dia.$aa.".".$alm;
  $file3="Onlyrec/m3".$mes.$dia.$aa.".".$alm;
  $query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvmg0001.f6,pvmg0001.f7,pvmg0001.f9,pvmg0004.f3 AS f10,pvmg0005.f3 AS f11,pvmg0004.f2 AS f12,pvmg0004.f4 AS f13 FROM pvmg0001,pvmg0004,pvmg0005 WHERE pvmg0001.f13 AND pvmg0001.f11=pvmg0004.f1 AND pvmg0001.f12=pvmg0005.f1 ORDER BY pvmg0001.f1";
  $result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
  $rows = pg_num_rows($result);
  for($i=0;$i<$rows;$i++)
  {
    $row = pg_fetch_array($result, $i , PGSQL_ASSOC);
    $paq=$row['f1'];
    $r="N";
    if($row['f7']=="t")
    {
      $r="S";
    }
    $s="N";
    if($row['f9']=="1")
    {
      $r="S";
    }
    $flle=fecha($row['f10']);
    $fenv=fecha($row['f11']);
    $fglle=fecha($row['f13']);
    if($row['f10']=="2000-01-01")
    {
      $flle="";
    }
    if($row['f11']=="2000-01-01")
    {
      $fenv="";
    }
    if($row['f13']=="2000-01-01")
    {
      $fglle="";
    }
    $tmp1=$paq.",".$row['f3'].",".$row['f4'].",".$fenv.",".$flle.",".$r.",".$s.",\n";
    $h = fopen ($file1,"a");
    fwrite($h,$tmp1);
    fclose($h);
    $query2 = "SELECT * FROM pvmg0002 WHERE f8='$paq' ORDER BY f1";
    $result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados");
    $rows2 = pg_num_rows($result2);
    for($j=0;$j<$rows2;$j++)
    {
      $row2 = pg_fetch_array($result2, $j , PGSQL_ASSOC);
      $fgrab=fecha($row['f5']);
      $ref=str_replace(","," ",$row2['f3']);
      $desc=str_replace(","," ",$row2['f4']);
      $talla=str_replace(","," ",$row2['f7']);
      $tmp2=$paq.",".$row['f3'].",".$row['f4'].",".$fenv.",".$fgrab.",".$row['f6'].",".$row2['f2'].",".$ref.",".$desc.",".$row2['f5'].",".number_format($row2['f6'],0,"","").",".$flle.",".$fglle.",".$row['f12'].",".$talla.",\n";
      $h = fopen ($file2,"a");
      fwrite($h,$tmp2);
      fclose($h);
    }
  }
  $query = "SELECT pvmg0001.f1,pvmg0003.f2,pvmg0003.f3 FROM pvmg0001,pvmg0003 WHERE pvmg0001.f10=pvmg0003.f1 AND pvmg0003.f3='$fecha' ORDER BY pvmg0001.f1";
  $result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
  $rows = pg_num_rows($result);
  for($i=0;$i<$rows;$i++)
  {
    $row = pg_fetch_array($result, $i , PGSQL_ASSOC);
    $fsol=fecha($row['f3']);
    $tmp3=$row['f1'].",".$row['f2'].",".$fsol.",\n";
    $h = fopen ($file3,"a");
    fwrite($h,$tmp3);
    fclose($h);
  }
  $bat="cp /srv/www/htdocs/pos/".$file1." /srv/www/htdocs/pos/pos004/";
  exec($bat);
  $bat="cp /srv/www/htdocs/pos/".$file2." /srv/www/htdocs/pos/pos004/";
  exec($bat);
  $bat="cp /srv/www/htdocs/pos/".$file3." /srv/www/htdocs/pos/pos004/";
  exec($bat);
}
function filecp($alm,$connection,$fecha,$mes,$dia,$mesm,$aa,$ano)
{
  $file="Onlycp/cp$dia$mes$aa.$alm";
  $fec = $ano."-".$mes."-".$dia;
  $query = "SELECT * FROM pvcp0001 where f11='$fec' ORDER BY f1";
  $result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
  $rows = pg_num_rows($result);
  for($i=0;$i<$rows;$i++)
  {
    $row = pg_fetch_array($result, $i , PGSQL_ASSOC);
    $tmp=$row['f1'].",".$row['f2'].",".$row['f3'].",".$row['f4'].",".$row['f5'].",".$row['f6'].",".$row['f7'].",".$row['f8'].",".$row['f9'].",".$row['f10'].",".$row['f11']."\n";
    $h = fopen ($file,"a");
    fwrite($h,$tmp);
    fclose($h);
  }
}
function filenec($alm,$connection,$fecha,$mes,$dia,$aa)
{
  /*
  $tm = date("Ymd",strtotime("last Wednesday"));
  $file="posnc1/pvnc".$tm.".".$alm;
  
  $tm = date("D",strtotime($fecha));
  if($tm=="Wed")
  {
    $query = "SELECT * FROM pvncof01 WHERE NOT f3";
    $result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
    $rows = pg_num_rows($result);
    if($rows!=0)
    {
      $row = pg_fetch_array($result, 0, PGSQL_ASSOC);
      $cc=$row['f1'];
      $query2 = "SELECT * FROM pvncof02 WHERE f2='$cc' ORDER BY f5,f3";
      $result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
      $rows2 = pg_num_rows($result2);
      if($rows2!=0)
      {
	$file="posnc1/pvnc".str_replace("-","",$fecha).",".$alm;
	
	for($i=0;$i<$rows2;$i++)
	{
	  $row2 = pg_fetch_array($result2, $i , PGSQL_ASSOC);
	  $tmp1=$row['f1'].",".$row['f2'].",".$row['f3'].",".$row['f4'].",".$row['f5'].",".$row['f6'].",".$alm.",".$fecha."\n";
	  $h = fopen ($file,"a");
	  fwrite($h,$tmp1);
	  fclose($h);
	}
      }
      $query = "UPDATE pvncof01 SET f3 = 'y'";
      $result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
    }
  }
  $bat="cp /srv/www/htdocs/pos/".$file." /srv/www/htdocs/pos/Onlyrec/";
  exec($bat);
  */
  $bat="cp /srv/www/htdocs/pos/Onlynec/pvnc* /srv/www/htdocs/pos/Onlyrec/";
  exec($bat);
}
function fecha($a)
{
  $h=substr($a,5,2).substr($a,8,2).substr($a,0,4);
  return $h;
}
function filecuadre($me,$di,$an,$alm,$connection)
{
  $f1=$an."-".$me."-1";
  $f2=$an."-".$me."-".$di;
  $tm  = substr($an,2,2);
  $alm = str_pad($alm,2,"0",STR_PAD_LEFT);
  $file= "Onlyrec/pvcv".$me.$tm.".".$alm;
  $bat = "rm ".$file;
  exec($bat);
  $query = "SELECT * FROM pvcv0001 WHERE f3>='$f1' AND f3<='$f2' ORDER BY f1 ";
  $result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
  $rows = pg_num_rows($result);
  for($i=0;$i<$rows;$i++)
  {
    $row = pg_fetch_array($result,$i, PGSQL_ASSOC);
    $idcv=$row['f1'];
    $dini=cadena(substr($row['f3'],8,2),2);
    $dfin=cadena(substr($row['f4'],8,2),2);
    if($dini<=$dfin)
    {
      $feci=$row['f3'];
      $fecf=$row['f4'];
      $tmp="S,".$dini.",".$dfin;
      $query2 = "SELECT * FROM pvmv0001 WHERE f13=$idcv ORDER BY f1";
      $result2 = pg_query($connection, $query2) or die("Error in query: $query." . pg_last_error($connection));
      $rows2 = pg_num_rows($result2);
      $query3 = "SELECT * FROM pvmv0003 WHERE f8=$idcv ORDER BY f1";
      $result3 = pg_query($connection, $query3) or die("Error in query: $query." . pg_last_error($connection));
      $rows3 = pg_num_rows($result3);
      $query4 = "SELECT * FROM pvvn0001 WHERE f19=$idcv ORDER BY f1";
      $result4 = pg_query($connection, $query4) or die("Error in query: $query." . pg_last_error($connection));
      $rows4 = pg_num_rows($result4);
      
      $totcaj = 0;
      for($j=0;$j<$rows2;$j++) {
      	$row2 = pg_fetch_array($result2,$j,PGSQL_ASSOC);
      	$totcaj+= $row2['f10'];
	  }
      for($j=0;$j<$rows3;$j++) {
      	$row3 = pg_fetch_array($result3,$j,PGSQL_ASSOC);
      	$totcaj+= $row3['f5'];
      }
      for($j=0;$j<$rows4;$j++) {
      	$row4 = pg_fetch_array($result4,$j,PGSQL_ASSOC);
      	$totcaj+= $row4['f15']-$row4['f18'];
      }
      $tmp.=",".number_format($totcaj,0,"","");
    
      for($j=1;$j<30;$j++)
      {
        $tmp.=",0";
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
  $tmp = "ping -c 1 -w 1 cm01.almacenesonly.com";
  $bat = shell_exec($tmp);
  $lineas = explode("\n",$bat);
  if(count($lineas)==7)
  {
    $uspc= userpc();
    $bat = "sudo -u ".$uspc." scp ".$file." cm01@cm01.almacenesonly.com:/home/cm01/Onlyrec/Dia/";
    exec($bat);
    $query = "UPDATE pvcv0001 SET f8='2' WHERE f3>='$f1' AND f3<='$f2' AND NOT f1 = (SELECT max(f1) FROM pvcv0001)";
    $result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
  }else{
    $uspc= userpc();
    $bat = "sudo -u ".$uspc." scp ".$file." cm01@fwl.almacenesonly.com:/home/cm01/Onlyrec/Dia/";
    exec($bat);
    $query = "UPDATE pvcv0001 SET f8='2' WHERE f3>='$f1' AND f3<='$f2' AND NOT f1 = (SELECT max(f1) FROM pvcv0001)";
    $result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
  }
}
?>
