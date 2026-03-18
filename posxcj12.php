#!/usr/local/bin/php
<?
include('emuhash_functions.php');
//Inicializacion de Variables
define("ESCAPE_KEY", 27);
define("ENTER_KEY", 13);
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesmin = array("en","fb","mr","ab","my","jn","jl","ag","sp","oc","nv","dc");
$mesab = array("","ENE","FEB","MAR","ABR","MAY","JUN","JUL","AGO","SEP","OCT","NOV","DIC");
$ids = array("","CEDULA","NIT","TARJETA DE IDENTIDAD","PASAPORTE");
$nids = array("","13","31","12","41");
$ctrl = array("@","~","!","#","%","&",chr(184),chr(187),chr(188),chr(177),chr(189),chr(190),chr(191),chr(192),chr(198),chr(199),chr(202),chr(207),chr(208),chr(214),chr(180),chr(216),"+",chr(222),chr(223),chr(227),chr(230),chr(231),chr(240),chr(241),chr(247));
$file01 = "pvct01"; //Archivo con datos de almacen y caja
$file02 = "pvct02"; //Archivo con datos de ultima transaccion
$file03 = "pvct03"; //Archivo con datos de Numero de Reposicion
$file04 = "pvct04"; //Archivo con datos de Autorizacion DIAN
$file05 = "pvct05"; //Archivo con datos de ultima factura
$file06 = "pvct06"; //Archivo con datos de ultimo consecutivo
$version = "1.9964";
$tiva = 0.15967;
$uvt = 47065;

$tariva = array(0,0.15967);
$poriva = array(0,19);

$bat="rm ajuste.log";
exec($bat);

