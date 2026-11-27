<?php 

include_once(getenv("INSIGHT_CONFIG"));
include_once($insight_phpInc_path . "/auth.inc.php");

$file_name = $_GET["file_name"] ?? $_POST["file_name"] ?? "";

$file_name = addslashes(strip_tags($_GET["file_name"]));
$file_name = "/inv_sttl_file/".$file_name;

global $PHP_AUTH_USER;

$chargeToCompanyIndex = -1;
$vendorIndex = -1;
$payToIndex = -1;
$paymentTypeIndex = -1;
$invoiceNumberIndex = -1;
$invoiceReceiveDateIndex = -1;
$invoiceDateIndex = -1;
$paymentDueDateIndex = -1;
$currencyIndex = -1;
$invoiceAmountIndex = -1;
$totalTaxAmountIndex = -1;
$ItemDescriptionIndex = -1;
$periodFromIndex = -1;
$periodToIndex = -1;
$quantityIndex = -1;
$vendorReferenceIndex = -1;
$poNumberIndex = -1;
$chargedAmountIndex = -1;
$disputeAmountIndex = -1;
$transactionCostIndex = -1;
$taxCodeIndex = -1;
$taxRateIndex = -1;
$calculatedTaxAmountIndex = -1;
$record = 0;

date_default_timezone_set('Asia/Hong_Kong');
$now = date('YmdHis');
$identifier = $PHP_AUTH_USER."-".$now;

$firstData = [];
	if (($handle = fopen("$file_name", "r")) !== FALSE) {
		$sql_tblISInvoiceUpload = "INSERT INTO tblISInvoiceUpload(Identifier, RecordDate, ProcessState, ChargeToCompany, Vendor, PayTo, PaymentType, InvoiceNumber, InvoiceReceiveDate, InvoiceDate, PaymentDueDate, Currency, InvoiceAmount, TotalTaxAmount, ItemDescription, PeriodFrom, PeriodTo, Quantity, VendorReference, PONumber, ChargedAmount, DisputeAmount, TransactionCost, TaxCode, TaxRate, CalculatedTaxAmount, CreatedDate, CreatedBy, UpdatedDate, UpdatedBy) VALUES (?, NOW(), 'PREPARE_IMPORT', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, NOW(), ?)";
		$first = true;
		while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
			if ($first) {
				$firstData = $data;
				$first = false;
				for ($i = 0; $i < count($data); $i ++) {
					if (strcasecmp($data[$i], "Charge to Company") == 0)
						$chargeToCompanyIndex = $i;
					else if (strcasecmp($data[$i], "Vendor") == 0)
						$vendorIndex = $i;
					else if (strcasecmp($data[$i], "Pay To") == 0)
						$payToIndex = $i;
					else if (strcasecmp($data[$i], "Payment Type") == 0)
						$paymentTypeIndex = $i;
					else if (strcasecmp($data[$i], "Invoice Number") == 0)
						$invoiceNumberIndex = $i;
					else if (strcasecmp($data[$i], "Invoice Receive Date") == 0)
						$invoiceReceiveDateIndex = $i;
					else if (strcasecmp($data[$i], "Invoice Date") == 0)
						$invoiceDateIndex = $i;
					else if (strcasecmp($data[$i], "Payment Due Date") == 0)
						$paymentDueDateIndex = $i;
					else if (strcasecmp($data[$i], "Currency") == 0)
						$currencyIndex = $i;
					else if (strcasecmp($data[$i], "Invoiced Amount") == 0)
						$invoiceAmountIndex = $i;
					else if (strcasecmp($data[$i], "Total Tax Amount") == 0)
						$totalTaxAmountIndex = $i;
					else if (strcasecmp($data[$i], "Item Description") == 0)
						$ItemDescriptionIndex = $i;
					else if (strcasecmp($data[$i], "Period From") == 0)
						$periodFromIndex = $i;
					else if (strcasecmp($data[$i], "Period To") == 0)
						$periodToIndex = $i;
					else if (strcasecmp($data[$i], "Quantity") == 0)
						$quantityIndex = $i;
					else if (strcasecmp($data[$i], "Vendor Reference") == 0)
						$vendorReferenceIndex = $i;
					else if (strcasecmp($data[$i], "PO Number") == 0)
						$poNumberIndex = $i;
					else if (strcasecmp($data[$i], "Charged Amount") == 0)
						$chargedAmountIndex = $i;
					else if (strcasecmp($data[$i], "Dispute Amount") == 0)
						$disputeAmountIndex = $i;
					else if (strcasecmp($data[$i], "Transaction Cost") == 0)
						$transactionCostIndex = $i;
					else if (strcasecmp($data[$i], "Tax Code") == 0)
						$taxCodeIndex = $i;
					else if (strcasecmp($data[$i], "Tax Rate") == 0)
						$taxRateIndex = $i;
					else if (strcasecmp($data[$i], "Calculated Tax Amount") == 0)
						$calculatedTaxAmountIndex = $i;
				}
			}
			else {
				$record ++;
				$stmt_tblISInvoiceUpload = mysqli_prepare($insightDBLink, $sql_tblISInvoiceUpload);
				mysqli_stmt_bind_param ($stmt_tblISInvoiceUpload, "ssssssssssssssssssssssssss", $identifier, $data[$chargeToCompanyIndex], $data[$vendorIndex], $data[$payToIndex], $data[$paymentTypeIndex], $data[$invoiceNumberIndex], $data[$invoiceReceiveDateIndex], $data[$invoiceDateIndex], $data[$paymentDueDateIndex], $data[$currencyIndex], $data[$invoiceAmountIndex], $data[$totalTaxAmountIndex], $data[$ItemDescriptionIndex], $data[$periodFromIndex], $data[$periodToIndex], $data[$quantityIndex], $data[$vendorReferenceIndex], $data[$poNumberIndex], $data[$chargedAmountIndex], $data[$disputeAmountIndex], $data[$transactionCostIndex], $data[$taxCodeIndex], $data[$taxRateIndex], $data[$calculatedTaxAmountIndex], $PHP_AUTH_USER, $PHP_AUTH_USER);
				mysqli_stmt_execute($stmt_tblISInvoiceUpload);
			}
		} //next line data
		fclose($handle);
	} //close file
