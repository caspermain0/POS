<?
	include ('../pos/posx000a.php');
	include ('../pos/funcion02.php');
	include ('genct000.php');
	include ('genct0000.php');
	
	include ('../pos/tablas.php');
	
    $ar54=conecta1(54);creatabla($ar54,54);

	$vag="sid=$sid&secm=$secm&sopc=$sopc&mn=$mn&prg=138";
	$tit1=" NOTAS CREDITO - DEVOLUCIONES DE MERCANCIA ";
	$fea=date('Y-m-d');
	$sg=1;$ttf=0;$tuf=0;$ind=0;

	// tablas
	$ar0= "cbtab002";
	$ar1= "factrebo";
	$ar2= "tmpnot".$c1;
	$ar3= "facva001";
	$ar4= "cbct0009";
	
	$d1 = recogeDato('d1'); // prefijo
	$d2 = recogeDato('d2'); // numero de factura
	$d3 = recogeDato('d3'); // cantidad
	$d4 = recogeDato('d4'); // costo unidad
	$dx = recogeDato('dx');
	
	$algunerror = FALSE;
	$error_d2 = "";
	$error_d3 = "";
	$error_d4 = "";
	$error_rq ="<span><font color=red size=2><b><i>******</i></b></font></span>";
	
	// parametros generales iva, retefte, etc
	$iva="";$rtf="";$rtic="";$rtis="";
	list($iva,$rtf,$rti,$bsm,$ivax)=parametroscontables();
	
	if($bot=="REGRESAR"){$op=3;$d3="";$d4="";$bot="";}
	
	if($bot=="SALIR")
		{
		$sg=0;$tmp = "../pos/posx0000.php?$vag";
		$meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
		$op=999;$bot="";
		}
		
	if($op==1 and $d1==0)
		{
		$que= "drop table ".$ar2;
		$res= @pg_query($connection, $que);
		$que= "create table $ar2 (f1 serial primary key,f2 int2,f3 int4,f4 varchar(5),f5 numeric(12,0),f6 int4,f7 text,f8 numeric(12,2),f9 int2)";
		$res= @pg_query($connection, $que);
		}

	if($bot=="ACEPTAR")
		{
		if ($_SERVER['REQUEST_METHOD'] == 'POST') 
			{
			if($op==1)
				{
                $que = "select * from $ar1 where f1=$d2";
                $res = pg_query($connection, $que);
                $rows= @pg_num_rows($res);
                if($rows==0)
                    {
					$algunerror=TRUE;$error_d2=$error_rq;$ind=1;
					$tie=" LA FACTURA # ".$d2." NO ES VALIDA, POR FAVOR REVISAR! ";
					}
				}
            if($op==5)
                {
                if($d3<1 or $d3>100)
                    {
					$algunerror = TRUE;$error_d3 = $error_rq;$ind=1;
					$tie=" LA CANTIDAD NO PUEDE SER INFERIOR A UNO NI SUPERIOR A 100 UNIDADES, POR FAVOR REVISAR! ";
                    }
                if($d4<100)
                    {
					$algunerror = TRUE;$error_d4 = $error_rq;$ind=1;
					$tie=" EL COSTO UNITARIO NO PUEDE SER INFERIOR A $100, POR FAVOR REVISAR! ";
                    }
                }
			if($ind==1){?><script type="text/javascript">alert('<?=$tie?>');</script><?}
			if(!$algunerror)
				{
				if($op==5)
					{
					$que= "update $ar2 set f6=$d3,f8=$d4 where f1=$dx";
					$res= @pg_query($connection, $que);
					if(!$res)
						{$tit=" NO HA SIDO POSIBLE ACTUALIZAR ESTA INFORMACION, POR FAVOR REVISAR ";}
					else
						{$tit=" LOS DATOS HAN SIDO ACTUALIZADOS SATISFACTORIAMENTE ";}
					$op=99;$tmp = "../pos/posx0138.php?$vag&op=3&d1=$d1&d2=$d2";
					$meta= "<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
					}
				if($op==1){$op=2;}
				
				
				if($op==19)
					{
                    $tit= " IMPRIMIENDO NOTA CONTABLE Y GENERANDO XML PARA FIRMAR ";
					$op=99;
					$tmp = "pdf00121v2.php?$vag&op=1&d1=$d1&d2=$d2&d18=$d18";
					$meta="<meta http-equiv=\"refresh\" content=\"0; URL=".$tmp."\" >";
					}
				}
			}
		}
		
	if($bot=="IMPRIMIR"){$op=18;$bot="";}
	
	if($op==2 or $op==3 or $op==5)
		{
        $que = "select * from $ar1 where f1=$d2";
        $res = pg_query($connection, $que);
        $rows= @pg_num_rows($res);
        if($rows>0)
            {
            $row = pg_fetch_array($res, 0, PGSQL_ASSOC);
            $ffa = $row['f2'];
            $cdp = $row['f3'];
            $ide = $row['f4'];
            $vlr = $row['f5'];
            $ivaf= $row['f6'];
            $rtf = $row['f7'];
            $alm = $row['f13'];
            $facv= $row['f14'];
            }
            
        if($cdp>0){list($nop,$nit,$dgv,$pai,$dep,$ciu,$drc,$tel,$em1,$em2,$reg,$tpp,$tpd)=ciomedio($cio);}
        if($cdp==0){list($tpi,$nit,$nop,$pra,$sga,$prn,$sgn,$pai,$dpt,$ciu,$dir,$tel,$em1,$dgv)=clientet($ide);}
        
		$ind=0;
        $que = "select * from $ar2";
        $res = pg_query($connection, $que);
        $rows= @pg_num_rows($res);
        if($rows==0){$ind=1;}
		
		$que = "select * from $ar3 where f2=$d2";
		$res = pg_query($connection, $que);
		$rows= @pg_num_rows($res);
		if($rows>0)
			{
			for($i=0;$i<$rows;$i++)
                {
                $row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                $x1 = $row['f1'];
                $x2 = $row['f2'];
                $x3 = $row['f3'];
                $x4 = $row['f4'];
                $x5 = $row['f5'];
                $x6 = trim($row['f6']);
                $x7 = $row['f7'];
                
                if($ind==1)
                    {
                    $que1= "insert into $ar2 values (default,$d1,$d2,'$x6',$x7,$x3,'$x4',$x5,$alm)";
                    $res1= pg_query($connection, $que1) or die('No ha sido posible grabar en '.$que1);
                    }
                }
			}
        
		$que = "select sum(f6) as f6,sum(f6*f8) as f7 from $ar2";
		$res = pg_query($connection, $que);
		$rows= @pg_num_rows($res);
		if($rows>0)
			{
			$row= pg_fetch_array($res, 0, PGSQL_ASSOC);
			$tuf= $row['f6'];
			$ttf= $row['f7'];
			}
		}
		
    if($op==3){$op=2;}
		
	if($op==4)
		{
		$que = "delete from $ar2 where f1=$dx";
		$res = @pg_query($connection, $que);
		if(!$res)
			{" NO HA SIDO POSIBLE BORRAR ESTE ITEM, POR FAVOR REVISAR ";}
		else
			{$tit = " EL ITEM HA SIDO BORRADO SATISFACTORIAMENTE ";}
		
		$op=99;$tmp = "../pos/posx0138.php?$vag&op=3&d1=$d1&d2=$d2";
		$meta="<meta http-equiv=\"refresh\" content=\"".$sg."; URL=".$tmp."\" >";
		}

    if($op==5)
        {
        $que = "select * from $ar2 where f1=$dx";
        $res = @pg_query($connection, $que);
        $rows= @pg_num_rows($res);
        if($rows>0)
            {
            $row= pg_fetch_array($res, 0, PGSQL_ASSOC);
            $d3 = $row['f6'];
            $d4 = $row['f8'];
            }
        }
        
	// resolucion de notas
    list($nrs,$rsl,$fer,$lmi,$lms,$prf,$ffr,$clt,$rslc)=resofact(7,$mes);
    
    $que = "select * from $ar1 order by f1 desc limit 1";
    $res = pg_query($connection, $que);
    $rows= @pg_num_rows($res);
    if($rows>0)
        {
        $row = pg_fetch_array($res, 0, PGSQL_ASSOC);
        $ucsc= $row['f1']+1;
    
        if($ucsc<$lmi or $ucsc>$lms){$op=98;}
        }
    if($fea>$ffr or $ffr=="" or $ffr==null){$op=98;}
    if($op==98){$tit="LA RESOLUCION ".$rslc." SE ENCUENTRA VENCIDA, POR FAVOR REVISAR!";}
	
	
	include ('../pos/sisg000b.php');
	
	//$menu=717;
	//if(acceso($menu,$c1))
	//	{
		if($op>=1 and $op<911 and $c1==681)
			{
			echo "<div id=contenido>";
				include('../pos/posx0138a.php');
			echo "</div>";
			}
	//	}
	//else
	//	{noautoriza("pos","pos",$vag,$tit1,$co4a);}
		
	pg_close($connection);
	include ('../pos/sisg0001.php');
?>