$w1=1;
$w2=0;
$ct=0;
//Fin de Variables
while(1)
{
  if(file_exists($file01))//Verifica si la caja esta creada
  {
    if(file_exists($file03))//Verifica el numero de Reposicion
    {      
		//---Extraccion de informacion del archivo con datos de almacen y caja  1 --------------------
		$info = explode(";",file_get_contents($file01));
		$alm=$info[0];
		$caj=$info[1];

		$tmp=substr($caj,0,2);
		$caj=$tmp;

		//------- Variables de Conexion
		$nalm=$alm+0;
		$host = "192.168.".$nalm.".1";
		$db = "pos";
		$user = "cj01";
		$passw = "3107777";
		$fecha=date("mdy",time());

		//---Extraccion de informacion del archivo con datos de ultima transaccion  2 --------------------
		$info = explode(";",file_get_contents($file02));
		$enlin=$info[0];//0 estuvo sin linea 1 siempre en linea
		$fechf=$info[1];//Fecha ultima transaccion
		$tr=$info[2];//Numero de transaccion
		//----Extraccion de informacion del archivo de Numero de Reposicion  3 ------------------
		$info = explode(";",file_get_contents($file03));
		$nrep=$info[0];
		$fecnrep=$info[1];

		//---Extraccion de informacion del archivo con datos de facturacion 4  --------------------
		$info = explode(";",file_get_contents($file04));
		$nauto=$info[0];
		$fecauto=$info[1];
		$prefauto=$info[2];
		$nini=$info[3];
		$nfin=$info[4];
		$fecfinauto=$info[5];
		$diralm=$info[6];

		//----Extraccion de informacion del archivo de Ultima Factura  5 ------------------
		$info = explode(";",file_get_contents($file05));
		$nfac=$info[0];
		$nfac=$nfac+0;
		$nfac++;
		$nfac=str_pad($nfac,12,"0", STR_PAD_LEFT);
		exec("echo \"Inicio # Fac $nfac \" >>debug.log");

		if(($nfac+200)>$nfin)
		{
		$alerta = " - OJO LA RESOLUCION ESTA A PUNTO DE TERMINAR";
		}

		//----Extraccion de informacion del archivo de Ultimo Consecutivo 6 ------------------
		if(!file_exists($file06))//Verifica si el archivo de consecutivo existe
  		{
			$h = fopen ($file06, "w");
			fwrite($h,"0000000000;");
			fclose($h);
		}
		$info = explode(";",file_get_contents($file06));
		$ncon=$info[0];
		$ncon=$ncon+0;
		$ncon++;
		$ncon=str_pad($ncon,10,"0", STR_PAD_LEFT);

		

		datper();

		//---Extraccion de informacion del archivo con datos de APERTURA   --------------------
		if($nrep!=0)
		{
			$fultdia="ap".$fechf.$alm.".".$caj;//Archivo con los datos de apertura del ultimo dia que se trabajo la caja
			datosape($fultdia);
			$fectm1=substr($fecha,4,2).substr($fecha,0,4);
			$fectm2=substr($fechf,4,2).substr($fechf,0,4);
			if($fectm1<$fectm2)
			{
				//LA FECHA ACTUAL ES INFERIOR A LA ULTIMA VEZ UTILIZADA
				bloqcaja(3);
			}
			if( ($fecha!=$fechf) and ($estado==1) )
			{
				//LA CAJA NO FUE TOTALIZADA LA FECHA ANTERIOR
				$ncurse = ncurses_init();
				color();
				$fullscreen = ncurses_newwin (0, 0, 0, 0);
				ncurses_border(0,0, 0,0, 0,0, 0,0);
				ncurses_getmaxyx(&$fullscreen, $lineas, $columnas);
				$t1 = ncurses_newwin(6, 40, 1, 20);
				ncurses_wborder($t1,0,0, 0,0, 0,0, 0,0);
				$t2 = ncurses_newwin(4, 50, 2, 15);
				ncurses_wborder($t2,0,0, 0,0, 0,0, 0,0);
				ncurses_wcolor_set($t2,2);
				ncurses_wattron($t2,NCURSES_A_BOLD);
				ncurses_mvwaddstr ($t2, 1, 18, "ALMACENES ONLY".$alerta);
				ncurses_mvwaddstr ($t2, 2, 8, "CENTRO DE COSTO ".$alm." -  CAJA No.".$caj." V $version");
				ncurses_wattroff($t2,NCURSES_A_BOLD);
				ncurses_attron(NCURSES_A_BOLD);
				$me=$mesab[substr($fechf,0,2)+0];
				ncurses_mvaddstr (9, 22, "LA CAJA NO FUE TOTALIZADA EN ".$me."/".substr($fechf,2,2)."/".substr($fechf,4,2));
				ncurses_mvaddstr (10, 26, "POR FAVOR TOTALIZARLA AHORA");
				ncurses_mvaddstr (13, 18, "CODIGO DE SEGURIDAD");
				$small = ncurses_newwin(3, 20, 12, 38);
				ncurses_wcolor_set($small,3);
				ncurses_wborder($small,0,0, 0,0, 0,0, 0,0);
				ncurses_mvwaddstr($small,1, 1,"                  ");
				ncurses_refresh();
				ncurses_wrefresh($t1);
				ncurses_wrefresh($t2);
				ncurses_wrefresh($small);
				ncurses_timeout(10);
				$cx=1;
				$cy=1;
				$q1=1;
				$clave1="";
				$inv="";
				while($q1==1)
				{
					ncurses_move($cy+12,$cx+39);
					if($c == 1){ //Ingresaron una letra o numero
					$clave1.=chr($pressed);
					$c=0;
					$cx++;
					ncurses_mvwaddstr ($small,1, 1,"                  ");
					$inv.="#";
					ncurses_attron(NCURSES_A_BOLD);
					ncurses_mvwaddstr ($small,1, 2, $inv);
					ncurses_attroff(NCURSES_A_BOLD);
				}
				$pressed = ncurses_getch($small);
				if(($pressed >= 48) and ($pressed <= 57 )and ($cx < 13))
				{
					$c=1;
				}elseif( ($pressed == ENTER_KEY) and ($cx > 1) ){
					$clave2=((date("Y",time())*360)+(date("m",time())*30)+date("d",time()))*2;
					if($clave1==$clave2)
					{
						ncurses_mvaddstr ($cy+15,2,"                                                                           ");
						ncurses_attron(NCURSES_A_BOLD);
						ncurses_mvaddstr ($cy+15,20,"PRESIONE NUEVAMENTE ENTER PARA CERRAR");
						ncurses_attroff(NCURSES_A_BOLD);
						$cx=60;
						$v=1;
						while($v==1)
						{
							$pressed = ncurses_getch();
							if ($pressed == ENTER_KEY)
							{
								$v=0;
								$horacie=date("H:i:s",time());
								$tmnfac = $nfac - 1;
								$tmnfac = str_pad($tmnfac,12,"0", STR_PAD_LEFT);
								$facfin = $tmnfac;

								$tmncon = $ncon - 1;
								$tmncon = str_pad($tmncon,10,"0", STR_PAD_LEFT);
								$confin = $tmncon;
								
								$bat ="echo \"nauto $nauto\" >>ajuste.log";
								exec($bat);
								$h = fopen ($fultdia, "w");
								fwrite($h,"2;".$horaape.";".$horacie.";".$ntran.";".$nape.";".$nrepape.";".$cj.";".$nauto.";".$facini.";".$facfin.";".$vtotal.";".$viva.";".$vibolsa.";".$vajustec.";$conini;$confin;$vtotpos;$vivapos;$vtotfe;$vivafe;");
								fclose($h);
								conexion();
								$id=$alm.$caj.$fechf;
								if($conectado==1)
								{
									cierrecjbd($horacie,$id);
								}else{
									cierredia($id);
								}
								$bat ="echo \"Inicia compz $id\" >>ajuste.log";
								exec($bat);
								compZ($id);
								ncurses_clear();
								ncurses_end();
								$q1=0;
							}
						}
					}else{
						ncurses_mvwaddstr ($small,1, 1,"                  ");
						$cx=1;
						$cy=1;
						$clave1="";
						$inv="";
					}
				}
				if($pressed == NCURSES_KEY_BACKSPACE){
					if($cx>1)
					{
						$tmp=substr($clave1,0,(strlen($clave1)-1));
						$clave1=$tmp;
						ncurses_mvwaddstr ($small,1, 1,"                  ");
						$tmp=substr($inv,0,(strlen($inv)-1));
						$inv=$tmp;
						ncurses_color_set(7);
						ncurses_mvwaddstr ($small,1,2, $inv);
						ncurses_color_set(1);
						$cx=$cx-1;
					}
				}
				ncurses_refresh();
				ncurses_wrefresh($t1);
				ncurses_wrefresh($t2);
				ncurses_wrefresh($small);
			}
		}elseif( ($fecha==$fechf) and ($estado==2) ){
			//LA CAJA YA FUE TOTALIZADA
			bloqcaja(2);
		}
	}
    //  FIN DE ARCHIVOS
      
	//------- Identificacion de Fecha de Ventas

	$fileven="vp".date("mdy",time()).$alm.".".$caj;//Archivo con datos de ventas fuera de linea
	$fileven2="dp".date("mdy",time()).$alm.".".$caj;//Archivo con datos de ventas fuera de linea
	$fileape="ap".date("mdy",time()).$alm.".".$caj;//Archivo con datos de apertura diaria
	$filedia=date("mdy",time()).$alm.".".$caj;//Archivo con todas las transacciones de la caja en esta fecha
	$filedia2="d".date("mdy",time()).$alm.".".$caj;//Archivo con todas las transacciones de la caja en esta fecha
	$filedia3="r".date("mdy",time()).$alm.".".$caj;//Archivo con las facturas reimpresas en esta fecha
	$filedia4="af".date("mdy",time()).$alm.".".$caj;//Archivo con las facturas anuladas en esta fecha
	$filedia5="nd".date("mdy",time()).$alm.".".$caj;//Archivo con las notas debito  en esta fecha
	
	$idven=$alm.$caj.$fecha;

	if( $fechf == date("mdy",time()) )
	{
		$numtran=0;
		if(file_exists($filedia))
		{
			$ventas=file($filedia);
			$numtran=count($ventas);
			
			$a=count($ventas)-1;
			while($a>=0)
			{
				$dat = explode(";",$ventas[$a]);
				$tm1 = substr($dat[0],0,1)."D".$alm.$caj;
				$tm2 = substr($dat[0],0,1).$alm.$caj;
				if(($tm1=="ND".$alm.$caj)or($tm2=="A".$alm.$caj))
				{
					$a--;
				}else {
					$ncon = substr($dat[0],4);      
					$ncon=$ncon+0;
					$ncon++;
					$ncon=str_pad($ncon,10,"0", STR_PAD_LEFT);
					$dat[22]=trim($dat[22]);

					if(($dat[22]!="")and(substr($dat[0],0,1)!="A")and(substr($dat[0],0,2)!="ND"))
					{
						$nfac = substr($dat[22],3);      
						$nfac=$nfac+0;
						$nfac++;
						$nfac=str_pad($nfac,12,"0", STR_PAD_LEFT);
						exec("echo \"Cambia # Fac $nfac \" >>debug.log");
					}
					$a=-1;
				}
			}
			
			$file = fopen($filedia, "r");
			$v=0;
			while (($v==0)and (($line = fgets($file)) !== false)) {
				$dat = explode(";",$line);
				$dat[21]=trim($dat[21]);
				if(($dat[0]==$nf)and($dat[17]=="n"))
				{
					$v=1;
					$factanul=$dat;
				}
			}
			fclose($file);		
		}
		$info = explode(";",file_get_contents($file02));
		$enlin=$info[0];//0 estuvo sin linea 1 siempre en linea
		$fechf=$info[1];//Fecha ultima transaccion
		$tf=$info[2];//Numero de transaccion
		$tf=$tf+0;
		$numtran=$numtran+0;
		if($tf!=$numtran)
		{
			$tranf=cadena($numtran,6);
			$h = fopen ($file02, "w");
			fwrite($h,$enlin.";".$fechf.";".$tranf.";");
			fclose($h);
		}
		datosape($fileape);
		$ntran=$ntran+0;
		if($ntran!=$numtran)
		{
			$ntran=cadena($numtran,4);//Numero de transaccion
			$h = fopen ($fileape, "w");
			fwrite($h,$estado.";".$horaape.";".$horacie.";".$ntran.";".$nape.";".$nrepape.";".$cj.";".$nauto.";".$facini.";".$facfin.";".$vtotal.";".$viva.";".$vibolsa.";".$vajustec.";$conini;$confin;$vtotpos;$vivapos;$vtotfe;$vivafe;");
			fclose($h);
		}
      }
      conexion(0);
      if($conectado==1)
      {
			// $query = "SELECT * FROM pvct0005 WHERE f2 = '$caj' AND f7>now() AND f10;"; SE ELIMINAN F7 Y F10 PARA NO EVALUAR SI LA RESOLUCION ESTA ACTIVA SINO QUE PUEDA EXTRAER LOS DATOS DE LA ULTIMA RESOLUCION QUE SE SACO PARA ESA CAJA 03-04-2024 CAMILOZ
			$query = "SELECT * FROM pvct0005 WHERE f2 = '$caj' ORDER BY f3 DESC LIMIT 1";
			$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
			$rows = pg_num_rows($result);
			if($rows>0)
			{
				$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
				$tmfec = substr($row['f3'],0,4).substr($row['f3'],5,2).substr($row['f3'],8,2);
				$tmfec2 = substr($row['f7'],0,4).substr($row['f7'],5,2).substr($row['f7'],8,2);
				if (($row['f1']!=$nauto) or ($tmfec!=$fecauto) or ($tmfec2!=$fecfinauto) or ($row['f8']!=$diralm)) {
					$nauto=$row['f1'];
					$fecauto=substr($row['f3'],0,4).substr($row['f3'],5,2).substr($row['f3'],8,2);
					$prefauto=$row['f4'];
					$nini=$row['f5'];
					$nfin=$row['f6'];
					$fecfinauto=substr($row['f7'],0,4).substr($row['f7'],5,2).substr($row['f7'],8,2);
					$diralm = $row['f8'];
					$h = fopen ($file04, "w");
					fwrite($h,$nauto.";".$fecauto.";".$prefauto.";".$nini.";".$nfin.";".$fecfinauto.";".$diralm.";");
					fclose($h);                                        
				}                    
			}else{
				bloqcaja(4); //NO LLEGA A ESTE PUNTO PORQUE SIEMPRE VA A ENCONTRAR UNA RESOLUCIÓN 03-04-2024 CAMILOZ
			}
		

			$query = "SELECT * FROM pvvn0001 WHERE f1 = '$idven' ";
			$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
			$rows = pg_num_rows($result);
			if($rows!=0)
			{
				$nt=pg_fetch_result($result, 0, 'f8');
				if($nt!=$numtran)
				{
					$query = "UPDATE pvvn0001 SET f8=$numtran WHERE f1 = '$idven' ";
					$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
				}
			}
			if($fecnrep!=$fecha)
			{
				$query = "SELECT * FROM pvct0001 WHERE f1 = '$caj' ";
				$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
				$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
				if( $row['f5'] != $nrep )
				{
					if( ($row['f5']+1) == $nrep ){
					$m=substr($fecnrep,0,2);
					$d=substr($fecnrep,2,2);
					$a=substr($fecnrep,4,2);
					$tmp=date("Y-m-d",mktime(0,0,0,$m,$d,$a));
					$query = "UPDATE pvct0001 SET f5='$nrep',f6='$tmp' WHERE f1 = '$caj' ";
					$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
					//ENVIO DE INFORMACION ANTERIOR
					envinf($d,$m,$a);
					}else{
					bloqcaja(1);
					}
				}
			}
			revisa();
			revcierre($idven);
		}else{
			/* if($fecfinauto<=$fechahoy)
			{
				bloqcaja(4); SE COMENTA PARA SABER QUE SI ESTÁ FUERA DE LÍNEA NO EVALÚE LA FECHA FIN DE LA AUTORIZACIÓN 03-04-2024 CAMILOZ
			} */
		}
      

      while(1)
      {
	//Extraccion de informacion del archivo de Transacciones
	$info = explode(";",file_get_contents($file02));
	$enlin=$info[0];//0 estuvo sin linea 1 siempre en linea
	$fechf=$info[1];//Fecha ultima transaccion
	$tranf=$info[2];//Numero de transaccion
	
	//Inicializa la pantalla
	$ncurse = ncurses_init();
	color();
	$fullscreen = ncurses_newwin (0, 0, 0, 0);
	ncurses_border(0,0, 0,0, 0,0, 0,0);
	ncurses_getmaxyx(&$fullscreen, $lineas, $columnas);
	$t1 = ncurses_newwin(6, 40, 1, 20);
	ncurses_wborder($t1,0,0, 0,0, 0,0, 0,0);
	$t2 = ncurses_newwin(4, 50, 2, 15);
	ncurses_wborder($t2,0,0, 0,0, 0,0, 0,0);
	ncurses_wcolor_set($t2,2);
	ncurses_wattron($t2,NCURSES_A_BOLD);
	ncurses_mvwaddstr ($t2, 1, 18, "ALMACENES ONLY ");
	ncurses_mvwaddstr ($t2, 2, 8, "CENTRO DE COSTO ".$alm." -  CAJA No.".$caj." V $version");
	ncurses_wattron($t2,NCURSES_A_BOLD);
	$posx=($columnas-50)/2;
	$posy=($lineas-12)/2;
	$small = ncurses_newwin(3, 40, 11, 20);
	ncurses_wcolor_set($small,3);
	ncurses_wborder($small,0,0, 0,0, 0,0, 0,0);
	$menu= array("CODIGO     :_________","CONTRASENA :_________");
	pantini();
	conexion();
	menu0();
	ncurses_timeout(10);
//------------------------------------- INGRESO A LA OPERACION DE LA CAJA --------------------------------------------------
	while($w1==1)
	{
	  hora(8,30);
	  ncurses_move($cy+15,$cx);
	  if($c == 1){ //Ingresaron una letra o numero
	    $dato1[$cy].=chr($pressed);
	    $c=0;
	    $cx++;
	    switch($cy)
	    {
	      case 0:
		ncurses_attron(NCURSES_A_BOLD);
		ncurses_mvaddstr ($cy+15, 41, "_________");
		ncurses_mvaddstr ($cy+15, 41, $dato1[$cy]);
		ncurses_attroff(NCURSES_A_BOLD);
		break;
	      case 1:
		ncurses_attron(NCURSES_A_BOLD);
		ncurses_mvaddstr ($cy+15, 41, "_________");
		ncurses_attroff(NCURSES_A_BOLD);
		$inv.="#";
		ncurses_color_set(7);
		ncurses_mvaddstr ( $cy+15, 41, $inv);
		ncurses_color_set(1);
		break;
	      case 2:
		ncurses_attron(NCURSES_A_BOLD);
		ncurses_mvaddstr ($cy+15, 41, "_________");
		ncurses_attroff(NCURSES_A_BOLD);
		$inv2.="#";
		ncurses_color_set(7);
		ncurses_mvaddstr ($cy+15, 41, $inv2);
		ncurses_color_set(1);
		break;
	      case 6:
		$inv.="#";
		ncurses_color_set(7);
		ncurses_mvaddstr ($cy+15, 25, $inv);
		ncurses_color_set(1);
		break;
	      case 7:
		$inv.="#";
		ncurses_color_set(7);
		ncurses_mvaddstr ($cy+15, 25, $inv);
		ncurses_color_set(1);
		break;
	    }
	  }
	  $pressed = ncurses_getch();
	  if(($pressed >= 48) and ($pressed <= 57 )and ( (($cx < 46)and($cy==0)) or (($cx < 50)and($cy==1)) or (($cx < 34)and($cy==6)) or (($cx < 34)and($cy==7)) or (($cx < 44)and($cy==2))  ))
	  {
	      $c=1;
	  }elseif(((($pressed >= 65) and ($pressed <= 90 ))or (($pressed >= 97) and ($pressed <= 122 )))and ($cx < 50) and (($cy == 1) or ($cy == 2)) ){
	      $c=1;
	  }elseif( ($pressed == ENTER_KEY) and ( (($cy==7)and($cx > 24)) or (($cy<6)and ($cx > 41)) or (($cy==6)and ($cx > 24)) ) ){
	    switch($cy)
	    {
	      case 0:
		$x=0;
		$b=0;
		$key=array_search($dato1[0], $codigo);
		if($codigo[$key]==$dato1[0])
		{
		  $pass=rtrim($password[$key]);
		  if(($pass=="ONLY")or(($cargo[$key]!=1)and($cargo[$key]!=5)and($cargo[$key]!=27)and($cargo[$key]!=28)and($cargo[$key]!=15)and($cargo[$key]!=46)and($activo[$key]=="n")))
		  {
		    $pass="";
		    pantini();
		  }else{
		    $nom=rtrim($nombres[$key]);
		    $nomcaj=$nom." ".rtrim($apellidos[$key]);
		    $cargcaj = $cargo[$key];
		    $x=1;
		    ncurses_mvaddstr ( $cy+15, 41, "                 ");
		    ncurses_attron(NCURSES_A_BOLD);
		    ncurses_mvaddstr ( $cy+15, 41, $dato1[$cy]);
		    ncurses_attroff(NCURSES_A_BOLD);
		    $z=(40-strlen($nomcaj))/2;
		    ncurses_mvwaddstr ($small,1, $z, $nomcaj);
		    $cy++;
		    $cx=41;
		  }
		}else{
		  pantini();
		}
		break;
	      case 1:
		$cx=41;
		if(password_check($pass,$dato1[1]))
		{
		  ncurses_wrefresh($small);
		  $w1=0;
		  $w2=1;
		}else{
		  ncurses_attron(NCURSES_A_BOLD);
		  ncurses_mvaddstr ($cy+15,41, "_________");
		  ncurses_attroff(NCURSES_A_BOLD);
		  $dato1[1]="";
		  $inv="";
		}
		break;
		case 2:
		  if("SYS"==$dato1[$cy])
		  {
		    ncurses_end();
		    exit;
		  }else{
		    pantini();
		  }
		  break;
		case 6:
		  $clave1=((date("Y",time())*360)+(date("m",time())*30)+date("d",time()))*2;
		  if($dato1[$cy]==$clave1)
		  {
		    $fact = file('compZ');
		    for($a=0;$a<count($fact);$a++) {
		      $tmprint.=$fact[$a];
		      if(($a>0)and(($a%10)==0))
		      {
			sleep (1);
			$fp=fopen("lpEpson","w");    
			fputs($fp,$tmprint);
			pclose ($fp);
			$tmprint="";  
		      }
		    }
		    sleep (1);
		    $fp=fopen("lpEpson","w");
		    fputs($fp,$tmprint);
		    pclose ($fp);
		    pantini();
		  }else{
		    pantini();
		  }
		  break;
		case 7:
		  $clave1=((date("Y",time())*360)+(date("m",time())*30)+date("d",time()))*2;
		  if($dato1[$cy]==$clave1)
		  {
		    ncurses_mvaddstr ($cy+15,2,"                                                                           ");
		    ncurses_attron(NCURSES_A_BOLD);
		    ncurses_mvaddstr ($cy+15,20,"ENTER - CERRAR     O      ESC - DEVOLVER");
		    ncurses_attroff(NCURSES_A_BOLD);
		    $cx=60;
		    $v=1;
		    while($v==1)
		    {
		      hora(8,30);
		      ncurses_move($cy+15,$cx);
		      $pressed = ncurses_getch();
		      if ($pressed == ENTER_KEY)
		      {
			apcajon();
			sleep (2);
			$v=0;
			datosape($fileape);
			$horacie=date("H:i:s",time());
			$tmnfac = $nfac - 1;
			$tmnfac = str_pad($tmnfac,12,"0", STR_PAD_LEFT);
			$facfin = $tmnfac;

			$tmncon = $ncon - 1;
			$tmncon = str_pad($tmncon,10,"0", STR_PAD_LEFT);
			$confin = $tmncon;

			$h = fopen ($fileape, "w");
			fwrite($h,"2;".$horaape.";".$horacie.";".$ntran.";".$nape.";".$nrepape.";".$cj.";".$nauto.";".$facini.";".$facfin.";".$vtotal.";".$viva.";".$vibolsa.";".$vajustec.";$conini;$confin;$vtotpos;$vivapos;$vtotfe;$vivafe;");
			fclose($h);
			conexion();
			if($conectado==1)
			{
			  cierrecjbd($horacie,$idven);
			}else{
			  cierredia($idven);
			}
			compZ($idven);
			ncurses_end();
			bloqcaja(2);
		      }elseif( $pressed == ESCAPE_KEY){
			pantini();
		      }
		    }
		  }else{
		    pantini();
		  }
		  break;
		}
	  }elseif( $pressed == NCURSES_KEY_F9 ){
	    pantini();
	    ncurses_attron(NCURSES_A_BOLD);
	    ncurses_mvaddstr (17, 29, "CLAVE      :_________           ");
	    ncurses_attroff(NCURSES_A_BOLD);
	    $cy=2;
	    $cx=41;
	  }
	  if( $pressed == NCURSES_KEY_BACKSPACE){
	    if( ( ($cy==7) and ($cx>25) ) or ( ($cx>41) and ($cy!=7) ) or ( ($cy==6) and ($cx>25) ) )
	    {
	      $tmp=substr($dato1[$cy],0,(strlen($dato1[$cy])-1));
	      $dato1[$cy]=$tmp;
	      switch($cy)
	      {
		case 0:
		  ncurses_attron(NCURSES_A_BOLD);
		  ncurses_mvaddstr ($cy+15, 41, "_________");
		  ncurses_mvaddstr ($cy+15, 41, $dato1[$cy]);
		  ncurses_attroff(NCURSES_A_BOLD);
		  break;
		case 1:
		  ncurses_attron(NCURSES_A_BOLD);
		  ncurses_mvaddstr ($cy+15, 41, "_________");
		  ncurses_attroff(NCURSES_A_BOLD);
		  $tmp=substr($inv,0,(strlen($inv)-1));
		  $inv=$tmp;
		  ncurses_color_set(7);
		  ncurses_mvaddstr ($cy+15, 41, $inv);
		  ncurses_color_set(1);
		  break;
		case 2:
		  ncurses_attron(NCURSES_A_BOLD);
		  ncurses_mvaddstr ($cy+15, 41, "_________");
		  ncurses_attroff(NCURSES_A_BOLD);
		  $tmp=substr($inv2,0,(strlen($inv2)-1));
		  $inv2=$tmp;
		  ncurses_color_set(7);
		  ncurses_mvaddstr ($cy+15, 41, $inv2);
		  ncurses_color_set(1);
		  break;
		case 6:
		  ncurses_mvaddstr ($cy+15, 25, "         ");
		  $tmp=substr($inv,0,(strlen($inv)-1));
		  $inv=$tmp;
		  ncurses_color_set(7);
		  ncurses_mvaddstr ($cy+15, 25, $inv);
		  ncurses_color_set(1);
		  break;
		case 7:
		  ncurses_mvaddstr ($cy+15, 25, "         ");
		  $tmp=substr($inv,0,(strlen($inv)-1));
		  $inv=$tmp;
		  ncurses_color_set(7);
		  ncurses_mvaddstr ($cy+15, 25, $inv);
		  ncurses_color_set(1);
		  break;
	      }
	      $cx=$cx-1;
	    }
	  }elseif( ($pressed == ESCAPE_KEY) or ( ($cy==1) and ( ($pressed == NCURSES_KEY_F5) or ($pressed == NCURSES_KEY_UP) ) ) ){
	    pantini();
	  }elseif( ($cy==0) and ($pressed == NCURSES_KEY_F4) and (file_exists(compZ)) ){
	    ncurses_attron(NCURSES_A_BOLD);
	    ncurses_mvaddstr (21,2,"* CODIGO DE SEGURIDAD :               ");
	    ncurses_attroff(NCURSES_A_BOLD);
	    $cy=6;
	    $cx=25;
	  }elseif( ($cy==0) and ($pressed == NCURSES_KEY_F5) and (file_exists($fileape)) ){
	    ncurses_attron(NCURSES_A_BOLD);
	    ncurses_mvaddstr (22,2,"* CODIGO DE SEGURIDAD :               ");
	    ncurses_attroff(NCURSES_A_BOLD);
	    $cy=7;
	    $cx=25;
	  }elseif($pressed == NCURSES_KEY_F7){
	    //--------------------------------TRAE ARCHIVOS -------------------------------------
	    datper();
	  }
	  ncurses_wrefresh($t1);
	  ncurses_wrefresh($t2);
	  ncurses_wrefresh($small);
	  ncurses_refresh();
	}
	ncurses_delwin($small);
	ncurses_delwin($t1);
	ncurses_delwin($t2);
	ncurses_clear();
	ncurses_border(0,0, 0,0, 0,0, 0,0);
	//ENTRADA A LA CAJA
	$cajera = $dato1[0];
	conexion();
	if ($conectado==0)
	{
	  if(($fecnrep!=$fecha)or($nrep==0))
	  {
	    $nrep++;
	    $fecnrep=$fecha;
	    $h = fopen ($file03, "w");
	    $tmp=cadena($nrep,5);
	    $nrep=$tmp;
	    fwrite($h,$tmp.";".$fecnrep.";");
	    fclose($h);
	  }
	  if($fechf==$fecha)
	  {
	    $h = fopen ($file02, "w");
	    fwrite($h,"0;".$fechf.";".$tranf.";");
	    fclose($h);
	    $tr=$tranf+1;
	  }else{
	    //Abre un nuevo dia
	    $h = fopen ($file02, "w");
	    fwrite($h,"0;".$fecha.";"."000000;");
	    fclose($h);
	    $tr=1;
	    $hora=date("H:i:s",time());
	    $h = fopen ($fileape, "w");
	    $cj=cadena($dato1[0],4);
	    $facini = $prefauto.$nfac;
		$conini = $ncon;
	    fwrite($h,"1;".$hora.";00:00:00;0;0;".$nrep.";".$cj.";".$nauto.";".$facini.";0;0;0;0;0;".$conini.";0;0;0;0;0;");
	    fclose($h);
	  }
	}else{
	  $query = "SELECT * FROM pvct0001 WHERE f1 = '$caj' ";
	  $result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
	  $rows = pg_num_rows($result);
	  if($rows==0)
	  {
	    echo "ERROR NO EXISTE LA CAJA EN LA BASE DE DATOS";
	  }else{
	    $query = "SELECT * FROM pvvn0001 WHERE f1 = '$idven' ";
	    $result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
	    $rows = pg_num_rows($result);
	    if($rows==0) //Inicializar la caja
	    {
	      $fec=date("Y-m-d",time());
	      $hora=date("H:i:s",time());
	      if(($fecnrep!=$fecha)or($nrep==0))
	      {
			$nrep++;
			$fecnrep=$fecha;
			$h = fopen ($file03, "w");
			$tmp=cadena($nrep,5);
			fwrite($h,$tmp.";".$fecnrep.";");
			fclose($h);
			$nrep=$tmp;
	      }
	      revcierre($idven);
		  $facini = $prefauto.$nfac;
		  $conini = $ncon;
	      $query = "INSERT INTO pvvn0001 values ('$idven','$alm','$caj','$fec','1','$hora','0:0:0','0','0','$nrep','$dato1[0]','$nauto','$nfac','0','0','0','0','0',NULL,'$conini',NULL,'0','0','0','0')";
	      $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
	      $query = "UPDATE pvct0001 SET f5='$nrep',f6='$fec' WHERE f1='$caj' ";
	      $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
	      if($fechf==$fecha)
	      {
			$tr=$tranf+1;
			if($enlin==0)
			{
			revisa();
			}
	      }else{
			$h = fopen ($file02, "w");
			fwrite($h,"1;".$fecha.";000000;");
			fclose($h);
			$tr=1;
	      }
	      $h = fopen ($fileape, "w");
	      $cj=cadena($dato1[0],4);
	      fwrite($h,"1;".$hora.";00:00:00;0;0;".$nrep.";".$cj.";".$nauto.";".$nfac.";0;0;0;0;0;$conini;0;0;0;0;0;");
	      fclose($h);
	    }else{
	      if($enlin==0)
	      {
			$tr=$tranf;
			//Transmitir informacion que no se ha enviado
			revisa();
			$tr=$tranf+1;
	      }else{
			$tr=pg_fetch_result($result, 0, f8);
			$tr++;
	      }
	    }
	  }
	  revcierre($idven);
	}
	/* if(($nfac+0)>$nfin)
	{
	  bloqcaja(4); COMENTADO PARA NO EVALUAR EL CONSECUTIVO INICIAL NI FIN DE UNA RESOLUCION, SINO QUE LA CAJA CONTINUE TRABAJANDO 03-04-2024 CAMILOZ
	} */
	//PINTA PANTALLA
	ncurses_color_set(2);
	ncurses_attron(NCURSES_A_BOLD);
	ncurses_mvaddstr (2, 20, "ALMACENES ONLY # ".$alm." -  CAJA No.".$caj." V $version");
	ncurses_attroff(NCURSES_A_BOLD);
	ncurses_color_set(1);
	$vpsec = ncurses_newwin(20, 27, 4, 52);
	ncurses_wcolor_set($vpsec,9);
	ncurses_wborder($vpsec,0,0, 0,0, 0,0, 0,0);
	ncurses_wattron($vpsec,NCURSES_A_UNDERLINE);
	ncurses_wattron($vpsec,NCURSES_A_BOLD);
	ncurses_mvwaddstr($vpsec,1,1,"PRODUCTOS SECCION");
	ncurses_mvwaddstr($vpsec,2,1,"                         ");
	ncurses_wattroff($vpsec,NCURSES_A_UNDERLINE);
	ncurses_wattroff($vpsec,NCURSES_A_BOLD);
	ncurses_wcolor_set($vpsec,1);
	$d1 = ncurses_newwin(8, 51, 16, 1);
	ncurses_wcolor_set($d1,1);
	ncurses_wborder($d1,0,0, 0,0, 0,0, 0,0);
	$tot = ncurses_newwin(12, 51, 4, 1);
	ncurses_wcolor_set($tot,2);
	ncurses_wborder($tot,0,0, 0,0, 0,0, 0,0);
	ncurses_wattron($tot,NCURSES_A_BOLD);
	totcero();
	pantmov();
	menu1();
	$rs=0;//Numero de registros en factura actual
	$vb=0;
	$totfac=0;//Total de la suma
	$vend="";
	$sec="";
	$prod="";
	$fe="";
//------------------------------------- REALIZACION DE TRANSACCIONES --------------------------------------------------
	while($w2==1)
	{
	  hora(1,61);
	  ncurses_move($cy+18,$cx+8);
	  if($c == 1){ //Ingresaron una letra o numero
	    $dato2[$cy].=chr($pressed);
	    $c=0;
	    $cx++;
	    switch($cy)
	    {
	      case 0:
		ncurses_mvwaddstr ($d1,$cy+2, 7,"____    ");
		break;
	      case 1:
		ncurses_mvwaddstr ($d1,$cy+2, 7,"__      ");
		break;
	      case 2:
		ncurses_mvwaddstr ($d1,$cy+2, 7,"__      ");
		break;
	      case 3:
		ncurses_mvwaddstr ($d1,$cy+2, 7,"__      ");
		break;
	      case 4:
		ncurses_mvwaddstr ($d1,$cy+2, 7,"________");
		break;
	    }
	    ncurses_mvwaddstr ($d1, $cy+2, 7,$dato2[$cy]);
	  }
	  $pressed = ncurses_getch($d1);
	  bloqtec();
	  if(($pressed >= 48) and ($pressed <= 57 )and ($cx >= 0) and ( ( ($cx < 4) and ($cy == 0) ) or ( ($cx < 2) and ($cy == 1) ) or ( ($cx < 2) and ($cy == 2) ) or ( ($cx < 2) and ($cy == 3) ) or ( ($cx < 8) and ($cy == 4) )  ))
	  {
	    $c=1;
	  }elseif( ($pressed == ENTER_KEY) and (($cx > 0) or ($cy<4) ) ){
	    ncurses_mvwaddstr ($d1,$cy+2, 7,"        ");
	    switch($cy)
	    {
	      case 0:
		if($cx==0)
		{
		  $dato2[0]=$vend;
		}
		$x=0;
		$key=array_search($dato2[0], $codigo);
		if($codigo[$key]==$dato2[0])
		{
		  if($ccosto[$key]==$alm)
		  {
		    $x=1;
		    $nvend=rtrim($nombres[$key])." ".rtrim($apellidos[$key]);
		  }
		}
		if($x==1)
		{
		  ncurses_wattron($d1,NCURSES_A_BOLD);
		  ncurses_mvwaddstr ($d1, $cy+2, 15-strlen($dato2[0]), $dato2[0]);
		  ncurses_wattroff($d1,NCURSES_A_BOLD);
		  ncurses_wcolor_set($d1,3);
		  ncurses_mvwaddstr ($d1,$cy+2, 17, $nvend);
		  ncurses_wcolor_set($d1,1);
		  $cy++;
		  $cx=0;
		  $vend = $dato2[0];
		}else{
		  ncurses_mvwaddstr ($d1,$cy+2, 7,"____    ");
		  $dato2[0]="";
		  $cx=0;
		}
		break;
	      case 1:
		if($cx==0)
		{
		  $dato2[1]=$sec;
		}
		$key=array_search($dato2[1], $numsec);
		if(($numsec[$key]==$dato2[1]) and (($rs==0) or (($rs>0)and($dato2[1]>0)and($ivafac>0))  or (($rs>0)and($dato2[1]==0)and($ivafac==0))))//Revisa que solo se vendan bonos en una factura independiente
		{
		  $nsec = strtoupper(rtrim($nomsec[$key]));
		  $tsec = $dato2[1];
		  prodsecc($tsec,$nsec);
		  ncurses_wattron($d1,NCURSES_A_BOLD);
		  ncurses_mvwaddstr ($d1,$cy+2, 15-strlen($dato2[1]),$dato2[1]);
		  ncurses_wattroff($d1,NCURSES_A_BOLD);
		  ncurses_wcolor_set($d1,3);
		  ncurses_mvwaddstr ($d1,$cy+2, 17,$nsec);
		  ncurses_wcolor_set($d1,1);
		  $cy++;
		  $cx=0;
		  $sec = $dato2[1];                                    
		}else{
		  ncurses_mvwaddstr ($d1,$cy+2, 7,"__      ");
		  $dato2[1]="";
		  $cx=0;
		}
		break;
	      case 2:
		if(($cx==0)or($dato2[2]<=0))
		{
		  $dato2[2]=1;
		}
		$can = $dato2[2];
		ncurses_wattron($d1,NCURSES_A_BOLD);
		ncurses_mvwaddstr ($d1,$cy+2, 15-strlen($dato2[2]),$dato2[2]);
		ncurses_wattroff($d1,NCURSES_A_BOLD);
		$cy++;
		$cx=0;
		break;
	      case 3:
		if($cx==0)
		{
		  $dato2[3]=$prod;
		}
		$pro = $dato2[3];
		if($asec[$tsec][$pro]!="")
		{
		  ncurses_wattron($d1,NCURSES_A_BOLD);
		  ncurses_mvwaddstr ($d1,$cy+2, 15-strlen($dato2[3]),$dato2[3]);
		  ncurses_wattroff($d1,NCURSES_A_BOLD);
		  ncurses_wcolor_set($d1,3);
		  ncurses_mvwaddstr ($d1,$cy+2, 17,$asec[$tsec][$pro]);
		  ncurses_wcolor_set($d1,1);
		  $cy++;
		  $cx=0;
		  $prod = $dato2[3];
		}else{
		  ncurses_mvwaddstr ($d1,$cy+2, 7,"__                  ");
		  $dato2[3]="";
		  $cx=0;
		}
		break;
	      case 4:
		if($dato2[4]>99)
		{
		  ncurses_wattron($d1,NCURSES_A_BOLD);
		  ncurses_mvwaddstr ($d1,$cy+2, 15-strlen($dato2[4]), $dato2[4]." ENTER->CONFIRMA  ESC->CANCELA");
		  ncurses_wattroff($d1,NCURSES_A_BOLD);
		  ncurses_refresh();
		  ncurses_wrefresh($d1);
		  ncurses_wrefresh($tot);
		  $v=1;
		  while($v==1)
		  {
		    hora(1,61);
		    ncurses_move(22,47);
		    $pressed = ncurses_getch($d1);
		    if ($pressed == ENTER_KEY)
		    {
		      $totfac+=$dato2[4]*$dato2[2];
		      $ivars = $ivasec[$sec]; 
		      $ivafac+=round($tariva[$ivars]*($dato2[4]*$dato2[2]));
		      $divafac[$ivars]+=round($tariva[$ivars]*($dato2[4]*$dato2[2]));
		      $bivafac[$ivars]+=round(($dato2[4]*$dato2[2])-($tariva[$ivars]*($dato2[4]*$dato2[2])));
		      
		      $datfac1[$rs]=$dato2[0];
		      $datfac2[$rs]=$dato2[1];
		      $datfac3[$rs]=$dato2[2];
		      $datfac4[$rs]=$dato2[3];
		      $datfac5[$rs]=$dato2[4];
		      if($rs<=6)
		      {
			regfac();
		      }else {
			regfacfull();
		      }
		      $rs++;
		      $v=0;
		    }elseif( $pressed == ESCAPE_KEY){
		      $v=0;
		    }
		  }
		  pantmov();
		  ncurses_refresh();
		}
		break;
	      }
	    }elseif( ($pressed == NCURSES_KEY_F6) and ($cy==0) ){
	    //--------------------------------CALCULADORA-------------------------------------
	      calcula();
	      pantmov();
	      regfacfull();
	    }elseif($pressed == NCURSES_KEY_F7){
	      //--------------------------------TRAE ARCHIVOS -------------------------------------
	      datper();
	    }elseif( ($pressed == NCURSES_KEY_F9) and ($cy==0) ){
	      $w1=1;
	      $w2=0;
	      ncurses_clear();
	      ncurses_end();
	    }elseif( ($pressed == NCURSES_KEY_F10) and ($cy==0) ){
	      apcajon();
	    }elseif( ($pressed == ESCAPE_KEY) ){
	      pantmov();
	    }elseif(($pressed == NCURSES_KEY_F3) and ($rs>0) ){  //---------------FIN DE LA FACTURA
	      clearprint();
		  factelec();
		  if($fe!="")
		  {
			pantcierref();
		  }	      
	      pantmov();
	    }elseif(($pressed == NCURSES_KEY_F5) and ($cy==0) and ($rs>0) ){  //---------------ELIMINA DE LA FACTURA
	      eliminaitem();
	      pantmov();
	    }elseif($pressed==43){  //--CORRE 1
	      $vb=($vb==0)?0:$vb-1;
	      regfacfull($vb);
	    }elseif($pressed==45){  //--CORRE 1
	      $vb=(($rs<8)or($vb>=($rs-7)))?$vb:$vb+1;
	      regfacfull($vb);
	    }elseif(($pressed == NCURSES_KEY_F2)and($cy==0)and($rs==0)){
	      menu4("REIMPRESION");
	      ncurses_color_set(1);
	      if($check==1)
	      {
		reimprimefact();
		$check=0;
	      }
	      totcero();
	      pantmov();
	      menu1();
	      ncurses_refresh();
	    }elseif(($pressed == NCURSES_KEY_F8)and($rs==0)and($cy==0)and(($cargcaj==1)or($cargcaj==27)or($cargcaj==28))){
	      menu4("DEVOLUCION");
	      ncurses_color_set(1);
	      if($check==1)
	      {
		menu3();
		devolfact();
		$check=0;
	      }
	      totcero();
	      pantmov();
	      menu1();
	      ncurses_refresh();
	    }elseif(($pressed == NCURSES_KEY_F12)and($rs==0)and($cy==0)and(($cargcaj==1)or($cargcaj==27)or($cargcaj==28))){
	      menu4("ANULACION");
	      ncurses_color_set(1);
	      if($check==1)
	      {
		menu3();
		anulafact();
		$check=0;
	      }
	      totcero();
	      pantmov();
	      menu1();
	      ncurses_refresh();
	    }
	    if( $pressed == NCURSES_KEY_BACKSPACE){
	    if ($cx>0)
	    {
	      $tmp=substr($dato2[$cy],0,(strlen($dato2[$cy])-1));
	      $dato2[$cy]=$tmp;
	      switch($cy)
	      {
		case 0:
		  ncurses_mvwaddstr ($d1,$cy+2, 7,"____    ");
		  break;
		case 1:
		  ncurses_mvwaddstr ($d1,$cy+2, 7,"__      ");
		  break;
		case 2:
		  ncurses_mvwaddstr ($d1,$cy+2, 7,"__      ");
		  break;
		case 3:
		  ncurses_mvwaddstr ($d1,$cy+2, 7,"__      ");
		  break;
		case 4:
		  ncurses_mvwaddstr ($d1,$cy+2, 7,"________");
		  break;
	      }
	      ncurses_mvwaddstr ($d1,$cy+2, 7,$dato2[$cy]);
	      $cx=$cx-1;
	    }
	  }elseif($pressed == NCURSES_KEY_UP){
	    switch($cy)
	    {
	      case 1:
		pantmov();
		break;
	      case 2:
		ncurses_mvwaddstr ($d1,$cy+2, 7,"__");
		$dato2[$cy]="";
		$cy--;
		ncurses_mvwaddstr ($d1,$cy+2, 7,"__      ");
		ncurses_mvwaddstr ($d1,$cy+2, 17,"                                 ");
		$dato2[$cy]="";
		$cx=0;
		break;
	      case 3:
		ncurses_mvwaddstr ($d1,$cy+2, 7,"__      ");
		$dato2[$cy]="";
		$cy--;
		ncurses_mvwaddstr ($d1,$cy+2, 7,"__      ");
		ncurses_mvwaddstr ($d1,$cy+2, 17,"                                 ");
		$dato2[$cy]="";
		$cx=0;
		break;
	      case 4:
		ncurses_mvwaddstr ($d1,$cy+2, 7,"________");
		$dato2[$cy]="";
		$cy--;
		ncurses_mvwaddstr ($d1,$cy+2, 7,"__      ");
		ncurses_mvwaddstr ($d1,$cy+2, 17,"                                 ");
		$dato2[$cy]="";
		$cx=0;
		break;
	    }
	  }
	  ncurses_wrefresh($tot);
	  ncurses_wrefresh($d1);
	  ncurses_wrefresh($vpsec);
	  ncurses_refresh();
	}
      }
    }else{
      //NO EXISTE EL ARCHIVO DEL NUMERO DE REPOSICION
      ncurses_echo("NO EXISTE ARCHIVO DE NUMERO DE REPOSICION $file03");
    }
  }
// -----------------------------------INICIALIZACION DEL PUNTO DE VENTA -------------------------------------------------------------
  else //No existe el archivo de inicializacion de la caja
  {
    $w1=1;
    $w=1;
    while($w==1)
    {
      $ncurse = ncurses_init();
      color();
      $fullscreen = ncurses_newwin ( 0, 0, 0, 0);
      ncurses_border(0,0, 0,0, 0,0, 0,0);
      ncurses_getmaxyx(&$fullscreen, $lineas, $columnas);
      $posx=($columnas-50)/2;
      $posy=($lineas-12)/2;
      $small = ncurses_newwin(12, 50, $posy, $posx);
      ncurses_wborder($small,0,0, 0,0, 0,0, 0,0);
      ncurses_attron(NCURSES_A_REVERSE);
      ncurses_attron(NCURSES_A_BOLD);
      ncurses_mvaddstr($posy-2,($columnas-40)/2,"INICIALIZACION PUNTO DE VENTA ALMACENES ONLY");
      ncurses_attron(NCURSES_A_BOLD);
      ncurses_attroff(NCURSES_A_REVERSE);
      ncurses_refresh();
      ncurses_wrefresh($small);
      ncurses_attron(NCURSES_A_UNDERLINE);
      ncurses_mvwaddstr($small,3,4,"CENTRO DE COSTO No :__");
      ncurses_mvwaddstr($small,4,4,"PASSWORD ADMON.    :_______________  ");
      ncurses_attroff(NCURSES_A_UNDERLINE);
      ncurses_wrefresh($small);
      ncurses_timeout(10);
      $cx=0;
      $cy=0;
      $c=0;
      $dato1[0]="";
      $dato1[1]="";
      $inv="";
      while($w1==1)
      {
	ncurses_move($cy+$posy+3,$cx+$posx+24);
	if($c==1)
	{
	  $dato1[$cy].=chr($pressed);
	  $c=0;
	  $cx++;
	  if($cy==0)
	  {
	    ncurses_mvwaddstr ($small,$cy+3, 24, "__");
	    ncurses_mvwaddstr ($small, $cy+3, 24, $dato1[$cy]);
	  }else{
	    $inv.="#";
	    ncurses_mvwaddstr ($small, $cy+3, 24, "_______________  ");
	    ncurses_wcolor_set($small, 7);
	    ncurses_mvwaddstr ($small, $cy+3, 24, $inv);
	    ncurses_wcolor_set($small, 1);
	  }
	}
	ncurses_wrefresh($small);
	$pressed = ncurses_getch($small);
	if(($pressed >= 48) and ($pressed <= 57 )and ((($cy == 0) and ($cx < 2))or(($cy == 1) and ($cx < 10))))
	{
	  $c=1;
	}elseif(((($pressed >= 65) and ($pressed <= 90 ))or (($pressed >= 97) and ($pressed <= 122 )))and ($cx < 10) and ($cy > 0)){
	  $c=1;
	}elseif( ($pressed == ENTER_KEY)and ($cx > 0)){
	  if($cy==0)
	  {
	    ncurses_mvwaddstr ($small, $cy+3, 24, "__");
	    ncurses_mvwaddstr ($small, $cy+3, 24, $dato1[$cy]);
	    $cy++;
	    $cx=0;
	  }else{
	    $w1=0;
	  }
	}elseif( $pressed == ESCAPE_KEY){
	  ncurses_end();
	  exit;
	}
	if( $pressed == NCURSES_KEY_BACKSPACE){
	  if ($cx>0)
	  {
	    $tmp=substr($dato1[$cy],0,(strlen($dato1[$cy])-1));
	    $dato1[$cy]=$tmp;
	    if($cy==0)
	    {
	      ncurses_mvwaddstr ($small, $cy+3, 24, "__");
	      ncurses_mvwaddstr ($small, $cy+3, 24, $dato1[$cy]);
	    }else{
	      $tmp=substr($inv,0,(strlen($inv)-1));
	      $inv=$tmp;
	      ncurses_mvwaddstr ($small, $cy+3, 24, "_______________  ");
	      ncurses_wcolor_set($small, 7);
	      ncurses_mvwaddstr ($small, $cy+3, 24, $inv);
	      ncurses_wcolor_set($small, 1);
	    }
	    $cx=$cx-1;
	  }else{
	    $inv="";
	  }
	}
      }
      $host = "192.168.".$dato1[0].".1";
      $db = "pos";
      $user = "as01";
      $pass = $dato1[1];
      $connection=pg_connect("host=$host dbname=$db user=$user password=$pass");
      $w1=1;
      if ($connection)
      {
	$a="SI SE CONECTO";
	$fecha=date("Y-m-d",time());
	$query = "INSERT INTO pvct0001 VALUES (nextval('id_caja'),'$dato1[0]','$fecha','1183','0','$fecha')";
	$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
	$query = "SELECT max(f1) FROM pvct0001";
	$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
	$row = pg_fetch_array($result, 0);
	$d1=cadena($dato1[0],2);
	$d2=cadena($row[0],2);
	$h = fopen ($file01 , "w");
	fwrite($h,$d1.";".$d2.";");
	fclose($h);
	$fecha=date("mdy",time());
	$h = fopen ($file02, "w");
	fwrite($h,"1;".$fecha.";000000;");
	fclose($h);
	$h = fopen ($file03, "w");
	fwrite($h,"00000;".$fecha.";");
	fclose($h);
	$h = fopen ($file04, "w");
	fwrite($h,"00;00;00;00");
	fclose($h);
	$h = fopen ($file05, "w");
	fwrite($h,"00000;");
	fclose($h);
	$h = fopen ("va" , "w");
	fwrite($h," ");
	fclose($h);
	$w=0;
      }else{
	$a="NO HAY CONEXION";
      }
      ncurses_mvwaddstr ($small, 5, 24, $a);
      ncurses_wrefresh($small);
    }
    ncurses_clear();
    ncurses_end();
  }
}
function datper()
{
  global $codigo,$host,$password,$ccosto,$apellidos,$nombres,$nomsec,$numsec,$conectado,$cargo,$activo,$asec,$ivasec,$maxsec;
  if($conectado==1)
  {
    copy("http://$host/pos/archivos/personal","archivos/personal");
    copy("http://$host/pos/archivos/seccioniva","archivos/seccioniva");
    copy("http://$host/pos/archivos/prodsecc","archivos/prodsecc");
  }
  $personal=file("archivos/personal");
  for($a=0;$a<count($personal);$a++)
  {
    $tmp = explode(",",$personal[$a]);
    $codigo[$a]    = $tmp[0];
    $nombres[$a]   = $tmp[1];
    $apellidos[$a] = $tmp[2];
    $ccosto[$a]    = $tmp[3];
    $password[$a]  = $tmp[4];
    $cargo[$a]  = $tmp[5];
    $activo[$a]  = $tmp[6];
  }
  
  $seccion=file("archivos/seccioniva");
  for($a=0;$a<count($seccion);$a++)
  {
    $tmp = explode(";",$seccion[$a]);
    $numsec[$a]=$tmp[0];
    $nomsec[$a]=$tmp[1];
    $ivasec[$a]=$tmp[2]+0;
    $maxsec=$tmp[0];
  }
  
  $prodsecc=file("archivos/prodsecc");
  for($a=0;$a<count($prodsecc);$a++)
  {
    $tmp = explode(";",$prodsecc[$a]);
    $nsec= $tmp[0];
    $nprod= $tmp[1];
    $asec[$nsec][$nprod]=trim($tmp[2]);
  }
}
function conexion($a = 1)
{
  global $conectado,$connection,$host,$db,$user,$passw,$file02,$w2,$alm;
  $c=0;
  if($a == 1)
  {
    ncurses_mvaddstr(1,3,"              ");
  }
  $nalm=$alm+0;
  $s=shell_exec("/bin/ping2 -U -w 1 -c 1 192.168.".$nalm.".1");
  $ls =  split("\n", $s);
  if(count($ls)==7)
  {
    if ($conectado==1)
    {
      pg_close($connection);
    }
    $connection=@pg_connect("host=$host dbname=$db user=$user password=$passw");
    if ($connection)
    {
      $c=1;
      $conectado=1;
      if($a == 1)
      {
	ncurses_mvaddstr(1,3,"              ");
	ncurses_color_set(3);
	ncurses_mvaddstr(1,3,"EN LINEA");
	ncurses_color_set(1);
      }
      $info = file_get_contents($file02); //Extraccion de informacion del archivo
      $enlin = substr($info,0,1);//0 estuvo sin linea 1 siempre en linea
      if($enlin==0)
      {
	revisa();
      }
    }
  }
  if($c==0)
  {
    $conectado=0;
    if($a == 1)
    {
      ncurses_color_set(6);
      ncurses_mvaddstr(1,3,"FUERA DE LINEA");
      ncurses_color_set(1);
    }
  }
}
function hora($a,$b)
{
  global $columnas,$mes;
  $tmp=date("n",time());
  $fecha=$mes[$tmp-1]."/".date("j/Y",time());
  ncurses_attron(NCURSES_A_BOLD);
  ncurses_mvaddstr($a,$b,$fecha);
  ncurses_mvaddstr($a+1,$b,date("h:i:s A",time()));
  ncurses_attroff(NCURSES_A_BOLD);
}
function cadena($cad, $con)
{
  $out="";
  $i=$con-strlen($cad);
  for($a=0;$a<$i;$a++)
  {
    $out.="0";
  }
  $out.=$cad;
  return $out;
}
function pantini()
{
  global $menu, $dato1, $small, $cy, $cx, $inv, $inv2;
  $cy=0;
  $cx=41;
  $inv="";
  $inv2="";
  ncurses_mvwaddstr ($small,1,1,"                                      ");
  ncurses_mvaddstr (21,2,"                                                                           ");
  ncurses_mvaddstr (22,2,"                                                                           ");
  for($a=0;$a<count($menu);$a++)
  {
    $out = $menu[$a];
    $dato1[$a]="";
    ncurses_attron(NCURSES_A_BOLD);
    ncurses_mvaddstr (15+$a, $cx-12, $out);
    ncurses_attroff(NCURSES_A_BOLD);
  }
  $dato1[6]="";
  $dato1[7]="";
}
function eliminaitem()
{
  global $cy,$cx,$tr,$d1,$rs,$datfac1,$datfac2,$datfac3,$datfac4,$datfac5,$totfac,$ivafac,$ivasec,$tariva,$divafac,$bivafac;
  ncurses_wborder($d1,0,0, 0,0, 0,0, 0,0);
  $cy=0;
  $cx=0;
  for($a=0;$a<5;$a++)
  {
	  $dato3[$a]="";
	  ncurses_mvwaddstr ($d1,$a+2, 17,"                                 ");
  }
  ncurses_wcolor_set($d1,10);
  ncurses_wattron($d1,NCURSES_A_BOLD);
  ncurses_mvwaddstr($d1,1,1,"> ELIMINA ITEM          ");
  ncurses_wattroff($d1,NCURSES_A_BOLD);
  ncurses_wcolor_set($d1,1);
  ncurses_mvwaddstr($d1,2,1,"No.  :__                      ");
  for($a=3;$a<=6;$a++) {
    ncurses_mvwaddstr($d1,$a,1,"                                               ");
  }
  ncurses_wrefresh($d1);
  $w=0;
  while($w==0)
  {
    hora(1,61);
    ncurses_move($cy+18,$cx+8);
    if($c == 1){ //Ingresaron una letra o numero
      $dato3[$cy].=chr($pressed);
      $c=0;
      $cx++;
      switch($cy)
      {
	case 0:
	  ncurses_mvwaddstr ($d1,$cy+2, 7,"__                 ");
	  break;
      }
      ncurses_mvwaddstr ($d1, $cy+2, 7,$dato3[$cy]);
    }
    $pressed = ncurses_getch($d1);
    bloqtec();
    if(($pressed >= 48) and ($pressed <= 57 )and ($cx >= 0) and ( ($cx < 2) and ($cy == 0) ))
    {
      $c=1;
    }elseif( ($pressed == ENTER_KEY) and ($cx > 0) ){
      ncurses_mvwaddstr ($d1,$cy+2, 8,"               ");
      switch($cy)
      {
	case 0: // No Registro a eliminar
	  if(($dato3[0]<=$rs)and($dato3[0]>0))
	  {
	    $tmrs=$dato3[0]-1;
	    $totfac-=$datfac3[$tmrs]*$datfac5[$tmrs];
	    $sec=$datfac2[$tmrs];
	    $ivars = $ivasec[$sec]; 
	    $ivafac-=round($tariva[$ivars]*($datfac3[$tmrs]*$datfac5[$tmrs]));
	    $divafac[$ivars]-=round($tariva[$ivars]*($datfac3[$tmrs]*$datfac5[$tmrs]));
	    $bivafac[$ivars]-=round(($datfac3[$tmrs]*$datfac5[$tmrs])-($tariva[$ivars]*($datfac3[$tmrs]*$datfac5[$tmrs])));
	    
	    for($a=$tmrs;$a<$rs;$a++) {
	      $b=$a+1;
	      $datfac1[$a]=$datfac1[$b];
	      $datfac2[$a]=$datfac2[$b];
	      $datfac3[$a]=$datfac3[$b];
	      $datfac4[$a]=$datfac4[$b];
	      $datfac5[$a]=$datfac5[$b];
	    }
	    $a = $rs-1;
	    $datfac1[$a]="";
	    $datfac2[$a]="";
	    $datfac3[$a]="";
	    $datfac4[$a]="";
	    $datfac5[$a]="";
	    $rs--;
		
	    ncurses_mvwaddstr ($d1,$cy+2, 7,"                  ");
	    ncurses_wattron($d1,NCURSES_A_BOLD);
	    ncurses_mvwaddstr ($d1, $cy+2,7, "REGISTRO ELIMINADO");
	    ncurses_wattroff($d1,NCURSES_A_BOLD);
	    $cy++;
	    $cx=0;
	    regfacfull();
	    $w=1;
	  }else{
	    ncurses_mvwaddstr ($d1,$cy+2, 7,"__                 ");
	    $dato3[0]="";
	    $cx=0;
	  }
	break;
      }
    }
    elseif( ($pressed == ESCAPE_KEY) ){
      $w=1;
    }
    if( $pressed == NCURSES_KEY_BACKSPACE){
      if ($cx>0)
      {
	$tmp=substr($dato3[$cy],0,(strlen($dato3[$cy])-1));
	$dato3[$cy]=$tmp;
	switch($cy)
	{
	  case 0:
	    ncurses_mvwaddstr ($d1,$cy+2, 7,"__                  ");
	    break;
	}
	ncurses_mvwaddstr ($d1,$cy+2, 7,$dato3[$cy]);
	$cx=$cx-1;
      }
    }
    ncurses_wrefresh($d1);
    ncurses_refresh();
  }
}

