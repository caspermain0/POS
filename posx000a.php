<?
	$sid=$_GET["sid"];
	session_id($sid);
	session_start();
    $c1=$_SESSION["c1"]; // codigo empleado
    $c2=$_SESSION["c2"]; // nombre empleado 
    
	include ('../pos/genct000.php');
	include ('../pos/funcion.php');
	include ('../pos/funcion01.php');
	
	date_default_timezone_set('America/Bogota');
	$mes=array("Ene","Feb","Mar","Abr","May","Jun","Jul","Ago","Sep","Oct","Nov","Dic");
	$dia=array(31,29,31,30,31,30,31,31,30,31,30,31);
	$dias=array("Vac","Lunes","Martes","Miercoles","Jueves","Viernes","Sabado","Domingo");
	//setlocale(LC_ALL,"es_ES");
	$fechahoy= strftime("%A %d de %B del %Y");
	
	//include ('../sisgen/sisg0004.php');
	$mn  =recogeDato('mn');
	$secm=recogeDato('secm');
	$sopc=recogeDato('sopc');
	$prg =recogeDato('prg');
	$op  =recogeDato('op');
	$bot =recogeDato('bot');
	$vac="";$cero=0;$meta="";
	
	// colores en pantalla
	$co1="";$co1a="";$co2="";$co2a="";$co3="";$co3a="";$co4="#ffffff";$co4a="#000000";$co5="#69c1f8";$co5a="#000000";
	$nalm="";$lalm="";
	
    $que = "select * from pvct0000";
    $res = @pg_query($connection, $que);
    $rows= @pg_num_rows($res);
    if($rows>0)
        {
        $row = pg_fetch_array($res, 0, PGSQL_ASSOC);
        $nalm= $row['f1'];
        
        if($nalm==1) {$lalm="A";}
        if($nalm==2) {$lalm="B";}
        if($nalm==3) {$lalm="C";}
        if($nalm==4) {$lalm="D";}
        if($nalm==5) {$lalm="E";}
        if($nalm==6) {$lalm="F";}
        if($nalm==7) {$lalm="G";}
        if($nalm==8) {$lalm="H";}
        if($nalm==9) {$lalm="I";}
        if($nalm==11){$lalm="J";}
        if($nalm==11){$lalm="K";}
        if($nalm==12){$lalm="L";}
        if($nalm==13){$lalm="M";}
        
        }
	
	if($c1<=0)
		{
		$op=911;
		$tit=" LA SESION DEL USUARIO A EXPIRADO POR INACTIVIDAD, POR FAVOR SALGA DEL SISTEMA Y VUELVA A INGRESAR ";
		}
?>
