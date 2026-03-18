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
$t="CONSULTA DE BONOS DE CAMBIO DE MERCANCIA";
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
		  $d2=($_POST["d2"]=="")?$_GET["d2"]:$_POST["d2"];//DESDE BONO
		  $d3=($_POST["d3"]=="")?$_GET["d3"]:$_POST["d3"];//HASTA BONO
		  $d4=($_POST["d4"]=="")?$_GET["d4"]:$_POST["d4"];//TODOS - SOLO HOY
		  $d5=($_POST["d5"]=="")?$_GET["d5"]:$_POST["d5"];//DIA
		  $d6=($_POST["d6"]=="")?$_GET["d6"]:$_POST["d6"];//MES
		  $d7=($_POST["d7"]=="")?$_GET["d7"]:$_POST["d7"];//ANO
		  if($d4==1)//TODOS
		  {
		    $tm="";
		    $fec=$d5."-".$d6."-".$d7;
		    $tm.=(($d5!=0) and ($d6!=0) and ($d7!=0))?" AND f3='$fec'":"";
		    $tm.=(($d2!="") and (is_numeric($d2)) and ($d3!="") and (is_numeric($d3)))?" AND f1 BETWEEN $d2 AND $d3":"";
		    $query = "SELECT * FROM pvvncm01 WHERE f1>0 $tm ORDER BY f1";
		  }else{//SOLO HOY
		    $fec=date("Y-m-d",time());
		    $tm="";
		    $tm.=(($d2!="") and (is_numeric($d2)) and ($d3!="") and (is_numeric($d3)))?" AND f1 BETWEEN $d2 AND $d3":"";
		    $query = "SELECT * FROM pvvncm01 WHERE f3='$fec' $tm ORDER BY f1";
		  }
		  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados $query");
		  $rows = pg_num_rows($result);
		  if($rows==0)
		  {
		    impdat("NO HAY NINGUN RESULTADO EN SU CONSULTA",5,1);
		  }else{
		    impdat($t,5,1);
		    impdat("Total Bonos en esta consulta : ".$rows,4,0);
		    ?>
		    <TABLE WIDTH=95% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			    <TR VALIGN=TOP>
				    <TD WITDH=100% COLSPAN=2>
					    <TABLE WIDTH=60% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						    <TR VALIGN=TOP bgcolor=#91cfff>
							    <TH WIDTH=10% ALIGN=CENTER>
								    <FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								    No.Bono
								    </FONT></FONT></FONT>
							    </TH>
							    <TH WIDTH=15% ALIGN=CENTER>
								    <FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								    Fecha
								    </FONT></FONT></FONT>
							    </TH>
							    <TH WIDTH=15% ALIGN=CENTER>
								    <FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								    Valor
								    </FONT></FONT></FONT>
							    </TH>
							    <TH WIDTH=20% ALIGN=CENTER>
								    <FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								    No Fact
								    </FONT></FONT></FONT>
							    </TH>
							    <TH WIDTH=20% ALIGN=CENTER>
								    <FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								    Fecha Compra
								    </FONT></FONT></FONT>
							    </TH>
							    <TH WIDTH=10% ALIGN=CENTER>
								    <FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								    Alm Compra
								    </FONT></FONT></FONT>
							    </TH>
							    <TH WIDTH=10% ALIGN=CENTER>
								    <FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								    </FONT></FONT></FONT>
							    </TH>
						    </TR>
					    <?
					    $g=1;
					    for($i=0;$i<$rows;$i++)
					    {
					      $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
					      $tm1=(($row['f3']==date("Y-m-d",time()))and($row['f7']=='t'))?"<A HREF=\"posxmgcmb2.php?sid=".$sid."&d1=".$row['f1']."\" TARGET=\"central\"><IMG SRC=\"imagenes/editdelete.png\" WIDTH=16 HEIGHT=16 BORDER=0></A>":"";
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
							      <?echo "<a href=\"posxmgcmc2.php?sid=".$sid."&d1=2&d8=".$row['f1']."\" >".$row['f1']."</a>";?>
							      </FONT>
						      </TD>
						      <TD ALIGN=CENTER>
							      <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							      <?echo $mesm[substr($row['f3'],5,2)-1]."/".substr($row['f3'],8,2)."/".substr($row['f3'],0,4);?>
							      </FONT>
						      </TD>
						      <TD ALIGN=RIGHT>
							      <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							      <?echo number_format($row['f7'],0,',','.');?>
							      </FONT>
						      </TD>
						      <TD ALIGN=CENTER>
							      <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							      <?echo $row['f4'];?>
							      </FONT>
						      </TD>
						      <TD ALIGN=CENTER>
							      <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							      <?
							      echo $mesm[substr($row['f5'],5,2)-1]."/".substr($row['f5'],8,2)."/".substr($row['f5'],0,4);
							      ?>
							      </FONT>
						      </TD>
						      <TD ALIGN=CENTER>
							      <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							      <?echo $row['f6'];?>
							      </FONT>
						      </TD>
						      <TD ALIGN=CENTER>
							      <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							      <?echo $tm1;?>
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
			$d8=($_POST["d8"]=="")?$_GET["d8"]:$_POST["d8"];//BONO NO.
			$query = "SELECT * FROM pvvncm01 WHERE f1=$d8";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
			$rows = pg_num_rows($result);
			if($rows==0)
			{
				impdat("NO HAY NINGUN RESULTADO EN SU CONSULTA",5,1);
			}else{
				$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
				$id=$row['f1'];
				impdat($t,5,1);
				?>
				<TABLE WIDTH=50% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
					<TR VALIGN=CENTER>
						<TD WIDTH=100% COLSPAN=2>
							<P ALIGN=CENTER><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<B>BONO No.    </B><?echo $id?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=30%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<B>FECHA      </B>
							</FONT></FONT></FONT>
							</P>
						</TD>
						<TD WIDTH=70%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<?echo $mesm[substr($row['f3'],5,2)-1]."/".substr($row['f3'],8,2)."/".substr($row['f3'],0,4);?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=30%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<B>No Fact  </B>
							</FONT></FONT></FONT>
							</P>
						</TD>
						<TD WIDTH=70%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<?echo $row['f4']?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=30%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<B>FECHA COMPRA     </B>
							</FONT></FONT></FONT>
							</P>
						</TD>
						<TD WIDTH=70%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<?echo $mesm[substr($row['f5'],5,2)-1]."/".substr($row['f5'],8,2)."/".substr($row['f5'],0,4);?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=30%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<B>ALMACEN COMPRA</B>
							</FONT></FONT></FONT>
							</P>
						</TD>
						<TD WIDTH=70%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<?echo $row['f6']?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=30%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<B>VALOR TOTAL BONO  </B>
							</FONT></FONT></FONT>
							</P>
						</TD>
						<TD WIDTH=70%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<?echo number_format($row['f7'],0,',','.')?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
				</TABLE>
				<BR>
				<?
				$query = "SELECT t1.*,t2.f3 as prod FROM pvvncm02 as t1, pvprsc01 as t2 WHERE t1.f1=$id and t1.f6=t2.f2 and t1.f4=t2.f1 ORDER BY f1,f2";
				$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
				$rows = pg_num_rows($result);
				if($rows!=0)
				{
					$vtot=0;
					impdat2("CONTENIDO DEL BONO",4,0);
					?>
					<TABLE WIDTH=50% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=TOP bgcolor=#decbad>
							<TH WIDTH=5% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								No
								</FONT>
							</TH>
							<TH WIDTH=10% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								VEND
								</FONT>
							</TH>
							<TH WIDTH=10% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								SECC
								</FONT>
							</TH>
							<TH WIDTH=10% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								CANT
								</FONT>
							</TH>
							<TH WIDTH=19% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								PRODUCTO
								</FONT>
							</TH>
							<TH WIDTH=23% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								V. UNITARIO
								</FONT>
							</TH>
							<TH WIDTH=23% align=CENTER>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								V. TOTAL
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
							<TD align=CENTER>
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
								<?echo $row['prod'];?>
								</FONT></P>
							</TD>
							<TD align=RIGHT>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								<?echo number_format($row['f7'],0,',','.');?>
								</FONT>
							</TD>
							<TD align=RIGHT>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
								<?echo number_format($row['f8'],0,',','.');?>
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
	}
	?>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html');
?>