function pantmov()
{
  global $cy,$cx,$dato2,$tr,$d1,$vpsec,$nfac,$alm,$caj,$t2,$ncon;
  ncurses_wborder($d1,0,0, 0,0, 0,0, 0,0);
  $cy=0;
  $cx=0;
  ncurses_attron(NCURSES_A_BOLD);
  ncurses_mvaddstr(3,2,"No. TRANS :  ".$tr);
  ncurses_attroff(NCURSES_A_BOLD);
  ncurses_color_set(3);
  ncurses_mvaddstr(3,31,"CON# $ncon");
  ncurses_mvaddstr(3,61,"FAC# $nfac");
  ncurses_color_set(1);
    
  ncurses_mvwaddstr($d1,1,1,"                                           ");
  for($a=0;$a<5;$a++)
  {
    $dato2[$a]="";
    ncurses_mvwaddstr ($d1,$a+2, 17,"                                 ");
  }
  ncurses_wcolor_set($d1,9);
  ncurses_wattron($d1,NCURSES_A_BOLD);
  ncurses_mvwaddstr($d1,1,1,"> OP - VENTA NORMAL     ");
  ncurses_wattroff($d1,NCURSES_A_BOLD);
  ncurses_wcolor_set($d1,1);
  ncurses_mvwaddstr($d1,2,1,"VEN. :____                      ");
  ncurses_mvwaddstr($d1,3,1,"SEC. :__                        ");
  ncurses_mvwaddstr($d1,4,1,"CANT.:__                        ");
  ncurses_mvwaddstr($d1,5,1,"PROD.:__                        ");
  ncurses_mvwaddstr($d1,6,1,"VALOR:________                                 ");
  ncurses_mvwaddstr($vpsec,2,1,"                         ");
  for($a=3;$a<=18;$a++)
  {
    ncurses_mvwaddstr($vpsec,$a,1,"                         ");
  }            
}
function infopago($valpend)
{
  global $vpsec,$asec;
  for($a=3;$a<=18;$a++)
  {
    ncurses_mvwaddstr($vpsec,$a,1,"                         ");
  }
  ncurses_mvwaddstr($vpsec,1,1,"PRODUCTOS SECCION     ");
  ncurses_wcolor_set($vpsec,9);
  ncurses_wattron($vpsec,NCURSES_A_UNDERLINE);
  ncurses_wattron($vpsec,NCURSES_A_BOLD);
  ncurses_mvwaddstr($vpsec,2,1,"                         ");
  ncurses_mvwaddstr($vpsec,2,1,$sec." - ".substr($nsec,0,20));
  ncurses_wattroff($vpsec,NCURSES_A_UNDERLINE);
  ncurses_wattroff($vpsec,NCURSES_A_BOLD);
  ncurses_wcolor_set($vpsec,1);
  for($a=1;$a<=count($asec[$sec]);$a++)
  {
    ncurses_mvwaddstr($vpsec,$a+2,1,$a);
    ncurses_mvwaddstr($vpsec,$a+2,4,substr($asec[$sec][$a],0,22));
  }
  ncurses_wrefresh($vpsec);
}

function infoid($tipo)
{
  global $vpsec,$ids,$dato6;
  
  for($a=2;$a<=18;$a++)
  {
	ncurses_mvwaddstr($vpsec,$a,1,"                        ");
  }
  switch($tipo)
  {
	case 0:		
		ncurses_mvwaddstr($vpsec,1,1,"**** ------------ ****** ");
	break;
	case 1:
		
		ncurses_mvwaddstr($vpsec,1,1,"TIPOS ID                ");
		ncurses_wcolor_set($vpsec,1);
		for($a=1;$a<count($ids);$a++)
		{
			ncurses_mvwaddstr($vpsec,$a+1,1,$a." - ".substr($ids[$a],0,22));
		}
	break;
	case 2:
		ncurses_mvwaddstr($vpsec,1,1,"FACTURA ELECTRONICA     ");
		ncurses_wcolor_set($vpsec,1);
		ncurses_mvwaddstr($vpsec,2,1,$dato6[1]." - ".$ids[$dato6[1]]);
		ncurses_mvwaddstr($vpsec,3,1,$dato6[2]);
	break;
  }  
  ncurses_wrefresh($vpsec);
}


function factelec()
{
  global $dato6,$d1,$ids,$uvt,$totfac,$w,$v,$fe,$ivafac;

  //Factura Electronica
  $cy=0;
  $cx=0;
  $fe="";
  for($a=0;$a<5;$a++)
  {
    $dato6[$a]="";    
    ncurses_mvwaddstr ($d1,$a+2, 1,"                                     ");
  }
  ncurses_wcolor_set($d1,9);
  ncurses_wattron($d1,NCURSES_A_BOLD);
  ncurses_mvwaddstr($d1,1,1,"> FACTURA ELECTRONICA         ");
  ncurses_wattroff($d1,NCURSES_A_BOLD);
  ncurses_wcolor_set($d1,1);
  ncurses_mvwaddstr($d1,2,1,"FAC ELEC :____ (S/N)                  ");
  ncurses_mvwaddstr($d1,3,1,"TIPO ID  :____                        ");
  ncurses_mvwaddstr($d1,4,1,"DOCUMENTO:______________              ");
  ncurses_mvwaddstr($d1,5,1,"                                      ");
  ncurses_mvwaddstr($d1,6,1,"                                      ");
  ncurses_wrefresh($d1);
  $w=0;
  while($w==0)
  {
    hora(1,61);
    ncurses_move($cy+18,$cx+12);
    if($c == 1){ //Ingresaron una letra o numero
      $dato6[$cy].=chr($pressed);
      $c=0;
      $cx++;
      switch($cy)
      {
	case 0:
	  ncurses_mvwaddstr ($d1,$cy+2, 11,"____             ");
	  break;
	case 1:
	  ncurses_mvwaddstr ($d1,$cy+2, 11,"____             ");
	  break;
	case 2:
	  ncurses_mvwaddstr ($d1,$cy+2, 11,"__________         ");
	  break;
	case 3:
	  ncurses_mvwaddstr ($d1,$cy+2, 11,"__________         ");
	  break;
	case 4:
	  ncurses_mvwaddstr ($d1,$cy+2, 11,"__________         ");
	  break;
      }
      ncurses_mvwaddstr ($d1, $cy+2, 11,$dato6[$cy]);
    }
    $pressed = ncurses_getch($d1);
    bloqtec();
    if( ($cx >= 0) and
    ( ( ($pressed ==83)  or ($pressed ==78) or ($pressed ==110) or ($pressed == 115) ) and ($cx < 1) and ($cy == 0) ) or //Factura Elec S/N
    ( ($pressed >= 48) and ($pressed <= 57 ) and ($cx < 1) and ($cy == 1) ) or //Tipo ID
    ( ( ($pressed ==32)  or (($pressed >= 48) and ($pressed <= 57 )) or ( ($pressed >= 65) and ($pressed <=122) ) ) and ($cx < 20) and ($cy == 2) ) or //Documento - Alfanumerico
    ( ($pressed >= 48) and ($pressed <= 57 ) and ($cx < 10) and ($cy == 3) ) ) //Telefono - numerico    
    {
      $c=1;
    }elseif( ($pressed == ENTER_KEY) and (($cx > 0) or ($cy<5) ) ){
      ncurses_mvwaddstr ($d1,$cy+2, 11,"               ");
      switch($cy)
      {
		case 0: // FAC ELEC (S/N) - A partir de Feb 2024  SIEMPRE FACTURA ELECTRONICA
			/* if($cx==0)
		{
			$dato6[0]="N";
		}
		$dato6[0]=strtoupper($dato6[0]);
		$dato6[0]=(($totfac-$ivafac)>=(5*$uvt))?"S":$dato6[0];
		if($dato6[0]=="S") */
			$dato6[0]="S";
			ncurses_mvwaddstr ($d1,$cy+2, 11,"                  ");
			ncurses_wattron($d1,NCURSES_A_BOLD);
			ncurses_mvwaddstr ($d1, $cy+2, 11, $dato6[0]);
			ncurses_wattroff($d1,NCURSES_A_BOLD);
			infoid(1);
			$cy++;
			$cx=0;	    		
		break;
		case 1:  // TIPO ID
			if($cx==0)
			{
				$dato6[1]=1;
			}			
			if($dato6[1]<count($ids))
			{
				ncurses_mvwaddstr ($d1,$cy+2, 11,"                  ");
				ncurses_wattron($d1,NCURSES_A_BOLD);
				ncurses_mvwaddstr ($d1, $cy+2, 11, $dato6[1]." ".$ids[$dato6[1]]);
				ncurses_wattroff($d1,NCURSES_A_BOLD);
				infoid(1);
				$cy++;
				$cx=0;	    
			}else{
				ncurses_mvwaddstr ($d1,$cy+2, 11,"____             ");
				$dato6[1]="";
				$cx=0;
			}
			break;
		case 2: //Documento
		if(($cx>5)or($dato6[2]=="22")) // Minimo 5 caracteres - OJO PREGUNTAR MARIO POR LA OPCION DE ESCRIBIR 2
		{
			ncurses_mvwaddstr ($d1,$cy+2, 11,"         ");
			ncurses_wattron($d1,NCURSES_A_BOLD);
			ncurses_mvwaddstr ($d1, $cy+2, 11, $dato6[2]);
			ncurses_wattroff($d1,NCURSES_A_BOLD);
			$cy++;
			ncurses_wattron($d1,NCURSES_A_BOLD);
			ncurses_mvwaddstr ($d1,$cy+2, 10,"ENTER->CONFIRMA  ESC->CANCELA");
			ncurses_wattroff($d1,NCURSES_A_BOLD);
			ncurses_refresh();
			ncurses_wrefresh($d1);
			$v=1;
			while($v==1)
			{
				hora(1,61);
				ncurses_move(22,47);
				$pressed = ncurses_getch($d1);
				if ($pressed == ENTER_KEY)
				{
					//Continua cierre factura
					$v=0;
					$w=1;
					$fe = ($dato6[0]=="S")?"1":"0";
					infoid(2);
				}elseif( $pressed == ESCAPE_KEY){
					$v=0;
					$w=1;
					regfacfull();
				}
			} 
		}
		break;	
	  }
    }elseif( ($pressed == ESCAPE_KEY) ){
      //$totfac-=$vbolsa; CAMBIO BOLSA 2/9/24
      $vbolsa = 0;
      regfacfull();
      $w=1;
    }elseif( ($pressed == NCURSES_KEY_F6) ){
    //--------------------------------CALCULADORA-------------------------------------
      calcula();
    }
    if( $pressed == NCURSES_KEY_BACKSPACE){
      if ($cx>0)
      {
	$tmp=substr($dato6[$cy],0,(strlen($dato6[$cy])-1));
	$dato6[$cy]=$tmp;
	switch($cy)
	{
	  case 0:
	    ncurses_mvwaddstr ($d1,$cy+2, 11,"____              ");
	    break;
	  case 1:
	    ncurses_mvwaddstr ($d1,$cy+2, 11,"____              ");
	    break;
	  case 2:
	    ncurses_mvwaddstr ($d1,$cy+2, 11,"__________         ");
	    break;
	  case 3:
	    ncurses_mvwaddstr ($d1,$cy+2, 11,"__________         ");
	    break;
	  case 4:
	    ncurses_mvwaddstr ($d1,$cy+2, 11,"__________         ");
	    break;
	}
	ncurses_mvwaddstr ($d1,$cy+2, 10,$dato6[$cy]);
	$cx=$cx-1;
      }
    }elseif($pressed == NCURSES_KEY_UP){
      switch($cy)
      {
	case 1:
	  ncurses_mvwaddstr ($d1,$cy+2, 11,"____               ");
	  $dato6[$cy]="";
	  $cy--; 
	  ncurses_mvwaddstr ($d1,$cy+2, 11,"____               ");
	  $dato6[$cy]="";
	  $cx=0;
	  break;
	case 2:
	  ncurses_mvwaddstr ($d1,$cy+2, 11,"__________         ");
	  $dato6[$cy]="";
	  $cy--;
	  ncurses_mvwaddstr ($d1,$cy+2, 11,"__________         ");
	  $dato6[$cy]="";
	  $cx=0;
	  break;
	case 3:
	  ncurses_mvwaddstr ($d1,$cy+2, 11,"__________         ");
	  $dato6[$cy]="";
	  $cy--;
	  ncurses_mvwaddstr ($d1,$cy+2, 11,"__________         ");
	  $dato6[$cy]="";
	  $cx=0;
	  break;
	case 4:
	  ncurses_mvwaddstr ($d1,$cy+2, 11,"__________         ");
	  $dato6[$cy]="";
	  $cy--;
	  ncurses_mvwaddstr ($d1,$cy+2, 11,"__________         ");
	  $dato6[$cy]="";
	  $cx=0;
	  break;
      }
    }
    ncurses_wrefresh($d1);
    ncurses_refresh();
  }


}

