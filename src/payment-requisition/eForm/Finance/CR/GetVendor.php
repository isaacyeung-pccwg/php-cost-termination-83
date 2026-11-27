<?php 

$GpsAuth = NULL;
include_once(getenv("INSIGHT_CONFIG"));
include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");

//echo "<BR>FormName=".$FormName;
//echo "<BR>FieldName=".$FieldName;

$FormName = _request_function('FormName');
$FieldName = _request_function('FieldName');
$ID = _request_function('ID');

$SQL="SELECT ID, CoName 
	FROM tblVendor
	ORDER by CoName";

//echo $SQL;
$Vendor_ID = [];
$Vendor = [];

$res=mysqli_query($insightDBLink,$SQL);
while($row=mysqli_fetch_object($res)){
      
      $Vendor_ID[] = $row->ID;
      $Vendor[] = $row->CoName;
     
} //end while




  
?>


<HTML>
<meta http-equiv='content-type' content='text/html;charset=BIG5'>
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<BODY BGCOLOR=#ffffff TOPMARGIN=0 LEFTMARGIN=0 MARGINWIDTH=0 MARGINHEIGHT=0>

<script>

function setword(a,b){
  
  opener.document.<?php  echo $FormName ?>.<?php  echo $FieldName ?>.value = a;
 opener.document.<?php  echo $FormName ?>.<?php  echo $ID ?>.value = b;
 
  
  window.close();
}

</script>

<form name="Staff">

	<table border=0 width=500 cellpadding=0 cellspacing=0 align="center">
  	<TR>
  	    <TD colspan="2">Search Vendor</TD>
  	</TR>
	<!-- amita add task-eForm-payment-requisition-vendor-A-Z-link jan-11-->
	<tr><td colspan=3>&nbsp;</td></tr>
    <tr><td colspan=3><?php  href_index(); ?></td></tr>
    <tr><td colspan=3>&nbsp;</td></tr>
	<!--amita end task-eForm-payment-requisition-vendor-A-Z-link jan-11-->
  	<TR class="CalendarTH">
  	    <TD>ID</TD><td>Vendor</td>
  	</TR>
  	<?php 
  	$length=sizeof($Vendor_ID);
  	for($i=0;$i<sizeof($Vendor_ID);$i++){

		 //amita add task-eForm-payment-requisition-vendor-A-Z-link jan-11 
        if ($i > 0) {
            $pre_chr = strtoupper(substr((string) $Vendor[$i - 1], 0, 1));
        } else {
            $pre_chr = '';
        }
        $chr = strtoupper(substr((string) $Vendor[$i], 0, 1));
    	//amita end task-eForm-payment-requisition-vendor-A-Z-link jan-11

  	    if(($i%2)==0){
  	      echo "<TR bgcolor=#FFFFCC>";
  	    }
  	    else{
  	     echo "<TR bgcolor=#FFFFAA>";
  	    }
        echo "<td>$Vendor_ID[$i]</td>";
  	    echo "<TD height=20>";

		//amita add task-eForm-payment-requisition-vendor-A-Z-link jan-11 
		if ( ($pre_chr!=$chr) && (ord($chr)>=65 && ord($chr)<=90) || (ord($chr)>=97 && ord($chr)<=122) ) {echo "<A NAME='".$chr."'></A>";}
		//amita end task-eForm-payment-requisition-vendor-A-Z-link jan-11 

		//=================================
		//modified by karen 2005-03-09
		$tmp_vendor=str_replace("'","\'",$Vendor[$i]);
		//=================================
		
		echo "<a href=\"javascript:setword('$tmp_vendor','$Vendor_ID[$i]')\">".$Vendor[$i]."</A></TD>";
  	    echo "</TR>";
  	 }//end for

  	?>
  	<TR>
  	    <TD colspan="2"><b>Total record : <?php echo $length?></b></TD>
  	</TR>
  	</table>



</form>

</BODY></HTML>
