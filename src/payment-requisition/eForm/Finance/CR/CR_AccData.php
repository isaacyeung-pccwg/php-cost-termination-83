<?php 

  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once($insight_phpInc_path . "/email.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
  

?>
<html>
<head>
<title>Payment Requisition Application</title>
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<?php 


// get action date
$date=date("Y-m-d H:i:s");

  // get hr username
  $SQL="SELECT LoginName
  FROM tblStaffGps
  WHERE GroupID='PCR'";
  $result=mysqli_query($insightDBLink,$SQL);
  
  while($pcrow=mysqli_fetch_object($result)){
    if($PHP_AUTH_USER==$pcrow->LoginName)
      $match=1;
  }
  
  if($match!=1){
    echo "<img src='".$insight_root."/error-icon.gif' align='absmiddle'><font color='red' face='arial'>You do not have the right to access!!</font>";
    exit();
  }
  
 //modified by karen 2008-11-17 #805 CR phase 2 add FinAppr_Comments, RegionCode
  $SQL="SELECT tblChqReq.ID, tblChqReq.CRRefNo, 
    concat(tblStaffInfo.StaffNameLast,' ',tblStaffInfo.StaffNameFirst,' ', tblStaffInfo.StaffNickname) as Requester,
    tblChqReq.ReqDate,
    tblChqReq.Ccy, 
    tblChqReq.CoEntity,
    tblChqReq_ChargeMapping.EpicorCode as Epicor_ChargeCode,
    tblChqReq_Details.Amount as Charge_Amt,
    tblChqReq.ChqAmt as Total_ChqAmt,
    tblChqReq.InvoiceAmt as Total_InvAmt, 
    tblVendor.CoName AS Vendor, 
    tblVendor.EpicorCode as Epicor_VendorCode,
    tblCo_Entities.CoName,
    tblChqReq.InvoiceDate, tblChqReq.InvoiceNo, 
    substring(tblChqReq.Description, 1, 40) as Desc_40,
    tblChqReq_Details.SalesID,
    tblChqReq_Details.ChargeDesc,
    tblChqReq_ChargeMapping.PurchaseType,
    tblChqReq_SubType.SubType,
    FinAppr_Comments,  tblChqReq_Details.RegionCode
    FROM tblChqReq
    left join tblVendor on tblChqReq.Vendor=tblVendor.ID
    left join tblStaffInfo on tblChqReq.Requester=tblStaffInfo.LoginName
    LEFT JOIN tblCo_Entities On tblCo_Entities.CoCode=tblChqReq.CoEntity
    left join tblChqReq_Details on tblChqReq_Details.ChqReqID=tblChqReq.ID
    left join tblChqReq_ChargeMapping on tblChqReq_ChargeMapping.ID=tblChqReq_Details.ChargeID
    left join tblChqReq_SubType on tblChqReq_ChargeMapping.SubType = tblChqReq_SubType.ID
    WHERE tblChqReq.FormStatus='A' AND 
    (tblChqReq.ProcessedBy='$PHP_AUTH_USER' OR tblChqReq.ProcessedBy_2='$PHP_AUTH_USER')
    ORDER by tblChqReq.CRRefNo DESC";
    
  $pp_result=mysqli_query($insightDBLink,$SQL);
  
  $pptol=0;
  
  // create pre process list
  $FileName="/tmp/".$PHP_AUTH_USER."findata.csv";
  $fp=fopen($FileName,"w");
  
  //modified by karen 2008-11-17 #805 CR phase 2 add Fin. approver comments
  fputs($fp,"\"ID\",\"Reference Number\",\"Requester\",\"Request Date\",\"Currency\",\"Epicor Charge Code\",\"Epicor Region Code\",\"BU Region Code\",\"SR ID\",\"Product Code\",\"Charge Desc\",\"Charge Amount\",\"Total Payment Amount\",\"Total Invoice Amount\",\"Vendor\",\"Epicor Vendor Code\",\"Company\",\"Invoice Date\",\"Invoice No\",\"Brief Description\",\"Fin. Approver Comments\"\n");

  while($row=mysqli_fetch_object($pp_result)){  	
  	
    	$ID=$row->ID; 
    	$CRRefNo=$row->CRRefNo; 
    	$Requester='"'.$row->Requester.'"';
    
    	$ReqDate = $row->ReqDate;
    	$ReqDate = explode(" ", $ReqDate);
    	$ReqDate = array_unique($ReqDate);
    	$ReqDate = explode("-", $ReqDate[0]);
    	$ReqDate = array_unique($ReqDate);
    	$ReqDate = mktime(0,0,0,$ReqDate[1],$ReqDate[2],$ReqDate[0]);
    	$ReqDate = date("Y-m-d",$ReqDate);
    	$Ccy=$row->Ccy;     
    	$Epicor_ChargeCode=$row->Epicor_ChargeCode;
    	/*
    	$Charge_Amt=number_format($row->Charge_Amt,2);
    	$Total_ChqAmt=number_format($row->Total_ChqAmt,2);
    	$Total_InvAmt=number_format($row->Total_InvAmt,2);
    	*/
    	$Charge_Amt=$row->Charge_Amt;
    	$Total_ChqAmt=$row->Total_ChqAmt;
    	$Total_InvAmt=$row->Total_InvAmt;
    	$Vendor = $row->Vendor;    
    	$Vendor = '"'.str_replace('"', '\"', $Vendor).'"';
    	$Epicor_VendorCode=$row->Epicor_VendorCode;
    	$CoName='"'.str_replace('"', '\"', $row->CoName).'"';
    
    	if($row->InvoiceDate!='0000-00-00') $InvoiceDate=$row->InvoiceDate;
    	else $InvoiceDate='';
     
    	$InvoiceNo='"'.$row->InvoiceNo.'"';
    
    	$Desc_40='"'.str_replace("\r\n","\n",$row->Desc_40).'"';
    	
    	//$Desc_40='"'.str_replace("\r\n","<br>",$row->Desc_40).'"';
    	
    	$CoEntity=$row->CoEntity;
    
    	$SalesID=$row->SalesID;
    	if($SalesID){
    		//Get product segment and subregionid of signedbdm
    		$SQL="SELECT Segment, SubRegionID, ID_for_Epicor 
    		FROM tblSale 
    		LEFT JOIN tblStaffInfo on tblStaffInfo.LoginName=tblSale.SignedBDM
    		left join tblProduct on tblProduct.ID=tblSale.ProductID
    		where tblSale.ID='$SalesID'";
    		$seg_res=mysqli_query($insightDBLink,$SQL);
    		$seg_res=mysqli_fetch_object($seg_res);
    		$Segment=$seg_res->Segment;
    		$SubRegionID=$seg_res->SubRegionID;
    		$ID_for_Epicor=$seg_res->ID_for_Epicor;
    	
    		if($SubRegionID){
    			if($Segment=='W') $select_str="ACCode_W";
    			else if($Segment=='E') $select_str="ACCode_E";
    			if($Segment){
    				$SQL="SELECT $select_str FROM tblSubRegion 
    					WHERE ID='$SubRegionID'";
    				$reg_res=mysqli_query($insightDBLink,$SQL);
    				$reg_row=mysqli_fetch_object($reg_res);
    				$Region_code=$reg_row->$select_str;
    			}//end if
		}else{
			$Region_code='';
		}
		
		$BU_code='';
 	 }else{
 	 	
 	 	$SalesID='';
 	 	$ID_for_Epicor='';
 	 	
 	 	//Get Region code from Company
 	 	$SQL="SELECT ACCode FROM tblCo_Entities WHERE CoCode='$CoEntity'";
 	 	$ac_res=mysqli_query($insightDBLink,$SQL);
 	 	$ac_row=mysqli_fetch_object($ac_res);
 	 	if($ac_row->ACCode) $Region_code=$ac_row->ACCode;
 	 	else $Region_code='';
 	 	
 	 	
 	 	//modified by karen 2008-11-19 #805
 	 	/*
 	 	//Get RegionCode from CR
 	 	$SQL="SELECT RegionCode FROM tblChqReq WHERE ID='$ID'";
 	 	$ac_res=mysqli_query($insightDBLink,$SQL);
 	 	$ac_row=mysqli_fetch_object($ac_res);
 	 	if($ac_row->RegionCode) $BU_code=$ac_row->RegionCode;
 	 	else $BU_code='';
 	 	*/
 	 	if($row->RegionCode) $BU_code=$row->RegionCode;
 	 	else $BU_code='';
 	 	
 	 }//end if
 	 
 	 if($row->PurchaseType=='Capex' && $row->SubType=='W/O# and PO# (Input in description)'){
 	 	$Charge_Desc='"'.str_replace('"','\"',$row->ChargeDesc).'"';
 	 //	$Charge_Desc=str_replace('\r\n',' ',$Charge_Desc);
 	 }else{
 	 	$Charge_Desc='';
 	 }//end if-else
 	 
 	//modified by karen 2008-11-17 #805 CR phase 2
 	$FinAppr_Comments='"'.str_replace('"','\"',$row->FinAppr_Comments).'"';
 	
     	fputs($fp,$ID.",");
     	fputs($fp,$CRRefNo.",");
     	fputs($fp,$Requester.",");
     	fputs($fp,$ReqDate.",");
     	fputs($fp,$Ccy.",");
     	fputs($fp,$Epicor_ChargeCode.",");
     	fputs($fp,$Region_code.",");    
     	fputs($fp,$BU_code.",");    
     	fputs($fp,$SalesID.",");    
     	fputs($fp,$ID_for_Epicor.",");    
     	fputs($fp,$Charge_Desc.",");    
     	fputs($fp,$Charge_Amt.",");
     	fputs($fp,$Total_ChqAmt.",");
     	fputs($fp,$Total_InvAmt.",");
     	fputs($fp,$Vendor.",");
     	fputs($fp,$Epicor_VendorCode.",");
     	fputs($fp,$CoName.",");
     	fputs($fp,$InvoiceDate.",");
     	fputs($fp,$InvoiceNo.",");
     	fputs($fp,$Desc_40.",");
     	
     	//modified by karen 2008-11-17 #805 CR phase 2
 	fputs($fp,$FinAppr_Comments.",");
     	
 	
     	fputs($fp," \n");		
  }  //end while
  fclose($fp); 
  
 
 
?>

<script>
function init(){
	
		location.replace("FinData/<?php  echo $PHP_AUTH_USER; ?>findata.csv");
	
}
//-->
</script>
</HEAD>


<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333"
ALINK="#336699" onLoad="init();">
</body>
</html>