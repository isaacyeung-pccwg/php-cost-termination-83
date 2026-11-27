<?php 

include(getenv("INSIGHT_CONFIG"));
// include($_SERVER["DOCUMENT_ROOT"] . "/Lib/common.inc.php");
include($insight_phpInc_path . "/encrypt.inc.php");
//include($insight_phpInc_path . "/mailTemplate.inc.php");
include($insight_phpInc_path . "/function.inc.php");
include("functions.php");

$CIID = $_GET["CIID"] ?? $_POST["CIID"] ?? "";

$CIID = preg_replace("/([^0-9])/", "", $CIID);
$CostItemID = preg_replace("/(^0*)/", "", $CIID);

?>


<html>

<head>
<title>Invoice Settlement - Related Cost Item</title>
<LINK TYPE="text/css" href="css_payment.css" REL="stylesheet" />
<link type="text/css" href="<?php echo $insight_root?>/mainStyle.css" rel="stylesheet" />
</head>

<body style="margin:0px;padding:0px;">
	<style type="text/css">
     td { font-family:Arial,Geneva,sans-serif; }
     th { font-family:Arial,Geneva,sans-serif; }
     div { font-family:Arial,Geneva,sans-serif; }
     body { font-family:Arial,Geneva,sans-serif;  }
    </style>

<?php 
$ISsql = "SELECT *, m.CostItemID, i.ID, i.InvoiceStatus, l.InvoiceLine, l.LineStatus, l.Description, i.Currency, l.InvAmount, 
		  m.Amount, r.MatchQty, p.DateFrom, p.DateTo, p.ReceiveQty
		  FROM tblISInvoice i, tblISInvLine l, tblISMatchCI m, tblISMatchReceipt r LEFT JOIN tblPCReceipts p ON r.ReceiptID = p.ID WHERE 
		  i.ID = l.InvoiceID AND l.ID = m.InvLineID AND m.ID = r.CIMatchID
		  AND m.CostItemID = '$CostItemID' ORDER BY l.ID, l.InvoiceLine, p.DateFrom, p.DateTo ASC";
//echo $ISsql;
$query = mysqli_query($insightDBLink,$ISsql);

$RoleAndStatusArr = getInvoiceStatus();
foreach($RoleAndStatusArr as $row) {
	$StatusDataArr[$row['Sequence']]=$row['Status'];
}

?>
<br>
<table width="100%" border="0" cellpadding="1" cellspacing="1" class="table">
	
	<tr bgcolor="#999999">
		<td height="23" align="left"><div align="center"><strong><font size="2" color="#FFFFFF">Cost Item ID</font></strong></div></td>	
		<td><div align="center"><strong><font size="2" color="#FFFFFF">IS No.</font></strong></div></td>
		<td><div align="center"><strong><font size="2" color="#FFFFFF">IS Status</font></strong></div></td>
		<td><div align="center"><strong><font size="2" color="#FFFFFF">IS Line</font></strong></div></td>
		<td><div align="center"><strong><font size="2" color="#FFFFFF">Line Status</font></strong></div></td>
		<td><div align="center"><strong><font size="2" color="#FFFFFF">Description</font></strong></div></td>
		<td><div align="center"><strong><font size="2" color="#FFFFFF">Currency</font></strong></div></td>
		<td><div align="center"><strong><font size="2" color="#FFFFFF">Line Amount</font></strong></div></td>
		<td><div align="center"><strong><font size="2" color="#FFFFFF">Matched Amount</font></strong></div></td>
		<td><div align="center"><strong><font size="2" color="#FFFFFF">Date From</font></strong></div></td>
		<td><div align="center"><strong><font size="2" color="#FFFFFF">Date To</font></strong></div></td>
		<td><div align="center"><strong><font size="2" color="#FFFFFF">Received Quanity</font></strong></div></td>
		<td><div align="center"><strong><font size="2" color="#FFFFFF">Matched Quanity</font></strong></div></td>		
		<td><div align="center"><strong><font size="2" color="#FFFFFF">GL Code</font></strong></div></td>		
	</tr>
	</div>
	<?php $rclass= "TOdd";
	while ($value = mysqli_fetch_array($query)) { 
		$decimal = findDecimalsByCurrency($value["Currency"]);
	?>
		<tr class=<?php  echo $rclass ?> height="28" >
		<td align="center"><?php  echo CIID($value["CostItemID"])?></td>		
		<td align="center"><a target="_blank" href="payment.php?id=<?php  echo $value['InvoiceID']."&InvoiceLine=".$value['InvoiceLine']; ?>"><?php  echo ISID($value["InvoiceID"]) ?></a></td>
		<td><?php  echo $value["InvoiceStatus"]?></td>
		<td align="center"><?php  echo $value["InvoiceLine"]?></td>
		<?php 
			if($value['LineStatus']!=''){
				$LineStatus = $StatusDataArr[$value['CurrentStep']].' ('.$value['LineStatus'].')';
			} else {
				$LineStatus = $StatusDataArr[$value['CurrentStep']];
			}
		?>
		<td><?php  echo $LineStatus ?></td>
		<td><?php  echo $value["Description"]?></td>
		<td align="center"><?php  echo $value["Currency"]?></td>
		<td align="right"><?php  echo number_format($value["InvAmount"],$decimal) ?></td>
		<td align="right"><?php  echo number_format($value["Amount"],$decimal) ?></td>		
		<td align="right"><?php  echo date('d-M-Y',strtotime($value["DateFrom"])); ?></td>
		<td align="right"><?php  echo date('d-M-Y',strtotime($value["DateTo"])); ?></td>
		<td align="right"><?php  echo number_format($value["ReceiveQty"],4) ?></td>
		<td align="right"><?php  echo number_format($value["MatchQty"],4) ?></td>
		<td align="center"><?php  echo getGLCodeByCostItemID($value["CostItemID"]) ?></td>
		</tr>
		<?php if( $rclass == "TOdd"  )
			{$rclass = "TEven";}
		else
			{$rclass = "TOdd";}?>
	<?php }?>
	
</table>

<div align="center">
<br>
<input type="button" onclick="self.close();" value=" Exit " />
</div>

</body>
</html>

