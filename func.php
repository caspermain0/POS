<?
//include('../../users.php');
include('.users.php');
include('emuhash_functions.php');
$pass="3107777";
$hdb ="localhost";
$dbn ="pos";

function userpc($alm)
{
	$alm = ($alm<10)?"0".$alm:$alm;
	$h="on".$alm."00";
	return $h;
}
function num($c)
{
	$a=strpos($c,'.');
	if($a==TRUE)
	{
		$c2=substr($c,0,$a);
		$dec=substr($c,$a);
	}
	else
	{
		$c2=$c;
	}
	$l=strlen($c2);
	if($l>3)
	{
		$q=$l%3;
		$in=substr($c2,0,$q);
		$c2=substr($c2,$q);
		$d=$l/3;
		$a=strpos($d,'.');
		if($a==TRUE)
		{
			$f=substr($d,0,$a);
			$d=$f;
		}
		for ($i=0; $i<$d; $i++)
		{
			if($i!=0)
			{
				$cen.=",";
			}
			$cen.=substr($c2,0,3);
			$c2=substr($c2,3);
		}
		$n=$in.",".$cen;
	}
	else
	{
		$n=$c2;
	}
	$nf=$n.$dec;
	return $nf;
}
function vinculos($t)
{
?>
<HTML>
  <HEAD>
  <TITLE><?echo $t;?></TITLE>
<?
}
function errdat($t)
{
?>
<P ALIGN=CENTER><FONT COLOR="BLUE"><FONT FACE="LucidabRIGHT, serif"><FONT SIZE=5>NO INGRESO
<?
	echo $t;
?>
<br />
<br />
</FONT></FONT></FONT></P>
<?
}
function impdat($t,$f,$u)
{
?>
<TABLE BORDER="0" WIDTH="500" align=center>
<tr><td>
<BLOCKQUOTE>
<P align=center>
<FONT COLOR="GREY"><FONT FACE="LucidabRIGHT, serif">
<?
	$h="<FONT size=".$f.">";
	print $h;
	if($u==1)
	{
		echo "<U>";
		print $t;
		echo "</U>";
	}
	else
	{
		print $t;
	}

?>
</FONT></FONT></FONT></P>
</BLOCKQUOTE>
</td></TR>
</TABLE>
<?
}
function impdat2($t,$f,$u)
{
?>
<TABLE BORDER="0" WIDTH="400" align=center>
<tr><td>
<BLOCKQUOTE>
<P align=center>
<FONT COLOR="GREY"><FONT FACE="LucidabRIGHT, serif">
<?
	$h="<FONT size=".$f.">";
	print $h;
	if($u==1)
	{
		echo "<U>";
		print $t;
		echo "</U>";
	}
	else
	{
		print $t;
	}

?>
</FONT></FONT></FONT></P>
</BLOCKQUOTE>
</td></TR>
</TABLE>
<?
}
function impdat3($t,$f,$u)
{
?>
<TABLE BORDER="0" WIDTH="800" align=center>
<tr><td>
<BLOCKQUOTE>
<P align=center>
<FONT COLOR="GREY"><FONT FACE="LucidabRIGHT, serif">
<?
	$h="<FONT size=".$f.">";
	print $h;
	if($u==1)
	{
		echo "<U>";
		print $t;
		echo "</U>";
	}
	else
	{
		print $t;
	}

?>
</FONT></FONT></FONT></P>
</BLOCKQUOTE>
</td></TR>
</TABLE>
<?
}
function user($t)
{
	$h="h";
	if($t!="")
	{
		switch($t)
		{
			case 1:
				$h="aa01";
				break;
			case 12:
				$h="aa01";
				break;
			case 13:
				$h="aa01";
				break;
			case 14:
				$h="aa01";
				break;
			case 15:
				$h="aa01";
				break;
			case 17:
				$h="aa01";
				break;
			case 25:
				$h="aa01";
				break;
			case 27:
				$h="aa01";
				break;
			case 28:
				$h="aa01";
				break;
			case 32:
				$h="aa01";
				break;
			case 52:
				$h="aa01";
				break;
		}
	}
	return $h;
}
function acceso($a,$b,$connection)
{
	$h=0;
	switch($a)
	{
		case 1:
			$h="2";
			break;
		case 12:
			$h="4";
			break;
		case 13:
			$h="1";
			break;
		case 14:
			$h="1";
			break;
		case 15:
			$h="1";
			break;
		case 17:
			$h="4";
			break;
		case 25:
			$h="4";
			break;
		case 27:
			$h="1";
			break;
		case 28:
			$h="3";
			break;
		case 32:
			$h="1";
			break;
		case 52:
			$h="4";
			break;
		
	}
	$query = "SELECT * FROM pvct0004 WHERE f1=$b AND f2=$h";
	$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
	$rows = pg_num_rows($result);
	if($rows==0)
	{
		return FALSE;
	}
	else
	{
		return TRUE;
	}
}
function almacen($connection)
{
	$query = "SELECT f1 FROM pvct0000";
	$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
	$row=pg_fetch_array($result, 0, PGSQL_ASSOC);
	$alm=$row['f1'];
	return $alm;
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
function files($connection,$ldaprdn,$ldappass)
{
	$ldapconn = ldap_connect("localhost");
	
	$ldapbind = ldap_bind($ldapconn, $ldaprdn, $ldappass);
	$ldapbase = "ou=Empleados,dc=almacenesonly,dc=com";
	$justthese = array("sn", "cn", "postalCode","userPassword","employeeType");
	$search=ldap_search($ldapconn, $ldapbase,"(postalCode=*)",$justthese);	
	$info = ldap_get_entries($ldapconn, $search);
	$count=$info["count"];
	/*
	$ii=0;
	for ($i=0; $ii<$info[$i]["count"]; $ii++){
		$data = $info[$i][$ii];
		echo $data.":&nbsp;&nbsp;".$info[$i][$data][0]."<br>";
	}
	*/
	
	$query = "SELECT * FROM fijos ORDER BY f1";
	$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
	$rows = pg_num_rows($result);
	for($i=0;$i<$rows;$i++)
	{
		$row = pg_fetch_array($result,$i , PGSQL_ASSOC);
		$cod=$row['f1'];
		$nom[$cod]=$row['f2'];
		$ape[$cod]=$row['f3'];
		$cco[$cod]=$row['f4'];
		$pas[$cod]="ONLY";
		$car[$cod]=$row['f6'];
		$act[$cod]="n";
	}
	$max = $cod;
	
	$query = "SELECT * FROM pvct0000";
	$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	$alm = $row['f1'];
	
	$query = "SELECT * FROM pvpr0004 ORDER BY f1";
	$result = pg_query($connection, $query) or die("Error in query: $query." . pg_last_error($connection));
	$rows = pg_num_rows($result);
	for($i=0;$i<$rows;$i++)
	{
		$row = pg_fetch_array($result,$i , PGSQL_ASSOC);
		$cod=$row['f1']+6000;
		$tmp = explode(" ",$row['f2']);
		$nom[$cod]=(count($tmp)==4)?$tmp[0]." ".$tmp[1]:$tmp[0];
		$ape[$cod]=(count($tmp)==4)?$tmp[2]." ".$tmp[3]:$tmp[1]." ".$tmp[2];
		$cco[$cod]=$alm;
		$pas[$cod]="ONLY";
		$car[$cod]=0;
		$act[$cod]="n";
	}
	
	


	$bat="rm /srv/www/htdocs/pos/archivos/personal";
	exec($bat);
	$j=1;
	for($i=0;$i<$count;$i++)
	{
		$cod = $info[$i]["postalcode"][0];
		$pas[$cod] = $info[$i]["userpassword"][0];
		$act[$cod] = ($info[$i]["employeetype"][0]=="y")?"y":$act[$cod];
		
	}
	
	$h = fopen ('archivos/personal',"w");
        fclose($h);

	for($j=1;$j<=$max;$j++)
	{
		$tmp=$j.",".$nom[$j].",".$ape[$j].",".$cco[$j].",".$pas[$j].",".$car[$j].",".$act[$j].",\n";
		$h = fopen ('archivos/personal',"a");
		fwrite($h,$tmp);
		fclose($h);
	}
	
}
function ssha_password($password_clear)
{
	mt_srand( (double) microtime() * 1000000 );
	$salt = mhash_keygen_s2k( MHASH_SHA1, $password_clear, substr( pack( "h*", md5( mt_rand() ) ), 0, 8 ), 4 );
	$new_value = "{SSHA}".base64_encode( mhash( MHASH_SHA1, $password_clear.$salt ).$salt );
	return $new_value;
}
function password_check( $cryptedpassword, $plainpassword )
{
    //echo "password_check( $cryptedpassword, $plainpassword )\n";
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
