<?php 

include_once(getenv("INSIGHT_CONFIG"));
include_once($insight_phpInc_path . "/auth.inc.php");
include_once("ImportInvoiceHandler.php");
use ImportInvoiceHandler;

$Act = $_GET["Act"] ?? $_POST["Act"] ?? "";
$textfield = $_GET["textfield"] ?? $_POST["textfield"] ?? "";
$identifier = $_GET["identifier"] ?? $_POST["identifier"] ?? "";
$textfield2 = $_GET["textfield2"] ?? $_POST["textfield2"] ?? "";
$imported = $_GET["imported"] ?? $_POST["imported"] ?? "";

global $PHP_AUTH_USER;

$error = false;
if ($Act == 'result' && ($textfield == 200 || $textfield2 == 300)) {
	date_default_timezone_set('Asia/Hong_Kong');
	$now = date('YmdHis');
	$sql_tblPCInvoiceUpload = "UPDATE tblISInvoiceUpload SET ProcessState = NULL, UpdatedDate = NOW() WHERE Identifier = ?";
	$stmt_tblPCInvoiceUpload = mysqli_prepare($insightDBLink, $sql_tblPCInvoiceUpload);
	mysqli_stmt_bind_param ($stmt_tblPCInvoiceUpload, "s", $identifier);
	mysqli_stmt_execute($stmt_tblPCInvoiceUpload);
	try {
		$iiHandler = new ImportInvoiceHandler($identifier);
		$iiHandler->run();
		$refID = substr($identifier, -10);
		$sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
		VALUES ('IMPORT_INVOICE', '$refID', now(), 'insight', 'PROCESSED', 'Process', 'Processed ! Import Invoice (identifier: $identifier).')";
		mysqli_query($insightDBLink,$sql);
	}
	catch (Exception $e) {
		$error = true;
		$refID = substr($identifier, -10);
		$sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
		VALUES ('IMPORT_INVOICE', '$refID', now(), 'insight', 'EXCEPTION', 'Process', 'Process Error ! Exception in importing invoice (identifier: $identifier)! [".$e->getMessage()."]')";
		mysqli_query($insightDBLink,$sql);
	}
}
$firstChar = substr($identifier, 0, 1);
if ($firstChar == "@")
	$identifier = substr($identifier, 1);
