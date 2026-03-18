<?
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("ENE","FEB","MAR","ABR","MAY","JUN","JUL","AGO","SEP","OCT","NOV","DIC");
$sid=$_GET["sid"];
session_id($sid);
session_start();
$c2=$_SESSION["c2"];
$c3=$_SESSION["c3"];
$c4=$_SESSION["c4"];
$alm=$_SESSION["alm"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="VOLANTE DE VENTAS";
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
  $d1=$_GET["d1"];//FECHA
  $tmp="<META http-equiv=\"refresh\" content=\"1; URL=posxtrif1.php?sid=".$sid."&d1=$d1\">";
  echo $tmp;
  ?></HEAD>
  <BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
  <BR><BR><BR><BR><BR>
  <?
  
  //Discriminacion Ventas por Departamento
  $query = "select t1.f1 as sc,t2.* from pvsc0001 as t1, pviv0001 as t2 where t1.f3=t2.f1;";
  $result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
  $rows = pg_num_rows($result);
  for($i=0;$i<$rows;$i++)
  {
    $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
    $nsec = $row['sc'];
    $civa[$nsec]=$row['f1'];
    $piva[$nsec]=$row['f2'];
    $tiva[$nsec]=$row['f3'];
    $pciva[$row['f1']]=$row['f2'];
    $bviva[$row['f1']]=0;
    $viva[$row['f1']]=0;
    //echo "$nsec";
  }

  
  
  $idv="____".substr($d1,5,2).substr($d1,8,2).substr($d1,2,2);
  define('FPDF_FONTPATH','font/');
  require('fpdf.php');
  $bat="rm /srv/www/htdocs/pos/reportes/volventas.pdf";
  exec($bat);
  $t="VENTAS DIARIAS DE ".$mesm[substr($d1,5,2)-1]."/".substr($d1,8,2)."/".substr($d1,0,4)." -- ALMACEN ".$alm;
  $rep= new MPDF();
  $rep->Open();
  $rep->AliasNbPages();
  $tmpu=strtoupper($c2);
  $rep->SetAuthor($tmpu);
  $rep->SetTitle($t);
  $rep->AddPage();
  $rep->SetFont('Times','',8);
  $vtot1=0;
  $vtot2=0;
  $vtot3=0;
  $query = "SELECT pvmv0001.f3 AS f1,pvmv0001.f6 AS f2,pvmv0001.f7 AS f3,pvmv0001.f8 AS f4,pvmv0001.f9 AS f5,pvmv0001.f10 AS f6,pvmv0001.f11 AS f7,pvmv0001.f12 AS f8,pvpr0001.f2 AS f9,pvpr0001.f3 AS f10 from pvmv0001 left outer join pvpr0001 on (pvmv0001.f12=pvpr0001.f1 ) WHERE pvmv0001.f4='$d1' ORDER BY pvmv0001.f3;";
  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
  $rows = pg_num_rows($result);
  if($rows!=0)
  {
    $rep->Ln(1);
    $rep->SetX($rep->GetX()+50);
    $rep->Cell(20,4,"> CAJAS REGISTRADORAS",0,1,'L');
    $rep->SetX($rep->GetX()+50);
    $rep->Cell(95,0,'',1,1);
    $g=1;
    $rep->SetFillColor(145,207,255);
    $rep->SetFont('Times','',7);
    $rep->SetX($rep->GetX()+50);
    $rep->Cell(6,4,"CAJ",B,0,'C',1);
    $rep->Cell(18,4,"VENTA",B,0,'C',1);
    $rep->Cell(6,4,"#REP",B,0,'C',1);
    $rep->Cell(10,4,"HrINI",B,0,'C',1);
    $rep->Cell(10,4,"HrCIE",B,0,'C',1);
    $rep->Cell(7,4,"Tran",B,0,'C',1);
    $rep->Cell(7,4,"ApCj",B,0,'C',1);
    $rep->Cell(8,4,"CdCAJ",B,0,'C',1);
    $rep->Cell(23,4,"NOMBRES",B,1,'C',1);
    $rep->bodycol();
    for($i=0;$i<$rows;$i++)
    {
      $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
      $vtot1+=$row['f6'];
      $rep=cambcol($g,$rep);
      $g=($g==1)?0:1;
      $rep->SetX($rep->GetX()+50);
      $rep->Cell(6,4,$row['f1'],0,0,'C',1);
      $rep->Cell(18,4,"$ ".number_format($row['f6'],2),0,0,'R',1);
      $rep->Cell(6,4,$row['f7'],0,0,'C',1);
      $rep->Cell(10,4,$row['f2'],0,0,'C',1);
      $rep->Cell(10,4,$row['f3'],0,0,'C',1);
      $rep->Cell(7,4,$row['f4'],0,0,'C',1);
      $rep->Cell(7,4,$row['f5'],0,0,'C',1);
      $rep->Cell(8,4,$row['f8'],0,0,'C',1);
      $nom=rtrim($row['f10'])." ".rtrim($row['f9']);
      $rep->Cell(23,4,substr($nom,0,15),0,1,'L',1);
    }
    $rep->SetFillColor(205,255,213);
    $rep->SetX($rep->GetX()+50);
    $rep->SetFont('Times','',8);
    $rep->Cell(6,4,"SbT ",0,0,'L',1);
    $rep->SetFont('Times','B');
    $rep->Cell(30,4,"$ ".number_format($vtot1,2),0,1,'R',1);
    $rep->Ln(2);
    $rep->SetFont('Times','',7);
  }
  $query = "SELECT pvvn0001.f3 AS f1,pvvn0001.f6 AS f2,pvvn0001.f7 AS f3,pvvn0001.f8 AS f4,pvvn0001.f9 AS f5,pvvn0001.f15 AS f6,pvvn0001.f10 AS f7,pvvn0001.f11 AS f8, pvvn0001.f17 as f11, pvvn0001.f18 as f12 from pvvn0001 WHERE pvvn0001.f4='$d1' ORDER BY pvvn0001.f3;";
  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
  $rows = pg_num_rows($result);
  $query2 = "SELECT pvvn0001.f3 AS f1,sum(pvvn0003.f8) AS f2 from pvvn0001, pvvn0002, pvvn0003 WHERE pvvn0001.f4='$d1' AND pvvn0001.f1=pvvn0002.f2 AND pvvn0002.f1=pvvn0003.f1 AND pvvn0003.f4=0 GROUP BY pvvn0001.f3 ORDER BY pvvn0001.f3;";
  $result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados");
  $rows2 = pg_num_rows($result2);
  $j=0;
  $row2 =($j<$rows2)?pg_fetch_array($result2, $j, PGSQL_ASSOC):"";
  $query3 = "SELECT sum(f7) as f1 from pvvncm01 WHERE f3='$d1';";
  $result3 = pg_query($connection, $query3) or die("No tiene acceso a esto o datos duplicados");
  $row3 =pg_fetch_array($result3, 0, PGSQL_ASSOC);
  $cammer = $row3['f1'];
  if($rows!=0)
  {
    $rep->SetX($rep->GetX()+50);
    // $rep->Cell(20,4,"> CAJAS POS",0,1,'L'); SE COMENTA YA QUE NO HAY TRANSACCIONES POS
    $rep->Cell(20,4,"> CAJAS",0,1,'L');
    $rep->SetX($rep->GetX()+50);
    $rep->Cell(95,0,'',1,1);
    $g=1;
    $rep->SetFillColor(145,207,255);
    $rep->SetFont('Times','',7);
    $rep->SetX($rep->GetX()+50);
    $rep->Cell(5,4,"CAJ",B,0,'C',1);
    $rep->Cell(13,4,"VentaNeta",B,0,'C',1);
    $rep->Cell(12,4,"VentaBonos",B,0,'C',1);
    $rep->Cell(9,4,"ImpBol",B,0,'C',1);
    $rep->Cell(9,4,"AjCamb",B,0,'C',1); 
    $rep->Cell(13,4,"VentaAju",B,0,'C',1);
    $rep->Cell(6,4,"#REP",B,0,'C',1);
    $rep->Cell(8,4,"HrINI",B,0,'C',1);
    $rep->Cell(8,4,"HrCIE",B,0,'C',1);
    $rep->Cell(6,4,"Tran",B,0,'C',1);
    $rep->Cell(5,4,"Caj",B,1,'C',1);
    $rep->bodycol();
    $vt=array("");
    for($i=0;$i<$rows;$i++)
    {
      $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
      $bon = 0;
      if($row2['f1']==$row['f1'])
      {
	$bon = $row2['f2'];
	$j++;
	$row2 =($j<$rows2)?pg_fetch_array($result2, $j, PGSQL_ASSOC):"";
      }      
      $vtot3+=$row['f6']-$row['f12'];
      $vt[0]+=$row['f6'];
      $vt[1]+=$row['f11'];
      $vt[2]+=$row['f12'];
      $vt[3]+=$bon;
      $rep=cambcol($g,$rep);
      $g=($g==1)?0:1;
      $rep->SetX($rep->GetX()+50);
      $rep->Cell(5,4,$row['f1'],0,0,'C',1);
      $rep->Cell(13,4,number_format($row['f6']-$row['f11']-$bon,0,',','.'),0,0,'R',1);
      $rep->Cell(12,4,number_format($bon,0,',','.'),0,0,'R',1);
      $rep->Cell(9,4,number_format($row['f11'],0,',','.'),0,0,'R',1);
      // $rep->Cell(9,4,number_format($row['f12'],0,',','.'),0,0,'R',1); SE COMENTA PARA MOSTRAR EL VALOR AJUSTADO EN CEROS, 
      $rep->Cell(9,4,number_format($row['f12']-$row['f12'],0,',','.'),0,0,'R',1);
      // $rep->Cell(13,4,number_format($row['f6']-$row['f12'],0,',','.'),0,0,'R',1); SE COMENTA PARA MOSTRAR EL VALOR DE LA VENTA AJUSTADA CON EL AJUSTE INCLUÍDO, EVITA CONFUSIONES EN EL CUADRE FINAL DEL ALMACÉN
      $rep->Cell(13,4,number_format($row['f6'],0,',','.'),0,0,'R',1);
      $rep->Cell(6,4,$row['f7'],0,0,'C',1);
      $rep->Cell(8,4,substr($row['f2'],0,5),0,0,'C',1);
      $rep->Cell(8,4,substr($row['f3'],0,5),0,0,'C',1);
      $rep->Cell(6,4,$row['f11'],0,0,'C',1);
      $rep->Cell(5,4,$row['f8'],0,1,'C',1);      
    }
    $rep->SetFillColor(205,255,213);
    $rep->SetX($rep->GetX()+50);
    $rep->SetFont('Times','',8);
    $rep->Cell(5,4,"SbT ",0,0,'L',1);
    $rep->SetFont('Times','B',7);
    $rep->Cell(13,4,number_format($vt[0]-$vt[1]-$vt[3],0,',','.'),0,0,'R',1);
    $rep->Cell(12,4,number_format($vt[3],0,',','.'),0,0,'R',1);
    $rep->Cell(9,4,number_format($vt[1],0,',','.'),0,0,'R',1);
    // $rep->Cell(9,4,number_format($vt[2],0,',','.'),0,0,'R',1); COMENTADO PARA MOSTRAR EL VALOR AJUSTADO EN CEROS Y NO HAYA CONFUSIONES EN EL CUADRE FINAL
    $rep->Cell(9,4,number_format($vt[2]-$vt[2],0,',','.'),0,0,'R',1);
    // $rep->Cell(13,4,number_format($vt[0]-$vt[2],0,',','.'),0,1,'R',1); COMENTADO PARA MOSTRAR EL VALOR TOTAL DE LA VENTA AJUSTADA CON LOS AJUSTES INCLUÍDOS.
    $rep->Cell(13,4,number_format($vt[0],0,',','.'),0,1,'R',1);
    $rep->Ln(2);
    $rep->SetFont('Times','',7);
  }
  $query = "SELECT pvmv0003.f3 AS f1,pvmv0003.f5 AS f2,pvmv0003.f6 AS f3,pvmv0003.f7 AS f4,pvpr0001.f2 AS f5,pvpr0001.f3 AS f6 FROM pvmv0003,pvpr0001 WHERE pvmv0003.f4='$d1' AND pvmv0003.f7=pvpr0001.f1";
  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
  $rows = pg_num_rows($result);
  if($rows!=0)
  {
    $rep->SetX($rep->GetX()+50);
    $rep->SetFont('Times','',8);
    $rep->Cell(20,4,"> CAJAS MECANICAS",0,1,'L');
    $rep->SetX($rep->GetX()+50);
    $rep->Cell(95,0,'',1,1);
    $g=1;
    $rep->SetFont('Times','',7);
    $rep->SetFillColor(145,207,255);
    $rep->SetX($rep->GetX()+50);
    $rep->Cell(10,4,"CAJ",B,0,'C',1);
    $rep->Cell(20,4,"VENTA",B,0,'C',1);
    $rep->Cell(10,4,"REPOS",B,0,'C',1);
    $rep->Cell(10,4,"CdCAJ",B,0,'C',1);
    $rep->Cell(45,4,"NOMBRES",B,1,'C',1);
    $rep->bodycol();
    for($i=0;$i<$rows;$i++)
    {
      $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
      $vtot2+=$row['f2'];
      $rep=cambcol($g,$rep);
      $g=($g==1)?0:1;
      $rep->SetX($rep->GetX()+50);
      $rep->Cell(10,4,$row['f1'],0,0,'C',1);
      $rep->Cell(20,4,"$ ".number_format($row['f2'],2),0,0,'R',1);
      $rep->Cell(10,4,$row['f3'],0,0,'C',1);
      $rep->Cell(10,4,$row['f4'],0,0,'C',1);
      $nom=rtrim($row['f5'])." ".rtrim($row['f6']);
      $rep->Cell(45,4,substr($nom,0,28),0,1,'L',1);
    }
    $rep->SetFillColor(205,255,213);
    $rep->SetFont('Times','',8);
    $rep->SetX($rep->GetX()+50);
    $rep->Cell(6,4,"SbT ",0,0,'L',1);
    $rep->SetFont('Times','B');
    $rep->Cell(30,4,"$ ".number_format($vtot2,2),0,1,'R',1);
    $rep->Ln(2);
    $rep->SetFont('Times','',7);
  }
  // $vtotv=$vtot1+$vtot2+$vt[0]-$vt[1];SE COMENTA PARA NO VER EL VALOR DE LA VENTA NETA SINO EL VALOR DE LA VENTA AJUSTADA COMO SUBTOTAL VENTA
  // $vtotv=$vt[0]-$vt[2];COMENTADO PARA QUE NO DESCUENTE EL VALOR DE LOS AJUSTES EN EL SUBTOTAL DE LA VENTA
  $vtotv=$vt[0];
  $vtot=$vtotv-$vt[3]-$cammer;
  $vtot2=$vt[0]-$vt[2];
  $rep->SetX($rep->GetX()+50);
  $rep->SetFont('Times','B',10);
  $rep->Cell(45,4,"> Subtotal Venta : ",0,0,'L');
  $rep->Cell(25,4,number_format($vtotv,0,',','.'),0,1,'R');
  $rep->SetX($rep->GetX()+50);
  $rep->Cell(45,4,"- Venta de Bonos : ",0,0,'L');
  $rep->Cell(25,4,number_format($vt[3],0,',','.'),0,1,'R');
  $rep->SetX($rep->GetX()+50);
  $rep->Cell(45,4,"- Cambios Mercancia : ",0,0,'L');
  $rep->Cell(25,4,number_format($cammer,0,',','.'),0,1,'R');
  $rep->Cell(50);
  $rep->Cell(45,4,"> TOTAL VENTA GENERAL : ",0,0,'L');
  $rep->Cell(25,4,number_format($vtot,0,',','.'),0,1,'R');
  $rep->Cell(50);
  //$rep->Cell(45,4,"> TOTAL A CUADRAR : ",0,0,'L');
  //$rep->Cell(25,4,number_format($vtot2,0,',','.'),0,1,'R');
  //$rep->Cell(50);
  $rep->SetFont('Times','',8);
  $rep->Cell(20,4,"> ELABORADO POR : ".rtrim($c4)." ".rtrim($c2),0,1,'L');
  $rep->Ln(3);
  $rep->SetX($rep->GetX()+50);
  $rep->Cell(35,8,">> TOTAL RECTIFICADO ",0,0,'L');
  $rep->Cell(45,8,"",1,1,'L');
  $rep->Ln(1);
  $rep->Output("reportes/volventas.pdf");
  $tmp="lpr -#2 -P lp reportes/volventas.pdf";
  exec($tmp);
  $query = "UPDATE pvct0002 SET f6=$vtot,f7=1 WHERE f1='$d1'";
  $result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
  //------------------DEVOLUCIONES DE VENTAS -------------------------------------------------
  $idv="____".substr($d1,5,2).substr($d1,8,2).substr($d1,2,2);
  $query = "SELECT * FROM pvmv0002 WHERE f1 LIKE '$idv' AND f9=1 ORDER BY f1";
  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
  $rows = pg_num_rows($result);
  if($rows!=0)
  {
    $bat="rm /srv/www/htdocs/pos/reportes/devventas.pdf";
    exec($bat);
    $t="DEVOLUCIONES VENTAS DE ".$mesm[substr($d1,5,2)-1]."/".substr($d1,8,2)."/".substr($d1,0,4)." -- ALMACEN ".$alm;
    $rep= new MPDF();
    $rep->Open();
    $rep->AliasNbPages();
    $tmpu=strtoupper($c2);
    $rep->SetAuthor($tmpu);
    $rep->SetTitle($t);
    $rep->AddPage();
    $rep->SetFont('Times','',8);
    $rep->headcol();
    $rep->SetX($rep->GetX()+50);
    $rep->Cell(25,4,"CAJA No.",B,0,'C',1);
    $rep->Cell(25,4,"TRANS. No.",B,0,'C',1);
    $rep->Cell(45,4,"VALOR",B,1,'C',1);
    $rep->bodycol();
    $vtot3=0;
    for($i=0;$i<$rows;$i++)
    {
      $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
      $vtot3+=$row['f8'];
      $rep->SetX($rep->GetX()+50);
      $rep->Cell(25,4,substr($row['f1'],2,2),0,0,'C',1);
      $rep->Cell(25,4,$row['f2'],0,0,'C',1);
      $rep->Cell(45,4,"$ ".number_format($row['f8'],2),0,1,'R',1);
    }
    $rep->Ln(2);
    $rep->SetX($rep->GetX()+50);
    $rep->SetFont('Times','B',10);
    $rep->Cell(20,4,"> TOTAL DEVOLUCIONES : ".number_format($vtot3,2),0,1,'L');
    $rep->SetFont('Times','',8);
    $rep->SetX($rep->GetX()+50);
    $rep->Cell(20,4,"> ELABORADO POR : ".rtrim($c4)." ".rtrim($c2),0,1,'L');
    $rep->Ln(3);
    $rep->SetX($rep->GetX()+50);
    $rep->Cell(35,8,">> FIRMA APROBADO ",0,0,'L');
    $rep->Cell(45,8,"",B,1,'L');
    $rep->Ln(1);
    $rep->Output("reportes/devventas.pdf");
    $tmp="lpr -#2 -P lp reportes/devventas.pdf";
    exec($tmp);
  }
  
  //------------------VENTA DE BONOS -------------------------------------------------
  $query = "SELECT pvvn0001.f3 AS caj,pvvn0003.* from pvvn0001, pvvn0002, pvvn0003 WHERE pvvn0001.f4='$d1' AND pvvn0001.f1=pvvn0002.f2 AND pvvn0002.f1=pvvn0003.f1 AND pvvn0003.f4=0 ORDER BY pvvn0001.f3,pvvn0003.f1;";
  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
  $rows = pg_num_rows($result);
  if($rows!=0)
  {
    $bat="rm /srv/www/htdocs/pos/reportes/ventasbonos.pdf";
    exec($bat);
    $t="VENTA DE BONOS DE ".$mesm[substr($d1,5,2)-1]."/".substr($d1,8,2)."/".substr($d1,0,4)." -- ALMACEN ".$alm;
    $rep= new MPDF();
    $rep->Open();
    $rep->AliasNbPages();
    $tmpu=strtoupper($c2);
    $rep->SetAuthor($tmpu);
    $rep->SetTitle($t);
    $rep->AddPage();
    $rep->SetFont('Times','',8);
    $rep->headcol();
    $rep->SetX($rep->GetX()+50);
    $rep->Cell(8,4,"CAJA",B,0,'C',1);
    $rep->Cell(25,4,"FACT No.",B,0,'C',1);
    $rep->Cell(16,4,"BONO",B,0,'C',1);
    $rep->Cell(10,4,"CANT",B,0,'C',1);
    $rep->Cell(30,4,"VALOR TOTAL",B,1,'C',1);
    $rep->bodycol();
    $vtot=0;
    for($i=0;$i<$rows;$i++)
    {
      $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
      $vtot+=$row['f8'];
      $rep->Cell(50);
      $rep->Cell(8,4,$row['caj'],0,0,'C',1);
      $rep->Cell(25,4,$row['f1'],0,0,'C',1);
      $rep->Cell(16,4,"$ ".number_format($row['f7'],0,',','.'),0,0,'R',1);
      $rep->Cell(10,4,number_format($row['f5'],0,',','.'),0,0,'R',1);
      $rep->Cell(30,4,"$ ".number_format($row['f8'],0,',','.'),0,1,'R',1);
    }
    $rep->Ln(2);
    $rep->Cell(50);
    $rep->SetFont('Times','B',10);
    $rep->Cell(20,4,"> TOTAL BONOS : ".number_format($vtot,0,',','.'),0,1,'L');
    $rep->SetFont('Times','',8);
    $rep->Ln(3);
    $rep->Cell(50);    
    $rep->Cell(20,4,"> ELABORADO POR : ".rtrim($c4)." ".rtrim($c2),0,1,'L');
    $rep->Output("reportes/ventasbonos.pdf");
    $tmp="lpr -#2 -P lp reportes/ventasbonos.pdf";
    exec($tmp);    
  }
  
  // -------------- Cajas POS ----------------------------
  $bat="rm /srv/www/htdocs/pos/reportes/infodiaventas.pdf";
  exec($bat);
  $t="COMPROBANTE INFORME DIARIO DE VENTAS DE ALMACEN - ".$mesm[substr($d1,5,2)-1]."/".substr($d1,8,2)."/".substr($d1,0,4)."-ALMACEN ".$alm;
  $rep= new PDF();
  $rep->Open();
  $rep->AliasNbPages();
  $tmpu=strtoupper($c2);
  $rep->SetAuthor($tmpu);
  $rep->SetTitle($t);
  $rep->AddPage();
  $rep->Cell(20,4,"* Provisional",0,1,'L');
  $rep->SetFont('Times','',10);
  $rep->Cell(20,4,"Empresa : ",0,0,'L');	
  $rep->SetFont('Times','',8);
  $rep->Cell(0,4,"RODRIGUEZ FRANCO Y CIA S.C.S. ORGANIZACION NACIONAL DE COMERCIO - ONLY",0,1,'L');
  $rep->SetFont('Times','',10);
  $rep->Cell(20,4,"NIT : ",0,0,'L');	
  $rep->SetFont('Times','',8);
  $rep->Cell(0,4,"860.036.892-9",0,1,'L');
  $rep->SetFont('Times','',10);
  $rep->Cell(20,4,"Fecha : ",0,0,'L');	
  $rep->SetFont('Times','',8);
  $rep->Cell(0,4,$mesm[substr($d1,5,2)-1]."/".substr($d1,8,2)."/".substr($d1,0,4),0,1,'L');
  
  $tot = array("");
  $vtot1=0;
  $vtot2=0;
  $vtot3=0;
  $vtot4=0;
  $ntot2=0;
  $ntot3=0;
  $ntot4=0;
  
  $query = "SELECT t1.*,t2.f4 as pre from pvvn0001 as t1,pvct0005 as t2 WHERE t1.f4='$d1' and t1.f12=t2.f1 and t1.f3=t2.f2 ORDER BY t1.f3;";
  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
  $rows = pg_num_rows($result);
  if($rows!=0)
  {
    $rep->Ln(1);
    $rep->Cell(20,4,"> CAJAS ALMACEN",0,1,'L');
    $rep->Cell(180,0,'',1,1);
    $g=1;
    $rep->SetFillColor(145,207,255);
    $rep->Ln(3);
    $rep->SetFont('Times','',10);
    $rep->Cell(6,8,"Caj",'B',0,'C',1);	
    $rep->Cell(8,8,"#Trn",'B',0,'C',1);
    $rep->Cell(23,8,"Trans Ini",'B',0,'C',1);
    $rep->Cell(23,8,"Trans Fin",'B',0,'C',1);
    $rep->Cell(18,8,"Venta Total",'B',0,'C',1);
    $rep->Cell(18,8,"Imp. Bolsa",'B',0,'C',1);
    $rep->Cell(22,8,"Total Venta",'B',0,'C',1);
    $rep->Cell(18,8,"Aj.Cambio",'B',0,'C',1);
    $rep->Cell(22,8,"Venta Ajustada",'B',0,'C',1);
    $rep->Cell(18,8,"** Iva",'B',1,'C',1);
    
    $rep->SetFont('Times','',8);
    $rep->bodycol();
    
    $query2 = "SELECT sum(f7) AS f1,count(f7) as f2,f3,min(f1) as f4,max(f1) as f5  FROM pvvncm01 WHERE f3='$d1' GROUP BY f3";  
    $result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados");
    $rows2 = pg_num_rows($result2);    
    for($i=0;$i<$rows2;$i++)
    {
      $row2 = pg_fetch_array($result2, $i, PGSQL_ASSOC);
      $valbono =$row2['f1'];
      $ivabono = round($row2['f1']*$tiva[1]);
      $baseivabono = $valbono-$ivabono;
      $transbono =$row2['f2'];
      
      $vtot1-=$row2['f1'];
      $tot[2]-=$row2['f1'];
      $tot[1]-=$ivabono;
      $rep=cambcol($g,$rep);
      $g=($g==1)?0:1;
      $rep->Cell(6,4,"-",0,0,'C',1);
      $rep->Cell(8,4,$row2['f2'],0,0,'C',1);
      $rep->Cell(23,4,"DEV".str_pad($row2['f4'],10,"0",STR_PAD_LEFT),0,0,'C',1);
      $rep->Cell(23,4,"DEV".str_pad($row2['f5'],10,"0",STR_PAD_LEFT),0,0,'C',1);	
      $rep->Cell(18,4,"$ ".number_format(-$row2['f1'],0,',','.'),0,0,'R',1);
      $rep->Cell(18,4,"$ ".number_format(0,0,',','.'),0,0,'R',1);
      $rep->Cell(22,4,"$ ".number_format(-$row2['f1'],0,',','.'),0,0,'R',1);        
      $rep->Cell(18,4,"$ ".number_format(0,0,',','.'),0,0,'R',1);        
      $rep->Cell(22,4,"$ ".number_format(-$row2['f1'],0,',','.'),0,0,'R',1);
      $rep->Cell(18,4,"$ ".number_format(-$ivabono,0,',','.'),0,1,'R',1);      
    }
    
    for($i=0;$i<$rows;$i++)
    {
      $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
      if($row['f8']>0)
      {
        $vtot1+=$row['f15'];
        $tot[0]+=$row['f17'];
        $tot[1]+=$row['f16'];
        $tot[2]+=$row['f15'];
        $tot[3]+=$row['f18'];
        $rep=cambcol($g,$rep);
        $g=($g==1)?0:1;
        $rep->Cell(6,4,$row['f3'],0,0,'C',1);
        $rep->Cell(8,4,$row['f8'],0,0,'C',1);
        $rep->Cell(23,4,$row['f20'],0,0,'C',1);
        $rep->Cell(23,4,$row['f21'],0,0,'C',1);	
        $rep->Cell(18,4,"$ ".number_format($row['f15']-$row['f17'],0,',','.'),0,0,'R',1);
        $rep->Cell(18,4,"$ ".number_format($row['f17'],0,',','.'),0,0,'R',1);
        $rep->Cell(22,4,"$ ".number_format($row['f15'],0,',','.'),0,0,'R',1);        
        $rep->Cell(18,4,"$ ".number_format($row['f18'],0,',','.'),0,0,'R',1);        
        $rep->Cell(22,4,"$ ".number_format($row['f15']-$row['f18'],0,',','.'),0,0,'R',1);
        $rep->Cell(18,4,"$ ".number_format($row['f16'],0,',','.'),0,1,'R',1);
      }
    }
    $rep->SetFillColor(205,255,213);
    $rep->SetFont('Times','',10);
    $rep->Cell(60,5,"Totales ",0,0,'R',1);
    $rep->SetFont('Times','B');
    $rep->Cell(18,5,number_format($tot[2]-$tot[0],0,',','.'),0,0,'R',1);
    $rep->Cell(18,5,number_format($tot[0],0,',','.'),0,0,'R',1);
    $rep->Cell(22,5,number_format($tot[2],0,',','.'),0,0,'R',1);
    $rep->Cell(18,5,number_format($tot[3],0,',','.'),0,0,'R',1);
    $rep->Cell(22,5,number_format($tot[2]-$tot[3],0,',','.'),0,0,'R',1);
    $rep->Cell(18,5,number_format($tot[1],0,',','.'),0,1,'R',1);
    
    $rep->Ln(2);
    $rep->SetFont('Times','',7);
    
    $rep->Ln(1);
    $rep->Cell(20,4,">TOTALES POR MEDIOS DE PAGO",0,1,'L');
    $rep->Cell(150,0,'',1,1);
    $g=1;
    $rep->SetFillColor(145,207,255);
    $rep->Ln(3);
    $rep->SetFont('Times','',10);
    $rep->Cell(6,8,"Caj",'B',0,'C',1);	
    $rep->Cell(35,4,"Efectivo",'B',0,'C',1);
    $rep->Cell(35,4,"T. Debito",'B',0,'C',1);
    $rep->Cell(35,4,"Bonos",'B',0,'C',1);
    $y = $rep->GetY()+4;
    $rep->Cell(25,8,"Total",'B',1,'C',1);	
    $rep->setY($y);
    $rep->Cell(6);
    $rep->Cell(10,4,"#Trn",'B',0,'C',1);
    $rep->Cell(25,4,"Valor",'B',0,'C',1);
    $rep->Cell(10,4,"#Trn",'B',0,'C',1);
    $rep->Cell(25,4,"Valor",'B',0,'C',1);
    $rep->Cell(10,4,"#Trn",'B',0,'C',1);
    $rep->Cell(25,4,"Valor",'B',1,'C',1);
    $rep->SetFont('Times','',8);
    $rep->bodycol();
    
    $rep=cambcol($g,$rep);
    $vt = 0;
    $g=($g==1)?0:1;
    $rep->Cell(6,4,"-",0,0,'C',1);
    $rep->Cell(10,4,'',0,0,'C',1);			
    $rep->Cell(25,4,"$ ".number_format(0,2,',','.'),0,0,'R',1);
    
    $rep->Cell(10,4,'',0,0,'C',1);			
    $rep->Cell(25,4,"$ ".number_format(0,2,',','.'),0,0,'R',1);
	    
    $ntot4-=$transbono;
    $vtot4-=$valbono;
    $vt-=$valbono;
    $rep->Cell(10,4,$transbono,0,0,'C',1);			
    $rep->Cell(25,4,"$ ".number_format(-$valbono,2,',','.'),0,0,'R',1);
    $rep->Cell(25,4,"$ ".number_format($vt,2,',','.'),0,1,'R',1);
    
    for($i=0;$i<$rows;$i++)
    {
      $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
      $vt = 0;
      $id = $row['f1'];
      $query2 = "SELECT f2,count(f2) AS nt,sum(f10)-sum(f14)-sum(f15) as val from pvvn0002 WHERE f2='$id' AND NOT f10=0 group by f2;";
      $result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados");
      $rows2 = pg_num_rows($result2);
      $row2 = ($rows2>0)?pg_fetch_array($result2, 0, PGSQL_ASSOC):array();
      $query3 = "SELECT f2,count(f2) AS nt,sum(f11) as val from pvvn0002 WHERE f2='$id' AND NOT f11=0 group by f2;";
      $result3 = pg_query($connection, $query3) or die("No tiene acceso a esto o datos duplicados");
      $rows3 = pg_num_rows($result3);
      $row3 = ($rows3>0)?pg_fetch_array($result3, 0, PGSQL_ASSOC):array();
      $query4 = "SELECT f2,count(f2) AS nt,sum(f12) as val from pvvn0002 WHERE f2='$id' AND NOT f12=0 group by f2;";
      $result4 = pg_query($connection, $query4) or die("No tiene acceso a esto o datos duplicados");
      $rows4 = pg_num_rows($result4);
      $row4 = ($rows4>0)?pg_fetch_array($result4, 0, PGSQL_ASSOC):array();
      
      if(($row2['nt']+$row3['nt']+$row4['nt'])>0)
      {
        $ntot2+=$row2['nt'];
        $vtot2+=$row2['val'];
        $vt+=$row2['val'];
        $rep=cambcol($g,$rep);
        $g=($g==1)?0:1;
        $rep->Cell(6,4,$row['f3'],0,0,'C',1);
        $rep->Cell(10,4,$row2['nt'],0,0,'C',1);			
        $rep->Cell(25,4,"$ ".number_format($row2['val'],2,',','.'),0,0,'R',1);
        
        $ntot3+=$row3['nt'];
        $vtot3+=$row3['val'];
        $vt+=$row3['val'];
        $rep->Cell(10,4,$row3['nt'],0,0,'C',1);			
        $rep->Cell(25,4,"$ ".number_format($row3['val'],2,',','.'),0,0,'R',1);
          
        $ntot4+=$row4['nt'];
        $vtot4+=$row4['val'];
        $vt+=$row4['val'];
        $rep->Cell(10,4,$row4['nt'],0,0,'C',1);			
        $rep->Cell(25,4,"$ ".number_format($row4['val'],2,',','.'),0,0,'R',1);
        $rep->Cell(25,4,"$ ".number_format($vt,2,',','.'),0,1,'R',1);
      }
    }
    $rep->SetFillColor(205,255,213);
    $rep->SetFont('Times','',10);
    $rep->Cell(6,5,"Tot",0,0,'R',1);
    $rep->SetFont('Times','B');
    $rep->Cell(10,5,number_format($ntot2,0,',','.'),0,0,'C',1);
    $rep->Cell(25,5,"$ ".number_format($vtot2,2,',','.'),0,0,'R',1);
    $rep->Cell(10,5,number_format($ntot3,0,',','.'),0,0,'C',1);
    $rep->Cell(25,5,"$ ".number_format($vtot3,2,',','.'),0,0,'R',1);
    $rep->Cell(10,5,number_format($ntot4,0,',','.'),0,0,'C',1);
    $rep->Cell(25,5,"$ ".number_format($vtot4,2,',','.'),0,0,'R',1);
    $rep->Cell(25,5,"$ ".number_format($vtot2+$vtot3+$vtot4,2,',','.'),0,1,'R',1);
    $rep->Ln(2);
    $rep->SetFont('Times','',7);    


    /**  Totales por Tipo de Facturacion */
    $rep->Ln(2);
    $rep->SetFont('Times','',7);
    
    $rep->Ln(1);
    $rep->Cell(20,4,">TOTALES POR TIPO DE FACTURACION",0,1,'L');
    $rep->Cell(120,0,'',1,1);//Cell(150,0,'',1,1)
    $g=1;
    $rep->SetFillColor(145,207,255);
    $rep->Ln(3);
    $rep->SetFont('Times','',10);
    $rep->Cell(20,8,"Caj",'B',0,'C',1);	//Cell(6,8,"Caj",'B',0,'C',1)
    $rep->Cell(84,4,"POS",'B',0,'C',1);//Cell(70,4,"POS",'B',0,'C',1)
    $rep->Cell(5);
    $rep->Cell(45,4,"Fact Electronica",'B',0,'C',1);//Cell(40,4,"Fact Electronica",'B',0,'C',1)
    $rep->Cell(5);
    $y = $rep->GetY()+4;
    $rep->Cell(30,8,"Total",'B',1,'C',1);	//Cell(25,8,"Total",'B',1,'C',1)
    $rep->setY($y);
    $rep->Cell(20);//Cell(6)
    $rep->Cell(19,4,"Fc_Ini_POS",'B',0,'C',1);//Cell(15,4,"Fac Ini",'B',0,'C',1)
    $rep->Cell(19,4,"Fc_Fin_POS",'B',0,'C',1);
    $rep->Cell(23,4,"Total",'B',0,'C',1);//Cell(20,4,"Total",'B',0,'C',1)
    $rep->Cell(23,4,"Iva",'B',0,'C',1);
    $rep->Cell(5);
    $rep->Cell(23,4,"Total",'B',0,'C',1);
    $rep->Cell(23,4,"Iva",'B',1,'C',1);
    $rep->SetFont('Times','',8);
    $rep->bodycol();
    
/*     $rep=cambcol($g,$rep);
    $vt = 0;
    $g=($g==1)?0:1;
    $rep->Cell(20,4,"-",0,0,'C',1);//Cell(6,4,"-",0,0,'C',1);
    $rep->Cell(19,4,'',0,0,'C',1);//Cell(15,4,'',0,0,'C',1);
    $rep->Cell(19,4,'',0,0,'C',1);			
    $vtot4-=$valbono;
    $vt-=$valbono;
    $rep->Cell(23,4,"$ ".number_format(-$valbono,2,',','.'),0,0,'R',1);//Cell(20,4,"$ ".number_format(-$valbono,2,',','.'),0,0,'R',1);
    $rep->Cell(23,4,"$ ".number_format(-$ivabono,2,',','.'),0,0,'R',1);    
    $rep->Cell(46,4,'',0,0,'C',1);//Cell(40,4,'',0,0,'C',1);
    $rep->Cell(30,4,"$ ".number_format($vt,2,',','.'),0,1,'R',1); */
    
    $tot="";

    for($i=0;$i<$rows;$i++)
    {
      $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
      $vt = $row['f22']+$row['f24'];
      
      $id = $row['f1'];
      if($row['f8']>0)
      {
        $tot[0]+=$row['f22'];
        $tot[1]+=$row['f23'];
        $tot[2]+=$row['f24'];
        $tot[3]+=$row['f25'];
        $tot[4]+=$row['f22']+$row['f24'];
        $rep=cambcol($g,$rep);
        $g=($g==1)?0:1;
        $rep->Cell(20,4,$row['f1'],0,0,'C',1);//Cell(6,4,$row['f1'],0,0,'C',1);
        $rep->Cell(19,4,$row['f13'],0,0,'C',1);//Cell(15,4,$row['f13'],0,0,'C',1);
        $rep->Cell(19,4,$row['f14'],0,0,'C',1);
        $rep->Cell(23,4,"$ ".number_format($row['f22'],0,',','.'),0,0,'R',1);//Cell(20,4,"$ ".number_format($row['f22'],0,',','.'),0,0,'R',1);
        $rep->Cell(23,4,"$ ".number_format($row['f23'],0,',','.'),0,0,'R',1);
        $rep->Cell(5);
        $rep->Cell(23,4,"$ ".number_format($row['f24'],0,',','.'),0,0,'R',1);
        $rep->Cell(23,4,"$ ".number_format($row['f25'],0,',','.'),0,0,'R',1);
        $rep->Cell(5);
        $rep->Cell(30,4,"$ ".number_format($vt,0,',','.'),0,1,'R',1);//Cell(25,4,"$ ".number_format($vt,0,',','.'),0,1,'R',1);
        
      }
      
    }
    $rep->SetFillColor(205,255,213);
    $rep->SetFont('Times','',8);//SetFont('Times','',10)
    $rep->Cell(20,5,"Tot",0,0,'R',1);
    $rep->SetFont('Times','B');
    $rep->Cell(38,5,'',0,0,'C',1);//Cell(30,5,'',0,0,'C',1);
    $rep->Cell(23,5,"$ ".number_format($tot[0],2,',','.'),0,0,'R',1);//Cell(20,5,"$ ".number_format($tot[0],2,',','.'),0,0,'R',1);
    $rep->Cell(23,5,"$ ".number_format($tot[1],2,',','.'),0,0,'R',1);
    $rep->Cell(5);
    $rep->Cell(23,5,"$ ".number_format($tot[2],2,',','.'),0,0,'R',1);
    $rep->Cell(23,5,"$ ".number_format($tot[3],2,',','.'),0,0,'R',1);
    $rep->Cell(5);
    $rep->Cell(30,5,"$ ".number_format($tot[4],2,',','.'),0,1,'R',1);
    //----------------TOTAL CAMBIOS MERCANCIA-----//
    $rep=cambcol($g,$rep);
    $vt = 0;
    $g=($g==1)?0:1;
    $rep->SetFont('Times','',8);//SetFont('Times','',10)
    $rep->Cell(20,5,"Cam_Merc",0,0,'R',1);
    $rep->SetFont('Times','B');
    $rep->Cell(130,5,'',0,0,'C',1);//Cell(30,5,'',0,0,'C',1);
    $rep->Cell(40,5,"$ ".number_format($valbono,2,',','.'),0,0,'R',1);
    $rep->Ln(4);
    $rep->SetFont('Times','',8);    
    //** Fin de Tabla de Tipo de POS */

  }


  $rep->SetFont('Times','',8);
  $rep->Ln(3);
  $rep->Cell(10,8,">>",0,0,'L');
  $rep->Cell(45,8,"",1,1,'L');
  $rep->Ln(1);
  
  $ven = array("");
  $iva = array("");
  $biva = array("");
  $tot = array("");
  $viva = array("");
  $bviva = array("");
  
  $query = "SELECT f4 as sc,sum(f8) as val from pvvncm02 WHERE f1 IN (SELECT f1 FROM pvvncm01 WHERE f3='$d1') group by f4 ORDER BY f4;";
  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
  $rows = pg_num_rows($result);
  for($i=0;$i<$rows;$i++)
  {
    $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
    $sc = $row['sc'];
    $iva[$sc]-=round($row['val']*$tiva[$sc]);
    $biva[$sc]-=($row['val']-round($row['val']*$tiva[$sc]));
    $ven[$sc]-=$row['val'];
  }
  
  $query = "SELECT f4 as sc,sum(f8) as val from pvvn0003 WHERE f1 IN (SELECT f1 FROM pvvn0002 WHERE f2 LIKE '$idv') group by f4 ORDER BY f4;";
  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
  $rows = pg_num_rows($result);
  if($rows!=0)
  {
    $rep->Ln(1);
    $rep->Cell(20,4,"> VENTAS POR SECCION",0,1,'L');
    $g=1;
    $rep->SetFillColor(145,207,255);
    $rep->Ln(3);
    $y = $rep->GetY();
    $rep->SetFont('Times','',10);
    $rep->Cell(1);
    $rep->Cell(12,5,"Seccion",'TB',0,'C',1);	
    $rep->Cell(10,5,"Tarifa",'TB',0,'C',1);
    $rep->Cell(25,5,"Base",'TB',0,'C',1);
    $rep->Cell(25,5,"Iva",'TB',0,'C',1);
    $rep->Cell(25,5,"Venta Total",'TB',0,'C',1);
    $rep->Cell(7);
    $rep->Cell(12,5,"Seccion",'TB',0,'C',1);	
    $rep->Cell(10,5,"Tarifa",'TB',0,'C',1);
    $rep->Cell(25,5,"Base",'TB',0,'C',1);
    $rep->Cell(25,5,"Iva",'TB',0,'C',1);
    $rep->Cell(25,5,"Venta Total",'TB',1,'C',1);
    
    $rep->SetFont('Times','',8);
    $rep->bodycol();
    
    
    $x = 1;
    for($i=0;$i<$rows;$i++)
    {
      if(($i%2)==0)
      {
	$x = 1;
	$y = 0;
      }else{
	$g=($g==1)?0:1;
	$rep=cambcol($g,$rep);
	$x=7;
	$y = 1;
      }
      $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
      $sc = $row['sc'];
      $ven[$sc]+=$row['val'];
      $iva[$sc]+=round($row['val']*$tiva[$sc]);
      $biva[$sc]+=$row['val']-(round($row['val']*$tiva[$sc]));
      $ci = $civa[$sc];
      $bviva[$ci]+=$biva[$sc];
      $viva[$ci]+=$iva[$sc];
      $tot[0]+=$biva[$sc];
      $tot[1]+=$iva[$sc];
      $tot[2]+=$ven[$sc];
      $rep->Cell($x);
      $rep->Cell(12,4,$sc,0,0,'C',1);
      $rep->Cell(10,4,$piva[$sc]."%",0,0,'C',1);
      $rep->Cell(25,4,"$ ".number_format($biva[$sc],0,',','.'),0,0,'C',1);
      $rep->Cell(25,4,"$ ".number_format($iva[$sc],0,',','.'),0,0,'C',1);			
      $rep->Cell(25,4,"$ ".number_format($ven[$sc],0,',','.'),0,$y,'R',1);
    }
    $tot=array("");
    $rep->Ln(3);
    $rep->Cell(50,4,">TOTALES DE IVA POR TARIFA",0,1,'L');
    $g=1;
    $rep->SetFillColor(145,207,255);
    $rep->Ln(3);
    $y = $rep->GetY();
    $rep->SetFont('Times','',10);
    $rep->Cell(10,5,"Tarifa",'TB',0,'C',1);
    $rep->Cell(20,5,"Base",'TB',0,'C',1);
    $rep->Cell(20,5,"Iva",'TB',0,'C',1);
    $rep->Cell(20,5,"Venta",'TB',1,'C',1);
    $rep->SetFont('Times','',8);
    $rep->bodycol();
    $keys = array_keys($pciva);
    foreach($keys as $k) {
      $bviva[$k]=($bviva[$k]=="")?0:$bviva[$k];
      $viva[$k]=($viva[$k]=="")?0:$viva[$k];
      $tot[0]+=$bviva[$k];
      $tot[1]+=$viva[$k];
      $rep=cambcol($g,$rep);
      $g=($g==1)?0:1;
      $rep->Cell(10,5,$pciva[$k]."%",'TB',0,'C',1);
      $rep->Cell(20,5,number_format($bviva[$k],0,',','.'),'TB',0,'C',1);
      $rep->Cell(20,5,number_format($viva[$k],0,',','.'),'TB',0,'C',1);
      $rep->Cell(20,5,number_format($bviva[$k]+$viva[$k],0,',','.'),'TB',1,'C',1);
    }
    $rep=cambcol($g,$rep);
    $g=($g==1)?0:1;
    $rep->Cell(10,5,"TOTAL",'TB',0,'C',1);
    $rep->Cell(20,5,number_format($tot[0],0,',','.'),'TB',0,'C',1);
    $rep->Cell(20,5,number_format($tot[1],0,',','.'),'TB',0,'C',1);
    $rep->Cell(20,5,number_format($tot[0]+$tot[1],0,',','.'),'TB',1,'C',1);
  }
  $rep->Cell(20,4,"> ELABORADO POR : ".rtrim($c4)." ".rtrim($c2),0,1,'L');
  $rep->Output("reportes/infodiaventas.pdf");
  $tmp="lpr -#2 -P lp reportes/infodiaventas.pdf";
  exec($tmp);

  $bat="rm /srv/www/htdocs/pos/reportes/anexinfdiaventas.pdf";
  exec($bat);
  $t="ANEXO INFORME DIARIO DE VENTAS POS - ".$mesm[substr($d1,5,2)-1]."/".substr($d1,8,2)."/".substr($d1,0,4)."-ALMACEN ".$alm;
  $rep= new PDF();
  $rep->Open();
  $rep->AliasNbPages();
  $tmpu=strtoupper($c2);
  $rep->SetAuthor($tmpu);
  $rep->SetTitle($t);
  $rep->AddPage();
  
  $query = "SELECT * FROM pvvn0006 WHERE f2 LIKE '$idv' ORDER BY f1";
  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
  $rows = pg_num_rows($result);
  if($rows!=0)
  {
    $rep->SetFont('Times','',10);
    $rep->Cell(20,4,">>NOTAS DEBITO - DEVOLUCIONES POR MAYOR VALOR PAGADO",0,1,'L');
    $rep->SetFont('Times','',8);
    $g=1;
    $rep->SetFillColor(145,207,255);
    $rep->Ln(3);
    $rep->SetFont('Times','',10);
    $rep->Cell(10,5,"Caja",'TB',0,'C',1);
    $rep->Cell(40,5,"No Documento",'TB',0,'C',1);
    $rep->Cell(30,5,"Valor",'TB',1,'C',1);
    $rep->SetFont('Times','',8);
    $rep->bodycol();
    $vtot4=0;
    for($i=0;$i<$rows;$i++)
    {
      $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
      $vtot4+=$row['f8'];
      $rep=cambcol($g,$rep);
      $g=($g==1)?0:1;
      $rep->Cell(10,5,substr($row['f2'],2,2),'TB',0,'C',1);
      $rep->Cell(40,5,$row['f1'],'TB',0,'C',1);
      $rep->Cell(30,5,number_format($row['f8'],0,',','.'),'TB',1,'C',1);
    }
    $rep=cambcol($g,$rep);
    $g=($g==1)?0:1;
    $rep->Cell(50,5,'TOTAL NOTAS DEBITO','TB',0,'C',1);
    $rep->Cell(20,5,number_format($vtot4,0,',','.'),'TB',1,'C',1);
  }

  $query = "SELECT t1.*,t2.f8 FROM pvvn0005 as t1, pvvn0002 as t2 WHERE t1.f2 LIKE '$idv' and t1.f1=t2.f1 ORDER BY t2.f1";
  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
  $rows = pg_num_rows($result);
  if($rows!=0)
  {
    $rep->Ln(3);
    $rep->SetFont('Times','',10);
    $rep->Cell(20,4,">>FACTURAS ANULADAS",0,1,'L');
    $rep->SetFont('Times','',8);
    $g=1;
    $rep->SetFillColor(145,207,255);
    $rep->Ln(3);
    $rep->SetFont('Times','',10);
    $rep->Cell(10,5,"Caja",'TB',0,'C',1);
    $rep->Cell(40,5,"No Documento",'TB',0,'C',1);
    $rep->Cell(30,5,"Valor",'TB',1,'C',1);
    $rep->SetFont('Times','',8);
    $rep->bodycol();
    $vtot5=0;
    for($i=0;$i<$rows;$i++)
    {
      $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
      $vtot5+=$row['f8'];
      $rep=cambcol($g,$rep);
      $g=($g==1)?0:1;
      $rep->Cell(10,5,substr($row['f2'],2,2),'TB',0,'C',1);
      $rep->Cell(40,5,$row['f1'],'TB',0,'C',1);
      $rep->Cell(30,5,number_format($row['f8'],0,',','.'),'TB',1,'C',1);
    }
    $rep=cambcol($g,$rep);
    $g=($g==1)?0:1;
    $rep->Cell(50,5,'TOTAL TRANS ANULADAS','TB',0,'C',1);
    $rep->Cell(20,5,number_format($vtot5,0,',','.'),'TB',1,'C',1);
  }
  $query = "SELECT * FROM pvvn0004 WHERE f2 LIKE '$idv' ORDER BY f1";
  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
  $rows = pg_num_rows($result);
  if($rows!=0)
  {
    $rep->Ln(3);
    $rep->SetFont('Times','',10);
    $rep->Cell(20,4,">>FACTURAS REIMPRESAS",0,1,'L');
    $rep->SetFont('Times','',8);
    $g=1;
    $rep->SetFillColor(145,207,255);
    $rep->Ln(3);
    $rep->SetFont('Times','',10);
    $rep->Cell(10,5,"Caja",'TB',0,'C',1);
    $rep->Cell(40,5,"No Factura",'TB',1,'C',1);
    $rep->SetFont('Times','',8);
    $rep->bodycol();
    for($i=0;$i<$rows;$i++)
    {
      $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
      $rep=cambcol($g,$rep);
      $g=($g==1)?0:1;
      $rep->Cell(10,5,substr($row['f2'],2,2),'TB',0,'C',1);
      $rep->Cell(40,5,$row['f1'],'TB',1,'C',1);
    }
  }
  $rep->Cell(20,4,"> ELABORADO POR : ".rtrim($c4)." ".rtrim($c2),0,1,'L');
  $rep->Output("reportes/anexinfdiaventas.pdf");
  $tmp="lpr -#2 -P lp reportes/anexinfdiaventas.pdf";
  exec($tmp);
  // ------------- Fin Caja POS   ------------------------    
  impdat("LOS VOLANTES DE VENTAS FUERON IMPRESOS SATISFACTORIAMENTE",5,1);
  pg_close($connection);
  include('footer.html');
}
function cambcol($g,$rep)
{
  if($g==1)
  {
	  $rep->SetFillColor(255,255,255);
  }
  else
  {
	  $rep->SetFillColor(212,212,212);
  }
  return $rep;
}
?>


