<?php 

include_once(getenv("INSIGHT_CONFIG"));
include_once($insight_phpInc_path . "/auth.inc.php");

$Act = $_GET["Act"] ?? $_POST["Act"] ?? "";
$textfield = $_GET["textfield"] ?? $_POST["textfield"] ?? "";
$file_name = $_GET["file_name"] ?? $_POST["file_name"] ?? "";

global $PHP_AUTH_USER;

$file_name = addslashes(strip_tags($_GET["file_name"]));
$file_name = "/inv_sttl_file/".$file_name;
$allValid = true;
$record = 0;
$columnCount = 0;
$chargeToCompanyIndex = -1;
$vendorIndex = -1;
$payToIndex = -1;
$paymentTypeIndex = -1;
$invoiceNumberIndex = -1;
$invoiceReceiveDateIndex = -1;
$invoiceDateIndex = -1;
$paymentDueDateIndex = -1;
$currencyIndex = -1;
$invoicedAmountIndex = -1;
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
-->
</style>
<script>
function openWin(urlStr,w,h){
    gameWin=window.open(urlStr,"good","width="+w+",height="+h+",scrollbars=yes,status=yes")
}
function save1() {
	this.document.InputForm.action = "import_result.php";
	this.document.InputForm.textfield.value = 100;
	this.document.InputForm.submit();
}
</script>
</head>
<body TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">
<form action='' method='post' name='InputForm'>
  <input type="hidden" name="Act" value="edit">
  <input type="hidden" name="textfield">
  <input type="hidden" name="file_name" value="<?php echo addslashes(strip_tags($file_name)); ?>">
  <table width="100%" border=0 cellpadding="0" cellspacing="1" class=table >
<?php 
if (($handle = fopen("$file_name", "r")) !== FALSE) {
	$first = true;
	while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
		if ($first) {
			$first = false;
			$columnCount = count($data);
?>
    <tr>
<?php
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
					$invoicedAmountIndex = $i;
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
?>
	  <td align=left valing="top">&nbsp;</td>
<?php
			}
			array_unshift($data, "Remarks");
?>
    </tr>
    <tr class='THeader'>
<?php
			for ($i = 0; $i < count($data); $i ++) {
?>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong><?php echo htmlspecialchars($data[$i])?></strong></font></div></td>
<?php
			}
?>
    </tr>
<?php
		}
		else {
			$record ++;
			$remark = validate($data);
			if ($remark != "") {
				$allValid = false;
				$remark = "<span class=style2><b>Error:<br>".$remark."</b></span>";
			}
			array_unshift($data, $remark);
?>
    <tr align='right'>
<?php
			for ($i = 0; $i < count($data); $i ++) {
?>
	  <td<?php echo ($i == 0 ? " width='1%' nowrap" : "") ?>><?php echo $data[$i]?></td>
<?php
			}
?>
    </tr>
<?php
			echo "<tr><td colspan=".count($data)."><hr></td></tr>";
		}
	} //next line data
	fclose($handle);
} //close file
?>
	<tr>
		<td colspan=<?php echo $columnCount ?>><b>Total No. of Record : <?php echo $record ?></b></td>
	</tr>
    <tr class="TContent"> 
      <td colspan="22" align="center">
<?php
		if ($allValid && $record > 0) {
?>
        <input type=button value="Next" onClick='javascript:save1();'>
<?php
		}
?>
        <input type='button' value='Back' onClick="javascript:history.go(-1);" class='W100'>        
      </td>
    </tr>
  </table>
</form>
</body>
</html>
<?php
function validate($data) {
	$msg = "";
	return $msg;
}
?>
