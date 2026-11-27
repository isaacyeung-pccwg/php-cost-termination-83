<?php  #fileholder JM Task 33710 June 2016
header("Content-type:TEXT/HTML;charset=UTF-8");
include_once(getenv("INSIGHT_CONFIG"));
include_once($insight_phpInc_path . "/auth.inc.php");
include_once 'functions.php';

$ID = $_GET["ID"] ?? $_POST["ID"] ?? "";
$action = $_GET["action"] ?? $_POST["action"] ?? "";
$PeriodFrom = $_GET["PeriodFrom"] ?? $_POST["PeriodFrom"] ?? "";
$PeriodTo = $_GET["PeriodTo"] ?? $_POST["PeriodTo"] ?? "";

function cpyIS($cpy_id, $action_user,$PeriodFrom=NULL,$PeriodTo=NULL) {
global $insightDBLink;
	$date_time = date("Y-m-d H:i:s", time());
	
 	// tblISInvoice
	$sql = "INSERT INTO tblISInvoice (
			SignedCo, VendorCode, PaymentTerm, Currency, InvoiceAmount, InvoiceStatus, InvCurrentStep, NextPaymentSeq, CreateUser, CreateDate, LastUpdUser, LastUpdDate, PaytoCode, PaymentCode, ChargeCompName, NettingFlag) 
		SELECT 
			IF(RC.ActivePay=1,SignedCo,NULL), VendorCode, PaymentTerm, Currency, InvoiceAmount, 'Saved', 1, 1, '$action_user', '$date_time', '$action_user', '$date_time', PaytoCode, PaymentCode, ChargeCompName, NettingFlag
		FROM tblISInvoice I LEFT OUTER JOIN tblRegisteredCo RC ON RC.ID = SignedCo
		WHERE I.ID = $cpy_id";
	mysqli_query($insightDBLink,$sql);
	$new_id = mysqli_insert_id($insightDBLink);

	// tblPCActFlow
	$sql = "INSERT INTO tblPCActFlow (LevelInd, ReferenceID, Sequence, Role, ActionUser, StatusName) 
		SELECT LevelInd, $new_id, AF.Sequence, AF.Role, IF(DateQuit IS NULL,IF(SG.LoginName IS NOT NULL,ActionUser,''),''), StatusName 
		FROM tblPCActFlow AF LEFT OUTER JOIN tblStaffInfo SI ON ActionUser = SI.LoginName
		LEFT OUTER JOIN tblGenericCode GC ON AF.Sequence = GC.Sequence AND CodeCat = 'Role' AND CodeType = 'ISStatus'
		LEFT OUTER JOIN tblStaffGps SG ON SG.LoginName = ActionUser AND SG.GroupID = GC.CodeValue
		WHERE LevelInd = 'IS' AND ReferenceID = $cpy_id";
	mysqli_query($insightDBLink,$sql);
	
	#JM Task 33710 Amend the Creator as the copier name after copy the IS
	 $sql = "UPDATE tblPCActFlow SET ActionUser='{$action_user}' WHERE LevelInd ='IS' AND Sequence=1 AND ReferenceID ='{$new_id}'";
	mysqli_query($insightDBLink,$sql);
	
	$old_ln_ids = getInvLineId($cpy_id);
	
	
	
	$PeriodValue = '';
	$periodsql = '';
	if($PeriodFrom!=NULL && $PeriodTo!=NULL){
		$periodsql = ',PeriodFrom , PeriodTo';
		$PeriodValue = ", '$PeriodFrom', '$PeriodTo'";
	}
	if (is_array($old_ln_ids) || is_object($old_ln_ids)){
		foreach ($old_ln_ids as $old_ln_id) {
			// tblISInvLine
			$sql = "INSERT INTO tblISInvLine (
					InvoiceID, InvoiceLine, Description, ChargeQty, VendorRef, PONum, InvAmount, CurrentStep, NettingFlag, CreateUser, CreateDate, LastUpdUser, LastUpdDate, TaxFlag, TaxCode, RecordType, GLCode $periodsql) 
				SELECT 
					$new_id, InvoiceLine, Description, ChargeQty, VendorRef, PONum, InvAmount, 1, NettingFlag, '$action_user', '$date_time', '$action_user', '$date_time', TaxFlag, TaxCode, RecordType, GLCode $PeriodValue
				FROM tblISInvLine
				WHERE ID = $old_ln_id";
			mysqli_query($insightDBLink,$sql);
			$new_ln_id = mysqli_insert_id($insightDBLink);
			
			$old_m_ci_ids = getMatchCIId($old_ln_id);
		if (is_array($old_m_ci_ids) || is_object($old_m_ci_ids)){
			foreach ($old_m_ci_ids as $old_m_ci_id) {
				// tblISMatchCI
				$sql = "INSERT INTO tblISMatchCI (
						InvLineID, CostItemID, GLCode, CreateUser, CreateDate, LastUpdUser, LastUpdDate, OriginalInvLineID, OriginalInvoiceID) 
					SELECT 
						$new_ln_id, CostItemID, GLCode, '$action_user', '$date_time', '$action_user', '$date_time', OriginalInvLineID, OriginalInvoiceID
					FROM tblISMatchCI
					WHERE ID = $old_m_ci_id";
				mysqli_query($insightDBLink,$sql); 
				/*$new_m_ci_id = mysqli_insert_id($insightDBLink);
				
				// tblISMatchReceipt
				$sql = "INSERT INTO tblISMatchReceipt (
					CIMatchID, ReceiptID, MatchQty, CreateUser, CreateDate, LastUpdUser, LastUpdDate)
				SELECT 
					$new_m_ci_id, ReceiptID, 0, '$action_user', '$date_time', '$action_user', '$date_time'
				FROM tblISMatchReceipt
				WHERE CIMatchID = $old_m_ci_id";
				mysqli_query($insightDBLink,$sql); */
			}
		}
}
}
 	return $new_id;
}

