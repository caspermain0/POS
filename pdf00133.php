<?
	include ('../pos/posx000a.php');
	include ('genct005.php');
	include ('genct006.php');
	include ('funcion02.php');

	$sg=0;
	$tit1=" SOLICITUD DE VENTAS A DISTANCIA ";
	$vag="sid=$sid&mn=$mn&secm=$secm&sopc=$sopc&prg=133";
	$fea=date('Y-m-d');
	
	// parametros
	$d1 = recogeDato('d1');
	$d2 = recogeDato('d2');
	$d3 = recogeDato('d3');
	$d18= recogeDato('d18');
    $vag1="&d1=$d1&d2=$d2&d3=$d3&d18=$d18";
    
    // tablas
    $ar1="ventdist";
    
    // usuario quien imprime
    list($idg,$nog)=usuario($c1);   

	// parametros de salida
    $sg=0;$tmp = "../pos/posx0133.php?$vag&op=2".$vag1;
	$meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
	
	include ('../pos/posx000b.php');

    //
    $q1="";$q2="";$q3="";$q4="";$q5="";
    if($d1>0){$q1=" and f10=$d1 ";}
    if($d2>0){$q2=" and f1>=$d2 ";}
    if($d3>0){$q3=" and f1<=$d3 ";}
    
    $que = "select * from $ar1 where f1>0 $q1 $q2 $q3 $q4 $q5 order by f1";
	$res = pg_query($connection6, $que);
	$rows= pg_num_rows($res);
	if($rows>0)
		{
		define('FPDF_FONTPATH','../font/');
		require('fpdf.php');

		$rep= new VENTDIST('p','mm','letter');
		$rep->Open();
		$rep->AliasNbPages();
		$rep->SetAuthor($nog);
		$rep->SetTitle($tit1);
		$rep->setvar($fea);
		$rep->AddPage();
		$rep->bodycol();
		$tun=0;

		for($i=0;$i<$rows;$i++)
			{
			$row= pg_fetch_array($res, $i, PGSQL_ASSOC);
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

			$rep->SetFont('Helvetica','',6);
			$rep->Cell(7,4,$csc,0,0,'C',1);
			$rep->Cell(13,4,$fes,0,0,'C',1);
			$rep->Cell(10,4,$hor,0,0,'C',1);
			$rep->Cell(40,4,$nom,0,0,'L',1);
			$rep->Cell(38,4,$ema,0,0,'L',1);
			$rep->Cell(17,4,$tel,0,0,'C',1);
			$rep->Cell(3,4,'',1,0,'C',1);
			$rep->Cell(57,4,$dir,0,0,'L',1);
			$rep->Cell(3,4,'',1,0,'C',1);
			$rep->Cell(7,4,$nal,0,1,'C',1);
			$rep->Cell(192,4,$des,1,0,'L',1);
			$rep->Cell(3,4,'',1,1,'C',1);
			$rep->Cell(195,3,'',0,1,'L',1);
			
			$tun=$tun+1;
			}

		$rep->Cell(195,'',1,1);
		$rep->Ln(1);
		$rep->Cell(130,4,'> Total Solicitudes',0,0,'L',1);
		$rep->Cell(10,4,number_format($tun,0),0,1,'R',1);
		
		$repo="ventdist".$c1.".pdf";
		$rep->Output("reportes/".$repo);

		$tmp="lpr -P lp reportes/".$repo;
		exec($tmp);
		}
		
	pg_close($connection5);
	pg_close($connection6);
	include('../pos/posx0001.php');
?>
