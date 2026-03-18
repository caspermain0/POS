<?
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$alm=$_SESSION["alm"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="CONSULTA DE MERCANCIA GUARDADA";
vinculos($t);
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$d1=($_POST["d1"]=="")?$_GET["d1"]:$_POST["d1"];//TIPO DE BUSQUEDA
	switch($d1)
	{
		case 1: //GENERAL
			$d2=($_POST["d2"]=="")?$_GET["d2"]:$_POST["d2"];//DESDE PAQUETE
			$d3=($_POST["d3"]=="")?$_GET["d3"]:$_POST["d3"];//HASTA PAQUETE
			$d4=($_POST["d4"]=="")?$_GET["d4"]:$_POST["d4"];//TODOS - SOLO ENVIADOS
			$d5=($_POST["d5"]=="")?$_GET["d5"]:$_POST["d5"];//MES
			$d6=($_POST["d6"]=="")?$_GET["d6"]:$_POST["d6"];//ANO
			$d11=($_POST["d11"]=="")?$_GET["d11"]:$_POST["d11"];//SECCION
			if($d4==1)//TODOS
			{
				if($d11=="")
				{
					$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13,pvpr0001.f2 AS f14,pvpr0001.f3 AS f15,pvmg0004.f3 AS f16,pvmg0005.f3 AS f17 FROM pvsc0001,pvmg0004,pvmg0005,pvmg0001 LEFT OUTER JOIN pvpr0001 ON (pvmg0001.f4 = pvpr0001.f1) WHERE pvmg0001.f12=pvmg0005.f1 AND pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f11=pvmg0004.f1 AND pvmg0001.f1>=$d2 AND pvmg0001.f1<=$d3 ORDER BY pvmg0001.f1";
					if( ($d5!=0) and ($d6!=0) )
					{
						$fec1=$d6."-".$d5."-1";
						$fec2=$d6."-".$d5."-31";
						$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13,pvpr0001.f2 AS f14,pvpr0001.f3 AS f15,pvmg0004.f3 AS f16,pvmg0005.f3 AS f17 FROM pvsc0001,pvmg0004,pvmg0005,pvmg0001 LEFT OUTER JOIN pvpr0001 ON (pvmg0001.f4 = pvpr0001.f1) WHERE pvmg0001.f12=pvmg0005.f1 AND pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f11=pvmg0004.f1 AND pvmg0001.f1>=$d2 AND pvmg0001.f1<=$d3 AND pvmg0001.f5>='$fec1' AND pvmg0001.f5<='$fec2' ORDER BY pvmg0001.f1";
					}
				}else{
					$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13,pvpr0001.f2 AS f14,pvpr0001.f3 AS f15,pvmg0004.f3 AS f16,pvmg0005.f3 AS f17 FROM pvsc0001,pvmg0004,pvmg0005,pvmg0001 LEFT OUTER JOIN pvpr0001 ON (pvmg0001.f4 = pvpr0001.f1) WHERE pvmg0001.f12=pvmg0005.f1 AND pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f11=pvmg0004.f1 AND pvmg0001.f1>=$d2 AND pvmg0001.f1<=$d3 AND pvmg0001.f3=$d11 ORDER BY pvmg0001.f1";
					if( ($d5!=0) and ($d6!=0) )
					{
						$fec1=$d6."-".$d5."-1";
						$fec2=$d6."-".$d5."-31";
						$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13,pvpr0001.f2 AS f14,pvpr0001.f3 AS f15,pvmg0004.f3 AS f16,pvmg0005.f3 AS f17 FROM pvsc0001,pvmg0004,pvmg0005,pvmg0001 LEFT OUTER JOIN pvpr0001 ON (pvmg0001.f4 = pvpr0001.f1) WHERE pvmg0001.f12=pvmg0005.f1 AND pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f11=pvmg0004.f1 AND pvmg0001.f1>=$d2 AND pvmg0001.f1<=$d3 AND pvmg0001.f5>='$fec1' AND pvmg0001.f5<='$fec2' AND pvmg0001.f3=$d11 ORDER BY pvmg0001.f1";
					}
				}
			}else{//SOLO ENVIADOS
				if($d11=="")
				{
					$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13,pvpr0001.f2 AS f14,pvpr0001.f3 AS f15,pvmg0004.f3 AS f16,pvmg0005.f3 AS f17 FROM pvsc0001,pvmg0004,pvmg0005,pvmg0001 LEFT OUTER JOIN pvpr0001 ON (pvmg0001.f4 = pvpr0001.f1) WHERE pvmg0001.f12=pvmg0005.f1 AND pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f11=pvmg0004.f1 AND pvmg0001.f1>=$d2 AND pvmg0001.f1<=$d3 AND NOT pvmg0001.f9=2 ORDER BY pvmg0001.f1";
					if( ($d5!=0) and ($d6!=0) )
					{
						$fec1=$d6."-".$d5."-1";
						$tmdia=31;
						while(!checkdate($d5,$tmdia,$d6))
						{
							$tmdia--;
						}
						$fec2=$d6."-".$d5."-".$tmdia;
						$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13,pvpr0001.f2 AS f14,pvpr0001.f3 AS f15,pvmg0004.f3 AS f16,pvmg0005.f3 AS f17 FROM pvsc0001,pvmg0004,pvmg0005,pvmg0001 LEFT OUTER JOIN pvpr0001 ON (pvmg0001.f4 = pvpr0001.f1) WHERE pvmg0001.f12=pvmg0005.f1 AND pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f11=pvmg0004.f1 AND pvmg0001.f1>=$d2 AND pvmg0001.f1<=$d3 AND pvmg0001.f5>='$fec1' AND pvmg0001.f5<='$fec2' AND NOT pvmg0001.f9=2 ORDER BY pvmg0001.f1";
					}
				}else{
					$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13,pvpr0001.f2 AS f14,pvpr0001.f3 AS f15,pvmg0004.f3 AS f16,pvmg0005.f3 AS f17 FROM pvsc0001,pvmg0004,pvmg0005,pvmg0001 LEFT OUTER JOIN pvpr0001 ON (pvmg0001.f4 = pvpr0001.f1) WHERE pvmg0001.f12=pvmg0005.f1 AND pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f11=pvmg0004.f1 AND pvmg0001.f1>=$d2 AND pvmg0001.f1<=$d3 AND NOT pvmg0001.f9=2 AND pvmg0001.f3=$d11 ORDER BY pvmg0001.f1";
					if( ($d5!=0) and ($d6!=0) )
					{
						$fec1=$d6."-".$d5."-1";
						$tmdia=31;
						while(!checkdate($d5,$tmdia,$d6))
						{
							$tmdia--;
						}
						$fec2=$d6."-".$d5."-".$tmdia;
						$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13,pvpr0001.f2 AS f14,pvpr0001.f3 AS f15,pvmg0004.f3 AS f16,pvmg0005.f3 AS f17 FROM pvsc0001,pvmg0004,pvmg0005,pvmg0001 LEFT OUTER JOIN pvpr0001 ON (pvmg0001.f4 = pvpr0001.f1) WHERE pvmg0001.f12=pvmg0005.f1 AND pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f11=pvmg0004.f1 AND pvmg0001.f1>=$d2 AND pvmg0001.f1<=$d3 AND pvmg0001.f5>='$fec1' AND pvmg0001.f5<='$fec2' AND NOT pvmg0001.f9=2 AND pvmg0001.f3=$d11 ORDER BY pvmg0001.f1";
					}
				}
			}
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
			$rows = pg_num_rows($result);
			if($rows==0)
			{
				impdat("NO HAY NINGUN RESULTADO EN SU CONSULTA",5,1);
			}else{
				impdat($t,5,1);
				impdat("Total Cajas en esta consulta : ".$rows,4,0);
			?>
			<TABLE WIDTH=95% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				<TR VALIGN=TOP>
					<TD WITDH=100% COLSPAN=2>
						<TABLE WIDTH=95% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
							<TR VALIGN=TOP bgcolor=#91cfff>
								<TH WIDTH=5% ALIGN=CENTER>
									<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
									NCaj
									</FONT></FONT></FONT>
								</TH>
								<TH WIDTH=5% ALIGN=CENTER>
									<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
									CdSc
									</FONT></FONT></FONT>
								</TH>
								<TH WIDTH=20% ALIGN=CENTER>
									<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
									Seccion
									</FONT></FONT></FONT>
								</TH>
								<TH WIDTH=5% ALIGN=CENTER>
									<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
									Cd.Rs
									</FONT></FONT></FONT>
								</TH>
								<TH WIDTH=23% ALIGN=CENTER>
									<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
									Responsable
									</FONT></FONT></FONT>
								</TH>
								<TH WIDTH=11% ALIGN=CENTER>
									<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
									FecEnv
									</FONT></FONT></FONT>
								</TH>
								<TH WIDTH=11% ALIGN=CENTER>
									<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
									FecLleg
									</FONT></FONT></FONT>
								</TH>
							</TR>
						<?
						$g=1;
						for($i=0;$i<$rows;$i++)
						{
							$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
							if($g==1)
							{
								echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
								$g=0;
							}
							else
							{
								echo "<TR VALIGN=TOP BGCOLOR=#D4D4D4>";
								$g=1;
							}
							?>
								<TD ALIGN=CENTER>
									<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
									<?echo "<a href=\"posxmgc2.php?sid=".$sid."&d0=$d1*$d2*$d3*$d4*$d5*$d6*$d11&d1=2&d7=".$row['f1']."\" >".$row['f1']."</a>";?>
									</FONT>
								</TD>
								<TD ALIGN=CENTER>
									<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
									<?echo $row['f3'];?>
									</FONT>
								</TD>
								<TD ALIGN=LEFT>
									<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
									<?echo substr($row['f13'],0,20);?>
									</FONT>
								</TD>
								<TD ALIGN=CENTER>
									<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
									<?echo $row['f4'];?>
									</FONT>
								</TD>
								<TD ALIGN=LEFT>
									<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
									<?
									$tm =((rtrim($row['f15']).rtrim($row['f14']))=="")?"Retirado":substr(rtrim($row['f15'])." ".rtrim($row['f14']),0,20);
									echo $tm;
									?>
									</FONT>
								</TD>
								<TD ALIGN=CENTER>
									<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
									<?
									if($row['f17']=="2000-01-01")
									{
										echo "-";
									}else{
										echo $mesm[substr($row['f17'],5,2)-1]."/".substr($row['f17'],8,2)."/".substr($row['f17'],0,4);
									}
									?>
									</FONT>
								</TD>
								<TD ALIGN=CENTER>
									<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
									<?
									if($row['f16']=="2000-01-01")
									{
										echo "-";
									}else{
										echo $mesm[substr($row['f16'],5,2)-1]."/".substr($row['f16'],8,2)."/".substr($row['f16'],0,4);
									}
									?>
									</FONT>
								</TD>
							</TR>
							<?
						}
						?>
						</TABLE>
					</TD>
				</TR>
			</TABLE>
			<BR><BR><BR><BR>
			<?
			}
			break;
		case 2: //CONTENIDO
			$d7=($_POST["d7"]=="")?$_GET["d7"]:$_POST["d7"];//PAQUETE NO.
			$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13,pvpr0001.f2 AS f14,pvpr0001.f3 AS f15,pvmg0004.f3 AS f16,pvmg0005.f3 AS f17 FROM pvmg0001,pvsc0001,pvpr0001,pvmg0005,pvmg0004 WHERE pvmg0001.f12=pvmg0005.f1 AND pvmg0001.f11=pvmg0004.f1 AND pvmg0001.f1=$d7 AND pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f4=pvpr0001.f1";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
			$rows = pg_num_rows($result);
			if($rows==0)
			{
				impdat("NO HAY NINGUN RESULTADO EN SU CONSULTA",5,1);
			}else{
				$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
				$m=substr($row['f17'],5,2);
				$d=substr($row['f17'],8,2);
				$a=substr($row['f17'],0,4);
				$m2=substr($row['f16'],5,2);
				$d2=substr($row['f16'],8,2);
				$a2=substr($row['f16'],0,4);
				$paq=$row['f1'];
				impdat($t,5,1);
				?>
				<TABLE WIDTH=60% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
					<TR VALIGN=CENTER>
						<TD WIDTH=100% COLSPAN=2>
							<P ALIGN=CENTER><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<B>CAJA No.    </B><?echo $paq?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=30%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<B>SECCION      </B>
							</FONT></FONT></FONT>
							</P>
						</TD>
						<TD WIDTH=70%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<?echo $row['f3']." - ".$row['f13']?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=30%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<B>RESPONSABLE  </B>
							</FONT></FONT></FONT>
							</P>
						</TD>
						<TD WIDTH=70%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<?echo $row['f4']." - ".rtrim($row['f14'])." ".rtrim($row['f15'])?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=30%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<B>FECHA ENVIO  </B>
							</FONT></FONT></FONT>
							</P>
						</TD>
						<TD WIDTH=70%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<?echo $mes[$m-1]." ".$d." DE ".$a?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=30%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<B>FECHA LLEGADA  </B>
							</FONT></FONT></FONT>
							</P>
						</TD>
						<TD WIDTH=70%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<?
							if($row['f16']=="2000-01-01")
							{
								echo "-";
							}else{
								echo $mes[$m2-1]." ".$d2." DE ".$a2;
							}
							?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
				</TABLE>
				<BR>
				<?
				$query = "SELECT * FROM pvmg0002 WHERE f8=$paq ORDER BY f1";
				$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
				$rows = pg_num_rows($result);
				if($rows!=0)
				{
					$vtot=0;
					impdat2("CONTENIDO DE LA CAJA",4,0);
					?>
					<TABLE WIDTH=95% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=TOP bgcolor=#decbad>
							<TH WIDTH=10% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								PROV
								</FONT>
							</TH>
							<TH WIDTH=10% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								REF
								</FONT>
							</TH>
							<TH WIDTH=36% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								DESCRIPCION
								</FONT>
							</TH>
							<TH WIDTH=12% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								CANT
								</FONT>
							</TH>
							<TH WIDTH=12% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								TALLA
								</FONT>
							</TH>
							<TH WIDTH=20% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								PRECIO
								</FONT>
							</TH>
						</TR>
					<?
					$g=1;
					for($i=0;$i<$rows;$i++)
					{
						$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
						?>
						<TR VALIGN=TOP BGCOLOR=#FFFFFF>
							<TD align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								<?echo $row['f2'];?>
								</FONT>
							</TD>
							<TD align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								<?echo $row['f3'];?>
								</FONT>
							</TD>
							<TD align=LEFT>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								<?echo $row['f4'];?>
								</FONT>
							</TD>
							<TD align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								<?echo $row['f5'];?>
								</FONT>
							</TD>
							<TD align=CENTER>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								<?echo $row['f7'];?>
								</FONT></P>
							</TD>
							<TD align=RIGHT>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								<?echo number_format($row['f6'],2);?>
								</FONT>
							</TD>
						</TR><?
					}?>
					</TABLE>
					<BR>
					<?
				}
			}
			break;
		case 3: //REFERENCIA
			$d8=$_POST["d8"];//SECCION
			$d9=$_POST["d9"];//REFERENCIA
			$d10=$_POST["d10"];//PROVEEDOR
			if( (is_numeric($d8)) and ($d9!="") )
			{
				$query = "SELECT pvmg0002.f1,pvmg0002.f2,pvmg0002.f3,pvmg0002.f4,pvmg0002.f5,pvmg0002.f6,pvmg0002.f7,pvmg0002.f8,pvprov01.f2 AS f9,pvmg0005.f3 AS f10,pvmg0001.f2 AS f11 FROM pvmg0001,pvmg0002,pvmg0005,pvprov01 WHERE pvmg0002.f8=pvmg0001.f1 AND pvmg0002.f2=pvprov01.f1 AND pvmg0001.f12=pvmg0005.f1 AND pvmg0001.f7 AND pvmg0001.f3=$d8 AND pvmg0002.f3='$d9' ORDER BY pvmg0002.f8";
				if(is_numeric($d10))
				{
					$query = "SELECT pvmg0002.f1,pvmg0002.f2,pvmg0002.f3,pvmg0002.f4,pvmg0002.f5,pvmg0002.f6,pvmg0002.f7,pvmg0002.f8,pvprov01.f2 AS f9,pvmg0005.f3 AS f10,pvmg0001.f2 AS f11 FROM pvmg0001,pvmg0002,pvmg0005,pvprov01 WHERE pvmg0002.f8=pvmg0001.f1 AND pvmg0002.f2=pvprov01.f1 AND pvmg0001.f12=pvmg0005.f1 AND pvmg0001.f7 AND pvmg0001.f3=$d8 AND pvmg0002.f3='$d9' AND pvmg0002.f2=$d10 ORDER BY pvmg0002.f8";
				}
				$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
				$rows = pg_num_rows($result);
				if($rows==0)
				{
					impdat("NO HAY NINGUN RESULTADO EN SU CONSULTA",5,1);
				}else{
					impdat("CONSULTA MERCANCIA GUARDADA REFERENCIA ".$d9,5,1);
				?>
				<TABLE WIDTH=95% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
					<TR VALIGN=TOP bgcolor=#91cfff>
						<TH WIDTH=5% ALIGN=CENTER>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							Alm
							</FONT></FONT></FONT>
						</TH>
						<TH WIDTH=6% ALIGN=CENTER>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							NCaj
							</FONT></FONT></FONT>
						</TH>
						<TH WIDTH=5% ALIGN=CENTER>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							Sec
							</FONT></FONT></FONT>
						</TH>
						<TH WIDTH=6% ALIGN=CENTER>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							Cd.Prov
							</FONT></FONT></FONT>
						</TH>
						<TH WIDTH=23% ALIGN=CENTER>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							Proveedor
							</FONT></FONT></FONT>
						</TH>
						<TH WIDTH=12% ALIGN=CENTER>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							FecEnv
							</FONT></FONT></FONT>
						</TH>
						<TH WIDTH=23% ALIGN=CENTER>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							Descripcion
							</FONT></FONT></FONT>
						</TH>
						<TH WIDTH=5% ALIGN=CENTER>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							Talla
							</FONT></FONT></FONT>
						</TH>
						<TH WIDTH=5% ALIGN=CENTER>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							Cant
							</FONT></FONT></FONT>
						</TH>
						<TH WIDTH=10% ALIGN=CENTER>
							<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							Precio
							</FONT></FONT></FONT>
						</TH>
					</TR>
					<?
					$g=1;
					for($i=0;$i<$rows;$i++)
					{
						$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
						if($g==1)
						{
							echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
							$g=0;
						}
						else
						{
							echo "<TR VALIGN=TOP BGCOLOR=#D4D4D4>";
							$g=1;
						}
					?>
						<TD ALIGN=CENTER>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo $row['f11'];?>
							</FONT>
						</TD>
						<TD ALIGN=CENTER>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo $row['f8'];?>
							</FONT>
						</TD>
						<TD ALIGN=CENTER>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo $d8;?>
							</FONT>
						</TD>
						<TD ALIGN=CENTER>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo $row['f2'];?>
							</FONT>
						</TD>
						<TD ALIGN=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo substr($row['f9'],0,20);?>
							</FONT>
						</TD>
						<TD ALIGN=CENTER>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?
							if($row['f10']=="2000-01-01")
							{
								echo "-";
							}else{
								echo $mesm[substr($row['f10'],5,2)-1]."/".substr($row['f10'],8,2)."/".substr($row['f10'],0,4);
							}
							?>
							</FONT>
						</TD>
						<TD ALIGN=LEFT>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo substr($row['f4'],0,20);?>
							</FONT>
						</TD>
						<TD ALIGN=CENTER>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo $row['f7'];?>
							</FONT>
						</TD>
						<TD ALIGN=CENTER>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo $row['f5'];?>
							</FONT>
						</TD>
						<TD ALIGN=CENTER>
							<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							<?echo $row['f6'];?>
							</FONT>
						</TD>
					</TR>
					<?
					}
					?>
					</TABLE>
					<?
				}
			}else{
				impdat("NO DIGITO UN DATO VALIDO",5,0);
			}
			break;
	}
	$d0=$_GET["d0"];//BUSQUEDA ANTERIOR
	if($d0!="")
	{
		$dat=explode("*",$d0);
		echo "<h2><CENTER><a href=\"posxmgc2.php?sid=".$sid."&d1=".$dat[0]."&d2=".$dat[1]."&d3=".$dat[2]."&d4=".$dat[3]."&d5=".$dat[4]."&d6=".$dat[5]."&d11=".$dat[6]."\" >REGRESAR</a></CENTER></H2>";
	}
	?>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html');
?>
