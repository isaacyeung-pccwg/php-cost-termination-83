<?php 
	// hold by kit chu 2011-03-22
  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");

$Submit = _request_function('Submit');
$InvoiceNo = _request_function('InvoiceNo');
$Vendor = _request_function('Vendor');
$VendorList = _request_function('VendorList');
$DupInvoice = _request_function('DupInvoice');
$CRID = _request_function('CRID');

	if ($Submit && $InvoiceNo) {
		
		$newVendor=0;
		
		$InvoiceNo=trim($InvoiceNo);
		
		$Vendor=trim($Vendor);
		
		if($VendorList){
			$sql_str=" and Vendor='$VendorList' ";
		} else if ($Vendor){
			//Get Vendor ID from tblVendor
			$SQL="SELECT ID from tblVendor where CoName='$Vendor'";
			$v_res=mysqli_query($insightDBLink,$SQL);
			$v_row=mysqli_fetch_object($v_res);
			if($v_row->ID) $sql_str=" and Vendor='$v_row->ID' ";
			else {
				$sql_str="";
				$newVendor=1;
				$DupInvoice=0;
			}
			
		} else{
			//new vendor, so should not have duplicate invoice
			$sql_str="";
			$newVendor=1;
			$DupInvoice=0;
		}//end if-else
		
		if(!$newVendor){
			$SQL = "SELECT count(*) as Num FROM tblChqReq 
				WHERE InvoiceNo='$InvoiceNo' 
				$sql_str
				and FormStatus not in ('C','D')";
		
			if($CRID) $SQL.=" and ID!='$CRID'";
		
			$res = mysqli_query($insightDBLink,$SQL);
			$row = mysqli_fetch_object($res);
			if($row->Num) $DupInvoice=1;
			else $DupInvoice=0;
		}//end if
	}//end if
?>

<html>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">
</HEAD>
<body bgcolor=#E0E0E0 leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<form name='ChkInvoice' action='ChkInvoice.php' method='get'>
<input type='hidden' name='InvoiceNo'>
<input type='hidden' name='Submit'>
<input type='hidden' name='CRID'>
<input type='hidden' name='DupInvoice' value='<?php  echo $DupInvoice; ?>'>
<input type='hidden' name='Vendor'>
<input type='hidden' name='VendorList'>

</form>
<script>
<!--
<?php 
	if ($Submit){
		if($DupInvoice) {
			echo "alert('Invoice duplicate! Please input again!');";
			echo "parent.document.FrmCRApp.DupInvoice_Result.value='';";
			echo "parent.document.FrmCRApp.InvoiceNo.value='';";
		}else {
			echo "parent.document.FrmCRApp.DupInvoice_Result.value='Invoice checked';";
		}//end if-else
	}
	
	
?>
//-->
</script>
</body>
</html>
