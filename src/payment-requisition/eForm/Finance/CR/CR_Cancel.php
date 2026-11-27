<?php 
	// hold by kit chu 2011-03-26
  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");

$ID = _request_function('ID');
$RefNo = _request_function('RefNo');

  $SQL="UPDATE tblChqReq
    SET FormStatus='C'
    WHERE ID='$ID'";
  $result=mysqli_query($insightDBLink,$SQL);
  
  $SQL="SELECT CRRefNo FROM tblChqReq
    WHERE ID='$ID'";
  $result=mysqli_query($insightDBLink,$SQL);
  $refrow=mysqli_fetch_object($result);
 
?>



<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">
<script>
function exitbtn(){ 
  opener.history.go(0);
  window.close();
}
</script>


<TITLE>Cheque Requisition</TITLE>	
</HEAD>
	
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" 
ALINK="#336699" >

<CENTER>
<p>&nbsp</p>
<p>&nbsp</p>
<font><img src='<?php echo $insight_root?>/okay-icon.gif'>Your application with reference number </font>
<font color="red"><?php  echo $refrow->CRRefNo; ?></font>
<font> has been cancelled!!</font><p>
<?php  //button(exitbtn); ?>
<input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>
</CENTER>
</BODY>
</HTML>
