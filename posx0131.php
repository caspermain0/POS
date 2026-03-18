<?
	include ('../pos/posx000a.php');
	
	$vag="sid=$sid&secm=$secm&sopc=$sopc&mn=$mn&prg=131";
	$sg=1;
	$tit1="CONSULTA RESOLUCIONES DIAN PUNTOS DE VENTA";
	
	// usuario
/*	$que = "select * from control0 where f1=$c1";
	$res = pg_query($connection1, $que);
	$row = pg_fetch_array($res, 0, PGSQL_ASSOC);
	$usu = $row['f3'];
*/	
	//
	$d1 = recogeDato('d1');
	$d2 = recogeDato('d2');
	$dx = recogeDato('dx');
	$algunerror = FALSE;
	$d1=$nalm;
	
    $vag1="&d1=$d1&d2=$d2";
	$error_d1 = "";
	$error_rq ="<span><font color=red size=2><b><i>******</i></b></font></span>";
	
	$ind=0;
	if($bot=="SALIR")
		{
		$sg=0;$tmp = "../pos/posx0000.php?$vag";
		$meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
		$op=999;$bot="";
		}
		
    if($bot=="ACEPTAR")
        {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') 
            {
            /*if($op==1)
                {
                if($d1<>0)
                    {
                    $que = "select * from prv00001 where f1=$d1";
                    $res = @pg_query($connection, $que);
                    $rows= @pg_num_rows($res);
                    if($rows==0)
                        {
                        $algunerror = TRUE;$error_d1 = $error_rq;$ind=1;
                        $tie="EL CODIGO CIO DIGITADO NO ES VALIDO, POR FAVOR REVISAR!";
                        }
                    }
                }
            */
            if($ind==1){?><script type="text/javascript">alert('<?=$tie?>');</script><?}
            if(!$algunerror)
                {
                if($op==1){$op=2;}
                }
            }
        }
        
    if($bot=="REGRESAR"){$bot="";}
    
    if($bot=="EXPORTA_CSV")
        {
        $vag1=$vag."&op=1".$vag1;
        $tmp = "../pos/csv00041.php?$vag1";
        $meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
        $op=99;$tit=" EXPORTANDO LA INFORMACION SOLICITADA, POR FAVOR ESPERAR.. ";
        }
        
    if($bot=="IMPRIMIR_PDF")
        {
        $vag1=$vag."&op=1".$vag1;
        $tmp = "../pos/pdf00041.php?$vag1";
        $meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
        $op=99;$tit=" IMPRIMIENDO LA INFORMACION SOLICITADA, POR FAVOR ESPERAR.. ";
        }
		
	if($op==3)
		{
		$vag1=$vag."&op=4".$vag1;
		$tmp = "../pos/posx0131.php?$vag1";
		$meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
		}
			
	$nopc=$sopc;
	
	include ('../pos/posx000b.php');
	
    if($op>=1 and $op<999)
        {
        echo "<div id=contenido>";
            include('../pos/posx0131a.php');
        echo "</div>";
        }
		
	include('../pos/posx0001.php');
?>