?>
<script>
function confirm() {
	this.document.InputForm.action = "import_result2.php";
	this.document.InputForm.textfield.value = 200;
	this.document.InputForm.submit();
}
</script>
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
</head>
<body TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">
<form action='' method='post' name='InputForm'>
  <input type="hidden" name="Act" value="result">
  <input type="hidden" name="textfield">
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
    </tr>
<?php 
$sql_invoiceUpload = "SELECT RecordDate, ChargeToCompany, Vendor, PayTo, PaymentType, InvoiceNumber, InvoiceReceiveDate, InvoiceDate, PaymentDueDate, Currency, InvoiceAmount, TotalTaxAmount, ItemDescription, PeriodFrom, PeriodTo, Quantity, VendorReference, PONumber, ChargedAmount, DisputeAmount, TransactionCost, TaxCode, TaxRate, CalculatedTaxAmount FROM tblISInvoiceUpload WHERE Identifier = ? ORDER BY ID";
$stmt_invoiceUpload = mysqli_prepare($insightDBLink, $sql_invoiceUpload);
mysqli_stmt_bind_param ($stmt_invoiceUpload, "s", $identifier);
mysqli_stmt_execute($stmt_invoiceUpload);
$result_invoiceUpload = mysqli_stmt_get_result($stmt_invoiceUpload);
while ($DBTrow = mysqli_fetch_row($result_invoiceUpload)) {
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
    </tr>
	<tr><td colspan=24><hr></td></tr>
<?php
}
?>
	<tr>
		<td colspan=24>&nbsp;</td>
	</tr>
    <tr class="TContent"> 
      <td colspan=24 align="center">
        <input type='button' value='Validate Input' onClick="javascript:confirm();" class='W100'>        
      </td>
    </tr>
  </table>
</form>
</body>
</html>
