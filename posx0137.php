<?
	include ('../pos/posx000a.php');
	include ('../pos/funcion02.php');
	include ('genct0000.php');
	include ('genct002.php');
	
	$vag="sid=$sid&mn=$mn&secm=$secm&sopc=$sopc&prg=137";
	$an=date('Y');$me=date('m');$di=date('d');
	$fe1=date('Ymd');
	$sg=0;
	$tit1=" CONSULTA FACTURACION ELECTRONICA CLIENTES DE ALMACENES ";
	
	// variables
	$d1 = recogeDato('d1'); // numero de almacen
	$d2 = trim(recogeDato('d2')); // identificacion
	$d3 = recogeDato('d3'); // numero de caja
	$d4 = recogeDato('d4'); // numero de tiquete
	$d5 = recogeDato('d5'); // fecha inicial
	$dx = recogeDato('dx');
	if($d5==""){$d5=$fe1;}
	
	$algunerror = FALSE;
    $vag1="&d1=$d1&d2=$d2&d3=$d3&d4=$d4&d5=$d5";
    
	$vac="";
	$error_d1 = "";
	$error_rq ="<span><font color=red size=2><b><i>*****</i></b></font></span>";
	$algunerror = FALSE;

	// tablas
	$ar2="cbcamfac";
	$ar3="factelec";
	
	$ind=0;
	if($bot=="SALIR")
		{
		$tmp = "../pos/con00000.php?$vag";
		$meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
		$op=999;$bot="";
		}
		
	if($bot=="REGRESAR")
		{
        if($op==3){$op=2;}
        if($op==8){$op=2;$d1=$d1a;}
        $bot="";
		}
		
	if($bot=="ACEPTAR")
		{
		$ind=0;
		if ($_SERVER['REQUEST_METHOD'] == 'POST') 
			{
			if($op==1)
				{
                //$algunerror = TRUE;$error_d6=$error_rq;$ind=1;
                //$tie="EL CODIGO CIO DIGITADO (".$d6.") NO ES VALIDO, POR FAVOR REVISAR!";
				}
			if($ind==1){?><script type="text/javascript">alert('<?=$tie?>');</script><?}
			if(!$algunerror)
				{
				if($op==1){$op=2;}
                }
			}
		}
		
	include ('../pos/posx000b.php');
	
	$menu=724;
	//if(acceso($menu,$c1))
	//	{
		if($op>=1 and $op<911)
			{
			echo "<div id=contenido>";
				include('../pos/posx0137a.php');
			echo "</div>";
			}
	//	}
	//else
	//	{noautoriza("con","con",$vag,$tit1,$co4a);}

	pg_close($connection0);
	pg_close($connection2);
	include('../pos/posx0001.php');
?>
