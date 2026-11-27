<?php 

include(getenv("INSIGHT_CONFIG"));
// include($_SERVER["DOCUMENT_ROOT"] . "/Lib/common.inc.php");
include($insight_phpInc_path . "/encrypt.inc.php");
//include($insight_phpInc_path . "/mailTemplate.inc.php");
include($insight_phpInc_path . "/function.inc.php");

$cISID = $_GET["cISID"] ?? $_POST["cISID"] ?? "";

//$isid = "581";
$isid = $cISID;

?>


<html>

<head>
<title>Invoice Settlement</title>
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
//$ISsql = "SELECT m.OriginalInvoiceID, i.InvoiceLine ,gc.Description as gcstatus, i.LineStatus, i.Description,
//	(select Currency from tblPCCostItem where PONum=i.PONum limit 1) as Currency, m.Amount, i.InvAmount,
//	m.CostItemID, m.OriginalInvLineID 	FROM tblISMatchCI m, tblISInvLine i
//	left join tblGenericCode gc on i.CurrentStep = gc.Sequence and gc.CodeType='ISStatus' and gc.CodeCat='CNStatus'
//	WHERE i.ID = m.InvLineID AND i.CurrentStep>10 AND m.OriginalInvoiceID = " .$isid. " AND (m.CostItemID IS NULL OR m.CostItemID = 0) order by i.InvoiceLine";

$ISsql = "SELECT m.OriginalInvoiceID, i.ID, i.InvoiceLine, i2.InvoiceLine as OrgInvoiceLine, i.InvoiceID ,gc.Description as gcstatus, i.LineStatus, i.Description,
	(select Currency from tblPCCostItem where PONum=i.PONum limit 1) as Currency, m.Amount, i.InvAmount,
	m.CostItemID, m.OriginalInvLineID 	FROM tblISMatchCI m LEFT JOIN tblISInvLine i2 on i2.ID = m.OriginalInvLineID, tblISInvLine i
	left join tblGenericCode gc on i.CurrentStep = gc.Sequence and gc.CodeType='ISStatus' and gc.CodeCat='CNStatus'
	WHERE i.ID = m.InvLineID AND m.OriginalInvoiceID = " .$isid. " order by i2.InvoiceLine, i.InvoiceID, i.InvoiceLine";

$query = mysqli_query($insightDBLink,$ISsql);
?>
<br>
<table border="0" cellpadding="0" cellspacing="1" class="table">
	
	<tr bgcolor="#999999">
	<td height="23" align="left"><div align="center"><strong><font size="2" color="#FFFFFF">Line Item</font></strong></div></td>	
	<td><div align="center"><strong><font size="2" color="#FFFFFF">CN No.</font></strong></div></td>
	<td><div align="center"><strong><font size="2" color="#FFFFFF">CN Line</font></strong></div></td>
	<td><div align="center"><strong><font size="2" color="#FFFFFF">Status</font></strong></div></td>
	<td><div align="center"><strong><font size="2" color="#FFFFFF">Description</font></strong></div></td>
	<td><div align="center"><strong><font size="2" color="#FFFFFF">Currency</font></strong></div></td>
	<td><div align="center"><strong><font size="2" color="#FFFFFF">Line Amount</font></strong></div></td>
	<td><div align="center"><strong><font size="2" color="#FFFFFF">Offset Amount</font></strong></div></td>
	<td><div align="center"><strong><font size="2" color="#FFFFFF">Refund Amount</font></strong></div></td>
	<td><div align="center"><strong><font size="2" color="#FFFFFF">Cost Item ID</font></strong></div></td>
	</tr>
	</div>
	<?php $rclass= "TOdd";
	while ($value = mysqli_fetch_array($query)) { ?>
		<tr class=<?php echo $rclass ?> height="28" >
		<td align="center"><?php echo $value["OrgInvoiceLine"]?></td>		
		<td><?php echo "IS".str_pad($value["InvoiceID"],8,"0",STR_PAD_LEFT )?></td>
		<td align="center"><?php echo $value["InvoiceLine"]?></td>
		<td><?php if ( $value["LineStatus"] == "" ) {echo $value["gcstatus"];} else {echo $value["gcstatus"]. " (".$value["LineStatus"].")";}?></td>
		<td><?php echo $value["Description"]?></td>
		<td align="center"><?php echo $value["Currency"]?></td>
		<td align="right"><?php echo number_format($value["InvAmount"],2)?></td>
		<?php 
			if ($value["CostItemID"] > 0 ){
				$RefundAmount = number_format($value["Amount"],2);
				$OffsetAmount = "&nbsp;";
			} else if ($value["OriginalInvLineID"] > 0 ){
				$RefundAmount = "&nbsp;";
				$OffsetAmount = number_format($value["Amount"],2);
			} else {
				$RefundAmount = "&nbsp;";
				$OffsetAmount = "&nbsp;";
			}
		?>
		<td align="right"><?php echo $OffsetAmount?></td>
		<td align="right"><?php echo $RefundAmount?></td>
		<td><?php  echo($value["CostItemID"] > 0 )?"CI".str_pad($value["CostItemID"],8,"0",STR_PAD_LEFT ):"" ?></td>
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