function pantcierref()
{
  global $dato2,$dato3,$d1,$totfac,$cambio,$aj,$vbolsa,$dato6,$w,$v,$fe;
  $bolsa = 70;
  $vbolsa=0;

  $v=0;

  $cy=0;
  $cx=0;
  for($a=0;$a<5;$a++)
  {
    $dato2[$a]="";
    $dato3[$a]="";
    ncurses_mvwaddstr ($d1,$a+2, 1,"                                     ");
  }
  ncurses_wcolor_set($d1,9);
  ncurses_wattron($d1,NCURSES_A_BOLD);
  ncurses_mvwaddstr($d1,1,1,"> TERMINAR FACTURA          ");
  ncurses_wattroff($d1,NCURSES_A_BOLD);
  ncurses_wcolor_set($d1,1);
  ncurses_mvwaddstr($d1,2,1,"BOLSAS  :____             ");
  ncurses_mvwaddstr($d1,3,1,"EFECTIVO:______________               ");
  ncurses_mvwaddstr($d1,4,1,"TARJETAS:______________               ");
  ncurses_mvwaddstr($d1,5,1,"BONO ONL:______________               ");
  ncurses_mvwaddstr($d1,6,1,"                                      ");
  ncurses_wrefresh($d1);
  $w=0;
  while($w==0)
  {
    hora(1,61);
    ncurses_move($cy+18,$cx+11);
    if($c == 1){ //Ingresaron una letra o numero
      $dato3[$cy].=chr($pressed);
      $c=0;
      $cx++;
      switch($cy)
      {
	case 0:
	  ncurses_mvwaddstr ($d1,$cy+2, 10,"____             ");
	  break;
	case 1:
	  ncurses_mvwaddstr ($d1,$cy+2, 10,"__________         ");
	  break;
	case 2:
	  ncurses_mvwaddstr ($d1,$cy+2, 10,"__________         ");
	  break;
	case 3:
	  ncurses_mvwaddstr ($d1,$cy+2, 10,"__________         ");
	  break;
	case 4:
	  ncurses_mvwaddstr ($d1,$cy+2, 10,"__________         ");
	  break;
      }
      ncurses_mvwaddstr ($d1, $cy+2, 10,$dato3[$cy]);
    }
    $pressed = ncurses_getch($d1);
    bloqtec();
    if(($pressed >= 48) and ($pressed <= 57 )and ($cx >= 0) and ( ( ($cx < 4) and ($cy == 0) ) or ( ($cx < 13) and ($cy == 1) ) or ( ($cx < 13) and ($cy == 2) ) or ( ($cx < 13) and ($cy == 3) ) or ( ($cx < 13) and ($cy == 4) )  ))
    {
      $c=1;
    }elseif( ($pressed == ENTER_KEY) and (($cx > 0) or ($cy<5) ) ){
      ncurses_mvwaddstr ($d1,$cy+2, 10,"               ");
      switch($cy)
      {
	case 0: // Bolsas
	  if($cx==0)
	  {
	    $dato3[0]=1;
	  }
	  if($dato3[0]<10)
	  {
	    ncurses_mvwaddstr ($d1,$cy+2, 10,"                  ");
	    ncurses_wattron($d1,NCURSES_A_BOLD);
	    $tm1 = number_format($dato3[0],0,",",".");
	    ncurses_mvwaddstr ($d1, $cy+2, 20-strlen($tm1), $tm1);
	    ncurses_wattroff($d1,NCURSES_A_BOLD);
	    $cy++;
	    $cx=0;
	    $vbolsa = $bolsa*$dato3[0];
	    //$totfac+=$vbolsa; CAMBIO BOLSA 2/9/24
	    regfacfull();
	  }else{
	    ncurses_mvwaddstr ($d1,$cy+2, 10,"____             ");
	    $dato3[0]="";
	    $cx=0;
	  }
	  break;
	case 1:  // Efectivo
	  if($cx==0)
	  {
		  $dato3[1]=0;
	  }
	  if(($dato3[1]==0)or(($dato3[1]%100)==0))
	  {
	    ncurses_mvwaddstr ($d1,$cy+2, 10,"         ");
	    ncurses_wattron($d1,NCURSES_A_BOLD);
	    $tm1 = number_format($dato3[1],0,",",".");
	    ncurses_mvwaddstr ($d1, $cy+2, 20-strlen($tm1), $tm1);
	    ncurses_wattroff($d1,NCURSES_A_BOLD);
	    $cy++;
	    $cx=0;
	  }else{
	    ncurses_mvwaddstr ($d1,$cy+2, 10,"____             ");
	    $dato3[1]="";
	    $cx=0;
	  }
	  break;
	case 2: //Tarjetas
	  if($cx==0)
	  {
	    $dato3[2]=$totfac-$dato3[1];
	    $dato3[2]=($dato3[2]<0)?0:$dato3[2];
	  }
	  if($dato3[2]<=$totfac)
	  {
	    ncurses_mvwaddstr ($d1,$cy+2, 10,"         ");
	    ncurses_wattron($d1,NCURSES_A_BOLD);
	    $tm1 = number_format($dato3[2],0,",",".");
	    ncurses_mvwaddstr ($d1, $cy+2, 20-strlen($tm1), $tm1);
	    ncurses_wattroff($d1,NCURSES_A_BOLD);
	    $cy++;
	    $cx=0;
	  }else{
	    ncurses_mvwaddstr ($d1,$cy+2, 10,"__________         ");
	    $dato3[2]="";
	    $cx=0;
	  }
	  break;
	case 3://Bonos Only
	  if($cx==0)
	  {
	    $dato3[3]=0;
	  }
	  if($dato3[3]<=$totfac)
	  {
	    ncurses_mvwaddstr ($d1,$cy+2, 10,"         ");
	    ncurses_wattron($d1,NCURSES_A_BOLD);
	    $tm1 = number_format($dato3[3],0,",",".");
	    ncurses_mvwaddstr ($d1, $cy+2, 20-strlen($tm1), $tm1);
	    ncurses_wattroff($d1,NCURSES_A_BOLD);
	    $dato3[4]=0;	
	    
	    
	    // Inicia Fin 
	    $totpag = $dato3[1]+$dato3[2]+$dato3[3];
	    $cambio = $totpag-$totfac;
	    $cambioaj = ceil($cambio/100)*100;
	    $aj = $cambioaj - $cambio;
	    
	    
	    if(($totpag>=$totfac)and($cambioaj<=$dato3[1]))
	    {
	      $v=1;
	      apcajon($v);
	      $cy++;
	      ncurses_wattron($d1,NCURSES_A_BOLD);
	      ncurses_mvwaddstr ($d1,$cy+2, 10,"ENTER->CONFIRMA  ESC->CANCELA");
	      //ncurses_mvwaddstr ($d1,$cy+2, 21,"C1 $cambio C2 $cambioaj AJ $aj");
	      ncurses_wattroff($d1,NCURSES_A_BOLD);
	      ncurses_refresh();
	      ncurses_wrefresh($d1);
	      
	      while($v==1)
	      {
		hora(1,61);
		ncurses_move(22,47);
		$pressed = ncurses_getch($d1);
		if ($pressed == ENTER_KEY)
		{
		  //OJO Cierra Factura
		  intransaccion();
		  
		  //--- FIN GRABACION
		  ncurses_wattron($d1,NCURSES_A_BOLD);
		  ncurses_mvwaddstr ($d1,$cy+2, 1,"                  ENTER PARA CONTINUAR");
		  ncurses_mvwaddstr ($d1,$cy-1, 21,"CAMBIO $cambioaj");
		  ncurses_wattroff($d1,NCURSES_A_BOLD);
		  ncurses_refresh();
		  ncurses_wrefresh($d1);
		  $x=1;
		  while($x==1)
		  {
		    hora(1,61);
		    ncurses_move(22,47);
		    $pressed = ncurses_getch($d1);
		    if ($pressed == ENTER_KEY)
		    {
		      $v=0;
		      $x=0;
		      $w=1;
		      totcero();
		    }
		  }
		}elseif( $pressed == ESCAPE_KEY){
		  $v=0;
		  $w=1;
		  //$totfac-=$vbolsa;  CAMBIO BOLSA 2/9/24
		  $vbolsa=0;
		  regfacfull();
		}
	      }
	    }
	  }else{
	    ncurses_mvwaddstr ($d1,$cy+2, 10,"__________         ");
	    $dato3[3]="";
	    $cx=0;
	  }
	  break;
	/*
	case 4://Bonos empresas - NO UTILIZADO
	  if($cx==0)
	  {
	    $dato3[4]=0;
	  }
	  if($dato3[4]<=$totfac)
	  {
	    ncurses_mvwaddstr ($d1,$cy+2, 10,"         ");
	    ncurses_wattron($d1,NCURSES_A_BOLD);
	    $tm1 = number_format($dato3[4],0,",",".");
	    ncurses_mvwaddstr ($d1, $cy+2, 20-strlen($tm1), $tm1);
	    ncurses_wattroff($d1,NCURSES_A_BOLD);
	    
	    $totpag = $dato3[1]+$dato3[2]+$dato3[3]+$dato3[4];
	    $cambio = $totpag-$totfac;
	    $cambioaj = ceil($cambio/100)*100;
	    $aj = $cambioaj - $cambio;
	    
	    
	    if(($totpag>=$totfac)and($cambioaj<=$dato3[1]))
	    {
	      ncurses_wattron($d1,NCURSES_A_BOLD);
	      ncurses_mvwaddstr ($d1,$cy+2, 21,"ENTER->CONFIRMA  ESC->CANCELA");
	      //ncurses_mvwaddstr ($d1,$cy+2, 21,"C1 $cambio C2 $cambioaj AJ $aj");
	      ncurses_wattroff($d1,NCURSES_A_BOLD);
	      ncurses_refresh();
	      ncurses_wrefresh($d1);
	      $v=1;
	      while($v==1)
	      {
		      hora(1,61);
		      ncurses_move(22,47);
		      $pressed = ncurses_getch($d1);
		      if ($pressed == ENTER_KEY)
		      {
			      //OJO Cierra Factura
			      intransaccion();
			      
			      //--- FIN GRABACION
			      ncurses_wattron($d1,NCURSES_A_BOLD);
			      ncurses_mvwaddstr ($d1,$cy+2, 21,"ENTER PARA CONTINUAR          ");
			      ncurses_mvwaddstr ($d1,$cy-1, 21,"CAMBIO $cambioaj");
			      ncurses_wattroff($d1,NCURSES_A_BOLD);
			      ncurses_refresh();
			      ncurses_wrefresh($d1);
			      $x=1;
			      while($x==1)
			      {
				      hora(1,61);
				      ncurses_move(22,47);
				      $pressed = ncurses_getch($d1);
				      if ($pressed == ENTER_KEY)
				      {
					      $v=0;
					      $x=0;
					      $w=1;
					      totcero();
				      }
			      }
		      }elseif( $pressed == ESCAPE_KEY){
			      $v=0;
			      $w=1;
			      $totfac-=$vbolsa;
			      $vbolsa=0;
			      regfacfull();
		      }
	      }
	    }
	  }else{
	    ncurses_mvwaddstr ($d1,$cy+2, 10,"__________         ");
	    $dato3[4]="";
	    $cx=0;
	  }
	  break;*/
      }
    }elseif( ($pressed == ESCAPE_KEY) ){
      //$totfac-=$vbolsa; CAMBIO BOLSA 2/9/24
      $vbolsa = 0;
      regfacfull();
      $w=1;
    }elseif( ($pressed == NCURSES_KEY_F6) ){
    //--------------------------------CALCULADORA-------------------------------------
      calcula();
    }
    if( $pressed == NCURSES_KEY_BACKSPACE){
      if ($cx>0)
      {
	$tmp=substr($dato3[$cy],0,(strlen($dato3[$cy])-1));
	$dato3[$cy]=$tmp;
	switch($cy)
	{
	  case 0:
	    ncurses_mvwaddstr ($d1,$cy+2, 10,"____              ");
	    break;
	  case 1:
	    ncurses_mvwaddstr ($d1,$cy+2, 10,"__________         ");
	    break;
	  case 2:
	    ncurses_mvwaddstr ($d1,$cy+2, 10,"__________         ");
	    break;
	  case 3:
	    ncurses_mvwaddstr ($d1,$cy+2, 10,"__________         ");
	    break;
	  case 4:
	    ncurses_mvwaddstr ($d1,$cy+2, 10,"__________         ");
	    break;
	}
	ncurses_mvwaddstr ($d1,$cy+2, 10,$dato3[$cy]);
	$cx=$cx-1;
      }
    }elseif($pressed == NCURSES_KEY_UP){
      switch($cy)
      {
	case 1:
	  ncurses_mvwaddstr ($d1,$cy+2, 10,"__________         ");
	  $dato3[$cy]="";
	  $cy--; 
	  ncurses_mvwaddstr ($d1,$cy+2, 10,"____               ");
	  $dato3[$cy]="";
	  $cx=0;
	  //$totfac-=$vbolsa; CAMBIO BOLSA 2/9/24
	  $vbolsa=0;
	  regfacfull();
	  break;
	case 2:
	  ncurses_mvwaddstr ($d1,$cy+2, 10,"__________         ");
	  $dato3[$cy]="";
	  $cy--;
	  ncurses_mvwaddstr ($d1,$cy+2, 10,"__________         ");
	  $dato3[$cy]="";
	  $cx=0;
	  break;
	case 3:
	  ncurses_mvwaddstr ($d1,$cy+2, 10,"__________         ");
	  $dato3[$cy]="";
	  $cy--;
	  ncurses_mvwaddstr ($d1,$cy+2, 10,"__________         ");
	  $dato3[$cy]="";
	  $cx=0;
	  break;
	case 4:
	  ncurses_mvwaddstr ($d1,$cy+2, 10,"__________         ");
	  $dato3[$cy]="";
	  $cy--;
	  ncurses_mvwaddstr ($d1,$cy+2, 10,"__________         ");
	  $dato3[$cy]="";
	  $cx=0;
	  break;
      }
    }
    ncurses_wrefresh($d1);
    ncurses_refresh();
  }
}
function anulafact()
{
  global $d1,$tot,$cajera,$facini,$nfac,$prefauto,$factanul,$dato4,$conini,$alm,$caj,$ncon,$vtotfe,$vivafe;
  $cy=0;
  $cx=0;
  $nfacini = str_replace($prefauto,"",$facini)+0;
  $tmconini = substr ($conini,4)+0;
  $tmncon = $ncon+0;
  for($a=0;$a<5;$a++)
  {
    $dato4[$a]="";
    ncurses_mvwaddstr ($d1,$a+2, 1,"                                     ");
  }
  ncurses_wcolor_set($d1,6);
  ncurses_wattron($d1,NCURSES_A_BOLD);
  ncurses_mvwaddstr($d1,1,1,"> ANULA FACTURA         ");
  ncurses_wattroff($d1,NCURSES_A_BOLD);
  ncurses_wcolor_set($d1,1);
  ncurses_mvwaddstr($d1,2,1,"No FACTURA:__________________         ");
  ncurses_mvwaddstr($d1,3,1,"CC CLIENTE:__________                 ");
  ncurses_mvwaddstr($d1,4,1,"NOMBRE    :_________________________  ");
  ncurses_mvwaddstr($d1,5,1,"TELEFONO  :______________             ");
  ncurses_wrefresh($d1);
  pantfact("",0);
  $w=0;
  while($w==0)
  {
    hora(1,61);
    ncurses_move($cy+18,$cx+13);
    if($c == 1){ //Ingresaron una letra o numero
      $dato4[$cy].=chr($pressed);
      $c=0;
      $cx++;
      switch($cy)
      {
	case 0:
	  ncurses_mvwaddstr ($d1,$cy+2, 12,"__________________        ");
	  break;
	case 1:
	  ncurses_mvwaddstr ($d1,$cy+2, 12,"__________                ");
	  break;
	case 2:
	  ncurses_mvwaddstr ($d1,$cy+2, 12,"__________________________");
	  break;
	case 3:
	  ncurses_mvwaddstr ($d1,$cy+2, 12,"______________            ");
	  break;
	case 4:
	  ncurses_mvwaddstr ($d1,$cy+2, 12,"______________            ");
	  break;
      }
      ncurses_mvwaddstr ($d1, $cy+2, 12, $dato4[$cy]);
    }
    $pressed = ncurses_getch($d1);
    bloqtec();
    if( ($cx >= 0) and
    ( ($pressed >= 48) and ($pressed <= 57 ) and ($cx < 16) and ($cy == 0) ) or //No Factura - numerico
    ( ($pressed == 42) and ($cy == 0) ) or //No Factura - numerico con fecha anterior
    ( ($pressed >= 48) and ($pressed <= 57 ) and ($cx < 10) and ($cy == 1) ) or //CC Cliente - numerico 
    ( ( ($pressed ==32)  or ( ($pressed >= 65) and ($pressed <=122) ) ) and ($cx < 20) and ($cy == 2) ) or //Nombre - Alfanumerico
    ( ($pressed >= 48) and ($pressed <= 57 ) and ($cx < 10) and ($cy == 3) ) ) //Telefono - numerico
    {
      $c=1;
    }elseif( ($pressed == ENTER_KEY) and (($cx > 0) or ($cy<4) ) ){
      ncurses_mvwaddstr ($d1,$cy+2, 12, "               ");
      switch($cy){
		case 0: // No Factura - numerico
			if(($dato4[0]>=$tmconini)and($dato4[0]<$tmncon))
			{
				ncurses_mvwaddstr ($d1,$cy+2, 12,"                       ");
				ncurses_wattron($d1,NCURSES_A_BOLD);
				$tm1 = $dato4[0];
				ncurses_mvwaddstr ($d1, $cy+2, 25-strlen($tm1), $tm1);
				ncurses_wattroff($d1,NCURSES_A_BOLD);
				$nf=$alm.$caj.str_pad($tm1,10,"0", STR_PAD_LEFT);	
				exec("echo \"Revisa factura $nf \" >>debug.log");
				pantfact($nf,0);
				ncurses_wrefresh($tot);
				if(($factanul[0]==$nf)and($factanul[18]==0))
				{
					$cy++;
					$cx=0;
					$tmfecfac = 0;
				}else{
					ncurses_mvwaddstr ($d1,$cy+2, 12,"__________________        ");
					$dato4[0]="";
					$cx=0;
				}
			}elseif(strpos($dato4[0], "*")!== false)
			{
				ncurses_mvwaddstr ($d1,$cy+2, 12,"                       ");
				ncurses_wattron($d1,NCURSES_A_BOLD);
				$tm1 = substr($dato4[0],0,strpos($dato4[0], "*"));
				$tmp = strpos($dato4[0], "*");
				$tmp++;
				$tmfecfac = substr($dato4[0],$tmp);
				ncurses_mvwaddstr ($d1, $cy+2, 25-strlen($tm1), $tm1);
				ncurses_wattroff($d1,NCURSES_A_BOLD);
				$nf=$alm.$caj.str_pad($tm1,10,"0", STR_PAD_LEFT);	
				pantfact($nf,$tmfecfac);
				ncurses_wrefresh($tot);
				if(($factanul[0]==$nf)and($factanul[18]==0))
				{
				$cy++;
				$cx=0;
				}else {
				ncurses_mvwaddstr ($d1,$cy+2, 12,"__________________        ");
				$dato4[0]="";
				$cx=0;
				}
			}else{
				ncurses_mvwaddstr ($d1,$cy+2, 12,"__________________        ");
				$dato4[0]="";
				$cx=0;
			}
			break;
		case 1:  // CC Cliente
		if($dato4[1]>=9999)
		{
			ncurses_mvwaddstr ($d1,$cy+2, 12,"                       ");
			ncurses_wattron($d1,NCURSES_A_BOLD);
			$tm1 = number_format($dato4[1],0,",",".");
			ncurses_mvwaddstr ($d1, $cy+2, 25-strlen($tm1), $tm1);
			ncurses_wattroff($d1,NCURSES_A_BOLD);
			$cy++;
			$cx=0;
		}else{
			ncurses_mvwaddstr ($d1,$cy+2, 12,"__________                ");
			$dato4[1]="";
			$cx=0;
		}
		break;
		case 2: //Nombre cliente
		if($dato4[2]!="")
		{
			$dato4[2] = strtoupper($dato4[2]);
			ncurses_mvwaddstr ($d1,$cy+2, 12,"                           ");
			ncurses_wattron($d1,NCURSES_A_BOLD);
			$tm1 = $dato4[2];
			ncurses_mvwaddstr ($d1, $cy+2, 15, $tm1);
			ncurses_wattroff($d1,NCURSES_A_BOLD);
			$cy++;
			$cx=0;
		}else{
			ncurses_mvwaddstr ($d1,$cy+2, 12,"__________________________");
			$dato4[2]="";
			$cx=0;
		}
		break;
		case 3://Telefono Cliente
		if($dato4[3]>=999999)
		{
			ncurses_mvwaddstr ($d1,$cy+2, 12,"                       ");
			ncurses_wattron($d1,NCURSES_A_BOLD);
			$tm1 = $dato4[3];
			ncurses_mvwaddstr ($d1, $cy+2, 25-strlen($tm1), $tm1);
			ncurses_wattroff($d1,NCURSES_A_BOLD);
			$dato4[4]=0;
			$v=1;
			$cy++;
			ncurses_wattron($d1,NCURSES_A_BOLD);
			ncurses_mvwaddstr ($d1,$cy+2, 10,"ENTER->CONFIRMA  ESC->CANCELA");
			ncurses_wattroff($d1,NCURSES_A_BOLD);
			ncurses_refresh();
			ncurses_wrefresh($d1);
			
			while($v==1)
			{
			hora(1,61);
			ncurses_move(22,47);
			$pressed = ncurses_getch($d1);
			if ($pressed == ENTER_KEY)
			{
			//OJO ANULA Factura
			anulatransaccion($nf,$tmfecfac);
			
			//--- FIN GRABACION
			ncurses_wattron($d1,NCURSES_A_BOLD);
			ncurses_mvwaddstr ($d1,$cy+2, 1," FACTURA ANULADA - ENTER PARA CONTINUAR");
			ncurses_wattroff($d1,NCURSES_A_BOLD);
			ncurses_refresh();
			ncurses_wrefresh($d1);
			$x=1;
			while($x==1)
			{
			hora(1,61);
			ncurses_move(22,47);
			$pressed = ncurses_getch($d1);
			if ($pressed == ENTER_KEY)
			{
				$v=0;
				$x=0;
				$w=1;
				totcero();                                        
			}
			}
			}
			elseif( $pressed == ESCAPE_KEY){
			$v=0;
			$w=1;
			totcero();
			}
			}
		}else{
			ncurses_mvwaddstr ($d1,$cy+2, 12,"______________            ");
			$dato4[3]="";
			$cx=0;
		}
		break;
		}
		}elseif( ($pressed == ESCAPE_KEY) ){
		totcero();
		$w=1;
		}
		if( $pressed == NCURSES_KEY_BACKSPACE){
		if ($cx>0)
		{
		$tmp=substr($dato4[$cy],0,(strlen($dato4[$cy])-1));
		$dato4[$cy]=$tmp;
		switch($cy)
		{
		case 0:
			ncurses_mvwaddstr ($d1,$cy+2, 12,"__________________        ");
			break;
		case 1:
			ncurses_mvwaddstr ($d1,$cy+2, 12,"__________                ");
			break;
		case 2:
			ncurses_mvwaddstr ($d1,$cy+2, 12,"__________________________");
			break;
		case 3:
			ncurses_mvwaddstr ($d1,$cy+2, 12,"______________            ");
			break;
		case 4:
			ncurses_mvwaddstr ($d1,$cy+2, 12,"______________            ");
			break;
		}
		ncurses_mvwaddstr ($d1,$cy+2, 12, $dato4[$cy]);
		$cx=$cx-1;
		}
		}elseif($pressed == NCURSES_KEY_UP){
		switch($cy)
		{
		case 1:
		pantfact("",0);
		ncurses_mvwaddstr ($d1,$cy+2, 12,"__________                ");
		$dato4[$cy]="";
		$cy--; 
		ncurses_mvwaddstr ($d1,$cy+2, 12,"__________________        ");
		$dato4[$cy]="";
		$cx=0;
		break;
		case 2:
		ncurses_mvwaddstr ($d1,$cy+2, 12,"__________________________");
		$dato4[$cy]="";
		$cy--;
		ncurses_mvwaddstr ($d1,$cy+2, 12,"__________                ");
		$dato4[$cy]="";
		$cx=0;
		break;
		case 3:
		ncurses_mvwaddstr ($d1,$cy+2, 12,"______________            ");
		$dato4[$cy]="";
		$cy--;
		ncurses_mvwaddstr ($d1,$cy+2, 12,"__________________________");
		$dato4[$cy]="";
		$cx=0;
		break;
		case 4:
		ncurses_mvwaddstr ($d1,$cy+2, 12,"______________            ");
		$dato4[$cy]="";
		$cy--;
		ncurses_mvwaddstr ($d1,$cy+2, 12,"______________            ");
		$dato4[$cy]="";
		$cx=0;
		break;
      }
    }
    ncurses_wrefresh($d1);
    ncurses_refresh();
  }
}
function devolfact()
{
	global $d1,$tot,$cajera,$facini,$nfac,$prefauto,$factanul,$dato5,$devven,$devsc,$devval,$conini,$alm,$caj,$ncon;
	$cy=0;
	$cx=0;
	$nfacini = str_replace($prefauto,"",$facini)+0;
	$tmconini = substr ($conini,4)+0;
	$tmncon = $ncon+0;
	for($a=0;$a<5;$a++)
	{
	  $dato5[$a]="";
	  ncurses_mvwaddstr ($d1,$a+2, 1,"                                     ");
	}
	ncurses_wcolor_set($d1,6);
	ncurses_wattron($d1,NCURSES_A_BOLD);
	ncurses_mvwaddstr($d1,1,1,"> DEVOLUCION POR MAYOR VALOR PAGADO   ");
	ncurses_wattroff($d1,NCURSES_A_BOLD);
	ncurses_wcolor_set($d1,1);
	ncurses_mvwaddstr($d1,2,1,"No FACTURA:__________________         ");
	ncurses_mvwaddstr($d1,3,1,"VENDEDOR  :____                       ");
	ncurses_mvwaddstr($d1,4,1,"SECCCION  :__                         ");
	ncurses_mvwaddstr($d1,5,1,"VALOR     :______________             ");
	ncurses_wrefresh($d1);
	pantfact("",0);
	$w=0;
	while($w==0)
	{
	  hora(1,61);
	  ncurses_move($cy+18,$cx+13);
	  if($c == 1){ //Ingresaron una letra o numero
		$dato5[$cy].=chr($pressed);
		$c=0;
		$cx++;
		switch($cy)
		{
	  case 0:
		ncurses_mvwaddstr ($d1,$cy+2, 12,"__________________        ");
		break;
	  case 1:
		ncurses_mvwaddstr ($d1,$cy+2, 12,"____                      ");
		break;
	  case 2:
		ncurses_mvwaddstr ($d1,$cy+2, 12,"__                        ");
		break;
	  case 3:
		ncurses_mvwaddstr ($d1,$cy+2, 12,"______________            ");
		break;
	  case 4:
		ncurses_mvwaddstr ($d1,$cy+2, 12,"______________            ");
		break;
		}
		ncurses_mvwaddstr ($d1, $cy+2, 12, $dato5[$cy]);
	  }
	  $pressed = ncurses_getch($d1);
	  bloqtec();
	  if( ($cx >= 0) and
	  ( ($pressed >= 48) and ($pressed <= 57 ) and ($cx < 10) and ($cy == 0) ) or //No Factura - numerico 
	  ( ($pressed >= 48) and ($pressed <= 57 ) and ($cx < 5) and ($cy == 1) ) or //Vendedor              
	  ( ($pressed >= 48) and ($pressed <= 57 ) and ($cx < 3) and ($cy == 2) ) or //Seccion                
	  ( ($pressed >= 48) and ($pressed <= 57 ) and ($cx < 10) and ($cy == 3) ) ) //Valor              
	  {
		$c=1;
	  }elseif( ($pressed == ENTER_KEY) and (($cx > 0) or ($cy<4) ) ){
		ncurses_mvwaddstr ($d1,$cy+2, 12, "               ");
		switch($cy)
		{
	case 0: // No Factura - numerico
	  if(($dato5[0]>=$tmconini)and($dato5[0]<$tmncon))
	  {
     	ncurses_mvwaddstr ($d1,$cy+2, 12,"                       ");
	    ncurses_wattron($d1,NCURSES_A_BOLD);
	    $tm1 = $dato5[0];
	    ncurses_mvwaddstr ($d1, $cy+2, 25-strlen($tm1), $tm1);
	    ncurses_wattroff($d1,NCURSES_A_BOLD);
	    $nf=$alm.$caj.str_pad($tm1,10,"0", STR_PAD_LEFT);	
	    pantfact($nf,0);
	    ncurses_wrefresh($tot);
	    if($factanul[0]==$nf)
	    {
	      $cy++;
	      $cx=0;
	    }else {
	      ncurses_mvwaddstr ($d1,$cy+2, 12,"__________________        ");
	      $dato5[0]="";
	      $cx=0;
	    }
	  }else{
	    ncurses_mvwaddstr ($d1,$cy+2, 12,"__________________        ");
	    $dato5[0]="";
	    $cx=0;
	  }
	  break;
	case 1:  // Vendedor
	  if($cx==0)
	  {
	    $dato5[1]=$devven[0];
	  }
	  $key=array_search($dato5[1], $devven);
	  if($devven[$key]==$dato5[1])
	  {
	    ncurses_mvwaddstr ($d1,$cy+2, 12,"                       ");
	    ncurses_wattron($d1,NCURSES_A_BOLD);
	    $tm1 = $dato5[1];
	    ncurses_mvwaddstr ($d1, $cy+2, 25-strlen($tm1), $tm1);
	    ncurses_wattroff($d1,NCURSES_A_BOLD);
	    $cy++;
	    $cx=0;
	  }else{
	    ncurses_mvwaddstr ($d1,$cy+2, 12,"__________                ");
	    $dato5[1]="";
	    $cx=0;
	  }
	  break;
	case 2: //Seccion
	  if($cx==0)
	  {
	    $dato5[2]=$devsc[$key];
	  }
	  $key=array_search($dato5[2], $devsc);
	  if(($dato5[2]!="")and($devsc[$key]==$dato5[2]))
	  {
	    ncurses_mvwaddstr ($d1,$cy+2, 12,"                           ");
	    ncurses_wattron($d1,NCURSES_A_BOLD);
	    $tm1 = $dato5[2];
	    ncurses_mvwaddstr ($d1, $cy+2, 25-strlen($tm1), $tm1);
	    ncurses_wattroff($d1,NCURSES_A_BOLD);
	    $cy++;
	    $cx=0;
	  }else{
	    ncurses_mvwaddstr ($d1,$cy+2, 12,"__                         ");
	    $dato5[2]="";
	    $cx=0;
	  }
	  break;
	case 3://Valor
	  if(($dato5[3]>99)and($dato5[3]<($factanul[7]-$factanul[18]-100)))
	  {
	    ncurses_mvwaddstr ($d1,$cy+2, 12,"                       ");
	    ncurses_wattron($d1,NCURSES_A_BOLD);
	    $tm1 = $dato5[3];
	    ncurses_mvwaddstr ($d1, $cy+2, 25-strlen($tm1), $tm1);
	    ncurses_wattroff($d1,NCURSES_A_BOLD);
	    $dato5[4]=0;
	    $v=1;
	    $cy++;
	    ncurses_wattron($d1,NCURSES_A_BOLD);
	    ncurses_mvwaddstr ($d1,$cy+2, 10,"ENTER->CONFIRMA  ESC->CANCELA");
	    ncurses_wattroff($d1,NCURSES_A_BOLD);
	    ncurses_refresh();
	    ncurses_wrefresh($d1);
	      
	    while($v==1)
	    {
	      hora(1,61);
	      ncurses_move(22,47);
	      $pressed = ncurses_getch($d1);
	      if ($pressed == ENTER_KEY)
	      {
		  //OJO DEVOLUCION
		  devtransaccion($nf);
		  
		  //--- FIN GRABACION
		  ncurses_wattron($d1,NCURSES_A_BOLD);
		  ncurses_mvwaddstr ($d1,$cy+2, 1," DEVOLUCION EFECTUADA - ENTER PARA CONTINUAR");
		  ncurses_wattroff($d1,NCURSES_A_BOLD);
		  ncurses_refresh();
		  ncurses_wrefresh($d1);
		  $x=1;
		  while($x==1)
		  {
		      hora(1,61);
		      ncurses_move(22,47);
		      $pressed = ncurses_getch($d1);
		      if ($pressed == ENTER_KEY)
		      {
			  $v=0;
			  $x=0;
			  $w=1;
			  totcero();
		      }
		  }
	      }elseif( $pressed == ESCAPE_KEY){
		  $v=0;
		  $w=1;
		  totcero();
	      }
	    }
	  }else{
	    ncurses_mvwaddstr ($d1,$cy+2, 12,"______________            ");
	    $dato5[3]="";
	    $cx=0;
	  }
	  break;
      }
    }elseif( ($pressed == ESCAPE_KEY) ){
      totcero();
      $w=1;
    }
    if( $pressed == NCURSES_KEY_BACKSPACE){
      if ($cx>0)
      {
	$tmp=substr($dato5[$cy],0,(strlen($dato5[$cy])-1));
	$dato5[$cy]=$tmp;
	switch($cy)
	{
	  case 0:
	    ncurses_mvwaddstr ($d1,$cy+2, 12,"__________________        ");
	    break;
	  case 1:
	    ncurses_mvwaddstr ($d1,$cy+2, 12,"____                      ");
	    break;
	  case 2:
	    ncurses_mvwaddstr ($d1,$cy+2, 12,"__                        ");
	    break;
	  case 3:
	    ncurses_mvwaddstr ($d1,$cy+2, 12,"______________            ");
	    break;
	  case 4:
	    ncurses_mvwaddstr ($d1,$cy+2, 12,"______________            ");
	    break;
	}
	ncurses_mvwaddstr ($d1,$cy+2, 12, $dato5[$cy]);
	$cx=$cx-1;
      }
    }elseif($pressed == NCURSES_KEY_UP){
      switch($cy)
      {
	case 1:
	  pantfact("",0);
	  ncurses_mvwaddstr ($d1,$cy+2, 12,"____                      ");
          $dato5[$cy]="";
	  $cy--; 
	  ncurses_mvwaddstr ($d1,$cy+2, 12,"__________________        ");
	  $dato5[$cy]="";
	  $cx=0;
	  break;
	case 2:
	  ncurses_mvwaddstr ($d1,$cy+2, 12,"__                        ");
	  $dato5[$cy]="";
	  $cy--;
	  ncurses_mvwaddstr ($d1,$cy+2, 12,"____                      ");
          $dato5[$cy]="";
	  $cx=0;
	  break;
	case 3:
	  ncurses_mvwaddstr ($d1,$cy+2, 12,"______________            ");
	  $dato5[$cy]="";
	  $cy--;
	  ncurses_mvwaddstr ($d1,$cy+2, 12,"__                        ");
	  $dato5[$cy]="";
	  $cx=0;
	  break;
	case 4:
	  ncurses_mvwaddstr ($d1,$cy+2, 12,"______________            ");
	  $dato5[$cy]="";
	  $cy--;
	  ncurses_mvwaddstr ($d1,$cy+2, 12,"______________            ");
	  $dato5[$cy]="";
	  $cx=0;
	  break;
      }
    }
    ncurses_wrefresh($d1);
    ncurses_refresh();
  }
}
function totcero()
{
  global $tot,$totfac, $ivafac, $rs, $vbolsa, $vend, $sec, $datfac1, $datfac2, $datfac3, $datfac4, $datfac5, $divafac, $bivafac ;
  ncurses_wborder($tot,0,0, 0,0, 0,0, 0,0);
  ncurses_mvwaddstr($tot,1,1, "#  Vend Sc Cn Producto     V.Unidad  V. Total    ");
  ncurses_mvwaddstr($tot,2,1, "                                                 ");
  ncurses_mvwaddstr($tot,3,1, "                                                 ");
  ncurses_mvwaddstr($tot,4,1, "                                                 ");
  ncurses_mvwaddstr($tot,5,1, "                                                 ");
  ncurses_mvwaddstr($tot,6,1, "                                                 ");
  ncurses_mvwaddstr($tot,7,1, "                                                 ");
  ncurses_mvwaddstr($tot,8,1, "                                                 ");
  ncurses_mvwaddstr($tot,9,1, "                               TOTAL :         0=");
  ncurses_mvwaddstr($tot,10,1,"IMPOBOLSA:    0= BASE:         0= IVA:         0=");
  $totfac=0;
  $ivafac=0;
  $divafac="";
  $bivafac="";  
  $rs=0;//Numero de registros en factura actual
  $fe="";
  $vend="";
  $sec="";
  $vbolsa=0;
  $datfac1 = "";
  $datfac2 = "";
  $datfac3 = "";
  $datfac4 = "";
  $datfac5 = "";
}
function pantfact($nf,$fecfac)
{
  global $tot,$filedia,$factanul,$filedia2,$devven,$devsc,$devval,$devpro,$alm,$caj;	
  $factanul=array("");
  $dat=array("");
  $devpro=array("");
  $devval=array("");
  $devsc=array("");
  $devven=array("");
  $tmfiledia = ($fecfac==0)?$filedia:$fecfac.$alm.".".$caj;
  $tmfiledia2 = ($fecfac==0)?$filedia2:"d".$fecfac.$alm.".".$caj;
  if($nf!="")
  {
    if (file_exists($tmfiledia)) 
	{
    	$file = fopen($tmfiledia, "r");
      	$v=0;
      	while (($v==0)and (($line = fgets($file)) !== false)) 
	  	{
			$dat = explode(";",$line);
			$dat[19]=trim($dat[19]);
			$dat[22]=trim($dat[22]);
			exec("echo \"* factura $nf dat 0 *".$dat[0]."* dat22 *".$dat[22]."* dat17 *".$dat[17]."* dat19 *".$dat[19]."*\" >>debug.log");
			if(($dat[0]==$nf)and($dat[17]=="n"))
			{
				$v=1;
				$factanul=$dat;
				$tmcon=$dat[0];
				exec("echo \"++ SIII +++\" >>debug.log");
			}
		}
		fclose($file);
	}
    if (file_exists($tmfiledia2)) {
      $file = fopen($tmfiledia2, "r");
      $a=0;
      while  (($line = fgets($file)) !== false) {
		$dat = explode(";",$line);
		$dat[7]=trim($dat[7]);
		if($dat[0]==$tmcon)
		{
		$devven[$a]=$dat[2];
		$devsc[$a]=$dat[3];
		$devpro[$a]=$dat[5];
		$devval[$a]=$dat[7];
		$a++;
		}
      }
      fclose($file);
    }
  }
  if($factanul[0]==$nf)
  {
    ncurses_wborder($tot,0,0, 0,0, 0,0, 0,0);
    ncurses_mvwaddstr($tot,1,1, "   INFORMACION DE FACTURA A ANULAR O DEVOLVER    ");
    ncurses_mvwaddstr($tot,2,1, "No. Consec. : ".$factanul[0]);
    ncurses_mvwaddstr($tot,3,1, "Hora        : ".$factanul[3]);
    ncurses_mvwaddstr($tot,4,1, "Valor Total : $ ".number_format($factanul[7],0,',','.'));
    ncurses_mvwaddstr($tot,5,1, "Valor Dev.  : $ ".number_format($factanul[18],0,',','.'));
    ncurses_mvwaddstr($tot,6,1, "                                                 ");
    ncurses_mvwaddstr($tot,7,1, "                                                 ");
    ncurses_mvwaddstr($tot,8,1, "                                                 ");
    ncurses_mvwaddstr($tot,9,1, "                                                 ");
    ncurses_mvwaddstr($tot,10,1,"                                                 ");        
  }else {
    ncurses_mvwaddstr($tot,1,1, "   INFORMACION DE FACTURA A ANULAR O DEVOLVER    ");
    ncurses_mvwaddstr($tot,2,1, "                                                 ");
    ncurses_mvwaddstr($tot,3,1, "                                                 ");
    ncurses_mvwaddstr($tot,4,1, "                                                 ");
    ncurses_mvwaddstr($tot,5,1, "                                                 ");
    ncurses_mvwaddstr($tot,9,1, "                                                 ");
    ncurses_mvwaddstr($tot,10,1,"                                                 ");
  }    
}

