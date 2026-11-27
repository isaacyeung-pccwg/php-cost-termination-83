<?php 
  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
  
$Action = _request_function('Action');
$Approver2 = _request_function('Approver2');
$Verifier3 = _request_function('Verifier3');
$Requester = _request_function('Requester');
$Approver1 = _request_function('Approver1');
$chkcreate = _request_function('chkcreate');
$Processor_2 = _request_function('Processor_2');
$Processor = _request_function('Processor');
$Fin_Approver = _request_function('Fin_Approver');
$Verifier2 = _request_function('Verifier2');
$Verifier = _request_function('Verifier');
$CFO_Approver = _request_function('CFO_Approver');
$CEO_Approver = _request_function('CEO_Approver');
$Fin_Verifier = _request_function('Fin_Verifier');
$Approver3 = _request_function('Approver3');
$ReqDate = _request_function('ReqDate');
$Requester = _request_function('Requester');
$PositionID = _request_function('PositionID');
$DeptID = _request_function('DeptID');
$CoEntity = _request_function('CoEntity');
$UrgentReason = _request_function('UrgentReason');
$Type = _request_function('Type');
$L_Ccy = _request_function('L_Ccy');
$Ccy = _request_function('Ccy');
$Rate = _request_function('Rate');
$row_num = _request_function('row_num');
if (array_key_exists ('uploadfile', $_FILES))
	$uploadfile_name = basename ((string) $_FILES ['uploadfile']['name']);
else
	$uploadfile_name = "";
$PayType = _request_function('PayType');
$InvoiceAmt = _request_function('InvoiceAmt');
$ChqAmt = _request_function('ChqAmt');
$Description = _request_function('Description');
$Vendor = _request_function('Vendor');
$VendorList = _request_function('VendorList');
$Vendor_EpicorCode = _request_function('Vendor_EpicorCode');
$Payee = _request_function('Payee');
$InvoiceNo = _request_function('InvoiceNo');
$Hid_InvoiceDate = _request_function('Hid_InvoiceDate');
$OffSet = _request_function('OffSet');
$offset_number = _request_function('offset_number');
$PmtAfterOffset = _request_function('PmtAfterOffset');
$PayMethod = _request_function('PayMethod');
$PayDesc = _request_function('PayDesc');
$Hid_DueDate = _request_function('Hid_DueDate');
if (array_key_exists ('userfile', $_FILES))
	$userfile_name = basename ((string) $_FILES ['userfile']['name']);
else
	$userfile_name = "";
$Attachment_lnk = _request_function('Attachment_lnk');
$Approver = _request_function('Approver');
$FormStatus = _request_function('FormStatus');
$RefNo = _request_function('RefNo');
$purchaseid = _request_function('purchaseid');
$err = _request_function('err');
$vip_count = _request_function('vip_count');
$supt_doc = _request_function('supt_doc');
$CreatorID = _request_function('CreatorID');
$doc_lnk = _request_function('doc_lnk');
$creator = _request_function('creator');

    //Check user's group
    //modified by karen 2007-09-07 7 region
  $SQL="SELECT StaffRegionID FROM tblReportingLevel WHERE LoginName='$PHP_AUTH_USER'";
  $res=mysqli_query($insightDBLink,$SQL);
  $row=mysqli_fetch_object($res);
  
  //modified by karen 2007-09-04 7 region
  $UserType=Find_StaffMainRegion($row->StaffRegionID ?? ""); //file in /phpInc/function.inc.php

  
  //modified by karen 2004-09-14
  $file_dir="/Attachment";
  
//  echo "<BR>userfile - ".$userfile_name;

// echo"<BR>PmtAfterOffset=".$PmtAfterOffset;
?>

