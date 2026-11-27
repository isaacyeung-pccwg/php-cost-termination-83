<?php 
 $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");

$CoEntity = _request_function('CoEntity');
$CoName = _request_function('CoName');
$ID = _request_function('ID');
$Act = _request_function('Act');
  
  
?>


<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">


<title>Payment Requisition</title>	
</head>
	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" alink="#336699" >
<form Enctype="multipart/form-data" name="InputForm" action="purchase_details_chargeid.php" method="post">
<input type="hidden" name="ID" value="<?php echo $ID?>">
<input type="hidden" name="Act" value="">

<table width="100%" border='0' cellspacing="0" cellpadding="0">
 
     <tr> 
        <td colspan="6" class="THeader" width="696">Payment Requisition - ChargeID for <?php echo $CoName?></td>
      </tr>

 <tr class="TContent" >
                    <td width="50"><b><font size="1"><u>ChargeID</u></font></b></td>
	    	    <td width="50"><b><font size="1"><u>EpicorCode</u></font></b></td>
                    <td width="100"><b><font size="1"><u>PurchseType</u></font></b></td>
                    
                    <?php  //modified by karen 2008-11-18 #805 ?>
                    <td width="250"><b><font size="1"><u>Sub-Type</u></font></b></td>
                  
                      <td width="250"><b><font size="1"><u>Charge-Type</u></font></b></td>
                   </tr>
				   
        	<?php 
		        		 	$SQL="SELECT tblChqReq_ChargeMapping.ID AS ChargeID, PurchaseType, EpicorCode, tblChqReq_SubType.SubType, tblChqReq_ChargeType.ChargeType
 FROM tblChqReq_ChargeMapping, tblChqReq_SubType, tblChqReq_ChargeType
WHERE tblChqReq_ChargeMapping.SubType = tblChqReq_SubType.ID
AND tblChqReq_ChargeMapping.ChargeType = tblChqReq_ChargeType.ID and
tblChqReq_ChargeMapping.Active=1 and tblChqReq_ChargeMapping.Company like '%$CoEntity%'
ORDER BY tblChqReq_ChargeMapping.ID
";
//echo $SQL;
       	$res=mysqli_query($insightDBLink,$SQL);
                 		 while($row=mysqli_fetch_object($res)){

        	?>
        	 <tr class="TContent" >
                    <td><?php echo $row->ChargeID?>&nbsp </td>
                    <td><?php echo $row->EpicorCode?>&nbsp </td>
                    <td><?php echo $row->PurchaseType?>&nbsp </td>
                    <td><?php echo $row->SubType?>&nbsp </td>
                    <td><?php echo $row->ChargeType?>&nbsp </td>
                 </tr>
                <?php  } ?>
				   <tr class="TContent">
				   <td colspan=6 >
					</td>
				   </tr>
				   
				   
</table>
</form>
</BODY>
</HTML>
  