function color()
{
  ncurses_start_color();
  ncurses_init_pair(1,NCURSES_COLOR_WHITE,NCURSES_COLOR_BLACK);
  ncurses_init_pair(2,NCURSES_COLOR_WHITE,NCURSES_COLOR_BLUE);
  ncurses_init_pair(3,NCURSES_COLOR_BLUE,NCURSES_COLOR_WHITE);
  ncurses_init_pair(4,NCURSES_COLOR_YELLOW,NCURSES_COLOR_BLUE);
  ncurses_init_pair(5,NCURSES_COLOR_GREEN,NCURSES_COLOR_BLUE);
  ncurses_init_pair(6,NCURSES_COLOR_RED,NCURSES_COLOR_WHITE);
  ncurses_init_pair(7,NCURSES_COLOR_BLUE,NCURSES_COLOR_BLACK);
  ncurses_init_pair(8,NCURSES_COLOR_BLACK,NCURSES_COLOR_WHITE);
  ncurses_init_pair(9,NCURSES_COLOR_WHITE,NCURSES_COLOR_YELLOW);
  ncurses_init_pair(10,NCURSES_COLOR_WHITE,NCURSES_COLOR_GREEN);
  ncurses_init_pair(11,NCURSES_COLOR_BLUE,NCURSES_COLOR_GREEN);
  ncurses_init_pair(12,NCURSES_COLOR_YELLOW,NCURSES_COLOR_BLACK);
}
function regfac()
{
  global $tot,$rs,$datfac1,$datfac2,$datfac3,$datfac4,$datfac5,$asec,$totfac,$ivafac,$divafac,$bivafac,$vbolsa;
  ncurses_mvwaddstr($tot,$rs+2,1, $rs+1);
  ncurses_mvwaddstr($tot,$rs+2,4, $datfac1[$rs]);
  ncurses_mvwaddstr($tot,$rs+2,9, $datfac2[$rs]);
  ncurses_mvwaddstr($tot,$rs+2,12, $datfac3[$rs]);
  ncurses_mvwaddstr($tot,$rs+2,15, substr($asec[$datfac2[$rs]][$datfac4[$rs]],0,10));
  $tm1 = number_format($datfac5[$rs],0,",",".");
  ncurses_mvwaddstr($tot,$rs+2,36-strlen($tm1), $tm1);
  $tm1 = number_format($datfac5[$rs]*$datfac3[$rs],0,",",".");
  ncurses_mvwaddstr($tot,$rs+2,50-strlen($tm1), $tm1);
  $tm1 = number_format($totfac,0,",",".")."=";
  ncurses_mvwaddstr($tot,9,50-strlen($tm1),$tm1);
  $tm1 = number_format($vbolsa,0,",",".")."=";
  ncurses_mvwaddstr($tot,10,17-strlen($tm1),$tm1);
  $tm1 = number_format($bivafac[1],0,",",".")."=";
  ncurses_mvwaddstr($tot,10,34-strlen($tm1),$tm1);
  $tm1 = number_format($ivafac,0,",",".")."=";
  ncurses_mvwaddstr($tot,10,50-strlen($tm1),$tm1);
  ncurses_wrefresh($tot);
}
function regfacfull($vb = 0)
{
  global $tot,$datfac1,$datfac2,$datfac3,$datfac4,$datfac5,$asec,$totfac,$ivafac,$divafac,$bivafac,$vbolsa;
  ncurses_mvwaddstr($tot,9,1, "                               TOTAL :         0=");
  ncurses_mvwaddstr($tot,10,1,"IMPOBOLSA:    0= BASE:         0= IVA:         0=");
  ncurses_wborder($tot,0,0, 0,0, 0,0, 0,0);
  $trs = count($datfac1);
  for($a=0;$a<7;$a++) {
    ncurses_mvwaddstr($tot,$a+2,1,"                                                 ");
    $tmrs = ($trs<=7)?$a:$a+($trs-7-$vb);
    if(($trs>=$a)and($datfac1[$tmrs]!=""))
    {
      ncurses_mvwaddstr($tot,$a+2,1, $tmrs+1);
      ncurses_mvwaddstr($tot,$a+2,4, $datfac1[$tmrs]);
      ncurses_mvwaddstr($tot,$a+2,9, $datfac2[$tmrs]);
      ncurses_mvwaddstr($tot,$a+2,12, $datfac3[$tmrs]);
      ncurses_mvwaddstr($tot,$a+2,15, substr($asec[$datfac2[$tmrs]][$datfac4[$tmrs]],0,10));
      $tm1 = number_format($datfac5[$tmrs],0,",",".");
      ncurses_mvwaddstr($tot,$a+2,36-strlen($tm1), $tm1);
      $tm1 = number_format($datfac5[$tmrs]*$datfac3[$tmrs],0,",",".");
      ncurses_mvwaddstr($tot,$a+2,50-strlen($tm1), $tm1);
    }else {
      ncurses_mvwaddstr($tot,$a+2,1, "                                                 ");
    } 
  }
  $tm1 = number_format($totfac,0,",",".")."=";
  ncurses_mvwaddstr($tot,9,50-strlen($tm1),$tm1);
  $tm1 = number_format($vbolsa,0,",",".")."=";
  ncurses_mvwaddstr($tot,10,17-strlen($tm1),$tm1);
  $tm1 = number_format($bivafac[1],0,",",".")."=";
  ncurses_mvwaddstr($tot,10,34-strlen($tm1),$tm1);
  $tm1 = number_format($ivafac,0,",",".")."=";
  ncurses_mvwaddstr($tot,10,50-strlen($tm1),$tm1);
  ncurses_wrefresh($tot);
}
function prodsecc($sec,$nsec)
{
  global $vpsec,$asec;
  for($a=3;$a<=18;$a++)
  {
    ncurses_mvwaddstr($vpsec,$a,1,"                         ");
  }
  ncurses_mvwaddstr($vpsec,1,1,"PRODUCTOS SECCION     ");
  ncurses_wcolor_set($vpsec,9);
  ncurses_wattron($vpsec,NCURSES_A_UNDERLINE);
  ncurses_wattron($vpsec,NCURSES_A_BOLD);
  ncurses_mvwaddstr($vpsec,2,1,"                         ");
  ncurses_mvwaddstr($vpsec,2,1,$sec." - ".substr($nsec,0,20));
  ncurses_wattroff($vpsec,NCURSES_A_UNDERLINE);
  ncurses_wattroff($vpsec,NCURSES_A_BOLD);
  ncurses_wcolor_set($vpsec,1);
  for($a=1;$a<=count($asec[$sec]);$a++)
  {
    ncurses_mvwaddstr($vpsec,$a+2,1,$a);
    ncurses_mvwaddstr($vpsec,$a+2,4,substr($asec[$sec][$a],0,22));
  }
  ncurses_wrefresh($vpsec);
}
function menu0()
{
  global $fecnrep,$nrep;
  ncurses_color_set(4);
  ncurses_attron(NCURSES_A_BOLD);
  ncurses_mvaddstr(24,2,"F5-CERRAR");
  $m=substr($fecnrep,0,2);
  $d=substr($fecnrep,2,2);
  $a=substr($fecnrep,4,2);
  ncurses_mvaddstr(24,52,"No. REP : ".$nrep." DE ".$d."/".$m."/".$a);
  ncurses_attroff(NCURSES_A_BOLD);
  ncurses_color_set(1);
}
function menu1()
{
  global $nom;
  ncurses_color_set(3);
  ncurses_mvaddstr(24,1,"                                                                              ");
  ncurses_color_set(2);
  ncurses_attron(NCURSES_A_BOLD);
  ncurses_mvaddstr(24,1,"ESC-CERO");
  ncurses_mvaddstr(24,10,"F3-TERM");
  ncurses_mvaddstr(24,18,"F5-BORR");
  ncurses_mvaddstr(24,26,"F6-CALC");
  ncurses_mvaddstr(24,34,"F7-ARCH");
  ncurses_mvaddstr(24,42,"F9-SALIDA");
  ncurses_mvaddstr(24,52,"F10-AbCAJ");
  ncurses_mvaddstr(24,78-strlen($nom),$nom);
  ncurses_attroff(NCURSES_A_BOLD);
  ncurses_color_set(1);
}
function menu3()
{
  global $nom;
  ncurses_color_set(3);
  ncurses_mvaddstr(24,1,"                                                                              ");
  ncurses_color_set(2);
  ncurses_attron(NCURSES_A_BOLD);
  ncurses_mvaddstr(24,20,"ESC - FIN");
  ncurses_mvaddstr(24,34,"F9 - SALIDA");
  ncurses_mvaddstr(24,48,"F10 - AbCAJ");
  ncurses_mvaddstr(24,78-strlen($nom),$nom);
  ncurses_attroff(NCURSES_A_BOLD);
  ncurses_color_set(1);
}
function menu4($info)
{
  global $nom,$check;
  $check=0;
  ncurses_color_set(3);
  ncurses_mvaddstr(24,1,"                                                                              ");
  ncurses_color_set(2);
  ncurses_attron(NCURSES_A_BOLD);
  ncurses_mvaddstr(24,2,"CODIGO DE SEGURIDAD : ");
  ncurses_mvaddstr(24,60,$info);
  ncurses_attroff(NCURSES_A_BOLD);
  ncurses_color_set(3);
  $cx=0;
  $q1=1;
  $clave1="";
  $inv="";
  while($q1==1)
  {
    ncurses_move(24,$cx+24);
    if($c == 1){ //Ingresaron una letra o numero
      $clave1.=chr($pressed);
      $c=0;
      $cx++;
      ncurses_mvaddstr (24, 24,"                  ");
      $inv.="#";
      ncurses_mvaddstr (24, 24, $inv);
    }
    $pressed = ncurses_getch();
    if(($pressed >= 48) and ($pressed <= 57 )and ($cx < 13))
    {
      $c=1;
    }elseif($pressed == ENTER_KEY){
      $clave2=((date("Y",time())*360)+(date("m",time())*30)+date("d",time()))*2;
      if($clave1==$clave2)
      {
	      $check=1;
      }
      $q1=0;
    }elseif( $pressed == ESCAPE_KEY){
      $q1=0;
    }if($pressed == NCURSES_KEY_BACKSPACE){
      if($cx>0)
      {
	      $tmp=substr($clave1,0,(strlen($clave1)-1));
	      $clave1=$tmp;
	      ncurses_mvaddstr (24, 24,"                  ");
	      $tmp=substr($inv,0,(strlen($inv)-1));
	      $inv=$tmp;
	      ncurses_mvaddstr (24,24, $inv);
	      $cx=$cx-1;
      }
    }
    ncurses_refresh();
  }
}
function datosape($fileape)
{
  global $estado,$horaape,$horacie,$ntran,$nape,$vtotal,$nrepape,$cj,$nautoape,$facini,$facfin,$viva,$vibolsa,$vajustec,$conini,$confin,$vtotpos,$vivapos,$vtotfe,$vivafe;
  $info = explode(";",file_get_contents($fileape));//Extraccion de informacion del archivo
  $estado=$info[0];
  $horaape=$info[1];
  $horacie=$info[2];
  $ntran=$info[3];
  $nape=$info[4];
  $nrepape=$info[5];
  $cj=$info[6];
  $nautoape=$info[7];
  $facini=$info[8];
  $facfin=$info[9];
  $vtotal=$info[10];
  $viva=$info[11];
  $vibolsa=$info[12];
  $vajustec=$info[13];
  $conini=$info[14];
  $confin=$info[15];
  $vtotpos=$info[16];
  $vivapos=$info[17];
  $vtotfe=$info[18];
  $vivafe=$info[19];
}
function envinf($dia,$mes,$ano)
{
  global $estado,$horaape,$horacie,$ntran,$nape,$vtotal,$nrepape,$cj,$alm,$caj,$tr,$file02,$nautoape,$facini,$facfin,$viva,$vibolsa,$vajustec,$prefauto,$conini,$confin,$vtotpos,$vivapos,$vtotfe,$vivafe;
  $mes=cadena($mes,2);
  $dia=cadena($dia,2);
  $ano=cadena($ano,2);
  $ven="vp".$mes.$dia.$ano.$alm.".".$caj;
  $tran="dp".$mes.$dia.$ano.$alm.".".$caj;
  $ape="ap".$mes.$dia.$ano.$alm.".".$caj;
  
  $nalm=$alm+0;
  $host="192.168.".$nalm.".1";
  $connection = pg_connect ("host=$host dbname='pos' user='as01' password='alfutbol'");
  if($connection)
  {
    $fecha1=$mes.$dia.$ano;
    $fecha2=date("mdy",time());
    $idven=$alm.$caj.$fecha1;
    if(file_exists($ven))
    {
      $bat="chmod 777 ".$ven;
      exec($bat);
      $query = "SELECT * FROM pvvn0001 WHERE f1 = '$idven' ";
      $result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
      $rows = pg_num_rows($result);
      if($rows==0) //Inicializar la caja
      {
	$fec="20".$ano."-".$mes."-".$dia;
	revcierre($idven);
	datosape($ape);
	$query = "INSERT INTO pvvn0001 values ('$idven','$alm','$caj','$fec','1','$horaape','$horacie','0','0','$nrepape','$cj','$nautoape','$facini','$facfin',$vtotal,$viva,$vibolsa,$vajustec,NULL,'$conini','$confin',$vtotpos,$vivapos,$vtotfe,$vivafe)";
	$result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
	$ftmp=date("Y-m-d",time());
	$query = "UPDATE pvct0001 SET f5='$nrepape',f6='$fec' WHERE f1='$caj' ";
	$result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
      }
      $fo = fopen($ven, 'r');
      $ftpuser="on".$alm."00";
      $conftp = ftp_connect($host);
      $logftp = ftp_login($conftp, $ftpuser, "3107777");
      if(ftp_fput($conftp, $ven, $fo, FTP_BINARY))
      {
	fclose($fo);
	$fo = fopen($tran, 'r');
	ftp_fput($conftp, $tran, $fo, FTP_BINARY);
	
	$query = "COPY pvvn0002 FROM '/home/on".cadena($alm,2)."00/$ven' USING DELIMITERS ';'";
	$result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
	$query = "COPY pvvn0003 FROM '/home/on".cadena($alm,2)."00/$tran' USING DELIMITERS ';'";
	$result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
	$bat="rm ".$ven;
	exec($bat);
	$bat="rm ".$tran;
	exec($bat);
	
	if($fecha1==$fecha2)
	{
	  $trans=cadena($tr,6);
	  $h = fopen ($file02, "w");
	  fwrite($h,"1;".$fecha1.";".$trans.";");
	  fclose($h);
	}
	ftp_delete($conftp, $ven);
	ftp_delete($conftp, $tran);
      }
      ftp_close($conftp);
      fclose($fo);    
      
    }
    
    
    //Revisa que todo este completo
    $filedia=substr($idven,4,6).$alm.".".$caj;
    $filedia2="d".substr($idven,4,6).$alm.".".$caj;
    $filedia3="r".substr($idven,4,6).$alm.".".$caj;//Archivo con las facturas reimpresas en esta fecha
    $filedia4="af".substr($idven,4,6).$alm.".".$caj;//Archivo con las facturas anuladas en esta fecha
    $filedia5="nd".substr($idven,4,6).$alm.".".$caj;//Archivo con las notas debito  en esta fecha
    
    if(file_exists($filedia))
    {      
      $query = "SELECT f1 FROM pvvn0002 WHERE f2='$idven' ";
      $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
      $rows = pg_num_rows($result);
      $query = "SELECT count(f1) AS f1 FROM pvvn0002 WHERE f2='$idven' ";
      $result = pg_query($connection, $query)or die("Error inquery: $query. " . pg_last_error($connection));
      $nt=pg_fetch_result($result, 0, 'f1');
      $ventas=file($filedia);
      $tmp=count($ventas);
      if(($nt!=$rows)or($tmp!=$rows))
      {
	echo "LOS ARCHIVOS NO COINCIDEN SE CORRE PROCESO  $nt $rows $tmp\n";
	$bat ="echo \"LOS ARCHIVOS NO COINCIDEN SE CORRE PROCESO $nt $rows $tmp\" >>revisa.log";
	exec($bat);
	$query = "BEGIN";
	$result = pg_query($connection,$query) or die("Error in query: $query. " . pg_last_error($connection));
	$a=0;
	$query = "DELETE FROM pvvn0003 WHERE f1 IN ( SELECT f1 FROM pvvn0002 WHERE f2='$idven' ) ";
	$result = pg_query($connection, $query) or die("Error in query: $query. " . pg_last_error($connection));
	$bat ="echo \"$query\" >>revisa.log";
	exec($bat);
	$query = "DELETE FROM pvvn0002 WHERE f2='$idven' ";
	$result = pg_query($connection, $query) or die("Error in query: $query. " . pg_last_error($connection));
	$bat ="echo \"$query\" >>revisa.log";
	exec($bat);
	if(!$result)
	{
		$a=1;
	}
	$fo = fopen($filedia, 'r');
	$alm = cadena($alm,2);
	$ftpuser="on".$alm."00";
	$conftp = ftp_connect($host);
	$logftp = ftp_login($conftp, $ftpuser, "3107777");
	if(ftp_fput($conftp, "/home/on".cadena($alm,2)."00/".$filedia, $fo, FTP_BINARY))
	{
	  fclose($fo);
	  $fo = fopen($filedia2, 'r');
	  ftp_fput($conftp, "/home/on".cadena($alm,2)."00/".$filedia2, $fo, FTP_BINARY);
	  fclose($fo);
	  $query = "COPY pvvn0002 FROM '/home/on".cadena($alm,2)."00/$filedia' USING DELIMITERS ';'";
	  $result = pg_query($connection, $query);
	  $bat ="echo \"$query\" >>revisa.log";
	  exec($bat);
	  if($result)
	  {
	    $query = "COPY pvvn0003 FROM '/home/on".cadena($alm,2)."00/$filedia2' USING DELIMITERS ';'";
	    $result = pg_query($connection, $query);
	    $bat ="echo \"$query\" >>cierre.log";
	    exec($bat);
	    if(!$result)
	    {
		    $a=1;
		    $bat ="echo \"ERROR COPY pvvn0003 $filedia2 \" >>revisa.log";
		    exec($bat);
	    }else {
		  ftp_delete($conftp, $filedia);
		  ftp_delete($conftp, $filedia2);      
		  $bat ="echo \"PROCESO TERMINADO\" >>revisa.log";
		  exec($bat);
	    }  
	  }
	}else{
		$a=1;
	}
	$query = ($a==0)?"COMMIT":"ROLLBACK";
	$result = pg_query($connection, $query) or die("Error in query: $query. " . pg_last_error($connection));
	ftp_close($conftp);
      }
    }
    if(file_exists($ape))
    {      
      datosape($ape);
      $query = "UPDATE pvvn0001 SET f5='$estado',f20=(select min(f1) from pvvn0002 where f2='$idven'),f21=(select max(f1) from pvvn0002 where f2='$idven'),f13=(select min(f23) from pvvn0002 where f2='$idven' and f23 like '$prefauto%'),f14=(select max(f23) from pvvn0002 where f2='$idven' and f23 like '$prefauto%'),f8=(SELECT count(f1) FROM pvvn0002 WHERE f2='$idven'),f15=(SELECT sum(f8) FROM pvvn0002 WHERE f2='$idven'),f16=(SELECT sum(f9) FROM pvvn0002 WHERE f2='$idven'),f22=(SELECT sum(f8) FROM pvvn0002 WHERE f2='$idven' and f20='0'),f23=(SELECT sum(f9) FROM pvvn0002 WHERE f2='$idven' and f20='0'),f24=(SELECT sum(f8) FROM pvvn0002 WHERE f2='$idven' and not f20='0'),f25=(SELECT sum(f9) FROM pvvn0002 WHERE f2='$idven' and not f20='0'),f17=(SELECT sum(f7) FROM pvvn0002 WHERE f2='$idven'),f18=(SELECT sum(f15) FROM pvvn0002 WHERE f2='$idven') WHERE f1='$idven' ";
      $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
      
      $query = "SELECT * FROM pvvn0001 WHERE f1 = '$idven' ";
      $result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
      $row = pg_fetch_array($result, 0, PGSQL_ASSOC);
      
      $ntran = $row['f8'];
      $nape = $row['f9'];
      $facini = $row['f13'];
      $facfin = $row['f14'];
      $vtotal = $row['f15'];
      $viva = $row['f16'];
      $vibolsa = $row['f17'];
      $vajustec = $row['f18'];
	  $conini = $row['f20'];
	  $confin = $row['f21'];
	  $vtotpos = $row['f22'];
	  $vivapos = $row['f23'];
	  $vtotfe = $row['f24'];
	  $vivafe = $row['f25'];
      
      $h = fopen ($ape, "w");
      fwrite($h,$estado.";".$horaape.";".$horacie.";".$ntran.";".$nape.";".$nrepape.";".$cj.";".$nauto.";".$facini.";".$facfin.";".$vtotal.";".$viva.";$vibolsa;$vajustec;$conini;$confin;$vtotpos;$vivapos;$vtotfe;$vivafe;");
      fclose($h);
    }else {
      $bat ="echo \"ERROR $ape - $dia $mes $ano \" >>revisa.log";
      exec($bat);
    }
    

    pg_close($connection);
  }  
}
function revisa()
{
  global $alm,$caj;
  $s=shell_exec("ls v*");
  if($s!="")
  {
    $ls =  split("\n", $s);
    for($a=0;$a<count($ls)-1;$a++)
    {
      $pos = strrpos($ls[$a],'vp');
      $archivo[$a]=substr($ls[$a],$pos+2);
      $m=substr($archivo[$a],0,2);
      $d=substr($archivo[$a],2,2);
      $an=substr($archivo[$a],4,2);
      envinf($d,$m,$an);
    }
  }
}
function bloqcaja($a)
{
  global $conectado,$calc,$di,$opeim,$arrim,$px,$pt,$version;
  switch($a)
  {
    case 1:
      $t="   HAY UN ERROR CON EL NUMERO DE REPOSICION - COMUNIQUESE CON LA OFICINA     ";
      break;
    case 2:
      $t="                   ESTA CAJA YA ESTA CERRADA Y TOTALIZADA                    ";
      break;
    case 3:
      $t="             LA FECHA ACTUAL ES INFERIOR A LA ULTIMA VEZ UTILIZADA          ";
      break;
    case 4:
      $t="             LA RESOLUCION DE AUTORIZACION ESTA VENCIDA O NO TIENE FACTURAS ";
      break;
  }
  $ncurse = ncurses_init();
  color();
  $fullscreen = ncurses_newwin ( 0, 0, 0, 0);
  ncurses_border(0,0, 0,0, 0,0, 0,0);
  ncurses_getmaxyx(&$fullscreen, $lineas, $columnas);
  $t1 = ncurses_newwin(6, 40, 1, 20);
  ncurses_wborder($t1,0,0, 0,0, 0,0, 0,0);
  $t2 = ncurses_newwin(4, 50, 2, 15);
  ncurses_wborder($t2,0,0, 0,0, 0,0, 0,0);
  ncurses_wcolor_set($t2,2);
  ncurses_wattron($t2,NCURSES_A_BOLD);
  ncurses_mvwaddstr ($t2, 1, 18, "ALMACENES ONLY");
  ncurses_mvwaddstr ($t2, 2, 8, "CENTRO DE COSTO ".$alm." -  CAJA No.".$caj." V $version");
  ncurses_wattron($t2,NCURSES_A_BOLD);
  $posx=($columnas-50)/2;
  $posy=($lineas-12)/2;
  conexion();
  ncurses_timeout(10);
  ncurses_color_set(6);
  ncurses_mvaddstr(12,1,"                            CAJA BLOQUEADA                                   ");
  ncurses_mvaddstr(13,1,$t);
  ncurses_color_set(1);
  ncurses_refresh();
  if($conectado==1)
  {
    revisa();
  }
  while(1)//Bloqueo de la caja
  {
    hora(8,30);
    $pressed = ncurses_getch();
    if($pressed == NCURSES_KEY_F6){
    //--------------------------------CALCULADORA DESPUES DEL CIERRE------------------
      calcula();
      ncurses_border(0,0, 0,0, 0,0, 0,0);
      ncurses_getmaxyx(&$fullscreen, $lineas, $columnas);
      $t1 = ncurses_newwin(6, 40, 1, 20);
      ncurses_wborder($t1,0,0, 0,0, 0,0, 0,0);
      $t2 = ncurses_newwin(4, 50, 2, 15);
      ncurses_wborder($t2,0,0, 0,0, 0,0, 0,0);
      ncurses_wcolor_set($t2,2);
      ncurses_wattron($t2,NCURSES_A_BOLD);
      ncurses_mvwaddstr ($t2, 1, 18, "ALMACENES ONLY");
      ncurses_mvwaddstr ($t2, 2, 8, "CENTRO DE COSTO ".$alm." -  CAJA No.".$caj." V $version");
      ncurses_wattron($t2,NCURSES_A_BOLD);
      $posx=($columnas-50)/2;
      $posy=($lineas-12)/2;
      conexion();
      ncurses_timeout(10);
      ncurses_color_set(6);
      ncurses_mvaddstr(12,1,"                            CAJA BLOQUEADA                                   ");
      ncurses_mvaddstr(13,1,$tr);
      ncurses_color_set(1);
      ncurses_mvaddstr(19,1,"                                                                       ");
      ncurses_refresh();
    }elseif($pressed == NCURSES_KEY_F4){
      $fact = file('compZ');
      for($a=0;$a<count($fact);$a++) {
	$tmprint.=$fact[$a];
	if(($a>0)and(($a%10)==0))
	{
	  sleep (1);
	  $fp=fopen("lpEpson","w");    
	  fputs($fp,$tmprint);
	  pclose ($fp);
	  $tmprint="";  
	}
      }
      sleep (1);
      $fp=fopen("lpEpson","w");
      fputs($fp,$tmprint);
      pclose ($fp);
    }
    ncurses_wrefresh($t1);
    ncurses_wrefresh($t2);
    ncurses_refresh();
  }
}
function cierrecjbd($horacie,$idven)
{
  global $ncon,$estado,$horaape,$horacie,$ntran,$nape,$vtotal,$nrepape,$cj,$alm,$caj,$host,$nfac,$nauto,$facini,$facfin,$vtotal,$viva,$vibolsa,$vajustec,$conini,$confin,$vtotpos,$vivapos,$vtotfe,$vivafe;
  $connection2 = pg_connect ("host=$host dbname='pos' user='as01' password='alfutbol'");
  $filedia=substr($idven,4,6).$alm.".".$caj;
  $filedia2="d".substr($idven,4,6).$alm.".".$caj;
  $filedia3="r".substr($idven,4,6).$alm.".".$caj;//Archivo con las facturas reimpresas en esta fecha
  $filedia4="af".substr($idven,4,6).$alm.".".$caj;//Archivo con las facturas anuladas en esta fecha
  $filedia5="nd".substr($idven,4,6).$alm.".".$caj;//Archivo con las notas debito  en esta fecha
  
  $facfin=str_pad($nfac-1,12,"0", STR_PAD_LEFT);
  $confin=str_pad($ncon-1,10,"0", STR_PAD_LEFT);
  $bat ="rm cierre.log";
  exec($bat);
  
  if(file_exists($filedia))
  {	
    $fileape="ap".substr($idven,4,6).$alm.".".$caj;
    $query = "SELECT f1 FROM pvvn0002 WHERE f2='$idven' ";
    $result = pg_query($connection2, $query)or die("Error in query: $query. " . pg_last_error($connection2));
    $rows = pg_num_rows($result);
    $query = "SELECT count(f1) AS f1 FROM pvvn0002 WHERE f2='$idven' ";
    $result = pg_query($connection2, $query)or die("Error inquery: $query. " . pg_last_error($connection2));
    $nt=pg_fetch_result($result, 0, 'f1');
    $ventas=file($filedia);
    $tmp=count($ventas);
    if(($nt!=$rows)or($tmp!=$rows))
    {
      echo "LOS ARCHIVOS NO COINCIDEN SE CORRE PROCESO\n";
      $bat ="echo \"LOS ARCHIVOS NO COINCIDEN SE CORRE PROCESO\" >>cierre.log";
      exec($bat);
      $query = "BEGIN";
      $result = pg_query($connection2,$query) or die("Error in query: $query. " . pg_last_error($connection2));
      $a=0;
      $query = "DELETE FROM pvvn0003 WHERE f1 IN ( SELECT f1 FROM pvvn0002 WHERE f2='$idven' ) ";
      $result = pg_query($connection2, $query) or die("Error in query: $query. " . pg_last_error($connection2));
      $bat ="echo \"$query\" >>cierre.log";
      exec($bat);
      $query = "DELETE FROM pvvn0002 WHERE f2='$idven' ";
      $result = pg_query($connection2, $query) or die("Error in query: $query. " . pg_last_error($connection2));
      $bat ="echo \"$query\" >>cierre.log";
      exec($bat);
      if(!$result)
      {
	      $a=1;
      }
      $fo = fopen($filedia, 'r');
      $alm = cadena($alm,2);
      $ftpuser="on".$alm."00";
      $conftp = ftp_connect($host);
      $logftp = ftp_login($conftp, $ftpuser, "3107777");
      if(ftp_fput($conftp, "/home/on".cadena($alm,2)."00/".$filedia, $fo, FTP_BINARY))
      {
	fclose($fo);
	$fo = fopen($filedia2, 'r');
	ftp_fput($conftp, "/home/on".cadena($alm,2)."00/".$filedia2, $fo, FTP_BINARY);
	fclose($fo);
	$query = "COPY pvvn0002 FROM '/home/on".cadena($alm,2)."00/$filedia' USING DELIMITERS ';'";
	$result = pg_query($connection2, $query);
	$bat ="echo \"$query\" >>cierre.log";
	exec($bat);
	if($result)
	{
	  $query = "COPY pvvn0003 FROM '/home/on".cadena($alm,2)."00/$filedia2' USING DELIMITERS ';'";
	  $result = pg_query($connection2, $query);
	  $bat ="echo \"$query\" >>cierre.log";
	  exec($bat);
	  if(!$result)
	  {
		  $a=1;
		  $bat ="ERROR COPY pvvn0003 $filedia2 >>cierre.log";
		  exec($bat);
	  }else {
	  	ftp_delete($conftp, $filedia);
		ftp_delete($conftp, $filedia2);      
		$bat ="echo \"PROCESO TERMINADO\" >>cierre.log";
		exec($bat);
	  }  
	}
      }else{
	      $a=1;
      }
      $query = ($a==0)?"COMMIT":"ROLLBACK";
      $result = pg_query($connection2, $query) or die("Error in query: $query. " . pg_last_error($connection2));
      ftp_close($conftp);
    }
    $query = "UPDATE pvvn0001 SET f5=2,f7='$horacie',f8=(SELECT count(f1) FROM pvvn0002 WHERE f2='$idven'),f15=(SELECT sum(f8) FROM pvvn0002 WHERE f2='$idven'),f16=(SELECT sum(f9) FROM pvvn0002 WHERE f2='$idven'),f17=(SELECT sum(f7) FROM pvvn0002 WHERE f2='$idven'),f18=(SELECT sum(f15) FROM pvvn0002 WHERE f2='$idven'),f14='$facfin',f21='$confin' WHERE f1='$idven' ";
    $result = pg_query($connection2, $query)or die("Error in query: $query. " . pg_last_error($connection2));
    $bat ="echo \"$query\" >>cierre.log";
    exec($bat);
    $query = "SELECT f15,f16,f17,f18 FROM pvvn0001 WHERE f1='$idven' ";
    $result = pg_query($connection2, $query)or die("Error in query: $query. " . pg_last_error($connection2));
    $bat ="echo \"$query\" >>cierre.log";
    exec($bat);
    $row = pg_fetch_array($result, 0, PGSQL_ASSOC);
    $ventatotal=$row['f15'];
    $ventatotal+=0;
    $viva=$row['f16'];
    $viva+=0;
    $vibolsa=$row['f17'];
    $vibolsa+=0;
    $vajustec=$row['f18'];
    $vajustec+=0;
    datosape($fileape);
    if($vtotal!=$ventatotal)
    {
      $vtotal=cadena($ventatotal,13);//Numero de transaccion
      $h = fopen ($fileape, "w");
      fwrite($h,$estado.";".$horaape.";".$horacie.";".$ntran.";".$nape.";".$nrepape.";".$cj.";".$nauto.";".$facini.";".$facfin.";".$vtotal.";".$viva.";".$vibolsa.";".$vajustec.";$conini;$confin;$vtotpos;$vivapos;$vtotfe;$vivafe;");
      fclose($h);
      $bat ="echo \"$vtotal DIFERENTE $ventatotal \" >>cierre.log";
      exec($bat);
    }
  }
  if(file_exists($filedia3))
  {
    $linecount = 0;
    $handle = fopen($filedia3, "r");
    while(!feof($handle)){
      $line = fgets($handle);
      $linecount++;
    }
    fclose($handle);
    
    $bat ="echo \" Existe $filedia 3 \" >>cierre.log";
    exec($bat);

    $query = "SELECT count(f1) AS f1 FROM pvvn0004 WHERE f2='$idven' ";
    $result = pg_query($connection2, $query)or die("Error inquery: $query. " . pg_last_error($connection2));
    $nt=pg_fetch_result($result, 0, 'f1');
    if($nt!=$linecount)
    {
      $query = "BEGIN";
      $result = pg_query($connection2,$query) or die("Error in query: $query. " . pg_last_error($connection2));
      $a=1;
      $query = "DELETE FROM pvvn0004 WHERE f2='$idven' ";
      $result = pg_query($connection2, $query) or die("Error in query: $query. " . pg_last_error($connection2));
      $bat ="echo \"$query\" >>cierre.log";
      exec($bat);
      $ftpuser="on".$alm."00";
      $conftp = ftp_connect($host);
      $logftp = ftp_login($conftp, $ftpuser, "3107777");
      $fo = fopen($filedia3, 'r');
      if(ftp_fput($conftp, "/home/on".cadena($alm,2)."00/".$filedia3, $fo, FTP_BINARY))
      {
	$query = "COPY pvvn0004 FROM '/home/on".cadena($alm,2)."00/$filedia3' USING DELIMITERS ';'";
	$result = pg_query($connection2, $query);
	$bat ="echo \"$query\" >>cierre.log";
	exec($bat);
	$a=0;
      }
      $query = ($a==0)?"COMMIT":"ROLLBACK";
      $result = pg_query($connection2, $query) or die("Error in query: $query. " . pg_last_error($connection2));
      $bat ="echo \"$query\" >>cierre.log";
      exec($bat);
      fclose($fo);
      ftp_delete($conftp, $filedia3);
      ftp_close($conftp);
    }        
  }
  
  if(file_exists($filedia4))
  {
    $linecount = 0;
    $handle = fopen($filedia4, "r");
    while(!feof($handle)){
      $line = fgets($handle);
      $linecount++;
    }
    fclose($handle);

    $query = "SELECT count(f1) AS f1 FROM pvvn0005 WHERE f2='$idven' ";
    $result = pg_query($connection2, $query)or die("Error inquery: $query. " . pg_last_error($connection2));
    $bat ="echo \"$query\" >>cierre.log";
    exec($bat);
    $nt=pg_fetch_result($result, 0, 'f1');
    if($nt!=$linecount)
    {
      $query = "BEGIN";
      $result = pg_query($connection2,$query) or die("Error in query: $query. " . pg_last_error($connection2));
      $bat ="echo \"$query\" >>cierre.log";
      exec($bat);
      $a=1;
      $query = "DELETE FROM pvvn0005 WHERE f2='$idven' ";
      $result = pg_query($connection2, $query) or die("Error in query: $query. " . pg_last_error($connection2));
      $bat ="echo \"$query\" >>cierre.log";
      exec($bat);
      $ftpuser="on".$alm."00";
      $conftp = ftp_connect($host);
      $logftp = ftp_login($conftp, $ftpuser, "3107777");
      $fo = fopen($filedia4, 'r');
      if(ftp_fput($conftp, "/home/on".cadena($alm,2)."00/".$filedia4, $fo, FTP_BINARY))
      {
	$query = "COPY pvvn0005 FROM '/home/on".cadena($alm,2)."00/$filedia4' USING DELIMITERS ';'";
	$result = pg_query($connection2, $query);
	$bat ="echo \"$query\" >>cierre.log";
	exec($bat);
	$a=0;
      }
      $query = ($a==0)?"COMMIT":"ROLLBACK";
      $result = pg_query($connection2, $query) or die("Error in query: $query. " . pg_last_error($connection2));
      $bat ="echo \"$query\" >>cierre.log";
      exec($bat);
      fclose($fo);
      ftp_delete($conftp, $filedia4);
      ftp_close($conftp);
    }        
  }
  if(file_exists($filedia5))
  {
    $linecount = 0;
    $handle = fopen($filedia5, "r");
    while(!feof($handle)){
      $line = fgets($handle);
      $linecount++;
    }
    fclose($handle);

    $query = "SELECT count(f1) AS f1 FROM pvvn0006 WHERE f2='$idven' ";
    $result = pg_query($connection2, $query)or die("Error inquery: $query. " . pg_last_error($connection2));
    $bat ="echo \"$query\" >>cierre.log";
    exec($bat);
    $nt=pg_fetch_result($result, 0, 'f1');
    if($nt!=$linecount)
    {
      $query = "BEGIN";
      $result = pg_query($connection2,$query) or die("Error in query: $query. " . pg_last_error($connection2));
      $bat ="echo \"$query\" >>cierre.log";
      exec($bat);
      $a=1;
      $query = "DELETE FROM pvvn0006 WHERE f2='$idven' ";
      $result = pg_query($connection2, $query) or die("Error in query: $query. " . pg_last_error($connection2));
      $bat ="echo \"$query\" >>cierre.log";
      exec($bat);
      $ftpuser="on".$alm."00";
      $conftp = ftp_connect($host);
      $logftp = ftp_login($conftp, $ftpuser, "3107777");
      $fo = fopen($filedia5, 'r');
      if(ftp_fput($conftp, "/home/on".cadena($alm,2)."00/".$filedia5, $fo, FTP_BINARY))
      {
	$query = "COPY pvvn0006 FROM '/home/on".cadena($alm,2)."00/$filedia5' USING DELIMITERS ';'";
	$result = pg_query($connection2, $query);
	$bat ="echo \"$query\" >>cierre.log";
	exec($bat);
	$a=0;
      }
      $query = ($a==0)?"COMMIT":"ROLLBACK";
      $result = pg_query($connection2, $query) or die("Error in query: $query. " . pg_last_error($connection2));
      $bat ="echo \"$query\" >>cierre.log";
      exec($bat);
      fclose($fo);
      ftp_delete($conftp, $filedia5);
      ftp_close($conftp);
    }        
  }
  pg_close($connection2);
}
function revcierre($i)
{
  global $connection,$alm,$caj,$horacie;
  $tm1 = substr($i,4);
  $s=shell_exec("ls /home/on".cadena($alm,2).cadena($caj,2)."/programa/ap*");
  if($s!="")
  {
    $ls = split("\n", $s);
    for($a=count($ls)-1;$a>=0;$a--)
    {
      $tmp = explode("/",$ls[$a]);
      $fec2=substr($tmp[4],1,6);
      if($fec2==$tm1)
      {
	while($a!=0)
	{
	  $tmp = explode("/",$ls[$a-1]);
	  $fec1=substr($tmp[4],1,6);
	  datosape($tmp[4]);
	  $idven=$alm.$caj.$fec1;
	  $query = "SELECT * FROM pvvn0001 WHERE f1='$idven' AND f5=2";
	  $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
	  $rows = pg_num_rows($result);
	  if($rows==0)
	  {
	    cierrecjbd($horacie,$idven);
	    $a--;
	  }else{
	    $a=0;
	  }
	}
      }
    }
  }
}
function apcajon($ind = 0)
{
  global $fileape,$estado,$horaape,$horacie,$ntran,$nape,$vtotal,$nrepape,$cj,$connection,$conectado,$idven,$nauto,$fecauto,$prefauto,$nini,$nfin,$nautoape,$facini,$facfin,$viva,$vibolsa,$vajustec,$conini,$confin,$vtotpos,$vivapos,$vtotfe,$vivafe;
  $fp=fopen("lpEpson","w");
  fputs($fp,chr(27));
  fputs($fp,"p");
  fputs($fp,chr(0));
  fputs($fp,chr(25));
  fputs($fp,chr(250));
  pclose ($fp);
  if($ind==0)
  {
    datosape($fileape);
    $nape++;
    $nape=cadena($nape,4);
    $h = fopen ($fileape, "w");
    fwrite($h,$estado.";".$horaape.";".$horacie.";".$ntran.";".$nape.";".$nrepape.";".$cj.";".$nautoape.";".$facini.";".$facfin.";".$vtotal.";".$viva.";".$vibolsa.";".$vajustec.";$conini;$confin;$vtotpos;$vivapos;$vtotfe;$vivafe;");
    fclose($h);
    conexion();
    if($conectado==1)
    {
      $query = "UPDATE pvvn0001 SET f9='$nape' WHERE f1='$idven'";
      $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
    }
  }
}
function clearprint() {
    $fp=fopen("lpEpson","w");
    fputs($fp,chr(24));
    pclose ($fp);
}