<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<style type="text/css">
<!--
.style1 {color: #FF0000}
-->
</style>

<?php 
  if($Vendor){
   	$num=0;
   	$SQL="SELECT ID FROM tblVendor 
   	  WHERE CoName = '$Vendor' AND Type='$UserType'";
   	$result=mysqli_query($insightDBLink,$SQL);  
   	$num=mysqli_num_rows($result);
   	if(!$num){ // not in list, insert into tblVendor
		$currdatetime=date("Y-m-d H:i:s");
		
		//modified by karen 2008-12-04 #905 add Vendor_EpicorCode
   	  	$SQL="INSERT INTO tblVendor 
   	    		SET CoName='$Vendor', Type='$UserType', LastUpdatedBy='$PHP_AUTH_USER',
   	    		EpicorCode='$Vendor_EpicorCode',
			LastModifiedOn='$currdatetime'";
		//echo "<BR>".$SQL;
   	  	$result=mysqli_query($insightDBLink,$SQL);  
   	  
   	  	$SQL = "SELECT Max(ID) AS ID FROM tblVendor";
          	$result=mysqli_query($insightDBLink,$SQL);
          	$IDrow=mysqli_fetch_object($result);
          	$supplierid=$IDrow->ID;
          	$suppliername=$Vendor;
   	}else{
   	  	$vendor_row=mysqli_fetch_object($result); 
   	  	$supplierid=$vendor_row->ID;
   	  	$suppliername=$Vendor;
   	}
   	
   }
   else if($VendorList!=''){
        $SQL="SELECT CoName FROM tblVendor 
   	  WHERE ID = '$VendorList'";
   	$result=mysqli_query($insightDBLink,$SQL); 
   	$row=mysqli_fetch_object($result); 
   	$supplierid=$VendorList;
   	$suppliername=$row->CoName ?? "";
   }
  
 
 //modified by karen 2007-11-01 #448
 /* 
  if($Type=='Capex'){
    $SQL="SELECT Name FROM tblCapexSer
          WHERE BudgetNo='$Capextype'";
    $result=mysqli_query($insightDBLink,$SQL);
    $typerow=mysqli_fetch_object($result); 
    $purchasetype=$typerow->Name;
    $purchaseid=$Capextype;
  }else if($Type=='General'){
    $SQL="SELECT ACName FROM tblChqReqSer
          WHERE ACCode='$Generaltype'";
    $result=mysqli_query($insightDBLink,$SQL);
    $typerow=mysqli_fetch_object($result); 
    $purchasetype=$typerow->ACName;
    $purchaseid=$Generaltype;
  }  
  */


  if(trim($Action)=='save'){
    
   //===================================
   //modified by karen 2004-09-14 
   //copy file
	$filecheck=0;
	if($userfile_name){
		
		
		$userfile_name=trim($userfile_name);    
		//create directory if not exist
		if(!is_dir($file_dir)) mkdir($file_dir, 0777);
		
		// check if filename already exist.
		$test_file=$file_dir."/".$userfile_name;
		if(is_file($test_file)) {
			$err = 1;
			echo  "<div align='center'><font color='red'>Only attachment can not be saved.</font><br>Duplicate filename or file already exist. <br>Please rename your file and upload again.</div>";
		}
		else{
    			if(!copy($_FILES['userfile']['tmp_name'],"$file_dir/$userfile_name"))
    				echo "Copy file error";	
    		}
	}
	//add database	
	if(!$err) $Attach = "Attachment='$userfile_name', ";
	else $Attach="Attachment='', ";
	
	
	if($userfile_name) $tmp_Attach= $userfile_name;
	else $tmp_Attach="";
   //===================================
   
   //modified by karen 2004-10-05
   //add CoEntity, UrgentReason
   
   //modified by karen 2004-10-14 - add InvoiceAmt, PmtAfterOffset
   
   //modified by karen 2007-11-01 #448 
   //modified by karen 2007-12-12 #448
   if(!$Ccy){
   	$Ccy=$L_Ccy;
   	$Rate=1;
   } 
   
   //modified by karen 2008-11-18 #805 CR phase 2 remove RegionCode
   $SQL="INSERT INTO tblChqReq
      SET CreatedBy='$PHP_AUTH_USER', ReqDate='$ReqDate', 
      Requester='$Requester', Position='$PositionID', Department='$DeptID',
      Type='$Type', Ccy='$Ccy', Rate='$Rate', DueDate='$Hid_DueDate',
      PayType='$PayType', PurchaseType='$purchaseid', ChqAmt='$ChqAmt', Description='$Description',
      Vendor='$supplierid', Payee='$Payee', OffSet='$OffSet', InvoiceNo='$InvoiceNo', InvoiceDate='$Hid_InvoiceDate',
      PayMethod='$PayMethod', PayDesc='$PayDesc',
      CoEntity='$CoEntity', UrgentReason='$UrgentReason',
      InvoiceAmt='$InvoiceAmt', PmtAfterOffset='$PmtAfterOffset',
      ";
   
   //===================================
   //modified by karen 2004-09-13  
   $SQL .= "$Attach ";
   //===================================
      
      
  //===================================
  //modified by karen 2005-01-17
  if($Verifier) $NoOfVerifier=1;
  if($Verifier2) $NoOfVerifier=2;
  if($Verifier3) $NoOfVerifier=3;
  
  $SQL.=" NoOfVerifier='$NoOfVerifier', 
      	VerifiedBy='$Verifier', 
      	VerifiedBy2='$Verifier2', 
      	VerifiedBy3='$Verifier3', "; 
  //===================================
  
  //===============================
  //modified by karen 2005-01-17
  if($Approver1) $Approver=1;
  if($Approver2) $Approver=2;
  if($Approver3) $Approver=3;
  //===============================
  
  $SQL.=" NoOfApprover='$Approver', 
      	Approver1='$Approver1', 
      	Approver2='$Approver2', 
      	Approver3='$Approver3', "; 
      	
      	
  //======================================
  //modified by karen 2004-09-20
  $SQL .="FinVerifiedBy='$Fin_Verifier', 
  	 FinApprover='$Fin_Approver',
	 CFOApprover='$CFO_Approver',
	 CEOApprover='$CEO_Approver',
  	 ProcessedBy='$Processor', 
  	 ProcessedBy_2='$Processor_2', ";
  //====RAVI RAI ADDED CEO APPROVER 7 AUG 2006==================================
  
  
  //===================================================
  //modified by karen 2004-11-02 - add Attachment_lnk
  $SQL .="Attachment_lnk='$Attachment_lnk', ";
  $tmp_AttachLnk=$Attachment_lnk;
  //===================================================
  
  $SQL.="FormStatus='$FormStatus'";
  
  //echo "<BR>".$SQL."<BR><BR>";
  //end modified by karen 2004-07-05
  //===================================  
      
      
    if($result=mysqli_query($insightDBLink,$SQL)){
      $SQL = "SELECT Max(ID) AS ref FROM tblChqReq";
      $result=mysqli_query($insightDBLink,$SQL);
      $IDrow=mysqli_fetch_object($result);
      
      
      $ref=$IDrow->ref;
      if($ref<10){
       $RefNo='CR00000'.$ref;
      }
      else if($ref>=10 && $ref<100){
       $RefNo='CR0000'.$ref;
      }
      else if($ref>=100 && $ref<1000){
       $RefNo='CR000'.$ref;
      }
      else if($ref>=1000 && $ref<10000){
       $RefNo='CR00'.$ref;
      }
      else if($ref>=10000 && $ref<100000){
       $RefNo='CR0'.$ref;
      }
      else if($ref>=100000){
       $RefNo='CR'.$ref;
      }
      
      $SQL="UPDATE tblChqReq
        SET CRRefNo='$RefNo'
        WHERE ID='$ref'";
      
      $result=mysqli_query($insightDBLink,$SQL);
      
      
      //modified by karen 2007-11-01 #448
      for($k=0;$k<$row_num;$k++){
      		
      		//modified by karen 2008-11-18 #805 CR phase 2 add RegionCode
      		$tmp_RegionCode="RegionCode_".$k;
${$tmp_RegionCode} = $_POST[$tmp_RegionCode] ?? "";
      		$tmp_RegionCode=${$tmp_RegionCode};
      		
      		$tmp_Desc="Charge_Desc_".$k;
${$tmp_Desc} = $_POST[$tmp_Desc] ?? "";
      		$tmp_Desc=${$tmp_Desc};
      		
      		$tmp_Charge="Charge_".$k;
${$tmp_Charge} = $_POST[$tmp_Charge] ?? "";
      		$tmp_Charge=${$tmp_Charge};
      		if (!($tmp_Desc=="" and ($tmp_Charge==0 or $tmp_Charge=="") and $tmp_RegionCode==""))
			{
      		//modified by karen 2008-11-18 #805 CR phase 2 add RegionCode
      		$SQL="INSERT INTO tblChqReq_Details 
      			SET ChqReqID='$ref',
      			ChargeDesc='$tmp_Desc',
      			Amount='$tmp_Charge',
      			RegionCode='$tmp_RegionCode'
      			";		
      		//echo "<BR>".$SQL;
      		if(!mysqli_query($insightDBLink,$SQL)) echo "<BR>INSERT tblChqReq_Details error. SQL:".$SQL;
			}
      }//end for
	  $uploadfileerror=0;
	if($uploadfile_name){	
		
		$uploadfile_name=trim($uploadfile_name);    
		//create directory if not exist
		if(!is_dir($file_dir)) mkdir($file_dir, 0777);
		
		// check if filename already exist.
		$test_file=$file_dir."/CR".$ref."_".$uploadfile_name;
		if(is_file($test_file)) {
			$err = 1;
			echo  "<div align='center'><font color='red'>Batch Upload attachment can not be saved.</font><br>Duplicate filename or file already exist. <br>Please rename your file and upload again.</div>";
		}
		else{
    			if(!copy($_FILES['uploadfile']['tmp_name'],$test_file))
    				echo "Batch Upload File error";	
				else {

					$handle = fopen ($test_file,"r") or die("Open Batch Upload File Error");   
					$i=0;
					while ( (($data = fgetcsv ($handle, 1000, ",")) !== FALSE ) && $uploadfileerror==0) 
					{ 
						$i=$i+1;
						$SQL="SELECT RegionCode FROM tblRegionCode WHERE Active='1' and RegionCode='$data[0]'";
						//echo $SQL;
						$result=mysqli_query($insightDBLink,$SQL);
						//$row=mysqli_fetch_object($result);
						$num_rec=mysqli_num_rows($result);
      
						//echo "RegionCode[".$row->RegionCode."][".$num_rec."]";
						if ($data[0] != "RegionCode")
						{
							if (mysqli_num_rows($result)>=1)
							{
								//echo "OK";
								
								$ChargeDesc=str_replace('"','\"',$data[1]);
								$SQL="INSERT INTO tblChqReq_Details 
									SET ChqReqID='$ref',
									ChargeDesc=\"$ChargeDesc\",
									Amount='$data[2]',
									RegionCode='$data[0]'
									";	
								//echo "<br>".$SQL."<br>";
								if(!mysqli_query($insightDBLink,$SQL)) 
								{
									echo "<BR>Insert tblChqReq_Details error on row $row. SQL : ".$SQL."<br>";
									$uploadfileerror=1;
								}
									
							} else {
			echo  "<div align='center'><font color='red'>Batch Upload attachment can not be saved on item $i.<br>Region Code (".$data[0].") Error</font><br>Please correct the line and upload again.</div>";
			$uploadfileerror=1;
							}
						}
						$row++;  
      
					}			
					fclose ($handle);
				}
    		}
	}      
      
      $chkcreate=$PHP_AUTH_USER;
      
       ////////////////////////////////////////
      //start edit by karen 11-8-2003
      $Okay=1;
      
      for($j=1;$j<=$offset_number;$j++) {
          $OffSetAmt = "OffsetAmt" . $j;
          // echo "<BR>OffSetAmt=".$OffSetAmt;
          ${$OffSetAmt} = $_POST["$OffSetAmt"] ?? "";
          $OffSetAmt = ${$OffSetAmt};
          $OffSetTo = "OffsetTo" . $j;
          ${$OffSetTo} = $_POST["$OffSetTo"] ?? "";
          $OffSetTo = ${$OffSetTo};  //Invoice payment ID

          //start - edit by karen 2003-10-31
          //Get Type of Creator
          //modified by karen 2007-09-07 7 region

          $SQL = "Select StaffRegionID FROM tblReportingLevel where LoginName='$PHP_AUTH_USER'";
          $bdm_res = mysqli_query($insightDBLink, $SQL);
          $bdm_row = mysqli_fetch_object($bdm_res);
          //modified by karen 2007-09-04 7 region
          $UserType = Find_StaffMainRegion($bdm_row->StaffRegionID); //file in /phpInc/function.inc.php

          $DebtorID = 0;
          $table_str = '';
          if ($UserType == 'CA') $table_str = "tblInvoicePayment";
          else if ($UserType == 'BTN') $table_str = "tblInvoicePayment_BTN";
          else if ($UserType == 'BTNA') $table_str = "tblInvoicePayment_BTNA";

          if ($table_str) {
              $SQL = "SELECT DebtorID FROM $table_str where ID='$OffSetTo'";
              $res = mysqli_query($insightDBLink, $SQL);
              $row = mysqli_fetch_object($res);
              $DebtorID = $row->DebtorID ?? "";
          }
              //end - edit by karen 2003-10-31

//              $bdm_res = mysqli_query($insightDBLink, $SQL);
//              $bdm_row = mysqli_fetch_object($bdm_res);

              $SQL = "INSERT INTO tblChqReqOffset
                SET ChqReqID='$ref',
                OffSetAmt='$OffSetAmt',
                InvoicePaymentID='$OffSetTo',
                DebtorID='$DebtorID'";

              while ($Okay) {
       				if(mysqli_query($insightDBLink,$SQL)) break;
     			}
   		} // end for
	} // end if
    else
      echo "SQL error";
      
  }else if (trim($Action)=='edit'){
    
   //===================================
   //modified by karen 2004-09-14 
   //copy file
	$filecheck=0;
	if($userfile_name){
		
		
		$userfile_name=trim($userfile_name);    
		//create directory if not exist
		if(!is_dir($file_dir)) mkdir($file_dir, 0777);
		
		// check if filename already exist.
		$test_file=$file_dir."/".$userfile_name;
		if(is_file($test_file)) {
			$err = 1;
			echo  "<div align='center'><font color='red'>Only attachment can not be added.</font><br>Duplicate filename or file already exist. <br>Please rename your file and upload again.</div>";
		}
		else{
    			if(!copy($_FILES['userfile']['tmp_name'],"$file_dir/$userfile_name"))
    				echo "Copy file error";	
    		}
	}
	//add database	
	if($userfile_name && !$err) $Attach = "Attachment='$userfile_name', ";
	else $Attach="";
	
	if($userfile_name) $tmp_Attach=$userfile_name;
	else if($supt_doc) $tmp_Attach=$supt_doc;
	else $tmp_Attach="";
   //===================================
   
   
    //modified by karen 2004-10-03
    //add offset, CoEntity, UrgentReason
   //modified by karen  
    /*
    $SQL="UPDATE tblChqReq
      SET CreatedBy='$CreatorID', ReqDate='$ReqDate',
      Requester='$Requester', Position='$PositionID', Department='$DeptID',
      Type='$Type', CapexID='$Hid_CPRef', POID='$PORef', RecRef='$Rec', NoRecReason='$NoRecReason',
      Ccy='$Ccy', Rate='$Rate', DueDate='$Hid_DueDate',
      PayType='$PayType', PurchaseType='$purchaseid', ChqAmt='$ChqAmt', Description='$Description',
      Vendor='$supplierid', Payee='$Payee', OffSet='$OffSet',InvoiceNo='$InvoiceNo', PayMethod='$PayMethod', PayDesc='$PayDesc',
      CoEntity='$CoEntity', UrgentReason='$UrgentReason',
      ";
   */
   
   if(!$Ccy){
   	$Ccy=$L_Ccy;
   	$Rate=1;
   }
   
   //modified by karen 2005-03-23 - add Invoice Amount
   //modified by karen 2008-11-18 #805 CR phase 2 remove RegionCode
   $SQL="UPDATE tblChqReq
      SET CreatedBy='$CreatorID', ReqDate='$ReqDate',
      Requester='$Requester', Position='$PositionID', Department='$DeptID',
      Ccy='$Ccy', Rate='$Rate', DueDate='$Hid_DueDate',
      PayType='$PayType', ChqAmt='$ChqAmt', Description='$Description',
      Vendor='$supplierid', Payee='$Payee', OffSet='$OffSet',InvoiceNo='$InvoiceNo',
      InvoiceDate='$Hid_InvoiceDate', PayMethod='$PayMethod', PayDesc='$PayDesc',
      CoEntity='$CoEntity', UrgentReason='$UrgentReason', InvoiceAmt='$InvoiceAmt', 
      ";
    
   //===================================
   //modified by karen 2004-09-13  
   $SQL .= "$Attach ";
   //===================================
   
    
  //===================================
  //modified by karen 2005-01-17
  if($Verifier) $NoOfVerifier=1;
  if($Verifier2) $NoOfVerifier=2;
  if($Verifier3) $NoOfVerifier=3;
  
  $SQL.=" NoOfVerifier='$NoOfVerifier', 
      	VerifiedBy='$Verifier', 
      	VerifiedBy2='$Verifier2', 
      	VerifiedBy3='$Verifier3', "; 
  //===================================
  
  //===============================
  //modified by karen 2005-01-17
  if($Approver1) $Approver=1;
  if($Approver2) $Approver=2;
  if($Approver3) $Approver=3;
  //===============================
    
    
    //===================================
    //modified by karen 2004-07-05
   
    $SQL.=" NoOfApprover='$Approver', 
      	Approver1='$Approver1', 
      	Approver2='$Approver2', 
      	Approver3='$Approver3', "; 
  
  //======================================
  //modified by karen 2004-09-20
  $SQL .="FinVerifiedBy='$Fin_Verifier', 
  	 FinApprover='$Fin_Approver', 
	 CFOApprover='$CFO_Approver',
	 CEOApprover='$CEO_Approver',
  	 ProcessedBy='$Processor', 
  	 ProcessedBy_2='$Processor_2', ";
  //==============RAVI RAI ADDED CEO APPROVER 7 AUG 2006========================
  
  //modified by karen 2009-04-02 #1855
  $SQL .=" VerifiedStatus='', VerifiedDate='0000-00-00 00:00:00',
  	VerifiedStatus2='', VerifiedDate2='0000-00-00 00:00:00',
  	VerifiedStatus3='', VerifiedDate3='0000-00-00 00:00:00',
  	Status1='0', Date1='0000-00-00 00:00:00',
  	Status2='0', Date2='0000-00-00 00:00:00',
  	Status3='0', Date3='0000-00-00 00:00:00',
  	FinVerifiedStatus='', FinVerifiedDate='0000-00-00 00:00:00',
  	FinApprStatus='', FinApprDate='0000-00-00 00:00:00', 
  	CFOAppStatus='', CFOApprDate='0000-00-00 00:00:00',
  	CEOAppStatus='', CEOApprDate='0000-00-00 00:00:00',
  	ProcessStatus='0', ProcessDate ='0000-00-00 00:00:00',
  	";
  /*
	Veri_Comments='', Veri_Comments2='', Veri_Comments3='', FinVeri_Comments='', 
  	Appr1_Comments='', Appr2_Comments='', Appr3_Comments='', FinAppr_Comments='', 
	CFOAppr_Comments='', CEOAppr_Comments='', */
  
  //===================================================
  //modified by karen 2004-11-02 - add Attachment_lnk
  if($Attachment_lnk) $tmp_AttachLnk=$Attachment_lnk;
  else if($doc_lnk) $tmp_AttachLnk=$doc_lnk;
  else $tmp_AttachLnk="";
  $SQL .="Attachment_lnk='$tmp_AttachLnk', ";
  //===================================================
  
    $SQL.="FormStatus='$FormStatus' WHERE ID='$RefNo'";
    //end modified by karen 2004-07-05
    //===================================
    
    $result=mysqli_query($insightDBLink,$SQL);
    
    ///////////////////////////////////
	//start edit by karen 12-8-03
	//delete tblChqReqOffset
	$SQL="DELETE FROM tblChqReqOffset WHERE ChqReqID='$RefNo'";
	if($result=mysqli_query($insightDBLink,$SQL)){
   		$Okay=1;
		for($i=1;$i<=$offset_number; $i++){
   			$OffSetAmt="OffsetAmt".$i;
   			//echo "<BR>OffSetAmt=".$OffSetAmt;
${$OffSetAmt} = $_POST["$OffSetAmt"] ?? "";
  			$OffSetAmt=${$OffSetAmt};
     			$OffSetTo="OffsetTo".$i;
${$OffSetTo} = $_POST["$OffSetTo"] ?? "";
     			$OffSetTo=${$OffSetTo}; 	//Invoicepayment ID
     			
     			//start - edit by karen 2003-10-31
      	  		//Get Type of Creator
      	  		//modified by karen 2007-09-07 7 region
      	  		$SQL="Select StaffRegionID FROM tblReportingLevel where LoginName='$PHP_AUTH_USER'";
      	  		$bdm_res=mysqli_query($insightDBLink,$SQL);
      	  		$bdm_row=mysqli_fetch_object($bdm_res);
      	  		//modified by karen 2007-09-04 7 region
  			$UserType=Find_StaffMainRegion($bdm_row->StaffRegionID); //file in /phpInc/function.inc.php

            $DebtorID = 0;
            $table_str = '';
      	  		if($UserType=='CA') $table_str="tblInvoicePayment";
          		else if($UserType=='BTN') $table_str="tblInvoicePayment_BTN";
          		else if($UserType=='BTNA') $table_str="tblInvoicePayment_BTNA";

                  if ($table_str) {
                      $SQL="SELECT DebtorID FROM $table_str where ID='$OffSetTo'";
                      $res=mysqli_query($insightDBLink,$SQL);
                      $row=mysqli_fetch_object($res);
                      $DebtorID = $row->DebtorID ?? "";
                  }

          		//end - edit by karen 2003-10-31
     			
			$SQL="INSERT INTO tblChqReqOffset
			 	SET ChqReqID='$RefNo',
		  		OffSetAmt='$OffSetAmt',
		  		InvoicePaymentID='$OffSetTo',
			  	DebtorID='$DebtorID'";
     			//echo $SQL;
			while ($Okay) {
       				if(mysqli_query($insightDBLink,$SQL)) break;
     			}	
   		} // end for
	} // end if
	else "Delete tblChqReqOffset error!";
	//end edit by karen 12-8-03  
	///////////////////////////////////
	
	
	//
	 $sql_count = "Select count(*) from tblVendorAttr where VendorID = 
 (Select Vendor from tblChqReq where ID = '$RefNo') and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
 $DBT1_max_id = mysqli_query($insightDBLink,$sql_count);
 $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
 $vip_count = $DBTrow_2[0];
    
    
    $SQL = "SELECT ID, CRRefNo FROM tblChqReq
      WHERE ID='$RefNo'";
    $result=mysqli_query($insightDBLink,$SQL);
    $RefRow=mysqli_fetch_object($result);
    
    $chkcreate=$CreatorID;
      
  } else
    echo "error";
  
// get english name of creater, requester, all approver
  $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, LoginName, tblCountry.Currency
    FROM tblStaffInfo
    LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID"; 
  $result=mysqli_query($insightDBLink,$SQL);
  while($row=mysqli_fetch_object($result)){
    $StaffNameEnglish = ($row->StaffNameLast ?? "") .", ".($row->StaffNameFirst ?? "");
    if($row->StaffNickname ?? false ) { 
      $StaffNameEnglish .= ", ".($row->StaffNickname ?? ""); 
    }
    if($chkcreate==($row->LoginName ?? "")){
     $creator=$StaffNameEnglish;
    }
    if($Requester==($row->LoginName ?? "")){
      $requester=$StaffNameEnglish;    
      $local_ccy=$row->Currency;
    }
    if($Approver1==($row->LoginName ?? "")){
      $approver1=$StaffNameEnglish;
    }
    if($Approver2==($row->LoginName ?? "")){
      $approver2=$StaffNameEnglish;
    }
    if($Approver3==($row->LoginName ?? "")){
      $approver3=$StaffNameEnglish;
    }
    
    //================================
    //modified by karen 2004-07-05
    if($Verifier==($row->LoginName ?? "")){
      $verifier=$StaffNameEnglish;
    }
    //================================
    
    //================================
    //modified by karen 2005-01-17
    if($Verifier2==($row->LoginName ?? "")){
      $verifier2=$StaffNameEnglish;
    }
    if($Verifier3==($row->LoginName ?? "")){
      $verifier3=$StaffNameEnglish;
    }
    //================================
    
    //================================
    //modified by karen 2004-09-20
    if($Fin_Verifier==($row->LoginName ?? "")){
      $fin_verifier=$StaffNameEnglish;
    }
    if($Fin_Approver==($row->LoginName ?? "")){
      $fin_approver=$StaffNameEnglish;
    }
	//RAVI RAI ADDED 7 AUG 2006
	if($CFO_Approver==($row->LoginName ?? "")){
      $CFO_Approver=$StaffNameEnglish;
    }
	//RAVI RAI ADDED 7 AUG 2006
	if($CEO_Approver==($row->LoginName ?? "")){
      $CEO_Approver=$StaffNameEnglish;
    }
	//RAVI RAI ADDED 7 AUG 2006
    if($Processor==($row->LoginName ?? "")){
      $processor=$StaffNameEnglish;
    }
    if($Processor_2==($row->LoginName ?? "")){
      $processor_2=$StaffNameEnglish;
    }
    //================================
    
  }
  
// get the name of Position  
  $SQL="SELECT TitleName 
    FROM tblTitle
    WHERE ID='$PositionID'"; 
  $result=mysqli_query($insightDBLink,$SQL);
  $row=mysqli_fetch_object($result); 
  $position=($row->TitleName ?? "");
  
// get the name of Department
  $SQL="SELECT DeptName 
    FROM tblDepartment
    WHERE ID='$DeptID'"; 
  $result=mysqli_query($insightDBLink,$SQL);
  $row=mysqli_fetch_object($result); 
  $department=($row->DeptName ?? "");
 
?>





<script>
function printbtn(){
	window.print();
}

function exitbtn(){ 
  opener.history.go(0);
  window.close();
}

function GetXmlHttpObject() { 
	if (window.XMLHttpRequest)
		return new XMLHttpRequest();
	if (window.ActiveXObject)
		return new ActiveXObject("Microsoft.XMLHTTP");
	return null;
}

function CheckInput(ChqReqID)
{
	var temp="";
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert ('Your Browswer does not support real time checking.');
	var url = 'responsexml.php?ChqReqID='+ChqReqID+'&type=CheckSubmit';
	xmlhttp.open('GET', url, false);
	//alert(url);
	xmlhttp.send(null);
	if (xmlhttp.readyState == 4) {
		temp=xmlhttp.responseText;
		return temp;
	}
}
 
function submit(){
  <?php  if(trim($Action)=='save'){?>
 		temp=CheckInput('<?php echo $ref?>');
	<?php   }else if(trim($Action)=='edit'){ ?>
 		temp=CheckInput('<?php echo $RefRow->ID;?>');
	<?php  }?>
		if (temp)
		{
			alert(temp);
			return;
		}
  document.FrmCR.submit();
}
</script>

<title>Payment Requisition</title>	
</head>
	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" 
alink="#336699" >

<?php 
  if(trim($Action)=='save'){
    echo "<img src='".$insight_root."/okay-icon.gif'><font size='2'>Your record has been saved!! Your reference number is </font>";
    echo "<font color='red' size='2'><b>$RefNo</b></font>";
	$tempChqReqID=$ref;
  }else if(trim($Action)=='edit'){
    echo "<font size='2'>Your record with reference number : <font color='red'><b>$RefRow->CRRefNo</b></font> has been saved again!! </font>";  
	$tempChqReqID=$RefRow->ID;
  }
?>

<CENTER>
<form name="FrmCR" action="CR_Submit.php" method="post">
    <table width="700" border="0" cellspacing="0" cellpadding="0">
      <tr> 
        <td class="THeader" width="696">Payment Requisition Application
          <?php  
            if(trim($Action)=='save'){
      		echo "<input type='hidden' name='RefID' value='$IDrow->ref'>";
       	    }else if(trim($Action)=='edit'){
      		echo "<input type='hidden' name='RefID' value='$RefNo'>";
    	    }
    	  ?>
        </td>
      </tr>
      <tr class="TContent" valign="top"> 
        <td> 
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="100" height="25">Created By :</td>
              <td width="300" height="25"> 
                <?php  echo $creator ?>
              </td>
              <td width="100" height="25">Request Date :</td>
              <td height="25"> 
                <?php  echo $ReqDate ?>
              </td>
            </tr>
            <tr> 
              <td width="100" height="25">Requester : </td>
              <td width="300" height="25"> 
                <?php  echo $requester; ?>
              </td>
              <td width="100" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
            <tr> 
              <td width="100" height="25">Position : </td>
              <td width="300" height="25"> 
                <?php  echo $position; ?>
              </td>
              <td width="100" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
            <tr> 
              <td width="100" height="25">Department : </td>
              <td width="300" height="25"> 
                <?php  echo $department; ?>
              </td>
              <td width="100" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
          
          <?php  //modified by karen 2004-10-05 ?>   
            <tr> 
              <td width="100" height="25">Company : 
              </td>
              <td width="350" height="25"> 
               <?php 
                    $SQL="SELECT * FROM tblCo_Entities
                      WHERE CoCode='$CoEntity'";
                    $result=mysqli_query($insightDBLink,$SQL);
                    $row=mysqli_fetch_object($result);
                    echo ($row->CoName ?? "");
              ?>
              </td>
              <td width="100" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
            <?php  //modified by karen 2008-11-18 #805 CR phase - remove RegionCode ?>
           
        <?php  //modified by karen 2004-10-05 ?>
          </table>
          <hr size="1" noshade>
          </td>
      </tr>
      
      
       <?php //modified by karen 2004-10-05 ?>
      <tr class="TContent">
      <td>
      	<table width="100%" border="0" cellspacing="0" cellpadding="2">
      	<tr>
      		<td width="300"><b>Please input reason if you wish to move to urgent case :</b></td>
      		<td><?php echo $UrgentReason?></td>
      	</tr>
      	</table>
      </td>
      </tr>
      <?php //modified by karen 2004-10-05 ?>
      
      
      <tr class="TContent"> 
	  
        <td valign="top"> 
        
          <p><span class="Title">Currencies Setup</span></p>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="#999999">
            <tr height='20'> 
              <td class="Title" width="300" bgcolor="999999"><font color="#FFFFFF">Country 
                </font></td>
              <td class="Title" bgcolor="#999999" width="200"><font color="#FFFFFF">Ccy</font></td>
              <td class="Title" bgcolor="#999999"><font color="#FFFFFF">FX Rates</font></td>
            </tr>
            <tr height='20'> 
              <td width="300">Local</td>
              <td width="200"><?php  echo $local_ccy; ?></td>
              <td>1.000</td>
            </tr>
            <?php 
              if($Ccy!=''){
                echo "<tr height='20'><td width='300'>Foreign currency :</td>";
                echo "<td width='200'>$Ccy</td>";
                echo "<td>$Rate</td></tr>";
              }	
            ?> 
          </table>
          
          
         
          <p>&nbsp;</p>
          
          
          <table border="0" cellspacing="0" cellpadding="0">
          <tr>
                <td width="200"><b><span class="Title">Payment Details</span></b></td>
	  </tr>
          </table>
          
          <p>&nbsp;</p>
       
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="#999999">
          <?php  // if($row_num){ ?>
                  <tr>
                    <td width="200"><b><font size="1"><u>Purchase Type</u></font></b></td>
	    	    <td width="100"><b><font size="1"><u>Sub-Type</u></font></b></td>
                    <td width="100"><b><font size="1"><u>Charge-Type</u></font></b></td>
                    
                    <?php  //modified by karen 2008-11-18 #805 ?>
                    <td width="200"><b><font size="1"><u>Region Code</u></font></b></td>
                  
                    <td width="300"><b><font size="1"><u>Charge Description</u></font></b></td>
                    <td width="60"><b><font size="1"><u>Amount</u></font></b></td>
                   </tr>
        <?php  //} ?>
        
        <?php  
        
			$SQL="select * from tblChqReq_Details where ChqReqID=$tempChqReqID order by ID";
			//echo $SQL;
			  $dresult=mysqli_query($insightDBLink,$SQL);
			  while($detailrow=mysqli_fetch_object($dresult)){
		?>
        	 <tr>
                    <td>&nbsp</td>
	    	    <td>&nbsp</td>
	    	    <td>&nbsp</td>
	    	    
                    <?php  //modified by karen 2008-11-18 #805 CR phase 2 ?>
                    <td><?php  echo $detailrow->RegionCode;?>&nbsp</td>
                    <td><?php  echo $detailrow->ChargeDesc;?>&nbsp</td>
                    <td><?php  echo $detailrow->Amount;?>&nbsp</td>
                 </tr>
<?php  } ?>
         <tr>
         	<?php  //modified by karen 2008-11-18 #805 CR phase 2 change colspan from 4 to 5?>
         	<td colspan="5" align="right"><b>Total:</b></td>
         	<td><?php 
						$SQL="select sum(Amount) as SumAmount from tblChqReq_Details where ChqReqID=$tempChqReqID";
			//echo $SQL;
			  $dresult=mysqli_query($insightDBLink,$SQL);
			  $detailrow=mysqli_fetch_object($dresult); ?>

         	<?php  echo $detailrow->SumAmount; ?>
         	</td>
         </tr>
         </table>
          
          <p><span class="Title">Payment</span> 
            <?php 
                  if($PayType=='F') echo "-- -- Full payment";
                  else if($PayType=='P') echo "-- -- Partial payment";
                ?>
          </p>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
            
            <?php  //modified by karen 2004-10-14 ?>
             <tr> 
              <td width="200">Invoice Amount : </td>
              <td colspan= "3"> 
              <?php 
              	echo $Ccy;
                echo " ".number_format($InvoiceAmt,2); 
              ?>
              </td>
            </tr>
            <?php  //modified by karen 2004-10-14 ?>
            
            <tr> 
              <td class="Title" bgcolor="999999" width="200"><font color="#FFFFFF">Payment 
                Amount : </font></td>
              <td bgcolor="999999" width="250"><font color="#FFFFFF"><b>
                <?php  
                	echo $Ccy;
                	echo " ".number_format($ChqAmt,2); 
                ?>
                </b></font></td>
                 <td class="Title" bgcolor="#999999" width="150"><font color="#FFFFFF"> 
                Local Amount : </font> </td>
              <td width="100" bgcolor="999999"><font color="#FFFFFF"><b>
                <?php  
                if($Rate) $Local_Amt=$ChqAmt*$Rate; 
                else $Local_Amt=$ChqAmt; 
                
                $Local_Amt=round(($Local_Amt)*100)/100;
                echo $local_ccy." ".number_format($Local_Amt,2); ?>
                </b></font></td>
              </tr>
           
            <tr height="50"> 
              <td width="200" >Brief Description of expenditure incurred for :</td>
              <td colspan="3"> 
                <?php  
                if($Description)
                  echo str_replace("\n", "<br>", $Description); 
                else echo "&nbsp;";
              ?>
              </td>
            </tr>
            <tr height="20"> 
              <td width="200">Vendor :</td>
              <td colspan="3">
            <?php  if ( $vip_count > 0) { ?> <span class="style1"> <?php   }  ?>&nbsp; <?php  echo $suppliername; ?><?php  if ( $vip_count > 0) { ?> </span><?php   }  ?>
	   
			   
			  
              </td>
            </tr>
            <tr height="20"> 
              <td width="200">Payee :</td>
              <td colspan="3"> 
                <?php  
                  if($Payee) echo $Payee; 
                  else echo "&nbsp;";
                ?>
              </td>
            </tr>
             </tr>
             <tr height="20"> 
              <td width="200">Invoice number :</td>
              <td colspan="3"> 
                <?php  
                  echo $InvoiceNo; 
                ?>
              </td>
            </tr>
            
            <tr height="20"> 
              <td width="200">Invoice Date :</td>
              <td colspan="3"> 
                <?php  
                  echo $Hid_InvoiceDate; 
                  
                ?>
              </td>
            </tr>
            
            <tr height="20">
              <td width="200">Offset with Invoice :</td>
              <td colspan="3">
                <?php 
                	if($OffSet=='Y'){
                		 echo "Yes";
                		 for($j=1;$j<=$offset_number;$j++){
                		 	$OffsetAmt="OffsetAmt".$j;
${$OffsetAmt} = $_POST[$OffsetAmt] ?? "";
                		 	$OffsetAmt=${$OffsetAmt};
                		 	$OffsetTo="OffsetTo".$j;
${$OffsetTo} = $_POST[$OffsetTo] ?? "";
                		 	$OffsetTo=${$OffsetTo};  //Invoice payment ID
                		 	
                		 	$SQL="SELECT CONCAT(CoName,' (',Ccy,')') As CoName from $table_str
                		 		left join tblDebtor on $table_str.DebtorID=tblDebtor.ID
                		 		where $table_str.ID='$OffsetTo'";
                		 	$db_res=mysqli_query($insightDBLink,$SQL);
                		 	$db_row=mysqli_fetch_object($db_res);
                		 	if($OffsetAmt){
                		 		echo "<br>Offset amount : ";
                				if($Ccy!='')echo $Ccy;
                				else echo $local_ccy;
                				echo number_format($OffsetAmt,2);
                				echo " / Offet To : ".$db_row->CoName;
                		 	}//end if
                		 }//end for
                		
                		//modified by karen 2004-10-14
                		echo "<BR>Payment after offset: ";
                		if($Ccy!='')echo $Ccy;
                		else echo $local_ccy;
                		echo " ".number_format($PmtAfterOffset,2);
              			//modified by karen 2004-10-14
                	}
                	else if($OffSet=='N')echo "No";
                ?>
              </td>
            </tr>
            <tr height="20"> 
              <td width="200">Payment Method :</td>
              <td colspan="3"> 
                <?php  
                  if($PayMethod==1)  echo "By Cheque";
                  else if($PayMethod==2)  echo "By Remittance";
                  else if($PayMethod==3){
                  	  echo "Others -- ".$PayDesc;
                  }
                  
                ?>
              </td>
            </tr>
            <tr height="20"> 
              <td width="200">Payment Due Date :</td>
              <td colspan="3"> 
                <?php  
                  echo $Hid_DueDate; 
                  
                ?>
              </td>
            </tr>
            
             <?php  //modified by karen 2004-09-14 ?> 
            <TR class=TContent> 
        	<TD width="200">Supporting Doc. :</TD>
       		 <td colspan="3"><?php echo $tmp_Attach?>
         	 <?php 
         	 //modified by karen 2004-11-02
         	 if($tmp_AttachLnk){
         	 	if($tmp_Attach) echo ", ";
         	 	echo $tmp_AttachLnk." (slave)";
         	 }
         	 ?>
         	 </TD>
      	   </TR>
           <?php  //modified by karen 2004-09-14 ?> 
         
          </table>
          <p>&nbsp;</p>
	</td>
      </tr>
      <tr class="TContent"> 
        <td valign="top">
          <p>&nbsp;</p>
         
          
          
          <?php  //modified by karen 2004-12-16 ?>
           <table width="100%" border="0" cellspacing="0" cellpadding="0">
             <tr>
             <td colspan="2">
             <b>Spending Authorization<br>
             ==================================================================</b>
             </td>
             </tr>
           </table>
           <?php  //modified by karen 2004-12-16 ?>
             
         <?php  //modified by karen 2005-01-17 ?>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="175" height="25">No. of Verifier :</td>
              <td height="25"> 
               <?php  echo $NoOfVerifier; ?></td>
            </tr>
            <tr> 
             <td height="25" width="190">Verifier 1 : </td>
             <td height="25" colspan="3"> 
             <?php  echo $verifier ?>
             </td>
           </tr>
        
        <?php 
          if($NoOfVerifier=='2'||$NoOfVerifier=='3'){
	      
            echo "<tr><td width='183' height='25'>Verifier 2: </td>";
            echo "<td>$verifier2</td></tr>";
          }
          if ($NoOfVerifier=='3'){
    	      
            echo "<tr><td width='183' height='25'>Verifier 3: </td>";
            echo "<td>$verifier3</td></tr>";
          }
        ?>
         
          </table> 
          <?php //end modified by karen 2005-01-17 ?>
          
         
          <?php //================================
              //modified by karen 2004-09-07
         ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
             <td colspan="3">
             	<br>**********************************************************************************************<br>
             	<font size="1">IMPORTANT : Approver can only be <font color='red'>2nd level verifier</font> if the total amount requested > <font color='red'>US$100,000</font>.<br>
             	you should get further approval from PCCW group finance upon EVO approval</font><br>
               	**********************************************************************************************
             </td>
            </tr>
         </table>
         <?php   
              //================================
         ?> 
         
         
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="175" height="25">No. of Approver :</td>
              <td height="25"> 
               <?php  echo $Approver; ?></td>
            </tr>
            <tr> 
             <td height="25" width="190">Approver 1 : </td>
             <td height="25" colspan="3"> 
             <?php  echo $approver1 ?>
             </td>
           </tr>
        
        <?php 
          if($Approver=='2'||$Approver=='3'){
	      
            echo "<tr><td width='183' height='25'>Approver 2: </td>";
            echo "<td>$approver2</td></tr>";
          }
          if ($Approver=='3'){
    	      
            echo "<tr><td width='183' height='25'>Approver 3: </td>";
            echo "<td>$approver3</td></tr>";
          }
        ?>
        
        
           <?php  //modified by karen 2004-12-16 ?>
            <tr><td colspan="2" height="50"></td></tr>
           
            <tr>
            <td colspan="2">
            <b>Payment Authorization<br>
            ==================================================================</b>
            </td>
            </tr>
            <?php  //modified by karen 2004-12-16 ?>
          
          
          <?php  //modified by karen 2004-09-20 ?>
          <tr> 
             <td height="25" width="175">Fin. Verifier *:  </td>
             <td height="25"><?php  echo $fin_verifier ?>
             </td>
           </tr>
          <?php //end modified by karen 2004-09-20 ?>
        
         <?php  //modified by karen 2004-09-20 ?>
            <tr> 
             <td height="25" width="175">Fin. Approver *:  </td>
             <td height="25">
             <?php  
             //modified by karen 2004-11-26
             if($Fin_Approver=='NA') echo "(No need to select fin. approver)";
             else echo $fin_approver; 
             ?>
             </td>
           </tr>
		   <?php  //KIT CHU ADDED 22 MARCH 2011 ?>
		    <tr> 
             <td height="25" width="175">BU CFO Approver :  </td>
             <td height="25">
             <?php  
             //modified by karen 2004-11-26
             if($CFO_Approver=='NA') echo "(No need to select BU CFO approver)";
             else echo $CFO_Approver; 
             ?>
             </td>
           </tr>
			 <?php  //KIT CHU ADDED 22 MARCH 2011 ?>
		   <?php  //RAVI RAI ADDED 7 AUGUST 2006 ?>
		    <tr> 
             <td height="25" width="175">CEO Approver :  </td>
             <td height="25">
             <?php  
             //modified by karen 2004-11-26
             if($CEO_Approver=='NA') echo "(No need to select CEO approver)";
             else echo $CEO_Approver; 
             ?>
             </td>
           </tr>
			 <?php  //RAVI RAI ADDED 7 AUGUST 2006 ?>
           <tr> 
             <td height="25" width="175">Processor *:  </td>
             <td height="25"><?php  echo $processor; ?>
             </td>
           </tr>
           <tr> 
             <td height="25" width="175">Payment Processor *:  </td>
             <td height="25"><?php  echo $processor_2; ?>
             </td>
           </tr>
          <?php //end modified by karen 2004-09-20 ?>
        
          <tr> 
            <td width="190" height="25">Status : </td>
            <td height="25" width="574">Saved</td>
          </tr>
          <tr> 
            <td height="25" colspan="2"><div align="right"><input type="button" value="Print" onclick="printbtn()" class="W100">
            <?php  
              if($PHP_AUTH_USER==$Requester){
                 echo "<input type='button' value='Submit' onclick='submit()' class='W100'>"; 
              }
           ?>
           <input type="button" value="Exit" onclick="exitbtn()" class="W100">
           </div></td>
         </tr>
       </table>
       <p>&nbsp;</p>
     </td>
   </tr>
 </table>
</form>
</CENTER>

</BODY>
</HTML>
