<?
include('func.php');
include ('genct001.php');
$sid=$_GET["sid"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$d1=$_POST["d1"];
$t="ANULAR BONO DE CAMBIO DE MERCANCIA";
vinculos($t);
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
if(!$connection)
{
?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	if (!$connection1)
	{
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<BR>
		<?
		impdat("NO HAY CONEXION A LA BASE DE DATOS DE LA OFICINA. POR FAVOR REINICIE LA VPN, CIERRE SESIÓN Y VUELVA A INGRESAR ANTES DE GRABAR EL BONO",5,1);
	}
  $d1=($_POST["d1"]=="")?$_GET["d1"]:$_POST["d1"];//BONO NO.
  $query = "SELECT * from pvct0002 where f1=current_date;";
  $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
  $row = pg_fetch_array($result, 0, PGSQL_ASSOC);
  if($row['f3']=='2000-01-01')
  {
    if(is_numeric($d1))
    {
	    $query = "SELECT * FROM pvvncm01 WHERE f1=$d1 AND f3=current_date AND f11;";
	    $result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
	    $rows = pg_num_rows($result);
	    if($rows!=0)
	    {
	      $row = pg_fetch_array($result, 0, PGSQL_ASSOC);
		    $tmp1="<FORM ACTION=\"posxmgcmb3.php?sid=".$sid."\" method=\"POST\">";
		    print $tmp1;
		    impdat("ESTA SEGURO QUE DESEA ANULAR EL BONO No. ".$d1." POR UN VALOR DE $".number_format($row['f7'],0,',','.')." ?",5,0);
		    impdat("UNA VEZ LA ANULE NO PODRA REVERSARLO",3,0);
		    $tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
		    print $tmp1;
		    ?>
		    <P ALIGN=CENTER>
		    <INPUT TYPE="submit" name="b1" value="ACEPTAR">
		    <INPUT TYPE="submit" name="b1" value="CANCELAR">
		    </P>
		    </FORM>
		    <?
	    }else{
		    impdat("ESTE BONO NO ESTA TERMINADO, NO EXISTE O NO ES DE HOY",5,0);
	    }
    }
  }else{
	  impdat("YA ENVIO LA INFORMACION DE HOY Y NO PUEDE ANULAR BONOS",5,1);
  }
  pg_close($connection);
}
include('footer.html');
?>
