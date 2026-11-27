<?php 

$GpsAuth = NULL;
include_once(getenv("INSIGHT_CONFIG"));
include_once($insight_phpInc_path . "/function.inc.php");
include_once($insight_phpInc_path . "/auth.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");

$FormName = _request_function('FormName');
$FieldName = _request_function('FieldName');
$Type = _request_function('Type');

//echo "<BR>FormName=".$FormName;
//echo "<BR>FieldName=".$FieldName;
//echo "<BR>Type=".$Type;



if($Type=='user') {
	$select_str="Attachment ";
	$where_str="Requester";
}	 
else if($Type=='verifier'){
	 $select_str="FunVeri_Attachment "; 
	 
	 //modified by karen 2005-05-23
	 //$where_str="VerifiedBy";
	 $where_str="(VerifiedBy='$PHP_AUTH_USER' OR VerifiedBy2='$PHP_AUTH_USER' OR VerifiedBy3='$PHP_AUTH_USER')";

	$SQL="SELECT CRRefNo, tblVendor.CoName, $select_str 
		FROM tblChqReq 
		LEFT JOIN tblVendor on tblVendor.ID=tblChqReq.Vendor
		WHERE $where_str and $select_str!=''
		ORDER by CRRefNo";
}
else if($Type=='finverifier') {
	$select_str="FinVeri_Attachment "; 
	$where_str="FinVerifiedBy";
}


//modified by karen 2005-05-23
if($Type!='verifier'){
	$SQL="SELECT CRRefNo, tblVendor.CoName, $select_str 
		FROM tblChqReq 
		LEFT JOIN tblVendor on tblVendor.ID=tblChqReq.Vendor
		WHERE $where_str='$PHP_AUTH_USER' and $select_str!=''
		ORDER by CRRefNo";
}//end if


//echo $SQL;
$res=mysqli_query($insightDBLink,$SQL);
while($row=mysqli_fetch_object($res)){
      $StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
      if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }

      $CRRef[] = $row->CRRefNo;
      $Vendor[] = $row->CoName;
      if($Type=='user'){
      		$FileName[] = $row->Attachment;
      }else if($Type=='verifier'){
      		$FileName[] = $row->FunVeri_Attachment;
      }else if($Type=='finverifier'){
      		$FileName[] = $row->FinVeri_Attachment;
      }
      
} //end while




  
?>


<HTML>
<meta http-equiv='content-type' content='text/html;charset=BIG5'>
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<BODY BGCOLOR=#ffffff TOPMARGIN=0 LEFTMARGIN=0 MARGINWIDTH=0 MARGINHEIGHT=0>

<script>

function setword(a){
  
  opener.document.<?php  echo $FormName ?>.<?php  echo $FieldName ?>.value = a;
 
  
  window.close();
}

</script>

<form name="Staff">

	<table border=0 width=500 cellpadding=0 cellspacing=0 align="center">
  	<TR>
  	    <TD colspan="3">Search Existing Attachment</TD>
  	</TR>
  	<TR class="CalendarTH">
  	    <TD  >CR Ref</TD><td>Vendor</td><td>Attachment</td>
  	</TR>
  	<?php 
  	$length=sizeof($CRRef);
  	for($i=0;$i<sizeof($CRRef);$i++){
  	    if(($i%2)==0){
      		echo "<TR Class='TOdd'>";
    	    } else{
     		echo "<TR Class='TEven'>";
    	    }
    
  	    echo "<td>$CRRef[$i]</td>";
  	    echo "<td>$Vendor[$i]</td>";
  	    echo "<TD height=20><a href=\"javascript:setword('$FileName[$i]')\">".$FileName[$i]."</A></TD>";
  	    echo "</TR>";
  	 }//end for

  	?>
  	<TR>
  	    <TD colspan="2"><b>Total record : <?php echo $length?></b></TD>
  	</TR>
  	</table>



</form>

</BODY></HTML>