function getInvLineId($inv_id) {
global $insightDBLink;
	$sql = "SELECT ID FROM tblISInvLine WHERE InvoiceID = $inv_id";
	$ids = [];
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		while ($value = mysqli_fetch_array($query)) {
			$ids[] = $value["ID"];	
		}
		return $ids;
	} else {
		return false;
	}
}

function getMatchCIId($line_id) {
	global $insightDBLink;
	$ids = [];
	//$sql = "SELECT ID FROM tblISMatchCI WHERE InvLineID = $line_id";
	$sql = "SELECT ID FROM tblISMatchCI WHERE CostItemID>0 AND Amount>0 AND InvLineID = $line_id";
	$query = mysqli_query($insightDBLink,$sql);
	if ($query) {
		while ($value = mysqli_fetch_array($query)) {
			$ids[] = $value["ID"];	
		}
		return $ids;
	} else {
		return false;
	}
}

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
		<html xmlns="http://www.w3.org/1999/xhtml">
		<head>	
		<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
		<link rel="stylesheet" type="text/css" href="<?php echo $insight_root?>/mainStyle.css">
		<style type="text/css">
		select
		{
		width:60px;
		}
		</style>
		<script type="text/javascript" src="date_input.js" ></script>
		<title></title>
		<script type="text/javascript">
			function ConfirmCopy(){
				var CopyPeriod = document.getElementById('CopyPeriod').checked;				
				if(CopyPeriod){
					var PeriodFrom = getDataInputValue('PeriodFrom');
					var PeriodTo = getDataInputValue('PeriodTo');
					if (PeriodFrom=='' || PeriodTo==''){
						alert('Please select Period From / Period To!');
						return false;
					}
					if (PeriodFrom>PeriodTo){
						alert('Period From > Period To, please select the date again!');
						return false;
					}
					window.location='?ID=<?php echo $ID?>&action=copy&PeriodFrom='+PeriodFrom+'&PeriodTo='+PeriodTo+'';
				} else {
					window.location='?ID=<?php echo $ID?>&action=copy';
				}
			}
			function ClickEdit(){
				var CopyPeriod = document.getElementById('CopyPeriod').checked;
				element1 = document.getElementById('peroid');
				if(CopyPeriod){					
					element1.style.display = 'block';
				} else {
					element1.style.display = 'none';
				}
			}
		</script>
		</head>
		<body>
		<center><p style="margin-top:15px">
<?php if ($action == "ConfirmCopy") { ?>
	Are you sure to copy Invoice Settlement <?php echo ISID($ID) ?>?</p>
	<p style="margin-top:15px"><input type="CHECKBOX" id="CopyPeriod" name="CopyPeriod" value="1" onClick="ClickEdit()" checked>Edit Period From/To</p>
	<div id="peroid"><p style="margin-top:15px;display:inline-block">Period From :
	<div id="PeriodFromDiv" style="display:inline-block"><script type="text/javascript">dateInput('PeriodFromDiv', 'PeriodFrom:', '')</script></div>
	</p>
	<p style="margin-top:15px;display:inline-block">Period To :
	<div id="PeriodToDiv" style="display:inline-block"><script type="text/javascript">dateInput('PeriodToDiv', 'PeriodTo:', '')</script></div>
	</p></div>
	</p><p style="margin-top:15px">
	<input type="button" value="Confirm" onclick="ConfirmCopy()" />
<?php  } elseif ($action == "copy") { 
	$new_id = cpyIS($ID, $PHP_AUTH_USER,$PeriodFrom,$PeriodTo);
?>
		<img src="/okay-icon.gif" />New Invoice Settlement is copied sucessfully. Reference number is
		<a href="payment.php?id=<?php echo $new_id?>" target="blank" style="font-weight:bold"><?php echo ISID($new_id) ?></a>!!
		</p><p style="margin-top:15px">
<?php  } ?>
	<input type="button" value="Exit" onclick="javascript:window.close()" class="W100">			
	</p></center>
		</body>
		</html>
