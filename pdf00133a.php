<?
function imprimerepo($d1,$d2,$d3,$dx,$mes,$c1,$d18)
	{
    global $connection5,$connection6;
    
    // tablas utilizadas
	$ar3="ventdist";
	
    $que = "select * from $ar3 where f1=$dx";
    $res = @pg_query($connection6, $que);
    $rows= @pg_num_rows($res);
    if($rows>0)
        {
        $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
        $csc= $row['f2'];
        $fes= $row['f3'];
        $hor= $row['f4'];
        }
        
    $tit1="SOLICITUD DE VENTA A DISTANCIA ID. ".$csc." - Fecha ".$fes." - Hora ".$hor;
	$an=date('Y');$me=date('m');$di=date('d');$hr=date('His');
	$fe1=$mes[$me-1]."/".$di."/".$an;
	$fep=date('Y-m-d');$hro=date('H:i:s');
	$uspc="ss01";

	// informacion general
    list($idg,$nog)=usuario($c1);
            
    // pdf de resultado
    $repo="venta".$c1.".pdf";
    $arp="reportes/".$repo;
    if (file_exists($arp)){unlink($arp);}
        
    // pdf
    define('FPDF_FONTPATH','../font/');
    require('fpdf.php');

    $rep= new VENTDIS1('p','mm','letter');
    $rep->Open();
    $rep->setvar($fe1);
    $rep->SetAuthor($nog);
    $rep->SetTitle($tit1);
    $rep->AddPage();
    $rep->bodycol();

    // contenido 
    $que = "select * from $ar3 where f1=$dx";
    $res = @pg_query($connection6, $que);
    $rows= @pg_num_rows($res);
    if($rows>0)
        {
        $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
        $ite= $row['f1'];
        $csc= $row['f2'];
        $fes= $row['f3'];
        $hor= $row['f4'];
        $nom= strtoupper(trim($row['f5']));
        $ema= trim($row['f6']);
        $tel= trim($row['f7']);
        $dir= trim($row['f8']);
        $alm= $row['f9'];
        $nal= $row['f10'];
        $des= trim($row['f11']);
        $mrc= $row['f12'];
        
        $rep->SetFont('Helvetica','',7);
        $rep->Cell(40,4,'REGISTRO ','',0,'L',1);
        $rep->Cell(150,4,$dx,'',1,'L',1);
        $rep->Cell(40,4,'FECHA REPORTE ','',0,'L',1);
        $rep->Cell(150,4,$fe1,'',1,'L',1);
        $rep->Cell(40,4,'IMPRESO POR ','',0,'L',1);
        $rep->Cell(150,4,$nog,'',1,'L',1);
        $rep->Cell(40,4,'CLIENTE ','',0,'L',1);
        $rep->Cell(150,4,$nom,'',1,'L',1);
        $rep->Cell(40,4,'CORREO ','',0,'L',1);
        $rep->Cell(150,4,$ema,'',1,'L',1);
        $rep->Cell(40,4,'CELULAR ','',0,'L',1);
        $rep->Cell(150,4,$tel,'',1,'L',1);
        $rep->Cell(40,4,'DIRECCION ','',0,'L',1);
        $rep->Cell(150,4,$dir,'',1,'L',1);
        $rep->Cell(40,4,'ALMACEN ','',0,'L',1);
        $rep->Cell(150,4,$nal,'',1,'L',1);
        $rep->Cell(40,4,'DETALLE ','',0,'L',1);
        $rep->Cell(150,4,$des,'',1,'L',1);
        $rep->Cell(40,5,'EMPLEADO_ENCARGADO ','',0,'L',1);
        $rep->Cell(150,5,'','B',1,'L',1);
        $rep->Cell(40,5,'REGISTRADO POR ','',0,'L',1);
        $rep->Cell(150,5,'','B',1,'L',1);
        $rep->Cell(40,5,'OBSERVACIONES ','',0,'L',1);
        $rep->Cell(150,5,'','B',1,'L',1);
        }
        $rep->Output($arp);
        $tmp="lpr -P lp ".$arp;
        exec($tmp);
	}
?>
