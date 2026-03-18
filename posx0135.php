<?
	include ('../pos/posx000a.php');
	include ('genct0000.php');
	include ('genct004.php');
	include ('genct005.php');
	include ('genct006.php');
	
	$tit1=" MERCANCIA (GUARDADA O LISTA PARA DESPACHAR A LOS ALMACENES) ";
	
	$vag="sid=$sid&secm=$secm&sopc=$sopc&mn=$mn&prg=135";
	$sg=1;
	$fea=date('Y-m-d');
	$an=date('Y');
	$me=date('m');
	$di=date('d');
	
	//
	$d1 = recogeDato('d1');
	$d2 = recogeDato('d2');
	$d3 = recogeDato('d3');
	$d4 = strtoupper(recogeDato('d4'));
	$d5 = recogeDato('d5');
	$dx = recogeDato('dx');
    $vag1="&d1=$d1&d2=$d2&d3=$d3&d4=$d4&d5=$d5";
	$algunerror = FALSE;

	$error_d4 = "";
	$error_d5 = "";
	$error_rq ="<span><font color=red size=2><b><i>******</i></b></font></span>";
        
	$ind=0;
	if($bot=="SALIR")
		{
		$sg=0;$tmp = "../pos/posx0000.php?$vag";
		$meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
		$op=999;$bot="";
		}
		
	if($bot=="REGRESAR")
        {
		$bot=$vac;
        if($op==2){$op=1;}
        if($op==3){$op=2;}
        }
		
	if($bot=="ACEPTAR")
		{
		if ($_SERVER['REQUEST_METHOD'] == 'POST') 
			{
            if($op==1)
                {
                if(strlen($d4)>0)
                    {
                    
                    $que = "select * from bodtem02 where f2=$d1 and f5='$d4'";
                    $res = @pg_query($connection6, $que);
                    $rows= @pg_num_rows($res);
                    if($rows==0)
                        {
                        $algunerror = TRUE;$error_d4 = $error_rq;$ind=1;
                        $tie="LA REFERENCIA (".$d4.") NO SE ENCUENTRA DENTRO DE LA LISTA FACTURADA, POR FAVOR REVISAR!";
                        }
                    }
                if($ind==0 and $d5<>0)
                    {
                    $que = "select * from bod00001 where f1=$d5";
                    $res = @pg_query($connection6, $que);
                    $rows= @pg_num_rows($res);
                    if($rows==0)
                        {
                        $algunerror = TRUE;$error_d5 = $error_rq;$ind=1;
                        $tie="EL NUMERO DE ENTRADA (".$d5.") NO ES VALIDO, POR FAVOR REVISAR!";
                        }
                    else
                        {
                        $que = "select * from bodtem02 where f3=$d5";
                        $res = @pg_query($connection6, $que);
                        $rows= @pg_num_rows($res);
                        if($rows==0)
                            {
                            $algunerror = TRUE;$error_d5 = $error_rq;$ind=1;
                            $tie="LA ENTRADA NUMERO (".$d5.") NO SE ENCUENTRA DENTRO DE LA LISTA FACTURADA, POR FAVOR REVISAR!";
                            }
                        }
                    }
                }
			if($ind==1){?><script type="text/javascript">alert('<?=$tie?>');</script><?}
			if(!$algunerror)
				{
				if($op==1){$op=2;}
				}
			}
		}
		
	$nopc=$sopc;
	include ('../pos/posx000b.php');
	
	$menu=82;
	//if(acceso($menu,$c1))
	//	{
		if($op>=1 and $op<911)
			{
			echo "<div id=contenido>";
				include('../pos/posx0135a.php');
			echo "</div>";
			}
	//	}
/*	else
		{
		echo "<div id=contenido1 style='overflow:auto; font-size:1vw; padding-top:0.5vw;'>";
			$tmp1="<form name=forma action=\"../bod/bod00000.php?$vag&op=1\" method=\"POST\">\n";
			print $tmp1;
				echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                    echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit1</b></caption>";
                    echo "<tr>";
                        echo "<td align=center><font color=$co4a face=Helvetica><b>NO TIENE PERMISO DE ACCESO A ESTA OPCION, POR FAVOR CONSULTAR CON EL ADMINISTRADOR DEL SISTEMA</b></font></td>";
					echo "</tr>";
                echo "</table>";
				echo "<br>";

				echo "<table width=95% border=0 align=center>";
					echo "<tr>";
						echo "<td width=50% align=center>";
							echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=SALIR>";
						echo "</td>";
					echo "</tr>";
				echo "</table>";
			echo "</form>";
		echo "</div>";
		}
*/		
	pg_close($connection0);
	pg_close($connection4);
	pg_close($connection5);
	pg_close($connection6);
	include('../pos/posx0001.php');
?>
