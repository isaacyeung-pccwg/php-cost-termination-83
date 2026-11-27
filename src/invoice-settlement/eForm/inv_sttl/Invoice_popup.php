<?php 

include(getenv("INSIGHT_CONFIG"));
// include($_SERVER["DOCUMENT_ROOT"] . "/Lib/common.inc.php");
include($insight_phpInc_path . "/encrypt.inc.php");
include($insight_phpInc_path . "/function.inc.php");
include_once($insight_phpInc_path . "/auth.inc.php");
include("functions.php");

$id = $_GET["id"] ?? $_POST["id"] ?? "";
$queryData = $_GET["queryData"] ?? $_POST["queryData"] ?? "";

$id = preg_replace("/([^0-9])/", "", $id);


?>


<html>

<head>
<title>Invoice Settlement - Related Scanned Invoice Image</title>
<LINK TYPE="text/css" href="css_payment.css" REL="stylesheet" />
<link type="text/css" href="<?php echo $insight_root?>/mainStyle.css" rel="stylesheet" />
<script type="text/javascript" src="is_common.js"></script>
</head>

<body style="margin:0px;padding:0px;">
	<style type="text/css">
     td { font-family:Arial,Geneva,sans-serif; }
     th { font-family:Arial,Geneva,sans-serif; }
     div { font-family:Arial,Geneva,sans-serif; }
     body { font-family:Arial,Geneva,sans-serif;  }
    </style>

<?php 

if($id>0){
	$ISsql = "SELECT * FROM tblPCEventLog WHERE LevelInd='ISInv' AND DocType = 'INVOICE' AND ReferenceID='$id' ORDER BY LogDate ASC";
	//echo $ISsql;
	$queryData = getQueryResult($ISsql);

	if (count($queryData)==1 && $queryData[0]['Attachment']!=''){
		Header( "Location: ".getFileLoc($queryData[0]['Attachment'],$queryData[0]['Original_file'],true) ); 
	}
}
?>
<br>
<table width="100%" border="0" cellpadding="1" cellspacing="1" class="table">
	
	<tr bgcolor="#999999">
		<td height="23" align="left"><div align="center"><strong><font size="2" color="#FFFFFF">ID</font></strong></div></td>	
		<td><div align="center"><strong><font size="2" color="#FFFFFF">Doc Details</font></strong></div></td>
		<td><div align="center"><strong><font size="2" color="#FFFFFF">File Attachment</font></strong></div></td>
		<td><div align="center"><strong><font size="2" color="#FFFFFF">Create Date</font></strong></div></td>
		<td><div align="center"><strong><font size="2" color="#FFFFFF">Create User</font></strong></div></td>
		<td><div align="center"><strong><font size="2" color="#FFFFFF">Email</font></strong></div></td>		
	</tr>
	</div>
	<?php $rclass= "TOdd";
	if($queryData){
		foreach ($queryData as $k=>$row ) { 
		?>
			<tr class=<?php  echo $rclass ?> height="28" >
			<td align="center"><?php  echo $k+1; ?></td>
			<td align="center"><?php  echo $queryData[$k]["Description"]?></td>
			<td align="center"><?php  if($queryData[$k]['Attachment']!='') { echo '<a href=javascript:openWindowForAttachment("'.getFileLoc($queryData[$k]['Attachment'],$queryData[$k]['Original_file']).'")>'.(isset($queryData[$k]['Original_file']) ? $row['Attachment'] : substr($queryData[$k]['Attachment'], (strrpos($queryData[$k]['Attachment'], '/')+1) )).'</a>'; } ?></td>
			<td align="center"><?php  echo date('d-M-Y H:i:s',strtotime($queryData[$k]["LogDate"])); ?></td>
			<td align="center"><?php  echo getUserFullName($queryData[$k]["LogUser"]); ?></td>
			<td align="center"><?php  if(substr_count($queryData[$k]['Action'],"@")) { echo $queryData[$k]['Action'];} ?></td>
			</tr>
			<?php if( $rclass == "TOdd"  )
				{$rclass = "TEven";}
			else
				{$rclass = "TOdd";}?>
		<?php } 
	} else {
		echo '<tr><td align="center" colspan="6" style="height:28px;" class="TOdd">No scanned invoice image is avaliable </td></tr>';
	} ?>
	
</table>

<div align="center">
<br>
<input type="button" onclick="self.close();" value=" Exit " />
</div>

</body>
</html>