function reimprimefact()
{
  global $filedia3,$idven,$ncon,$prefauto,$connection,$conectado,$alm,$caj;    
  clearprint();    
  $fechar=date("Y-m-d",time());
  $tmncon = $ncon - 1;
  $tmncon = str_pad($tmncon,10,"0", STR_PAD_LEFT);
  
  $idfac = $alm.$caj.$tmncon;
    
  $fact = file('fact');
  for($a=0;$a<count($fact);$a++) {
    $tmprint.=$fact[$a];
    if($a==11)
    {
      $tmprint.="****************************************\n";
      $tmprint.="*      DUPLICADO DE TIQUETE            *\n";
      $tmprint.="****************************************\n\n";
    }
    if(($a>0)and(($a%10)==0))
    {
      sleep (1);
      $fp=fopen("lpEpson","w");    
      fputs($fp,$tmprint);
      pclose ($fp);
      $tmprint="";  
    }
  }
  sleep (1);
  $fp=fopen("lpEpson","w");
  fputs($fp,$tmprint);
  pclose ($fp);

  $fechar = date("Y-m-d",time());
  $horar=date("H:i:s",time());
  $tmp=$idfac.";".$idven.";".$fechar.";".$horar."\n";	
  $h = fopen ($filedia3, "a");
  fwrite($h,$tmp);
  fclose($h);
  
  conexion();
  if($conectado==1)
  {
    $query = "INSERT INTO pvvn0004 values ('$idfac','$idven','$fechar','$horar')";
    $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
  }
}

function devtransaccion($nf)
{
  global $ncon,$tariva,$ivasec,$poriva,$filedia5,$factanul,$alm,$caj,$idven,$tr,$rs,$totfac,$dato5,$estado,$horaape,$horacie,$ntran,$nape,$totfac, $vbolsa ,$nrepape,$facini,$facfin,$cj,$filedia,$filedia2,$fileape,$conectado,$file02,$file05,$file06,$fecha,$ntran,$fileven,$fileven2,$enlin,$connection,$nfac,$ivafac,$cambio,$aj,$vtotal,$viva,$vibolsa,$vajustec,$divafac,$bivafac,$prefauto,$cajera,$nauto,$fecauto,$nini,$nfin,$mesab,$asec,$nomcaj,$nautoape,$devven,$devsc,$devval,$devpro,$conini,$confin,$vtotpos,$vivapos,$vtotfe,$vivafe;
  $fechaa=date("Y-m-d",time());
  $fecanu=date("mdy",time());
  $horat=date("H:i:s",time());
  $tm=($factanul[18]>0)?date("His",time()):"";
  $idfac = $factanul[22];

  $idcon = "ND".$nf;
  
  
  $tmp=$idcon.";".$idven.";".$fechaa.";".$horat.";".$cajera.";".$dato5[1].";".$dato5[2].";".$dato5[3].";$idfac\n";	
  $h = fopen ($filedia5, "a");
  fwrite($h,$tmp);
  fclose($h);
	
  $is = $ivasec[$dato5[2]];
  $iva = round($dato5[3]*$tariva[$is]);
  $biva = $dato5[3]-$iva;    

  $tmp=$idcon.";".$idven.";".$tr.";".$horat.";".$cajera.";0;0;-".$dato5[3].";-".$iva.";-".$dato5[3].";0;0;0;0;0;-".$biva.";1;n;".$dato5[3].";".$factanul[19].";".$factanul[20].";".$factanul[21].";$idfac\n";
	
  $key=array_search($dato5[1], $devven);
  if($devsc[$key]!=$dato5[2])
  {
    for($j=($key+1);$j<count($devven);$j++) {
      if(($devsc[$j]==$dato5[2])and($devven[$j]==$dato5[1]))
      {
	$key = $j;
	$j = count($devven);
      }
    }        
  }
  $tmp2=$idcon.";1;".$devven[$key].";".$devsc[$key].";1;".$devpro[$key].";-".$dato5[3].";-".$dato5[3]."\n";
  
  $h = fopen ($filedia, "a");
  fwrite($h,$tmp);
  fclose($h);
  $h = fopen ($filedia2, "a");
  fwrite($h,$tmp2);
  fclose($h);
  
  conexion();
  datosape($fileape);
  $vtotal-=$dato5[3];
  $viva-=$iva;
  $nape++;

  $vtotfe-=$dato5[3];
  $vivafe-=$iva;
	
  $h = fopen ($fileape, "w");
  fwrite($h,$estado.";".$horaape.";".$horacie.";".$ntran.";".$nape.";".$nrepape.";".$cj.";".$nautoape.";".$facini.";".$facfin.";".$vtotal.";".$viva.";".$vibolsa.";".$vajustec.";$conini;$confin;$vtotpos;$vivapos;$vtotfe;$vivafe;");
  fclose($h);
  
  clearprint();
  
  $tmprint="";
  $tmfile = "";
  $tp = 0;
  
  $tmprint[$tp].="       ALMACENES ONLY\n   RODRIGUEZ FRANCO Y CIA S.C.S.\n";
  $tmprint[$tp].="      ORG NAL DE CIO - ONLY\nNIT. 860.036.892-9 - REG COMUN\nGRANDES CONTRIBUYENTES\n";
  $tmfec = $mesab[substr($fecauto,4,2)+0]."/".substr($fecauto,6,2)."/".substr($fecauto,2,2);
  $tmprint[$tp].="AUTO. DIAN $nauto DE $tmfec\nPREF. $prefauto DEL $nini al $nfin\n\n";
  $tmprint[$tp].="Almacen : $alm    -  Caja : $caj \n";
  $tmfec = $mesab[substr($fecha,0,2)+0]."/".substr($fecha,2,2)."/".substr($fecha,4,2);	
  $tmprint[$tp].="Fecha : $tmfec - $horat\n\n";
  $tmprint[$tp].="****************************************\n";
  $tmprint[$tp].="* NOTA DEBITO - DEVOLUCION > VALOR PAG *\n";
  $tmprint[$tp].="****************************************\n\n";
  $fp=fopen("lpEpson","w");
  fputs($fp,$tmprint[$tp]);
  pclose ($fp);
  $tmfile.=$tmprint[$tp];
  $tp++;
  if($conectado==0)
  {
    $h = fopen ($fileven, "a");
    fwrite($h,$tmp);
    fclose($h);
    $h = fopen ($fileven2, "a");
    fwrite($h,$tmp2);
    fclose($h);
    $h = fopen ($file02, "w");
    fwrite($h,"0;".$fecanu.";".$tr.";");
    fclose($h);
  }else{
    
    $h = fopen ($file02, "w");
    fwrite($h,"1;".$fecanu.";".$tr.";");
    fclose($h);
    
    $query = "UPDATE pvvn0001 SET f9=$nape,f15=$vtotal,f16=$viva,f24=$vtotfe,f25=$vivafe WHERE f1='$idven'";
    $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
  
    $query = "INSERT INTO pvvn0002 values ('$idcon','$idven','$tr','$horat',$cajera,0,0,-$dato5[3],-$iva,-$dato5[3],0,0,0,0,0,-$biva,1,'n',$dato5[3],'$factanul[19]','$factanul[20]','$factanul[21]','$idfac')";
    $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
	  
    $tmp2=$idcon.";1;".$devven[$key].";".$devsc[$key].";1;".$devpro[$key].";-".$dato5[3].";-".$dato5[3];
  
    $query = "INSERT INTO pvvn0003 values ('$idcon',1,$devven[$key],$devsc[$key],1,$devpro[$key],-$dato5[3],-$dato5[3])";
    $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));


    $query = "INSERT INTO pvvn0006 values ('$idcon','$idven','$fechaa','$horat',$cajera,$dato5[1],$dato5[2],$dato5[3],'$idfac')";
    $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));        

	$query = "UPDATE pvvn0002 SET f19=f19+".$dato5[3]." WHERE f1='$nf'";
    $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));

  }
	
  $tmprint[$tp].="** Informacion de la Transaccion\n";
  $tmprint[$tp].="No. Cons : ".$idfac."\n";
	
  sleep(1);
  $fp=fopen("lpEpson","w");
  fputs($fp,$tmprint[$tp]);
  pclose ($fp);
  $tmfile.=$tmprint[$tp];
  $tp++;

  $tmprint[$tp].="**Detalle\n";
  $tmprint[$tp].="Vendedor : ".$dato5[1]."\n";
  $tmprint[$tp].="Seccion  : ".$dato5[2]."\n";
  $tmprint[$tp].="Valor Dev: -$".number_format($dato5[3],0,',','.')."\n";
  $tmprint[$tp].="Iva Dev  : -$".number_format($iva,0,',','.')."\n\n";
  $tmprint[$tp].="ELABORADO POR: ".substr($cajera."-".$nomcaj,0,26)."\n";
  $tmprint[$tp].="\n\n\n\n\n\n\n";
  
  sleep(1);
  $fp=fopen("lpEpson","w");
  fputs($fp,$tmprint[$tp]);
  pclose ($fp);
  $tmfile.=$tmprint[$tp];
  $tp++;
  $h = fopen ("devfact", "w");
  fwrite($h,$tmfile);
  fclose($h);
    
  $file = fopen($filedia, "r");
  $filetmp = fopen($filedia.".tmp", 'w');
  if ($file) {
    while (($line = fgets($file)) !== false) {
      $dat = explode(";",$line);            
      if($dat[0]==$nf)
      {
		$dat[18]=trim($dat[18]);
		$line = "";
		for($a=0;$a<18;$a++) {
			$line.=$dat[$a].";";
		}
		$tmdev = $dat[18]+$dato5[3];
		$line.=$tmdev.";";
		for($a=19;$a<23;$a++) {
			$line.=$dat[$a].";";
		}
		$line.="\n";
      }
      fputs($filetmp, $line);
    }
    fclose($file);
    fclose($filetmp);
    rename($filedia.".tmp",$filedia);
  }
    
    if(file_exists($fileven))
    {
      $file = fopen($fileven, "r");
      $filetmp = fopen($fileven.".tmp", 'w');
      while (($line = fgets($file)) !== false) {
	$dat = explode(";",$line);            
	if($dat[0]==$nf)
	{
	  	$dat[18]=trim($dat[18]);
	  	$line = "";
	  	for($a=0;$a<18;$a++) {
			$line.=$dat[$a].";";
		}
		$tmdev = $dat[18]+$dato5[3];
		$line.=$tmdev.";";
		for($a=19;$a<23;$a++) {
			$line.=$dat[$a].";";
		}
		$line.="\n";               
	}
	fputs($filetmp, $line);
      }
      fclose($file);
      fclose($filetmp);
      rename($fileven.".tmp",$fileven);    
    }
    
    $factanul = array("");    
    $tr++;
	   
}
                                