$validateErrorCount = 0;
$loading = ".";
if (!$error) {
	for ($i = 1; $i <= 4; $i++) {
		$loading = $loading.".";
		sleep($i);
		$sql_check = "SELECT COUNT(*) FROM tblISInvoiceUpload WHERE Identifier = ? AND ProcessDate IS NOT NULL";
		$stmt_check = mysqli_prepare($insightDBLink, $sql_check);
		mysqli_stmt_bind_param ($stmt_check, "s", $identifier);
		mysqli_stmt_execute($stmt_check);
		$result_check = mysqli_stmt_get_result($stmt_check);
		$DBTrow_check = mysqli_fetch_row($result_check);
		if ($DBTrow_check[0] > 0)
			break;
	}
	$sql_validate = "SELECT COUNT(*) FROM tblISInvoiceUpload WHERE Identifier = ? AND ProcessState = 'VALIDATE_FAILURE'";
	$stmt_validate = mysqli_prepare($insightDBLink, $sql_validate);
	mysqli_stmt_bind_param ($stmt_validate, "s", $identifier);
	mysqli_stmt_execute($stmt_validate);
	$result_validate = mysqli_stmt_get_result($stmt_validate);
	$DBTrow_validate = mysqli_fetch_row($result_validate);
	$validateErrorCount = $DBTrow_validate[0];
	sleep(1);
?>
<html>
<head>	
<meta HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
<link REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">
<style type="text/css">
<!--
body {
	margin-left: 0px;
	margin-top: 0px;
}
.style1 {font-weight: bold}
.style2 {
	color: #FF0000;
	font-weight: bold;
}
.style3 {
	color: #0000FF;
	font-weight: bold;
}
-->
</style>
<script>
function reload(confirmImport) {
	this.document.InputForm.action = "import_result2.php";
	if (confirmImport) {
		this.document.InputForm.textfield2.value = 300;
		this.document.InputForm.identifier.value = "@" + this.document.InputForm.identifier.value;
		this.document.InputForm.imported.value = 1;
	}
	else
		this.document.InputForm.textfield2.value = "";
	this.document.InputForm.submit();
}
</script>
</head>
<body TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">
<form action='' method='post' name='InputForm'>
  <input type="hidden" name="Act" value="result">
  <input type="hidden" name="textfield2" value="<?php echo htmlspecialchars($textfield2)?>">
  <input type="hidden" name="imported" value="<?php echo htmlspecialchars($imported)?>">
  <input type="hidden" name="identifier" value="<?php echo htmlspecialchars($identifier)?>">
  <table width="100%" border=0 cellpadding="0" cellspacing="1" class=table >
    <tr>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
    </tr>
    <tr class='THeader'>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Record Date</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Charge to Company</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Vendor</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Pay To</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Payment Type</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Invoice Number</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Invoice Receive Date</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Invoice Date</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Payment Due Date</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Currency</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Invoiced Amount</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Total Tax Amount</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Item Description</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Period From</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Period To</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Quantity</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Vendor Reference</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>PO Number</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Charged Amount</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Dispute Amount</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Transaction Cost</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Tax Code</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Tax Rate</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Calculated Tax Amount</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Process Date</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Process Remark</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>New Invoice ID</strong></font></div></td>
    </tr>
<?php 
$sql_InvoiceUpload = "SELECT RecordDate, ChargeToCompany, Vendor, PayTo, PaymentType, InvoiceNumber, InvoiceReceiveDate, InvoiceDate, PaymentDueDate, Currency, InvoiceAmount, TotalTaxAmount, ItemDescription, PeriodFrom, PeriodTo, Quantity, VendorReference, PONumber, ChargedAmount, DisputeAmount, TransactionCost, TaxCode, TaxRate, CalculatedTaxAmount, ProcessDate, ProcessRemark, NewInvoiceID, ProcessState FROM tblISInvoiceUpload WHERE Identifier = ? ORDER BY ID";
$stmt_InvoiceUpload = mysqli_prepare($insightDBLink, $sql_InvoiceUpload);
mysqli_stmt_bind_param ($stmt_InvoiceUpload, "s", $identifier);
mysqli_stmt_execute($stmt_InvoiceUpload);
$result_InvoiceUpload = mysqli_stmt_get_result($stmt_InvoiceUpload);
$previous = 0;
while ($DBTrow = mysqli_fetch_row($result_InvoiceUpload)) {
?>
    <tr align='right'>
	  <td><?php echo $DBTrow[0]?></td>
	  <td><?php echo $DBTrow[1]?></td>
	  <td><?php echo $DBTrow[2]?></td>
	  <td><?php echo $DBTrow[3]?></td>
	  <td><?php echo $DBTrow[4]?></td>
	  <td><?php echo $DBTrow[5]?></td>
	  <td><?php echo $DBTrow[6]?></td>
	  <td><?php echo $DBTrow[7]?></td>
	  <td><?php echo $DBTrow[8]?></td>
	  <td><?php echo $DBTrow[9]?></td>
	  <td><?php echo $DBTrow[10]?></td>
	  <td><?php echo $DBTrow[11]?></td>
	  <td><?php echo $DBTrow[12]?></td>
	  <td><?php echo $DBTrow[13]?></td>
	  <td><?php echo $DBTrow[14]?></td>
	  <td><?php echo $DBTrow[15]?></td>
	  <td><?php echo $DBTrow[16]?></td>
	  <td><?php echo $DBTrow[17]?></td>
	  <td><?php echo $DBTrow[18]?></td>
	  <td><?php echo $DBTrow[19]?></td>
	  <td><?php echo $DBTrow[20]?></td>
	  <td><?php echo $DBTrow[21]?></td>
	  <td><?php echo $DBTrow[22]?></td>
	  <td><?php echo $DBTrow[23]?></td>
	  <td><?php echo $DBTrow[24]?></td>
	  <td><?php echo ($DBTrow[27] == "IMPORT_COMPLETE" ? $DBTrow[25] : "<span class=style".($DBTrow[27] == "VALIDATE_FAILURE" || $DBTrow[27] == "IMPORT_FAILURE" ? "2><b>Error:<br>" : "3><b>").$DBTrow[25]."</b></span>")?></td>
	  <td><a href="payment.php?id=<?php echo $DBTrow[26]?>" target="_blank"><?php echo $DBTrow[26]?></a></td>
    </tr>
	<tr><td colspan=27><hr></td></tr>
<?php
	$previous = $DBTrow[1];
}
?>
	<tr>
		<td colspan=27>&nbsp;</td>
	</tr>
    <tr class="TContent"> 
      <td colspan=27 align="center">
        <input type='button' value='Refresh Result' onClick="javascript:reload(false);" class='W100'>
<?php
if ($imported != 1 && $validateErrorCount == 0) {
?>
        <input type='button' value='Confirm Import' onClick="javascript:reload(true);" class='W100'>
<?php
}
?>
      </td>
    </tr>
  </table>
</form>
</body>
</html>
<?php
}
echo $loading;
?>
