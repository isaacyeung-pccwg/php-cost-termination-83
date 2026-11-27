<?php 


  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once($insight_phpInc_path . "/email.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
  
$ID = _request_function('ID');
$Verifier = _request_function('Verifier');
$Frm = _request_function('Frm');
  
//echo "<BR>ID=".$ID;
//echo "<BR>Verifier=".$Verifier;
//echo "<BR>Frm=".$Frm;
  
 
  

  
   //Check user's group
  $SQL="SELECT StaffRegionID FROM tblReportingLevel WHERE LoginName='$PHP_AUTH_USER'";
  $res=mysqli_query($insightDBLink,$SQL);
  $row=mysqli_fetch_object($res);
  
  //modified by karen 2007-09-04 7 region
  $UserType=Find_StaffMainRegion($row->StaffRegionID); //file in /phpInc/function.inc.php


 

?>
<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<?php   

  
  // get action date
  $date=date("Y-m-d H:i:s");
 
 
  //modified by karen 2007-11-08 #448
	for($z=0;$z<$row_num;$z++){
		$tmp_DetailsID="ChargeID_".$z;
${$tmp_DetailsID} = $_POST[$tmp_DetailsID] ?? "";
		$tmp_DetailsID=${$tmp_DetailsID};
		
		$tmp_ChrType="Chr_Type_".$z;
${$tmp_ChrType} = $_POST[$tmp_ChrType] ?? "";
		$tmp_ChrType=${$tmp_ChrType};
		
		$tmp_SRID="SRID_".$z;
${$tmp_SRID} = $_POST[$tmp_SRID] ?? "";
		$tmp_SRID=${$tmp_SRID};
		
		$tmp_Desc="Charge_Desc_".$z;
${$tmp_Desc} = $_POST[$tmp_Desc] ?? "";
      		$tmp_Desc=${$tmp_Desc};
      		
      		//modified by karen 2008-11-18 #805 CR phase 2
      		$tmp_RegionCode="RegionCode_".$z;
${$tmp_RegionCode} = $_POST[$tmp_RegionCode] ?? "";
      		$tmp_RegionCode=${$tmp_RegionCode};
      		      		
      		$tmp_Charge="Charge_".$z;
${$tmp_Charge} = $_POST[$tmp_Charge] ?? "";
      		$tmp_Charge=${$tmp_Charge};
      		
      		$tmpDBChargeID="tmpChargeID_".$z;
${$tmpDBChargeID} = $_POST[$tmpDBChargeID] ?? "";
      		$tmpDBChargeID=${$tmpDBChargeID};
      		
      		//echo "<BR><br>tmp_DetailsID=".$tmp_DetailsID;
      		//echo "<BR>tmp_ChrType=".$tmp_ChrType;
      		//echo "<BR>tmp_SRID=".$tmp_SRID;
      		//echo "<BR>tmp_Desc=".$tmp_Desc;
      		//echo "<BR>tmp_RegionCode=".$tmp_RegionCode;
      		//echo "<BR>tmp_Charge=".$tmp_Charge;
      		//echo "<BR>tmpDBChargeID=".$tmpDBChargeID;
      		


     		$chargeID_str="ChargeID='$tmp_ChrType', SalesID='$tmp_SRID',";
      		/*
      		if(!$tmpDBChargeID) {
      			$chargeID_str="ChargeID='$tmp_ChrType', SalesID='$tmp_SRID',";
      		}else {
      			$chargeID_str="";
      		}//end if-else
      		*/
      		
      		//modified by karen 2008-11-18 #805 CR phase 2 
      		$SQL="UPDATE tblChqReq_Details
      			SET $chargeID_str      			
      			ChargeDesc='$tmp_Desc',
      			RegionCode='$tmp_RegionCode',
      			Amount='$tmp_Charge'
      			WHERE ID='$tmp_DetailsID' and ChqReqID='$ID'";
      		//echo "<BR>".$SQL;
      		if(!mysqli_query($insightDBLink,$SQL)) {
      			echo "<BR>Update tblChqReq_Details error. SQL : ".$SQL;
			$okay=0;
		}else $okay=1;
      		
	}//end for
    
 
  
 
?>





<script>
function exitbtn(){ 
	<?php  if ($Frm!='Outlook') {?>
  if(opener){
    opener.history.go(0);
  }
  <?php  } ?>
  window.close();
}
</script>

<title>Payment requisition</title>	
</head>
	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" 
alink="#336699" >
<center>
<?php  if($okay){ ?>
	<font><img src='<?php echo $insight_root?>/okay-icon.gif'>The Purchase Details of <font color='red'><b><?php  echo $matchrow->CRRefNo; ?></b></font> has been updated.</font>
	<p>
<?php  }else{ ?>
	<font><img src='<?php echo $insight_root?>/error-icon.gif'>The Purchase Details of <font color='red'><b><?php  echo $matchrow->CRRefNo; ?></b></font> cannot been updated.</font>
	<p>
<?php  } //end if-else ?>
	<input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>
</center>  

</BODY>
</HTML>