function anulatransaccion($nf,$fecfac)
{
  global $ncon,$filedia4,$factanul,$alm,$caj,$idven,$tr,$rs,$datfac1,$datfac2,$datfac3,$datfac4,$datfac5,$totfac,$dato4,$estado,$horaape,$horacie,$ntran,$nape,$totfac, $vbolsa ,$nrepape,$facini,$facfin,$cj,$filedia,$filedia2,$fileape,$conectado,$file02,$file05,$file06,$fecha,$ntran,$fileven,$fileven2,$enlin,$connection,$nfac,$ivafac,$cambio,$aj,$vtotal,$viva,$vibolsa,$vajustec,$divafac,$bivafac,$prefauto,$cajera,$nauto,$fecauto,$nini,$nfin,$mesab,$asec,$nomcaj,$nautoape,$conini,$confin,$vtotpos,$vivapos,$vtotfe,$vivafe;
  
  $fechaa=date("Y-m-d",time());
  $fecanu=date("mdy",time());
  $horat=date("H:i:s",time());

  $idcon = "A".$nf;
  
  $tmfiledia2 = ($fecfac==0)?$filedia2:"d".$fecfac.$alm.".".$caj;
  
  $idfac = $factanul[22];
  
  $tmp=$idcon.";".$idven.";".$fechaa.";".$horat.";".$cajera.";".$dato4[1].";".$dato4[2].";".$dato4[3].";$idfac\n";	
  $h = fopen ($filedia4, "a");
  fwrite($h,$tmp);
  fclose($h);

  $mp[0]=($factanul[9]>0)?-$factanul[9]:0;
  $mp[1]=($factanul[10]>0)?-$factanul[10]:0;
  $mp[2]=($factanul[11]>0)?-$factanul[11]:0;
  $mp[3]=($factanul[12]>0)?-$factanul[12]:0;
  $mp[4]=($factanul[13]>0)?-$factanul[13]:0;
  $mp[5]=($factanul[14]>0)?-$factanul[14]:0;

  $idcon2 = $factanul[0];
  
  $tmp=$idcon.";".$idven.";".$tr.";".$horat.";".$cajera.";-".$factanul[5].";-".$factanul[6].";-".$factanul[7].";-".$factanul[8].";".$mp[0].";".$mp[1].";".$mp[2].";".$mp[3].";".$mp[4].";".$mp[5].";-".$factanul[15].";-".$factanul[16].";y;".$factanul[7].";".$factanul[19].";".$factanul[20].";".$factanul[21].";$idfac\n";
  $tmp2 = "";
  $b=0;
  $file = fopen($tmfiledia2, "r");
  if ($file) {
    $v=0;
    while (($v==0)and (($line = fgets($file)) !== false)) {
      $dat = explode(";",$line);
      if($dat[0]==$idcon2)
      {
	  $trfacan[$b] = $dat;
	  $b++;
	  $tmp2.=$idcon.";".$b.";".$dat[2].";".$dat[3].";".$dat[4].";".$dat[5].";-".$dat[6].";-".$dat[7];
      }
    }
    fclose($file);
  }
  $h = fopen ($filedia, "a");
  fwrite($h,$tmp);
  fclose($h);
  $h = fopen ($filedia2, "a");
  fwrite($h,$tmp2);
  fclose($h);
  
  conexion();
  datosape($fileape);
  $vtotal-=$factanul[7];
  $viva-=$factanul[8];
  $vibolsa-=$factanul[6];
  $vajustec-=$factanul[14];
  $vtotfe-=$factanul[7];
  $vivafe-=$factanul[8];
  
  $nape++;
	
  $h = fopen ($fileape, "w");
  fwrite($h,$estado.";".$horaape.";".$horacie.";".$ntran.";".$nape.";".$nrepape.";".$cj.";".$nautoape.";".$facini.";".$facfin.";".$vtotal.";".$viva.";".$vibolsa.";".$vajustec.";$conini;$confin;$vtotpos;$vivapos;$vtotfe;$vivafe;");
  fclose($h);
  
  clearprint();
  
  $tmprint="";
  $tmfile = "";
  $tp = 0;
  
  $tmprint[$tp].="       ALMACENES ONLY\n   RODRIGUEZ FRANCO Y CIA S.C.S.\n";
  $tmprint[$tp].="      ORG NAL DE CIO - ONLY\nNIT. 860.036.892-9 - REG COMUN\nGRANDES CONTRIBUYENTES\n";
  $tmfec = $mesab[substr($fecauto,4,2)+0]."/".substr($fecauto,6,2)."/".substr($fecauto,2,2);
  $tmprint[$tp].="AUTO. DIAN $nauto DE $tmfec\nPREF. $prefauto DEL $nini al $nfin\n\n";
  $tmprint[$tp].="Almacen : $alm    -  Caja : $caj \n";
  $tmfec = $mesab[substr($fecha,0,2)+0]."/".substr($fecha,2,2)."/".substr($fecha,4,2);	
  $tmprint[$tp].="Fecha : $tmfec - $horat\n\n";
  $tmprint[$tp].="*****************************************\n";
  $tmprint[$tp].="*COMPROBANTE DE ANULACION DE TRANSACCION*\n";
  $tmprint[$tp].="*****************************************\n\n";
  $fp=fopen("lpEpson","w");
  fputs($fp,$tmprint[$tp]);
  pclose ($fp);
  $tmfile.=$tmprint[$tp];
  $tp++;
  if($conectado==0)
  {
    $h = fopen ($fileven, "a");
    fwrite($h,$tmp);
    fclose($h);
    $h = fopen ($fileven2, "a");
    fwrite($h,$tmp2);
    fclose($h);
    
    $h = fopen ($file02, "w");
    fwrite($h,"0;".$fecanu.";".$tr.";");
    fclose($h);
    
  }else{
    $h = fopen ($file02, "w");
    fwrite($h,"1;".$fecanu.";".$tr.";");
    fclose($h);
    
    $query = "UPDATE pvvn0001 SET f9=$nape,f15=$vtotal,f16=$viva,f17=$vibolsa,f18=$vajustec,f24=$vtotfe,f25=$vivafe WHERE f1='$idven'";
    $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
    
    $query = "UPDATE pvvn0002 SET f18='y',f19=f19+".$factanul[7]." WHERE f1='$nf'";
    $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
    
    $query = "INSERT INTO pvvn0002 values ('$idcon','$idven','$tr','$horat',$cajera,-$factanul[5],-$factanul[6],-$factanul[7],-$factanul[8],$mp[0],$mp[1],$mp[2],$mp[3],$mp[4],$mp[5],-$factanul[15],-$factanul[16],'y',$factanul[7],'$factanul[19]','$factanul[20]','$factanul[21]','$idfac')";
    $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));

    for($a=0;$a<count($trfacan);$a++) {
      $b = $a + 1;
      $dat = $trfacan[$a];
      $query = "INSERT INTO pvvn0003 values ('$idcon',$b,$dat[2],$dat[3],$dat[4],$dat[5],-$dat[6],-$dat[7])";
      $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
    }
        
    $query = "INSERT INTO pvvn0005 values ('$idcon','$idven','$fechaa','$horat',$cajera,$dato4[1],'$dato4[2]','$dato4[3]')";
    $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));        
  }
	
  $tmprint[$tp].="** Informacion de la Transaccion\n";
  $tmprint[$tp].="No. Consecutivo : ".$nf."\n";
  $tmprint[$tp].="Hora : ".$factanul[3]."\n";
  $tmprint[$tp].="Valor Total  : ".$factanul[7]."\n\n";
  
  sleep(1);
  $fp=fopen("lpEpson","w");
  fputs($fp,$tmprint[$tp]);
  pclose ($fp);
  $tmfile.=$tmprint[$tp];
  $tp++;

  $tmprint[$tp].="**Informacion Cliente\n";
  $tmprint[$tp].="Identificacion : ".$dato4[1]."\n";
  $tmprint[$tp].="Nombre  : ".$dato4[2]."\n";
  $tmprint[$tp].="Telefono  : ".$dato4[3]."\n\n\n\n\n";
  $tmprint[$tp].="________________________________\n";
  $tmprint[$tp].="Firma\n\n";
  $tmprint[$tp].="ELABORADO POR: ".substr($cajera."-".$nomcaj,0,26)."\n";
  $tmprint[$tp].="\n\n\n\n\n\n";
  
  sleep(1);
  $fp=fopen("lpEpson","w");
  fputs($fp,$tmprint[$tp]);
  pclose ($fp);
  $tmfile.=$tmprint[$tp];
  $tp++;
	
  $h = fopen ("anulafact", "w");
  fwrite($h,$tmfile);
  fclose($h);
  $factanul = array("");

  $file = fopen($filedia, "r");
  $filetmp = fopen($filedia.".tmp", 'w');
  if ($file) {
    while (($line = fgets($file)) !== false) {
      $dat = explode(";",$line);            
      if($dat[0]==$nf)
      {
		$line = str_replace(";n;",";y;",$line);
      }
      fputs($filetmp, $line);
    }
    fclose($file);
    fclose($filetmp);
    rename($filedia.".tmp",$filedia);
  }
    
  if(file_exists($fileven))
  {
      $file = fopen($fileven, "r");
      $filetmp = fopen($fileven.".tmp", 'w');
      while (($line = fgets($file)) !== false) {
	$dat = explode(";",$line);            
	if($dat[0]==$nf)
	{
	  $line = str_replace(";n;",";y;",$line);
	}
	fputs($filetmp, $line);
      }
      fclose($file);
      fclose($filetmp);
      rename($fileven.".tmp",$fileven);    
  }
  
  $tr++;//numero de transaccion  
  
}
function compZ($idven) {
  global $nauto,$mesab,$fecha,$alm,$caj,$fecauto,$prefauto,$nini,$nfin,$estado,$horaape,$horacie,$ntran,$nape,$vtotal,$nrepape,$cj,$nautoape,$facini,$facfin,$viva,$vibolsa,$vajustec,$maxsec,$ivasec,$poriva,$tariva,$conini,$confin,$vtotpos,$vivapos,$vtotfe,$vivafe;
  
  $fechaop = substr($idven,4,6);
  $fileape="ap".$fechaop.$alm.".".$caj;//Archivo con datos de apertura diaria
  $filedia=$fechaop.$alm.".".$caj;//Archivo con las transacciones de la caja en esta fecha
  $filedia2="d".$fechaop.$alm.".".$caj;//Archivo con todas las transacciones de la caja en esta fecha

  $bat ="echo \"filedia2 $filedia2\" >>ajuste.log";
  exec($bat);
  
  clearprint();
  datosape($fileape);
  
  $tmprint="";
  $tmfile = "";
  $tp = 0;
  
  $tmprint[$tp].="          ALMACENES ONLY\n   RODRIGUEZ FRANCO Y CIA S.C.S.\n";
  $tmprint[$tp].="      ORG NAL DE CIO - ONLY\nNIT. 860.036.892-9 - REG COMUN\nGRANDES CONTRIBUYENTES\n";
  $tmfec = $mesab[substr($fecauto,4,2)+0]."/".substr($fecauto,6,2)."/".substr($fecauto,2,2);
  $tmprint[$tp].="AUTO. DIAN $nauto DE $tmfec\nPREF. $prefauto DEL $nini al $nfin\n\n";
  $tmprint[$tp].="Almacen : $alm    -  Caja : $caj \n";
  $tmfec = $mesab[substr($fecha,0,2)+0]."/".substr($fecha,2,2)."/".substr($fecha,4,2);	
  $tmprint[$tp].="Fecha : $tmfec\n\n";
  $tmprint[$tp].="****************************************\n";
  $tmprint[$tp].="*      COMPROBANTE DE CIERRE - Z       *\n";
  $tmprint[$tp].="****************************************\n\n";
  $fp=fopen("lpEpson","w");
  fputs($fp,$tmprint[$tp]);
  pclose ($fp);
  $tmfile.=$tmprint[$tp];
  $tp++;
  
  $tmprint[$tp].="* Datos de la operacion :\n";
  $tmfec = $mesab[substr($fechaop,0,2)+0]."/".substr($fechaop,2,2)."/".substr($fechaop,4,2);
  $tmprint[$tp].="Fecha   : ".$tmfec."\n";
  $tmprint[$tp].="No Repo : ".$nrepape."\n";
  $tmprint[$tp].="Hora Apertura : ".$horaape."\n";
  $tmprint[$tp].="Hora Cierre   : ".$horacie."\n";
  $tmprint[$tp].="Sec Oper Ini  : ".$conini."\n";
  $tmprint[$tp].="Sec Oper Fin  : ".$confin."\n";
  $tmprint[$tp].="Fact POS Ini   : ".$facini."\n";
  $tmprint[$tp].="Fact POS Fin   : ".$facfin."\n";
  $tmprint[$tp].="No Trans      : ".$ntran."\n\n";

  
  $tmprint[$tp].="Tot Vent POS : ".str_pad("$ ".number_format($vtotpos,0,',','.'),15," ",STR_PAD_LEFT)."\n";
  $tmprint[$tp].="Tot Iva  POS : ".str_pad("$ ".number_format($vivapos,0,',','.'),15," ",STR_PAD_LEFT)."\n";
  $tmprint[$tp].="Tot Vent F.E. : ".str_pad("$ ".number_format($vtotfe,0,',','.'),15," ",STR_PAD_LEFT)."\n";
  $tmprint[$tp].="Tot Iva  F.E. : ".str_pad("$ ".number_format($vivafe,0,',','.'),15," ",STR_PAD_LEFT)."\n";
 
 
  $tmprint[$tp].="Total Ventas  : ".str_pad("$ ".number_format($vtotal,0,',','.'),15," ",STR_PAD_LEFT)."\n";
  $tmprint[$tp].="Iva           : ".str_pad("$ ".number_format($viva,0,',','.'),15," ",STR_PAD_LEFT)."\n";
  $tmprint[$tp].="Impuesto Bolsa: ".str_pad("$ ".number_format($vibolsa,0,',','.'),15," ",STR_PAD_LEFT)."\n";
  $tmprint[$tp].="Ajuste Cambio : ".str_pad("$ ".number_format($vajustec,0,',','.'),15," ",STR_PAD_LEFT)."\n\n\n";
  
  
  sleep(1);
  $fp=fopen("lpEpson","w");
  fputs($fp,$tmprint[$tp]);
  pclose ($fp);
  $tmfile.=$tmprint[$tp];
  $tp++;
  
  $vsec=array("");
  $mpago=array("");
  $file = fopen($filedia, "r");
  if ($file) {
    while (($line = fgets($file)) !== false) {
      $dat = explode(";",$line);
      $mpago[0]+=($dat[9]-$dat[13]-$dat[14]);//Efectivo
      $mpago[1]+=$dat[10];//Tarjetas
      $mpago[2]+=$dat[11];//Bonos
      $mpago[3]+=$dat[12];//Otros
      $mpago[4]+=$dat[14];//Ajuste
    }
    fclose($file);
  }
    
  $file = fopen($filedia2, "r");
  if ($file) {
    while (($line = fgets($file)) !== false) {
      $dat = explode(";",$line);
      $vsec[$dat[3]]+=$dat[7];      
    }
    fclose($file);
  }
  
  $tmprint[$tp].="* Detalle Venta por seccion :\n";
  $tmprint[$tp].="Sc    Venta Total  Tar      Iva\n";
  $tven=0;
  $sec = array_keys($vsec);
  
  $bat ="echo \"Max sec $maxsec\" >>ajuste.log";
  exec($bat);
  
  for($s=0;$s<=$maxsec;$s++) {
    if($vsec[$s]>0)
    {
      $tven+=$vsec[$s];
      $a++;
      
      $is = $ivasec[$s];
      $tiva=str_pad($poriva[$is]."%",3," ",STR_PAD_LEFT);
      $iva = round($vsec[$s]*$tariva[$is]);
      
      $tmprint[$tp].= str_pad($s,2," ",STR_PAD_LEFT)." ".str_pad("$ ".number_format($vsec[$s],0,',','.'),15," ", STR_PAD_LEFT)." ".$tiva." ".str_pad("$ ".number_format($iva,0,',','.'),11," ", STR_PAD_LEFT)."\n";
      if(($a%10)==0)
      {
	sleep(1);
	$fp=fopen("lpEpson","w");
	fputs($fp,$tmprint[$tp]);
	pclose ($fp);
	$tmfile.=$tmprint[$tp];
	$tp++;        
      }
    }
    $bat ="echo \"sec $s venta ".$vsec[$s]."\" >>ajuste.log";
    exec($bat);
  }
  $tmprint[$tp].="Total Ventas Dia :".str_pad("$ ".number_format($tven,0,',','.'),16," ", STR_PAD_LEFT)." \n";
  $tmprint[$tp].="Impuesto Bolsa   :".str_pad("$ ".number_format($vibolsa,0,',','.'),16," ", STR_PAD_LEFT)."\n";
  $tmprint[$tp].="GRAN TOTAL       :".str_pad("$ ".number_format($tven+$vibolsa,0,',','.'),16," ", STR_PAD_LEFT)." \n\n";
  
  sleep(1);
  $fp=fopen("lpEpson","w");
  fputs($fp,$tmprint[$tp]);
  pclose ($fp);
  $tmfile.=$tmprint[$tp];
  $tp++;
    
  $tmprint[$tp].="* Detalle Medios de Pago :\n";
  $tmprint[$tp].="Efectivo : ".str_pad("$ ".number_format($mpago[0],0,',','.'),16," ", STR_PAD_LEFT)."\n";
  $tmprint[$tp].="T.Debito : ".str_pad("$ ".number_format($mpago[1],0,',','.'),16," ", STR_PAD_LEFT)."\n";
  $tmprint[$tp].="Bonos    : ".str_pad("$ ".number_format($mpago[2],0,',','.'),16," ", STR_PAD_LEFT)."\n";
  $tmprint[$tp].="Otros    : ".str_pad("$ ".number_format($mpago[3],0,',','.'),16," ", STR_PAD_LEFT)."\n";
  $tmprint[$tp].="Ajuste   : ".str_pad("$ ".number_format($mpago[4],0,',','.'),16," ", STR_PAD_LEFT)."\n";
  $tmprint[$tp].="Total    : ".str_pad("$ ".number_format($mpago[0]+$mpago[1]+$mpago[2]+$mpago[3]+$mpago[4],0,',','.'),16," ", STR_PAD_LEFT)." \n";
  $tmprint[$tp].="----------------------------------------\n\n\n\n\n\n\n";
  
  sleep(1);
  $fp=fopen("lpEpson","w");
  fputs($fp,$tmprint[$tp]);
  pclose ($fp);
  $tmfile.=$tmprint[$tp];
  $tp++;
  
  $h = fopen ("compZ", "w");
  fwrite($h,$tmfile);
  fclose($h);
}

function intransaccion()
{
  global $ncon,$diralm,$fe,$ids,$nids,$ctrl,$alm,$caj,$idven,$tr,$rs,$datfac1,$datfac2,$datfac3,$datfac4,$datfac5,$totfac,$dato3,$dato6,$estado,$horaape,$horacie,$ntran,$nape,$totfac, $vbolsa ,$nrepape,$facini,$facfin,$cj,$filedia,$filedia2,$fileape,$conectado,$file02,$file05,$file06,$fecha,$fileven,$fileven2,$enlin,$connection,$nfac,$ivafac,$cambio,$aj,$vtotal,$viva,$vibolsa,$vajustec,$divafac,$bivafac,$prefauto,$cajera,$nauto,$fecauto,$nini,$nfin,$mesab,$asec,$nomcaj,$nautoape,$conini,$confin,$vtotpos,$vivapos,$vtotfe,$vivafe;
  conexion();
  $medpago = array("","Efectivo","T. Debito","Bonos");
  $horat=date("H:i:s",time());
  $idfac = ($dato6[0]=="S")?"":$prefauto.$nfac;
  $idcon = $alm.$caj.$ncon;
  $biva = $bivafac[1]+0;
  
  $feid = ($dato6[0]=="S")?$nids[$dato6[1]]:"";
  $fedoc = ($dato6[0]=="S")?$dato6[2]:"";
  

  $tmp=$idcon.";".$idven.";".$tr.";".$horat.";".$cajera.";".$dato3[0].";".$vbolsa.";".$totfac.";".$ivafac.";".$dato3[1].";".$dato3[2].";".$dato3[3].";".$dato3[4].";".$cambio.";".$aj.";".$biva.";".$rs.";n;0;$fe;$feid;$fedoc;$idfac\n";
  $tmp2 = "";
  for($a=0;$a<$rs;$a++) {
    $b = $a+1;
    $tm = $datfac3[$a]*$datfac5[$a];
    $tmp2.=$idcon.";".$b.";".$datfac1[$a].";".$datfac2[$a].";".$datfac3[$a].";".$datfac4[$a].";".$datfac5[$a].";".$tm."\n";
  }
  
  $h = fopen ($filedia, "a");
  fwrite($h,$tmp);
  fclose($h);
  $h = fopen ($filedia2, "a");
  fwrite($h,$tmp2);
  fclose($h);
  
  datosape($fileape);
  $ntran++;
  $ntran=cadena($ntran,4);
  $vtotal+=$totfac;
  $viva+=$ivafac;
  $vibolsa+=$vbolsa;
  $vajustec+=$aj;
  $nape++;

  $vtotfe+=$totfac;
  $vivafe+=$ivafac;

  /*
  if($dato6[0]=="S")
  {
	$vtotfe+=$totfac;
	$vivafe+=$ivafac;
  }else{
	$vtotpos+=$totfac;
	$vivapos+=$ivafac;
  }
  */

  
	
  $h = fopen ($fileape, "w");
  fwrite($h,$estado.";".$horaape.";".$horacie.";".$ntran.";".$nape.";".$nrepape.";".$cj.";".$nautoape.";".$facini.";".$facfin.";".$vtotal.";".$viva.";".$vibolsa.";".$vajustec.";$conini;$confin;$vtotpos;$vivapos;$vtotfe;$vivafe;");
  fclose($h);
  
  clearprint();
  $tmprint="";
  $tmfile = "";
  $tp = 0;
  
  $tmprint[$tp].="        ALMACENES ONLY\n";
  $tmprint[$tp].="        NIT  860036892\n";//AGREGADO 02-08-2024
  $tmprint[$tp].="        --------------\n";//
  //$tmprint[$tp].="ESTE DOCUMENTO NO ES UNA FACTURA DE \n";// RETIRADO NOV/27/2025
  //$tmprint[$tp].="  VENTA, NI DOCUMENTO ELECTRONICO \n";//
  //$tmprint[$tp].="EQUIVALENTE. LA FACTURA ELECTRONICA \n";//
  //$tmprint[$tp].="  SERA ENVIADA AL CORREO REPORTADO,  \n";//
  //$tmprint[$tp].="  SI NO SE SUMINISTRA CORREO, LA  \n";//
  //$tmprint[$tp].=" FACTURA ELECTRONICA SE ENVIARA A:  \n";//
  //$tmprint[$tp].="  contabilidad@almacenesonly.com  \n";//
  //$tmprint[$tp].="        --------------\n\n";//AGREGADO 02-08-2024
  if($fe>0)
  {	
	$tmprint[$tp].="\n\n****** -- TIQUETE DE ENTREGA -- ******\n";//CAMBIÓ PALABRA: 
	if ($dato6[2]=='22'){$doc_cs="222222222222";}else{$doc_cs=$dato6[2];}//DOCUMENTO CONSUMIDOR FINALAGREGADO EN 02-08-2024
	$tmprint[$tp].=$ids[$dato6[1]]." - ".$doc_cs."\n";
	if ($dato6[2]=='22'){$tmprint[$tp].="CONSUMIDOR FINAL \n\n";}
	$tmprint[$tp].="Almacen : $alm - $diralm \n";
	$tmprint[$tp].="Caja : $caj \n";
	$tmfec = $mesab[substr($fecha,0,2)+0]."/".substr($fecha,2,2)."/".substr($fecha,4,2);	
	$tmprint[$tp].="Fecha : $tmfec - $horat\n";
	$tmprint[$tp].="Consecutivo #  $idcon \n\n";	//SE AGREGA SUBSTR 05-11-2023
  }else{
	$tmprint[$tp].="   RODRIGUEZ FRANCO Y CIA S.C.S.\n";
	$tmprint[$tp].="      ORG NAL DE CIO - ONLY\n  CALLE 59 No 8 - 47, Bogota D.C.\nNIT. 860.036.892-9 - REG COMUN\nGRANDES CONTRIBUYENTES\n";
	$tmfec = $mesab[substr($fecauto,4,2)+0]."/".substr($fecauto,6,2)."/".substr($fecauto,2,2);
	$tmprint[$tp].=$ctrl[date("d",time())-1]."AUTO. DIAN $nauto DE $tmfec\nPREF. $prefauto DEL $nini al $nfin\n\n";
	$tmprint[$tp].="********  TIQUETE SISTEMA P.O.S. *******\n";//SE CAMBIA A TIQUETE POS (01-16-23) 
	$tmprint[$tp].="Almacen : $alm - $diralm \n";
	$tmprint[$tp].="Caja : $caj \n";
	$tmfec = $mesab[substr($fecha,0,2)+0]."/".substr($fecha,2,2)."/".substr($fecha,4,2);	
	$tmprint[$tp].="Fecha : $tmfec - $horat\n";
	$tmprint[$tp].="Fact POS # : $idfac\n";
	//$tmprint[$tp].="Cons #  $idcon \n\n";	//SE AGREGA SUBSTR 05-11-2023
  }


  //$tmprint[$tp].="****************************************\n";
  //$tmprint[$tp].="*       FACTURA DE PRUEBA              *\n";
  //$tmprint[$tp].="****************************************\n\n";
  $tmprint[$tp].="Vend Sc Cnt Producto   Vr Uni   Vr Total\n";
  $tmprint[$tp].="----------------------------------------\n";
  $fp=fopen("lpEpson","w");
  fputs($fp,$tmprint[$tp]);
  pclose ($fp);
  $tmfile.=$tmprint[$tp];
  $tp++;
  if($conectado==0)
  {
    $h = fopen ($file02, "w");
    fwrite($h,"0;".$fecha.";".$ntran.";");
    fclose($h);
    $h = fopen ($fileven, "a");
    fwrite($h,$tmp);
    fclose($h);
    $h = fopen ($fileven2, "a");
    fwrite($h,$tmp2);
    fclose($h);
  }else{
    $h = fopen ($file02, "w");
    fwrite($h,$enlin.";".$fecha.";".$ntran.";");
    fclose($h);
	if($vtotfe=="")
	{
		exec("echo \"ERROR vtotfe $vtotfe ** vtotal $vtotal ** vtotpos $vtotpos  \" >>debug.log");
		$vtotfe=0;
		$vivafe=0;
	}
    $query = "UPDATE pvvn0001 SET f8=$ntran,f9=$nape,f15=$vtotal,f16=$viva,f17=$vibolsa,f18=$vajustec,f22=$vtotpos,f23=$vivapos,f24=$vtotfe,f25=$vivafe WHERE f1='$idven'";
    $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));

    $query = "INSERT INTO pvvn0002 values ('$idcon','$idven','$ntran','$horat',$cajera,$dato3[0],$vbolsa,$totfac,$ivafac,$dato3[1],$dato3[2],$dato3[3],$dato3[4],$cambio,$aj,$biva,$rs,'n',0,'$fe','$feid','$fedoc','$idfac')";
    $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
	    
    for($a=0;$a<$rs;$a++) {
      $b = $a+1;
      $tm = $datfac3[$a]*$datfac5[$a];
      $query = "INSERT INTO pvvn0003 values ('$idcon',$b,$datfac1[$a],$datfac2[$a],$datfac3[$a],$datfac4[$a],$datfac5[$a],$tm)";
      $result = pg_query($connection, $query)or die("Error in query: $query. " . pg_last_error($connection));
    }
        
  }
	
  $cant = 0;
  for($a=0;$a<$rs;$a++) {
    $b = $a+1;
    $pro = $datfac4[$a];
    $sc = $datfac2[$a];
    $cant+=$datfac3[$a];
    $tmprod = substr($asec[$sc][$pro],0,10);
    $tmprint[$tp].=str_pad($datfac1[$a], 4, " ", STR_PAD_RIGHT)." ".str_pad($datfac2[$a], 2, " ", STR_PAD_RIGHT)." ".str_pad($datfac3[$a], 3, " ", STR_PAD_LEFT)." ".str_pad($tmprod, 10, " ", STR_PAD_RIGHT)." ".str_pad(number_format($datfac5[$a],0,",","."), 7, " ", STR_PAD_LEFT)." ".str_pad(number_format($datfac3[$a]*$datfac5[$a],0,",","."), 9, " ", STR_PAD_LEFT)."\n";
    if(($a>0)and(($a%10)==0))
    {
      sleep (1);
      $fp=fopen("lpEpson","w");
      fputs($fp,$tmprint[$tp]);
      pclose ($fp);
      $tmfile.=$tmprint[$tp];
      $tp++;  
    }
  }
  sleep (1);
  $fp=fopen("lpEpson","w");
  fputs($fp,$tmprint[$tp]);
  pclose ($fp);
  $tmfile.=$tmprint[$tp];
  $tp++;
    
  $tmprint[$tp].="----------------------------------------\n";
  $tmprint[$tp].="  >>>>>>   TOTAL   >>>>>  $ ".str_pad(number_format($totfac,0,",","."), 10, " ", STR_PAD_LEFT)."\n";
  for($a=1;$a<4;$a++) {
    if($dato3[$a]>0)
    {
      $tmprint[$tp].="          ".str_pad($medpago[$a], 15, " ", STR_PAD_RIGHT)." $ ".str_pad(number_format($dato3[$a],0,",","."), 10, " ", STR_PAD_LEFT)."\n";            
    }
  }
  $tmprint[$tp].="\n";
  if($aj>0)
  {
    $tmprint[$tp].="  **** AJUSTE AL CAMBIO - $ ".str_pad(number_format($aj,0,",","."), 10, " ", STR_PAD_LEFT)."\n\n";
  }
  $tmprint[$tp].="                 CAMBIO   $ ".str_pad(number_format($cambio+$aj,0,",","."), 10, " ", STR_PAD_LEFT)."\n";
  $tmprint[$tp].="----------------------------------------\n\n";
  $tmprint[$tp].="# BOLSAS UTILIZADAS: ".str_pad(number_format($dato3[0],0,",","."), 2, " ", STR_PAD_RIGHT)."\n";
  $tmprint[$tp].="IMPUESTO CAUSADO $".str_pad(number_format($vbolsa,0,",","."), 5, " ", STR_PAD_LEFT)."\n\n";
  
	
  sleep (1);
  $fp=fopen("lpEpson","w");
  fputs($fp,$tmprint[$tp]);
  pclose ($fp);
  $tmfile.=$tmprint[$tp];
  $tp++;
  
  if($fe==0)
  {	
	$tmprint[$tp].="          IMPUESTOS PAGADOS            \n";
	$tmprint[$tp].=" %  VENTA      BASE GRAV.      IVA     \n";
	if($ivafac>0)
	{
		$tmprint[$tp].="19% ".str_pad(number_format($biva+$ivafac,0,",","."), 10, " ", STR_PAD_RIGHT)." ".str_pad(number_format($biva,0,",","."), 10, " ", STR_PAD_RIGHT)." ".str_pad(number_format($ivafac,0,",","."), 10, " ", STR_PAD_LEFT)."\n";            
	}
	//if (($biva+$ivafac+$vbolsa)!=$totfac) {
	if (($biva+$ivafac)!=$totfac) {
		$bsiva = $totfac - ($biva+$ivafac);
		$tmprint[$tp].=" 0% ".str_pad(number_format($bsiva,0,",","."), 10, " ", STR_PAD_RIGHT)." ".str_pad(0, 10, " ", STR_PAD_RIGHT)." ".str_pad(0, 10, " ", STR_PAD_LEFT)."\n";
	}
	$tmprint[$tp].="\n";
	if($vbolsa>0)
	{
		$tmprint[$tp].=" IMPUESTO BOLSAS PLASTICAS $ ".str_pad(number_format($vbolsa,0,",","."), 10, " ", STR_PAD_RIGHT)."  \n";
	}
  }
  $tmprint[$tp].=" TOTAL ARTICULOS VENDIDOS : ".str_pad(number_format($cant,0,",","."), 5, " ", STR_PAD_RIGHT)."  \n\n";
  $tmprint[$tp].="ATENDIDO POR: ".substr($cajera."-".$nomcaj,0,26)."\n";
  $tmprint[$tp].="\n";
  $tmprint[$tp].="Estimado Cliente por favor reclamar\n";
  $tmprint[$tp].="su Factura Electronica con la \n";
  $tmprint[$tp].="respectiva Validacion y Presentacion\n";
  $tmprint[$tp].="ante la DIAN (CUFE) en la caja 0-Cero.\n";
  //$tmprint[$tp].="Esta representacion grafica no esta\n";
  //$tmprint[$tp].="soportada en este tipo de impresora.\n";
  //$tmprint[$tp].="Estamos realizando los respectivos\n";
  //$tmprint[$tp].="cambios a equipos que permitan este\n";
  //$tmprint[$tp].="tipo de impresion.\n";
  $tmprint[$tp].="Recuerde que tambien le llega al correo\n";
  $tmprint[$tp].="que amablemente nos suministro.\n";
  $tmprint[$tp].="Consulta nuestra POLITICA DE CAMBIOS\n";
  $tmprint[$tp].="Y GARANTIA  en  nuestra  pagina  web\n";
  $tmprint[$tp].=" www.almacenesonly.com/garantiaonly \n";
  if($fe==0)
  {
	for ($i=0;$i<strlen($ncon);$i++)
	{
		if ($ncon[$i]!=0)
		{
			$ncon_imp=substr($ncon,$i);
			break;
		}
	}

  	$tmprint[$tp].="  Tiquete emitido bajo Software de\n";
  	$tmprint[$tp].="         Desarrollo Propio./".$ncon_imp."\n\n\n\n\n\n\n\n";
	$tmprint[$tp].="			------\n";
  }else{
	$tmprint[$tp].="  Tiquete emitido bajo Software de\n";
  	$tmprint[$tp].="         Desarrollo Propio.\n\n\n\n\n\n\n\n";
	$tmprint[$tp].="			------\n";
	//$tmprint[$tp].="  Reclame su Factura Electronica\n";//COMENTADO 02-08-2024
  	//$tmprint[$tp].="  antes de retirarse del Almacen.\n\n\n\n\n\n\n\n";//COMENTADO 02-08-2024
  }
  $tmprint[$tp].=" ";

  sleep (1);
  $fp=fopen("lpEpson","w");
  fputs($fp,$tmprint[$tp]);
  pclose ($fp);
  $tmfile.=$tmprint[$tp];
  $tp++;
  $h = fopen ("fact", "w");
  fwrite($h,$tmfile);
  fclose($h);
    
  $tr++;//numero de transaccion
  
  $h = fopen ($file06, "w");
  fwrite($h,$ncon.";");
  fclose($h);
  $ncon++;
  $ncon=str_pad($ncon,10,"0", STR_PAD_LEFT);
  
  if($dato6[0]!="S")
  {
	$h = fopen ($file05, "w");
	fwrite($h,$nfac.";");
	fclose($h);

	$nfac++;
	/* if($nfac>$nfin)
	{
		bloqcaja(4); COMENTADO PARA NO EVALUAR EL CONSECUTIVO INICIAL NI FIN DE UNA RESOLUCION, SINO QUE LA CAJA CONTINUE TRABAJANDO 03-04-2024 CAMILOZ
	} */
	$nfac=str_pad($nfac,12,"0", STR_PAD_LEFT);
  }
}
function bloqtec()
{
  global $pressed;
  if($pressed == NCURSES_KEY_PRINT){
    $gfd=0;
  }
}
function calcula()
{
  global $calc,$di,$opeim,$arrim,$px,$pt,$dt,$tiva;
  $res=0;
  $calc = ncurses_newwin(16, 20, 7, 58);
  ncurses_wcolor_set($calc,1);
  ncurses_wborder($calc,0,0, 0,0, 0,0, 0,0);
  ncurses_wcolor_set($calc,11);
  ncurses_wattron($calc,NCURSES_A_BOLD);
  ncurses_mvwaddstr ($calc,1,1,"    CALCULADORA   ");
  ncurses_wcolor_set($calc,8);
  ncurses_mvwaddstr ($calc,12,1,">>                ");
  ncurses_wcolor_set($calc,12);
  ncurses_mvwaddstr ($calc,13,1,"SbTot>>           ");
  ncurses_mvwaddstr ($calc,13,8,"           ");
  ncurses_mvwaddstr ($calc,13,19-strlen($res),$res);
  ncurses_wcolor_set($calc,2);
  ncurses_mvwaddstr ($calc,14,8,"ESC - SALIR");
  ncurses_wcolor_set($calc,1);
  ncurses_wattroff($calc,NCURSES_A_BOLD);
  ncurses_wrefresh($calc);
  $v=1;//Indicador de ciclo
  $p=0;//Indicador de dato valido
  $px=0;//Posicion en X
  $pt=0;//Indicador de punto
  $dt=0;// Numero de datos en la calculadora
  $di=0;//Datos a imprimir en pantalla
  for($i=0;$i<=50;$i++)
  {
    $arrim[$i]="";
    $opeim[$i]="";
  }
  $dato="";
  $datotmp=0;
  $opertmp1=0;
  $opertmp2=0;
  pintacalc();
  while($v==1)
  {
    hora(1,61);
    ncurses_move(19,61+$px);
    if($p==1)
    {
      $p=0;
      if(($pressed==42) or ($pressed==43) or ($pressed==45) or ($pressed==47))
      {
	$di++;
	$opeim[$di]=chr($pressed);
	$opertmp2=$opertmp1;
	$opertmp1=$pressed;
	if(($dt!=0)and($px!=0))
	{
	  $arrim[$di]=number_format($dato,2);
	  if($dt==1)
	  {
	    $res=$dato;
	  }else{
	    switch($opertmp2)
	    {
	      case 42:
		$res=$res*$dato;
		break;
	      case 43:
		$res=$res+$dato;
		break;
	      case 45:
		$res=$res-$dato;
		break;
	      case 47:
		$res=$res/$dato;
		break;
	    }
	  }
	}else{
	  $dt++;
	  if($dt==1)
	  {
	    $arrim[$di]=number_format($datotmp,2);
	    $res=$datotmp;
	  }elseif($dt==0){
	    $arrim[$di]=number_format(0,2);
	    $res=0;
	  }else{
	    $arrim[$di]=number_format(0,2);
	  }
	}
	ncurses_wattron($calc,NCURSES_A_BOLD);
	ncurses_wcolor_set($calc,12);
	ncurses_mvwaddstr ($calc,13,8,"          ");
	ncurses_mvwaddstr ($calc,13,19-strlen($res),$res);
	ncurses_wattroff($calc,NCURSES_A_BOLD);
	ncurses_wcolor_set($calc,1);
	$dato="";
	pintacalc();
      }else{
	if($pressed==46)
	{
	  $pt=1;
	}
	if($px==0)
	{
	  $dt++;
	}
	$dato.=chr($pressed);
	ncurses_wcolor_set($calc,8);
	ncurses_mvwaddstr ($calc,12,3,"              ");
	ncurses_mvwaddstr ($calc,12,3,$dato);
	ncurses_wcolor_set($calc,1);
	$px++;
      }
    }
    $pressed = ncurses_getch();
    if( ($pressed >= 42) and ($pressed <= 57) and ($pressed != 44) and ($px<13) and ( ($pressed != 46)or(($pressed == 46)and($pt==0)) ) )
    {
      $p=1;
    }elseif (($pressed == 32)and($px==0))
    {
      $dato="";
      $datotmp=0;
      $opertmp1=0;
      $opertmp2=0;
      for($i=0;$i<=$dt;$i++)
      {
	$arrim[$i]="";
	$opeim[$i]="";
      }
      $dt=0;
      $di=0;
      $res=0;
      ncurses_wattron($calc,NCURSES_A_BOLD);
      ncurses_wcolor_set($calc,12);
      ncurses_mvwaddstr ($calc,13,8,"          ");
      ncurses_mvwaddstr ($calc,13,19-strlen($res),$res);
      ncurses_wattroff($calc,NCURSES_A_BOLD);
      pintacalc();
    }elseif ($pressed == ESCAPE_KEY)
    {
      $v=0;
    }elseif( $pressed == NCURSES_KEY_BACKSPACE){
      if ($px>0)
      {
	$tmp=substr($dato,0,strlen($dato)-1);
	$dato=$tmp;
	ncurses_wcolor_set($calc,8);
	ncurses_mvwaddstr ($calc,12,3,"              ");
	ncurses_mvwaddstr ($calc,12,3,$dato);
	ncurses_wcolor_set($calc,1);
	if($px==1)
	{
	  $dt--;
	}
	$px--;
      }
    }elseif ($pressed == ENTER_KEY)
    {
      if($dt!=0)
      {
	if($px!=0)
	{
	  $di++;
	  $arrim[$di]=number_format($dato,2);
	  $opeim[$di]=" ";
	}
	switch($opertmp1)
	{
	  case 0:
	    $res=$dato;
	    break;
	  case 42:
	    $res=$res*$dato;
	    break;
	  case 43:
	    $res=$res+$dato;
	    break;
	  case 45:
	    $res=$res-$dato;
	    break;
	  case 47:
	    $res=$res/$dato;
	    break;
	}
	ncurses_wattron($calc,NCURSES_A_BOLD);
	ncurses_wcolor_set($calc,12);
	ncurses_mvwaddstr ($calc,13,8,"          ");
	ncurses_mvwaddstr ($calc,13,19-strlen($res),$res);
	ncurses_wattroff($calc,NCURSES_A_BOLD);
	ncurses_wcolor_set($calc,1);
	$di++;
	$arrim[$di]=number_format($res,2);
	$opeim[$di]="=";
	$iv=$res*0.15967;
	$iv=round($iv/1)*1;
	$ba=$res-$iv;
	$di++;
	$arrim[$di]=number_format($ba,2);
	$opeim[$di]="Base";
	$di++;
	$arrim[$di]=number_format($iv,2);
	$opeim[$di]="Iva";
	pintacalc();
	$datotmp=$res;
	$dato="";
	$opertmp1=0;
	$opertmp2=0;
	$dt=0;
	$res=0;
      }
    }
    ncurses_wrefresh($calc);
    ncurses_refresh();
  }
  ncurses_delwin($calc);
  $dato="";
  $datotmp=0;
  $opertmp1=0;
  $opertmp2=0;
  for($i=0;$i<=$dt;$i++)
  {
    $arrim[$i]="";
    $opeim[$i]="";
  }
}
function pintacalc()
{
  global $calc,$di,$opeim,$arrim,$px,$pt;
  $i=1;
  $j=$di;
  for($a=0;$a<10;$a++)
  {
    ncurses_mvwaddstr ($calc,$a+2,1,"                  ");
  }
  if($di>10)
  {
    $i=$di-9;
    $j=10;
  }
  for($a=0;$a<$j;$a++)
  {
    ncurses_wattron($calc,NCURSES_A_BOLD);
    if($opeim[$a+$i]=="=")
    {
      ncurses_wcolor_set($calc,5);
      ncurses_mvwaddstr($calc,2+$a,18-strlen($arrim[$a+$i]),$arrim[$a+$i].$opeim[$a+$i]);
    }elseif($opeim[$a+$i]=="Iva"){
      ncurses_wcolor_set($calc,4);
      ncurses_mvwaddstr($calc,2+$a,14-strlen($arrim[$a+$i]),$opeim[$a+$i]." ".$arrim[$a+$i]." ");
    }elseif($opeim[$a+$i]=="Base"){
      ncurses_wcolor_set($calc,4);
      ncurses_mvwaddstr($calc,2+$a,13-strlen($arrim[$a+$i]),$opeim[$a+$i]." ".$arrim[$a+$i]." ");
    }else{
      ncurses_wcolor_set($calc,2);
      ncurses_mvwaddstr($calc,2+$a,18-strlen($arrim[$a+$i]),$arrim[$a+$i].$opeim[$a+$i]);
    }
    ncurses_wattroff($calc,NCURSES_A_BOLD);
    ncurses_wcolor_set($calc,8);
    ncurses_mvwaddstr ($calc,12,3,"              ");
    ncurses_wcolor_set($calc,1);
  }
  $px=0;
  $pt=0;
}
function finfactura()
{
  global $calc,$di,$opeim,$arrim,$px,$pt,$dt;
  $res=0;
  $calc = ncurses_newwin(16, 20, 7, 8);
  ncurses_wcolor_set($calc,1);
  ncurses_wborder($calc,0,0, 0,0, 0,0, 0,0);
  ncurses_wcolor_set($calc,11);
  ncurses_wattron($calc,NCURSES_A_BOLD);
  ncurses_mvwaddstr ($calc,1,1,"    CALCULADORA   ");
  ncurses_wcolor_set($calc,8);
  ncurses_mvwaddstr ($calc,12,1,">>                ");
  ncurses_wcolor_set($calc,12);
  ncurses_mvwaddstr ($calc,13,1,"SbTot>>           ");
  ncurses_mvwaddstr ($calc,13,8,"           ");
  ncurses_mvwaddstr ($calc,13,19-strlen($res),$res);
  ncurses_wcolor_set($calc,2);
  ncurses_mvwaddstr ($calc,14,8,"ESC - SALIR");
  ncurses_wcolor_set($calc,1);
  ncurses_wattroff($calc,NCURSES_A_BOLD);
  ncurses_wrefresh($calc);
  $v=1;//Indicador de ciclo
  $p=0;//Indicador de dato valido
  $px=0;//Posicion en X
  $pt=0;//Indicador de punto
  $dt=0;// Numero de datos en la calculadora
  $di=0;//Datos a imprimir en pantalla
  for($i=0;$i<=50;$i++)
  {
    $arrim[$i]="";
    $opeim[$i]="";
  }
  $dato="";
  $datotmp=0;
  $opertmp1=0;
  $opertmp2=0;
  pintacalc();
  while($v==1)
  {
    hora(1,61);
    ncurses_move(19,11+$px);
    if($p==1)
    {
      $p=0;
      if(($pressed==42) or ($pressed==43) or ($pressed==45) or ($pressed==47))
      {
	$di++;
	$opeim[$di]=chr($pressed);
	$opertmp2=$opertmp1;
	$opertmp1=$pressed;
	if(($dt!=0)and($px!=0))
	{
	  $arrim[$di]=number_format($dato,2);
	  if($dt==1)
	  {
	    $res=$dato;
	  }else{
	    switch($opertmp2)
	    {
	      case 42:
		$res=$res*$dato;
		break;
	      case 43:
		$res=$res+$dato;
		break;
	      case 45:
		$res=$res-$dato;
		break;
	      case 47:
		$res=$res/$dato;
		break;
	    }
	  }
	}else{
	  $dt++;
	  if($dt==1)
	  {
	    $arrim[$di]=number_format($datotmp,2);
	    $res=$datotmp;
	  }elseif($dt==0){
	    $arrim[$di]=number_format(0,2);
	    $res=0;
	  }else{
	    $arrim[$di]=number_format(0,2);
	  }
	}
	ncurses_wattron($calc,NCURSES_A_BOLD);
	ncurses_wcolor_set($calc,12);
	ncurses_mvwaddstr ($calc,13,8,"          ");
	ncurses_mvwaddstr ($calc,13,19-strlen($res),$res);
	ncurses_wattroff($calc,NCURSES_A_BOLD);
	ncurses_wcolor_set($calc,1);
	$dato="";
	pintacalc();
      }else{
	if($pressed==46)
	{
	  $pt=1;
	}
	if($px==0)
	{
	  $dt++;
	}
	$dato.=chr($pressed);
	ncurses_wcolor_set($calc,8);
	ncurses_mvwaddstr ($calc,12,3,"              ");
	ncurses_mvwaddstr ($calc,12,3,$dato);
	ncurses_wcolor_set($calc,1);
	$px++;
      }
    }
    $pressed = ncurses_getch();
    if( ($pressed >= 42) and ($pressed <= 57) and ($pressed != 44) and ($px<13) and ( ($pressed != 46)or(($pressed == 46)and($pt==0)) ) )
    {
      $p=1;
    }elseif (($pressed == 32)and($px==0))
    {
      $dato="";
      $datotmp=0;
      $opertmp1=0;
      $opertmp2=0;
      for($i=0;$i<=$dt;$i++)
      {
	$arrim[$i]="";
	$opeim[$i]="";
      }
      $dt=0;
      $di=0;
      $res=0;
      ncurses_wattron($calc,NCURSES_A_BOLD);
      ncurses_wcolor_set($calc,12);
      ncurses_mvwaddstr ($calc,13,8,"          ");
      ncurses_mvwaddstr ($calc,13,19-strlen($res),$res);
      ncurses_wattroff($calc,NCURSES_A_BOLD);
      pintacalc();
    }elseif ($pressed == ESCAPE_KEY)
    {
      $v=0;
    }elseif( $pressed == NCURSES_KEY_BACKSPACE){
      if ($px>0)
      {
	$tmp=substr($dato,0,strlen($dato)-1);
	$dato=$tmp;
	ncurses_wcolor_set($calc,8);
	ncurses_mvwaddstr ($calc,12,3,"              ");
	ncurses_mvwaddstr ($calc,12,3,$dato);
	ncurses_wcolor_set($calc,1);
	if($px==1)
	{
	  $dt--;
	}
	$px--;
      }
    }elseif($pressed == ENTER_KEY)
    {
      if($dt!=0)
      {
	if($px!=0)
	{
	  $di++;
	  $arrim[$di]=number_format($dato,2);
	  $opeim[$di]=" ";
	}
	switch($opertmp1)
	{
	  case 0:
	    $res=$dato;
	    break;
	  case 42:
	    $res=$res*$dato;
	    break;
	  case 43:
	    $res=$res+$dato;
	    break;
	  case 45:
	    $res=$res-$dato;
	    break;
	  case 47:
	    $res=$res/$dato;
	    break;
	}
	ncurses_wattron($calc,NCURSES_A_BOLD);
	ncurses_wcolor_set($calc,12);
	ncurses_mvwaddstr ($calc,13,8,"          ");
	ncurses_mvwaddstr ($calc,13,19-strlen($res),$res);
	ncurses_wattroff($calc,NCURSES_A_BOLD);
	ncurses_wcolor_set($calc,1);
	$di++;
	$arrim[$di]=number_format($res,2);
	$opeim[$di]="=";
	$iv=$res*$tiva;
	$iv=round($iv/1)*1;
	$di++;
	$arrim[$di]=number_format($iv,2);
	$opeim[$di]="Iva";
	pintacalc();
	$datotmp=$res;
	$dato="";
	$opertmp1=0;
	$opertmp2=0;
	$dt=0;
	$res=0;
      }
    }
    ncurses_wrefresh($calc);
    ncurses_refresh();
  }
  ncurses_delwin($calc);
  $dato="";
  $datotmp=0;
  $opertmp1=0;
  $opertmp2=0;
  for($i=0;$i<=$dt;$i++)
  {
    $arrim[$i]="";
    $opeim[$i]="";
  }
}
function cierredia($idven)
{
    global $alm,$caj,$estado,$horaape,$horacie,$ntran,$nape,$vtotal,$nrepape,$cj,$nautoape,$facini,$facfin,$viva,$vibolsa,$vajustec,$conini,$confin,$vtotpos,$vivapos,$vtotfe,$vivafe;
    $filedia=substr($idven,4,6).$alm.".".$caj;
    $fileape="ap".substr($idven,4,6).$alm.".".$caj;
    $ventas=file($filedia);
    $ventatotal=0;
    
    $file = fopen($filedia, "r");
    if ($file) {
      while (($line = fgets($file)) !== false) {
	$dat = explode(";",$line);
	$ventatotal+=$dat[7];
      }
      fclose($file);
    }
	
    datosape($fileape);
    if($vtotal!=$ventatotal)
    {
      $vtotal=cadena($ventatotal,13);//Numero de transaccion
      $h = fopen ($fileape, "w");
      fwrite($h,$estado.";".$horaape.";".$horacie.";".$ntran.";".$nape.";".$nrepape.";".$cj.";".$nauto.";".$facini.";".$facfin.";".$vtotal.";".$viva.";".$vibolsa.";".$vajustec.";$conini;$confin;$vtotpos;$vivapos;$vtotfe;$vivafe;");
      fclose($h);
    }
}
function password_check( $cryptedpassword, $plainpassword )
{
  if( preg_match( "/{([^}]+)}(.*)/", $cryptedpassword, $cypher ) ) {
    $cryptedpassword = $cypher[2];
    $_cypher = strtolower($cypher[1]);
  } else  {
    $_cypher = NULL;
  }

  switch( $_cypher )
  {
    // SSHA crypted passwords
    case 'ssha':
      $hash = base64_decode($cryptedpassword);
      $salt = substr($hash, -4);
      $new_hash = base64_encode( mhash( MHASH_SHA1, $plainpassword.$salt).$salt );
      if( strcmp( $cryptedpassword, $new_hash ) == 0 )
	  return true;
      else
	  return false;
      break;
    // Salted MD5
    case 'smd5':
      $hash = base64_decode($cryptedpassword);
      $salt = substr($hash, -4);
      $new_hash = base64_encode( mhash( MHASH_MD5, $plainpassword.$salt).$salt );
      if( strcmp( $cryptedpassword, $new_hash ) == 0)
	  return true;
      else
	  return false;
      break;
    // SHA crypted passwords
    case 'sha':
      if( 0 == strcasecmp( password_hash($plainpassword,'sha' ), "{SHA}".$cryptedpassword ) )
	  return true;
      else
	  return false;
      break;
    // MD5 cryped passwords
    case 'md5':
      if( 0 == strcasecmp( password_hash( $plainpassword,'md5' ), "{MD5}".$cryptedpassword ) )
	  return true;
      else
	  return false;
      break;
    // Crypt passwords
    case 'crypt':
      // Check if it's an crypted md5
      if( strstr( $cryptedpassword, '$1$' ) ) {
	list(,$type,$salt,$hash) = explode('$',$cryptedpassword);
	if( crypt( $plainpassword, '$1$' .$salt ) == $cryptedpassword )
	    return true;
	else
	    return false;
      }
      // Password is plain crypt
      else {
	if( crypt($plainpassword, $cryptedpassword ) == $cryptedpassword )
	    return true;
	else
	    return false;
      }
      break;
    // No crypt is given assume plaintext passwords are used
    default:
      if( $plainpassword == $cryptedpassword )
	  return true;
      else
	  return false;
      break;
  }
}

?>
