<?php 
 $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once("CR_Common.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");

$ID = _request_function('ID');
$Action = _request_function('Action');
$Veri = _request_function('Veri');
$FinVeri = _request_function('FinVeri');
$FinAppr = _request_function('FinAppr');
$CfoAppr = _request_function('CfoAppr');
$CeoAppr = _request_function('CeoAppr');
$Str4 = _request_function('Str4');
$Str2 = _request_function('Str2');
$Str21 = _request_function('Str21');
$Str3 = _request_function('Str3');
$Str6 = _request_function('Str6');
$Str31 = _request_function('Str31');
$Str1 = _request_function('Str1');
$Str7 = _request_function('Str7');
$Str11 = _request_function('Str11');
$Str5 = _request_function('Str5');
$Str41 = _request_function('Str41');
$Frm = _request_function('Frm');
$row_num = _request_function('row_num', 0);
$verifierid3 = _request_function('verifierid3');
$offset_number = _request_function('offset_number', 0);
$verifierid2 = _request_function('verifierid2');
$approver3id = _request_function('approver3id');
$tmp_Ccy = _request_function('tmp_Ccy');
$CFOApprover = _request_function('CFOApprover');
$approver2id = _request_function('approver2id');
$approver2 = _request_function('approver2');
$approver3 = _request_function('approver3');
$RecurTotal = _request_function('RecurTotal', 0);
$OffSet = _request_function('OffSet');
$Status1 = _request_function('Status1');
$Status2 = _request_function('Status2');
$Status3 = _request_function('Status3');

?>

<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<script type="text/javascript" src="<?php echo $insight_root?>/common.js"></script>
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">
<script src="<?php echo $insight_root?>/mainFunction.js"></script>
<SCRIPT type="text/javascript" src="function_finance.js"></SCRIPT>
<script type="text/javascript" src="cr_common.js"></script>
<style type="text/css">
<!--
.style1 {color: #FF0000}
-->
</style>

<?php
$ChkStatus = '';
//kit chu added 21 Mar 2011
//Default CFO approver
$SQL_CFO="SELECT a.StaffNameFirst, a.StaffNameLast, a.StaffNickname, a.LoginName
FROM tblStaffInfo a, tblStaffGps b 
WHERE a.loginName=b.loginName and b.GroupID= 'PRCFO' ";
$result_CFO=mysqli_query($insightDBLink,$SQL_CFO);
  
$row_CFO=mysqli_fetch_object($result_CFO);  
$CFONameEnglish=$row_CFO->StaffNameLast.", ".$row_CFO->StaffNameFirst;
if($row_CFO->StaffNickname) { $CFONameEnglish .= ", ".$row_CFO->StaffNickname; }

$CFO_Login=$row_CFO->LoginName;

//ravi rai added 17 Aug 2006
//Default CEO approver
$SQL_CEO="SELECT a.StaffNameFirst, a.StaffNameLast, a.StaffNickname, a.LoginName
FROM tblStaffInfo a, tblStaffGps b 
WHERE a.loginName=b.loginName and b.GroupID= 'PRCA' ";
$result_CEO=mysqli_query($insightDBLink,$SQL_CEO);
  
$row_CEO=mysqli_fetch_object($result_CEO);  
$CEONameEnglish=$row_CEO->StaffNameLast.", ".$row_CEO->StaffNameFirst;
if($row_CEO->StaffNickname) { $CEONameEnglish .= ", ".$row_CEO->StaffNickname; }

$CEO_Login=$row_CEO->LoginName;

      $sql_count = "Select count(*) from tblVendorAttr where VendorID = 
 (Select Vendor from tblChqReq where ID = '$ID') and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
 $DBT1_max_id = mysqli_query($insightDBLink,$sql_count);
 $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
 $vip_count = $DBTrow_2[0];
  


//Ravi Rai added 17 aug 2006
 //=========================================
 //modified by karen 2004-09-12
 //modified by karen 2004-09-20 - add FinVerifiedBy, FinApprover, FinVeri_Attachment, FunVeri_Attachment
 //modified by karen 2004-10-05 - add UrgentReason, Company
 
 
  
  //modified by karen 2004-09-14 - add Attachment
  //modified by karen 2004-10-13 - add ProcessedBy_2
  //modified by karen 2004-10-14 - add InvoiceAmt, PmtAfterOffset
  //modified by karen 2004-10-18 - add all comments
  //modified by karen 2004-11-01 - add CapexRef, PORef
  //modified by karen 2004-11-02 - add Attachment_lnk, FunVeri_Attachment_lnk, FinVeri_Attachment_lnk
  //modified by karen 2004-11-19 - add FunVeri_NoDocReason, FinVeri_NoDocReason
  //modified by karen 2005-01-18 - add Verifier2, Verifier3, NoOfVerifier
  //modified by karen 2007-03-05 get CoEntity
  //modified by karen 2007-07-19 get InvoiceNo_Log
  //modified by karen 2008-11-18 #805 CR phase 2 - remove RegionCode
  
  $SQL="SELECT 
  	tblChqReq.InvoiceNo_Log,
  	tblChqReq.FunVeri_Attachment, tblChqReq.FinVeri_Attachment, tblChqReq.CoEntity,
  	tblChqReq.FinVerifiedBy, tblChqReq.FinVerifiedStatus, tblChqReq.FinVerifiedDate,
  	tblChqReq.FinApprover, tblChqReq.FinApprStatus, tblChqReq.FinApprDate,
  	tblChqReq.ID, tblChqReq.ReqDate, tblChqReq.CRRefNo , 
  	tblChqReq.Veri_Comments, FinVeri_Comments, Appr1_Comments, Appr2_Comments, Appr3_Comments, FinAppr_Comments,
  	tblChqReq.Attachment,
  	tblChqReq.NoOfVerifier,
  	tblChqReq.VerifiedBy, tblChqReq.VerifiedStatus, tblChqReq.VerifiedDate,
  	tblChqReq.VerifiedBy2, tblChqReq.VerifiedStatus2, tblChqReq.VerifiedDate2, Veri_Comments2,
  	tblChqReq.VerifiedBy3, tblChqReq.VerifiedStatus3, tblChqReq.VerifiedDate3, Veri_Comments3,
  	tblChqReq.CreatedBy, tblChqReq.Requester, tblChqReq.Position, tblChqReq.Department,
  	tblChqReq.Type, tblChqReq.PurchaseType, tblChqReq.DueDate, tblChqReq.CapexID,
  	tblChqReq.POID, tblChqReq.RecRef, tblChqReq.NoRecReason, tblChqReq.CircuitInfo,
  	tblChqReq.Ccy, tblChqReq.Rate, tblChqReq.PayType, tblChqReq.ChqAmt, tblChqReq.Description,
  	tblChqReq.Vendor, tblChqReq.Payee, tblChqReq.OffSet, tblChqReq.InvoiceNo, tblChqReq.InvoiceDate,
  	tblChqReq.PayMethod, tblChqReq.PayDesc, tblChqReq.NoOfApprover,
  	tblChqReq.Approver1, tblChqReq.Date1, tblChqReq.Status1,
  	tblChqReq.Approver2, tblChqReq.Date2, tblChqReq.Status2,
  	tblChqReq.Approver3, tblChqReq.Date3, tblChqReq.Status3,
	tblChqReq.CFOApprover, tblChqReq.CFOApprDate, tblChqReq.CFOAppStatus, tblChqReq.CFOAppr_Comments,
	tblChqReq.CEOApprover, tblChqReq.CEOApprDate, tblChqReq.CEOAppStatus, tblChqReq.CEOAppr_Comments,
  	tblChqReq.ProcessedBy, tblChqReq.ProcessedBy_2, tblChqReq.ProcessDate, tblChqReq.ProcessStatus,
  	tblChqReq.FormStatus, tblChqReq.HoldReason,
  	tblChqReq.CapexRef, tblChqReq.PORef,
  	tblVendor.CoName AS Vendor,
  	tblCo_Entities.CoName, UrgentReason,
  	tblChqReq.InvoiceAmt, tblChqReq.PmtAfterOffset,
  	tblChqReq.Attachment_lnk, tblChqReq.FunVeri_Attachment_lnk, tblChqReq.FinVeri_Attachment_lnk,
  	tblChqReq.FunVeri_NoDocReason, tblChqReq.FinVeri_NoDocReason
  FROM tblChqReq
  LEFT JOIN tblVendor ON tblChqReq.Vendor=tblVendor.ID
  LEFT JOIN tblCo_Entities ON tblCo_Entities.CoCode=tblChqReq.CoEntity
  WHERE tblChqReq.ID= '$ID'";
  
  //=========================================
  
  $result=mysqli_query($insightDBLink,$SQL);
  $matchrow=mysqli_fetch_object($result);
  
  //=========================================
  //modified by karen 2007-11-07 #448
  $SQL="SELECT * FROM tblChqReq_Details 
  	WHERE ChqReqID='$ID' order by ID";
  $des_res=mysqli_query($insightDBLink,$SQL);
  while($des_row=mysqli_fetch_object($des_res)){
  	
  	$Details_ID[]=$des_row->ID;
  	
  	$ChargeID[]=$des_row->ChargeID;
  	
  	$SRID[]=$des_row->SalesID;
  	
  	//modified by karen 2008-11-21 #805
  	if($des_row->SalesID) {
  	
  		//modified by karen 2008-12-03 #805 get epicor product id
  		$SQL="SELECT ID_for_Epicor from tblProduct, tblSale
  			WHERE tblProduct.ID=tblSale.ProductID and
  			tblSale.ID='$des_row->SalesID'";
  		//echo "<BR>".$SQL;
  		$epd_res=mysqli_query($insightDBLink,$SQL);
  		$epd_row=mysqli_fetch_object($epd_res);
  	
  		$SRec[] = "SR".sprintf("%06d",$des_row->SalesID);
  		
  		//modified by karen 2008-11-21 #805
  		$Epicor_Pd_ID[]=$epd_row->ID_for_Epicor;
  	}else {
  		$SRec[]="";
  		$Epicor_Pd_ID[]="";
  	}//end if-else
  	
  	
  	//modified by karen 2008-11-18 #805 CR phase 2
  	$tmp_RegionCode=$des_row->RegionCode;
        $RegionCode[]=$tmp_RegionCode;
        
  	$tmp_Charge_Desc=$des_row->ChargeDesc;
	$Charge_Desc[]=str_replace("\'","'",$tmp_Charge_Desc);
			
	$tmp_Charge=$des_row->Amount;
        $Charge[]=$tmp_Charge;
                    	
        $RecurTotal+=$tmp_Charge;
        
         $row_num++;
  }//end while
  //=========================================
  
  
  //=========================================
  //modified by karen 2007-09-05 7 region
  $SQL="SELECT StaffRegionID FROM tblReportingLevel WHERE LoginName='$matchrow->Requester'";
  $type_res=mysqli_query($insightDBLink,$SQL);
  $type_row=mysqli_fetch_object($type_res);
  //modified by karen 2007-09-04 7 region
  $UserType=Find_StaffMainRegion($type_row->StaffRegionID); //file in /phpInc/function.inc.php
   
  //=========================================
  
  
   ////////////////////////////////
  //start edit by karen - 14-8-03
  if($matchrow->OffSet=='Y'){
  
  //=========================================
  //modified by karen 2004-09-22
  
  //=========================================
      $table_str = '';
  	if($UserType=='CA') $table_str="tblInvoicePayment";
        else if($UserType=='BTN') $table_str="tblInvoicePayment_BTN";
        else if($UserType=='BTNA') $table_str="tblInvoicePayment_BTNA";
        
  //=============================================
  //modified by karen 2004-09-23
  /*
  	$SQL="SELECT ChqReqID, OffSetAmt, CONCAT(tblDebtor.CoName, ' (', $table_str.Ccy,')') As CoName
  		FROM tblChqReqOffset
  		LEFT JOIN tblDebtor on tblDebtor.ID=tblChqReqOffset.DebtorID
  		LEFT JOIN $table_str on $table_str.ID=tblChqReqOffset.InvoicePaymentID
  		WHERE ChqReqID='$ID'";
  */
      if ($table_str) {
          $SQL="SELECT ChqReqID, OffSetAmt, CONCAT(tblDebtor.CoName, ' (', $table_str.Ccy,')') As CoName
  		FROM tblChqReqOffset
  		LEFT JOIN $table_str on $table_str.ID=tblChqReqOffset.InvoicePaymentID
  		LEFT JOIN tblDebtor on tblDebtor.ID=$table_str.DebtorID
  		WHERE ChqReqID='$ID'";
          //=============================================

          $db_result=mysqli_query($insightDBLink,$SQL);
          $number=mysqli_num_rows($db_result);
          if(!$offset_number) $offset_number=$number;
      }
  }
  //end edit by karen - 14-8-03
  ////////////////////////////////
  
  // get processer login
    $SQL="SELECT LoginName
    FROM tblStaffGps
    WHERE GroupID= 'PCR' ";
    $result=mysqli_query($insightDBLink,$SQL);
    $match_pc=0;
    
    while($pcrow=mysqli_fetch_object($result)){
    	if($PHP_AUTH_USER==$pcrow->LoginName){
    	  $match_pc=1;
    	}
    }
    
  //=====================================
  //modified by karen 2005-02-16
  //  if(($PHP_AUTH_USER!=$matchrow->Approver1)&&($PHP_AUTH_USER!=$matchrow->Approver2)&&($PHP_AUTH_USER!=$matchrow->Approver3)&&!$match_pc){
    if(($PHP_AUTH_USER!=$matchrow->Approver1)&&($PHP_AUTH_USER!=$matchrow->Approver2)&&($PHP_AUTH_USER!=$matchrow->Approver3)&&($PHP_AUTH_USER!=$matchrow->VerifiedBy)&&($PHP_AUTH_USER!=$matchrow->VerifiedBy2)&&($PHP_AUTH_USER!=$matchrow->VerifiedBy3)&&($PHP_AUTH_USER!=$matchrow->FinVerifiedBy)&&($PHP_AUTH_USER!=$matchrow->FinApprover)&&($PHP_AUTH_USER!=$matchrow->CFOApprover)&&($PHP_AUTH_USER!=$matchrow->CEOApprover)&&!$match_pc){
    
    //if(($PHP_AUTH_USER!=$matchrow->Approver1)&&($PHP_AUTH_USER!=$matchrow->Approver2)&&($PHP_AUTH_USER!=$matchrow->Approver3)&&!$match_pc){
      echo "<img src='".$insight_root."/error-icon.gif' align='absmiddle'><font color='red' face='arial'>Your input is wrong or do not have the right to view the application! Please try again!!</font>";
      exit();
    }
  
  if($PHP_AUTH_USER==$matchrow->Approver1){
    $ChkStatus = $matchrow->Status1;
    
  }
  else if($PHP_AUTH_USER==$matchrow->Approver2){
    $ChkStatus = $matchrow->Status2;
    
  }
  else if($PHP_AUTH_USER==$matchrow->Approver3){
    $ChkStatus = $matchrow->Status3;
    
  }
  
  
  //modified by karen 2004-09-23
  if($matchrow->FormStatus!='V' && $matchrow->FormStatus!='VF' && $matchrow->FormStatus!='WF' && $matchrow->FormStatus!='W' && $ChkStatus=='W'){
  /*
  if($matchrow->FormStatus!='W' && $ChkStatus=='W'){
  */
    if($matchrow->FormStatus=='A'){
      $str='approved.';
    }
    else if($matchrow->FormStatus=='P'){
      $str='processed.';
    }
    else if($matchrow->FormStatus=='D'){
      $str='denied.';
    }
    else if($matchrow->FormStatus=='C'){
      $str='cancelled.';
    }
    echo "<img src='".$insight_root."/error-icon.gif' align='absmiddle'><font color='red' face='arial'>Please notice that the following application is already be ".$str.
      "You don't have to approve again!! Thank you!";
  }
  
   
  //create status array
  $SQL="SELECT *
  FROM tblAppStatus";
  $result=mysqli_query($insightDBLink,$SQL);
  while($statusrow=mysqli_fetch_object($result)){
    $StatusID[]=$statusrow->ID;
    $StatusName[]=$statusrow->StatusName;
  }


  
  // create array list for english name, login, dept & position
  $SQL="SELECT LoginName, StaffNameFirst, StaffNameLast, StaffNickname, Department, 
  tblDepartment.DeptName, Title, tblTitle.TitleName, tblCountry.Currency AS Ccy
  FROM tblStaffInfo
  LEFT JOIN tblDepartment on Department=tblDepartment.ID
  LEFT JOIN tblTitle on Title=tblTitle.ID
  LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
  ORDER by StaffNameLast ASC";
  $result=mysqli_query($insightDBLink,$SQL);
  
  while($row=mysqli_fetch_object($result)){
    $StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
    if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }

    $EnglishName[]=$StaffNameEnglish;
    $LoginName[]=$row->LoginName;
    $DeptID[]=$row->Department;
    $Dept[]=$row->DeptName;
    $PositionID[]=$row->Title;
    $Position[]=$row->TitleName;
    $Currency[]=$row->Ccy;
  } //end while
   
     
  for($i=0;$i<sizeof($LoginName);$i++){
    
    if($LoginName[$i]==$matchrow->CreatedBy){
      $creator=$EnglishName[$i];
    }
    if($LoginName[$i]==$matchrow->Requester){
      $requester=$EnglishName[$i];
      $deptId=$DeptID[$i];
      $deptname=$Dept[$i];
      $positionId=$PositionID[$i];
      $position=$Position[$i];
      $currency=$Currency[$i];
    }
    
  }
  
  $numapp=$matchrow->NoOfApprover;
  
  //modified by karen 2005-01-18
  $numvr=$matchrow->NoOfVerifier;
  
  for($i=0;$i<sizeof($LoginName);$i++){
      
    	if($numapp==1){
    	  if($LoginName[$i]==$matchrow->Approver1){
    	    $approver1=$EnglishName[$i];
    	    $approver1id=$LoginName[$i];
    	  }
    	}
   	else if($numapp==2){
      
      		if($LoginName[$i]==$matchrow->Approver1){
      	
        		$approver1=$EnglishName[$i];
        		$approver1id=$LoginName[$i];
      		}
      		if($LoginName[$i]==$matchrow->Approver2){
        		$approver2=$EnglishName[$i];
        		$approver2id=$LoginName[$i];
      		}
        }
    	else if($numapp==3){
      
      		if($LoginName[$i]==$matchrow->Approver1){
        		$approver1=$EnglishName[$i];
        		$approver1id=$LoginName[$i];
      		}
      		if($LoginName[$i]==$matchrow->Approver2){
        		$approver2=$EnglishName[$i];
        		$approver2id=$LoginName[$i];
      		}
      		if($LoginName[$i]==$matchrow->Approver3){
        		$approver3=$EnglishName[$i];
        		$approver3id=$LoginName[$i];
      		}
    	} 
   
   	//========================================= 
  	//modified by karen 2005-01-18
  
    	if($numvr==1){
      		if($LoginName[$i]==$matchrow->VerifiedBy){
        		$verifier=$EnglishName[$i];
        		$verifierid=$LoginName[$i];
      		}
    	}
    	else if($numvr==2){
     
	      if($LoginName[$i]==$matchrow->VerifiedBy){
        		$verifier=$EnglishName[$i];
        		$verifierid=$LoginName[$i];
      		}
      		if($LoginName[$i]==$matchrow->VerifiedBy2){
        		$verifier2=$EnglishName[$i];
        		$verifierid2=$LoginName[$i];
      		}
    	}
    	else if($numvr==3){
      
      		if($LoginName[$i]==$matchrow->VerifiedBy){
        		$verifier=$EnglishName[$i];
        		$verifierid=$LoginName[$i];
      		}
      		if($LoginName[$i]==$matchrow->VerifiedBy2){
        		$verifier2=$EnglishName[$i];
        		$verifierid2=$LoginName[$i];
      		}
      		if($LoginName[$i]==$matchrow->VerifiedBy3){
        		$verifier3=$EnglishName[$i];
        		$verifierid3=$LoginName[$i];
      		}
    	}
  
  	//=========================================
   
   	//========================================
   	//modified by karen - 2004-09-20
   	 if($LoginName[$i]==$matchrow->FinVerifiedBy){
        	$fin_verifier=$EnglishName[$i];
        	$fin_verifierid=$LoginName[$i];
    	}
    
    	if($LoginName[$i]==$matchrow->FinApprover  ){
        	$fin_approver=$EnglishName[$i];
        	$fin_approverid=$LoginName[$i];
    	}
    	//end - modified by karen - 2004-09-20
		//RAVI RAI ADDED 7 AUG 2006
		if($LoginName[$i]==$matchrow->CEOApprover  ){
        	$CEO_Approver=$EnglishName[$i];
        	$CEO_Approverid=$LoginName[$i];
    	}
		//RAVI RAI ADDED 7 AUG 2006
		if($LoginName[$i]==$matchrow->CFOApprover  ){
        	$CFO_Approver=$EnglishName[$i];
        	$CFO_Approverid=$LoginName[$i];
    	}
			//RAVI RAI ADDED 7 AUG 2006
   	//========================================
   
  }//end for
  
  //=============================
  //modified by karen 2004-09-23
  /*
  if($matchrow->ProcessStatus=='P' || $matchrow->ProcessStatus=='D' ||
     $matchrow->ProcessStatus=='C'){
  */
  //=============================
    
    for($i=0;$i<sizeof($LoginName);$i++){
      if($LoginName[$i]==$matchrow->ProcessedBy){
          $processedby=$EnglishName[$i];
          $processedid=$LoginName[$i];
        }
   
   //=============================
   //modified by karen 2004-10-13
      if($LoginName[$i]==$matchrow->ProcessedBy_2){
          $processedby_2=$EnglishName[$i];
          $processedid_2=$LoginName[$i];
        }
   //=============================
   
    }
  //=============================
  //modified by karen 2004-09-23
  //}
  
  if($matchrow->CapexID){
    $SQL="SELECT CPRefNo, Currency, Tol1, Tol2, Tol3, Tol4, Tol5, Tol6, Tol7, Tol8
          FROM tblCapex WHERE ID='$matchrow->CapexID'";
    $result=mysqli_query($insightDBLink,$SQL);
    $cprow=mysqli_fetch_object($result); 
    $cptol=$cprow->Tol1+$cprow->Tol2+$cprow->Tol3+$cprow->Tol4+
           $cprow->Tol5+$cprow->Tol6+$cprow->Tol7+$cprow->Tol8;
  }
  if($matchrow->POID){
    
    $SQL="SELECT PORefNo, Currency, Tol1, Tol2, Tol3, Tol4, Tol5, Tol6, Tol7, Tol8
          FROM tblPO WHERE ID='$matchrow->POID'";
    
    $result=mysqli_query($insightDBLink,$SQL);
    $porow=mysqli_fetch_object($result); 
    $potol=$porow->Tol1+$porow->Tol2+$porow->Tol3+$porow->Tol4+
           $porow->Tol5+$porow->Tol6+$porow->Tol7+$porow->Tol8;
  }
  
  if($matchrow->Type=='Capex'){
    $SQL="SELECT Name FROM tblCapexSer
          WHERE BudgetNo='$matchrow->PurchaseType'";
    $result=mysqli_query($insightDBLink,$SQL);
    $typerow=mysqli_fetch_object($result);
      if ($typerow) {
          $purchasetype = $typerow->Name;
      }
      //$purchaseid=$Capextype;
  }else if($matchrow->Type=='General'){
    $SQL="SELECT ACName FROM tblChqReqSer
          WHERE ACCode='$matchrow->PurchaseType'";
    $result=mysqli_query($insightDBLink,$SQL);
    $typerow=mysqli_fetch_object($result);
      if ($typerow) {
          $purchasetype = $typerow->ACName;
      }
      //$purchaseid=$Generaltype;
  }  
  
  //===============================
  //modified by karen 2004-12-20
  $SQL="SELECT Count(*) as num FROM tblCRVeri_CheckList where Active=1";
  $list_res=mysqli_query($insightDBLink,$SQL);
  $list_row=mysqli_fetch_object($list_res);
  $list_num=$list_row->num;
  //echo "List num=".$list_num;
 //===============================
  
?>

<script>

<?php 

//========================================
//modified by karen 2004-09-23
 $SQL="SELECT LoginName, StaffNameFirst, StaffNameLast, StaffNickname, Department, 
  tblDepartment.DeptName, Title, tblTitle.TitleName, tblCountry.Currency AS Ccy
  FROM tblStaffInfo
  LEFT JOIN tblDepartment on Department=tblDepartment.ID
  LEFT JOIN tblTitle on Title=tblTitle.ID
  LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
  ORDER by StaffNameLast ASC";
  $result=mysqli_query($insightDBLink,$SQL);
  while($row=mysqli_fetch_object($result)){
    $StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
    if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }

    if(strlen($Str1)==0){
      $Str1 = "EnglishName = new Array( \"$StaffNameEnglish\" ";
    }else{
      $Str1=$Str1.", \"$StaffNameEnglish\" ";
    }
    
    if(strlen($Str2)==0){
      $Str2 = "LoginName = new Array( \"$row->LoginName\" ";
    }else{
      $Str2=$Str2.", \"$row->LoginName\" ";
    }
    	
    if(strlen($Str3)==0){
      $Str3 = "DeptID = new Array( \"$row->Department\" ";
    }else{
      $Str3=$Str3.", \"$row->Department\" ";
    } 
    
    if(strlen($Str4)==0){
      $Str4 = "Dept = new Array( \"$row->DeptName\" ";
    }else{
      $Str4=$Str4.", \"$row->DeptName\" ";
    }
    
    if(strlen($Str5)==0){
      $Str5 = "PositionID = new Array( \"$row->Title\" ";
    }else{
      $Str5=$Str5.", \"$row->Title\" ";
    } 
    
    if(strlen($Str6)==0){
      $Str6 = "Position = new Array( \"$row->TitleName\" ";
    }else{
      $Str6=$Str6.", \"$row->TitleName\" ";
    }
    
    if(strlen($Str7)==0){
      $Str7 = "Currency = new Array( \"$row->Ccy\" ";
    }else{
      $Str7=$Str7.", \"$row->Ccy\" ";
    }         
   } //end while
   
   $Str1 = $Str1 . ");\n";
   echo $Str1;
   $Str2 = $Str2 . ");\n";
   echo $Str2;
   $Str3 = $Str3 . ");\n";
   echo $Str3;
   $Str4 = $Str4 . ");\n";
   echo $Str4;
   $Str5 = $Str5 . ");\n";
   echo $Str5;
   $Str6 = $Str6 . ");\n";
   echo $Str6;
   $Str7 = $Str7 . ");\n";
   echo $Str7;

   $Str1='';
   $Str2='';
   $Str3='';
   $Str4='';
   $Str5='';
   $Str6='';
   $Str7='';
//========================================
//make array of currency exchange
   $SQL="SELECT CurrencyFrom, CurrencyTo, Period, Rate
    FROM tblExchange
    ORDER by CurrencyTo ASC";
   $result=mysqli_query($insightDBLink,$SQL);
   
   while($row=mysqli_fetch_object($result)){
   		//$tmpRate = round(1 / ($row->Rate),3);
   	
     if(strlen($Str11)==0){
				$Str11 = "CcyFrm = new Array( \"$row->CurrencyFrom\" ";
     }else{
				$Str11=$Str11.", \"$row->CurrencyFrom\" ";
     }
     if(strlen($Str21)==0){
        $Str21 = "CcyTo = new Array( \"$row->CurrencyTo\" ";
     }else{
				$Str21=$Str21.", \"$row->CurrencyTo\" ";
     }	
     if(strlen($Str31)==0){
        $Str31 = "Period = new Array( \"$row->Period\" ";
     }else{
				$Str31=$Str31.", \"$$row->Period\" ";
     } 
     if(strlen($Str41)==0){
        $Str41 = "Rate = new Array( \"$row->Rate\" ";
     }else{
				$Str41=$Str41.", \"$row->Rate\" ";
     }
       
   } //end while
   $Str11 = $Str11 . ");\n";
   echo $Str11;
   $Str21 = $Str21 . ");\n";
   echo $Str21;
   $Str31 = $Str31 . ");\n";
   echo $Str31;
   $Str41 = $Str41 . ");\n";
   echo $Str41;
   

  //=======================================
 
 //=======================================
  //modified by karen 2004-12-17 
    //make array of special approver list for selecting Dan 
   $SQL="SELECT *, tblStaffInfo.StaffNameFirst, tblStaffInfo.StaffNameLast, tblStaffInfo.StaffNickname 
    FROM tblCR_SpecialAppr, tblStaffInfo
    WHERE tblCR_SpecialAppr.Approver=tblStaffInfo.LoginName";
   $apr_result=mysqli_query($insightDBLink,$SQL);
   
   while($apr_row=mysqli_fetch_object($apr_result)){
     if(strlen($Str5)==0){
		$Str5= "Special_Appr = new Array( \"$apr_row->Approver\" ";
     }else{
		$Str5=$Str5.", \"$apr_row->Approver\" ";
     }
     
     $tmpName=$apr_row->StaffNameLast.", ".$apr_row->StaffNameFirst;
     if($apr_row->StaffNickname) { $tmpName .= ", ".$apr_row->StaffNickname; }
               
     if(strlen($Str6)==0){
        	$Str6 = "Special_ApprName = new Array( \"$tmpName\" ";
     }else{
		$Str6=$Str6.", \"$tmpName\" ";
     }	
   } //end while
   $Str5 = $Str5 . ");\n";
   echo $Str5;
   $Str6 = $Str6 . ");\n";
   echo $Str6;
   //=======================================
   
    //modified by karen 2007-11-07 #448
   // Purchase Type list
  $PCType_Ary = [];
  $SQL = "select Distinct(PurchaseType) from tblChqReq_ChargeMapping 
  	WHERE Active=1 and Company like '%$matchrow->CoEntity%'
  	order by PurchaseType";
  $pc_res = mysqli_query($insightDBLink,$SQL);
  while($pc_row = mysqli_fetch_object($pc_res)){
	$PCType_Ary[] = $pc_row->PurchaseType;
 }
?>
var SubType = new Array();
var ChrType = new Array();

<?php //modified by karen 2007-11-07 #448 
	for($k=0;$k<sizeof($PCType_Ary);$k++){
		$tmp_PCType=$PCType_Ary[$k];
		$SQL = "SELECT DISTINCT tblChqReq_ChargeMapping.SubType, 
			tblChqReq_SubType.SubType AS TypeDesc
			FROM tblChqReq_ChargeMapping , tblChqReq_SubType
			WHERE tblChqReq_ChargeMapping.SubType = tblChqReq_SubType.ID
			AND Active =1
			AND PurchaseType = '$tmp_PCType'
			AND Company like '%$matchrow->CoEntity%'
			ORDER BY TypeDesc
		";
		$sub_res = mysqli_query($insightDBLink,$SQL);
		
		$subtype_Str='';
		while($sub_row = mysqli_fetch_object($sub_res)){
			
			if(strlen($subtype_Str)==0){
				$subtype_Str= "SubType[$k] = new Array(\"\",\"--Pls Select--\", \"$sub_row->SubType\", \"$sub_row->TypeDesc\" ";
     			}else{
				$subtype_Str=$subtype_Str.", \"$sub_row->SubType\", \"$sub_row->TypeDesc\" ";
     			}//end if-else
     			
     			//modified by karen 2008-11-17 #805 CR phase add EpicorCode
     			$SQL="SELECT tblChqReq_ChargeMapping.ID, tblChqReq_ChargeMapping.ChargeType, tblChqReq_ChargeType.ChargeType as TypeDesc,
     				tblChqReq_ChargeMapping.EpicorCode
				FROM tblChqReq_ChargeMapping , tblChqReq_ChargeType
				WHERE tblChqReq_ChargeMapping.ChargeType = tblChqReq_ChargeType.ID
				AND SubType ='$sub_row->SubType'
				AND Company like '%$matchrow->CoEntity%'
				AND Active = 1
				order by TypeDesc";
			$chr_res=mysqli_query($insightDBLink,$SQL);
			$chrtype_Str='';
			while($chr_row=mysqli_fetch_object($chr_res)){
				if(strlen($chrtype_Str)==0){
					//modified by karen 2008-11-17 #805 CR phase add EpicorCode
     					$chrtype_Str= "ChrType[$sub_row->SubType] = new Array(\"\",\"--Pls Select--\", \"$chr_row->ID\", \"$chr_row->TypeDesc ($chr_row->EpicorCode)\" ";
     				}else{
					//modified by karen 2008-11-17 #805 CR phase add EpicorCode
     					$chrtype_Str=$chrtype_Str.", \"$chr_row->ID\", \"$chr_row->TypeDesc ($chr_row->EpicorCode)\" ";
     				}//end if-else
			}//end while
			
			$chrtype_Str = $chrtype_Str . ");\n";
  			echo $chrtype_Str;
	
     		}//end while
     		
     		$subtype_Str = $subtype_Str . ");\n";
  		echo $subtype_Str;
  		

	} // end-for

?>


function printbtn(){
	window.print();
}

function deny(){ 
 <?php  //modified by karen 2005-04-20 ?>	
  <?php  
  if($Veri=='1'){ 
  	if($verifierid==$PHP_AUTH_USER){
  ?>
  		if(document.InputForm.Veri_Comments.value==''){
  			alert("Please input deny reason in Comments for verifier 1.");
  		}
  <?php 
	}else if($verifierid2==$PHP_AUTH_USER){
  ?>
  		if(document.InputForm.Veri_Comments2.value==''){
  			alert("Please input deny reason in Comments for verifier 2.");
  		}
  <?php 
	}else if($verifierid3==$PHP_AUTH_USER){
  ?>
  		if(document.InputForm.Veri_Comments3.value==''){
  			alert("Please input deny reason in Comments for verifier 3.");
  		}
  <?php 	
	}//end if-else
  }else if($FinVeri=='1'){
  ?>
  	if(document.InputForm.FinVeri_Comments.value==''){
  		alert("Please input deny reason in Comments for financial verifier.");
  	}
  <?php 	 
  }else if($FinAppr=='1'){
  ?>
	if(document.InputForm.FinAppr_Comments.value==''){
  		alert("Please input deny reason in Comments for financial approver.");
  	}
  <?php 
	}else if($CfoAppr=='1'){
  ?>
	if(document.InputForm.CFOAppr_Comments.value==''){
  		alert("Please input deny reason in Comments for BU CFO approver.");
  	}
  <?php 
	}else if($CeoAppr=='1'){
  ?>
	if(document.InputForm.CEOAppr_Comments.value==''){
  		alert("Please input deny reason in Comments for CEO approver.");
  	}
  <?php 
  }else{ //functional approver
	if($approver1id==$PHP_AUTH_USER){
  ?>
 		if(document.InputForm.Appr1_Comments.value==''){
  			alert("Please input deny reason in Comments for approver1.");
  		}
  <?php 
	}else if($approver2id==$PHP_AUTH_USER){
  ?>
  		if(document.InputForm.Appr2_Comments.value==''){
  			alert("Please input deny reason in Comments for approver2.");
  		}
  <?php 
	}else if($approver3id==$PHP_AUTH_USER){
   ?>
   		if(document.InputForm.Appr3_Comments.value==''){
  			alert("Please input deny reason in Comments for approver3.");
  		}
   <?php 
	}//end if-else
	else{
  ?>
  		if(1){
  			// bug...
  		}
  <?php 
	}
  }//end if-else
  ?>
  
  else{<?php  //modified by Sri 2010-05-10 ?>
  	<?php if($FinAppr || $CfoAppr || $CeoAppr || $Veri || $FinVeri){ ?>
  	firm = window.confirm("Are you sure to deny this application?");
  	if (firm==true){
  	  <?php  //modified by karen 2004-09-13 ?>	
  	  <?php  if($Veri=='1'){ ?>
  	  	 document.InputForm.Action.value="deny";
  	  	 document.InputForm.submit();
  	  <?php  }else{ ?>
  	  	 document.InputForm.Action.value="deny";
  	  	 document.InputForm.submit();
  	  <?php  } ?>
  	  <?php  //end-modified by karen 2004-09-13 ?>
	    	}
	<?php } else{ ?>
	    	 document.InputForm.Action.value="deny";
  	  	 document.InputForm.submit();
  	  <?php  } ?>
 }
 
}

function GetXmlHttpObject() { 
	if (window.XMLHttpRequest)
		return new XMLHttpRequest();
	if (window.ActiveXObject)
		return new ActiveXObject("Microsoft.XMLHTTP");
	return null;
}

function CheckInput(UserName, NewPassword)
{
	var temp="";
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert ('Your Browswer does not support real time checking.');
	var url = 'responsexml.php?ChqReqID='+<?php echo $ID?>+'&type=CheckInput';
	xmlhttp.open('GET', url, false);
//	alert(url);
	xmlhttp.send(null);
	if (xmlhttp.readyState == 4) {
		temp=xmlhttp.responseText;
		return temp;
	}
}

function verify(){
 <?php  
  //====================================
  //modified by karen 2004-12-17 
  ?>
  
    <?php  
  if($row_num && $Action=='new' && $Veri=='1' && 
  (($matchrow->NoOfVerifier=='1' && $matchrow->VerifiedBy==$PHP_AUTH_USER) or 
   ($matchrow->NoOfVerifier=='2' && $matchrow->VerifiedBy2==$PHP_AUTH_USER) or 
   ($matchrow->NoOfVerifier=='3' && $matchrow->VerifiedBy3==$PHP_AUTH_USER))){
  	if($row_num>0){ ?> 
		temp=CheckInput();
		if (temp)
		{
			alert(temp);
			return;
		}
  	<?php  } //end for
  }//end if?>
  CalcUSD();
  if (!chkApprlimit()) return false;
  var danl_found;
  var spec_appr_found;
  var appr_str;
  danl_found=0;
  spec_appr_found=0;
  appr_str="";
  
  approver1_id=document.InputForm.Approver1.value;
  approver2_id=document.InputForm.Approver2.value;
  approver3_id=document.InputForm.Approver3.value;
  if(approver1_id=='marc' || approver2_id=='marc' || approver3_id=='marc'){
  	danl_found=1;
  	for(k=0;k<Special_Appr.length;k++){
  		if(Special_Appr[k]=='<?php echo $verifierid?>') spec_appr_found=1;
  		
  		<?php  // modified by karen 2005-02-04 ?>
  		else if(Special_Appr[k]=='<?php echo $verifierid2?>') spec_appr_found=1;
  		else if(Special_Appr[k]=='<?php echo $verifierid3?>') spec_appr_found=1;
  		
  		else if (Special_Appr[k]==approver1_id) spec_appr_found=1;
  		else if (Special_Appr[k]==approver2_id) spec_appr_found=1;
  		else if (Special_Appr[k]==approver3_id) spec_appr_found=1;
  		if(k) appr_str += " / ";
  		appr_str += Special_ApprName[k];
  	}
  
  }
  
  <?php  
  //modified by karen 2004-12-17 
  //====================================
  ?>
 
 <?php  //modified by karen 2004-09-22 ?>
  appr1name=document.InputForm.Approver1Name.value;
  appr2name=document.InputForm.Approver2Name.value;
  appr3name=document.InputForm.Approver3Name.value;
  var no;
  for (i=0;i<3;i++){
    if (document.InputForm.Approver[i].checked == true) {
      no=i+1;
    }
  }
  
  
  <?php  //modified by karen 2008-08-01 ?>
  var tmp_chqamt;
  tmp_chqamt=0;
  
  tmp_chqamt=parseFloat(document.InputForm.ChqAmt.value);
  <?php  if($FinVeri){ ?>
  var org_chqamt;
  org_chqamt=0;
  org_chqamt=parseFloat(document.InputForm.Org_ChqAmt.value); 
  <?php  } ?>
  
  if(document.InputForm.ChqAmt.value.length == 0){
  	alert("Payment amount missing!");
  	document.InputForm.ChqAmt.focus();
  }	
  else if(tmp_chqamt><?php  echo $matchrow->InvoiceAmt; ?>){
 	alert("Payment amount should be less than or equal to Invoice Amount!");
  }
  <?php  if($FinVeri){ ?>
  else if(tmp_chqamt>org_chqamt){
 	alert("Payment amount should be less than original Payment amount-"+org_chqamt+"!");
  }
  <?php  } ?>
  else if (document.InputForm.Approver1Name.value.length == 0) {
    alert("Please select an approver for Approver 1!");
  }
  
  <?php  //modified by karen 2005-01-20 ?>
  <?php  if($matchrow->VerifiedBy==$PHP_AUTH_USER){ ?>
  else if(document.InputForm.userfile.value.length=="" && document.InputForm.Attachment_lnk.value.length=="" 
     	&& document.InputForm.NoDocReason.value.length==""){
  	alert("Please upload the supporting doc. or select existing attachment from database! If no document uploaded. Please input the reason.");
  }
  <?php  } ?>
  <?php  //modified by karen 2005-01-20 ?>

  
  
  <?php  for($j=1;$j<=$offset_number;$j++){?> 
  else if(document.InputForm.OffSet[0].checked == true && document.InputForm.OffsetAmt<?php echo $j?>.value==''){
  	alert("Please input offset amount!");
  }
  else if(document.InputForm.OffSet[0].checked == true && document.InputForm.OffsetTo<?php echo $j?>.value==''){
  	alert("Please input offset to!");
  }
 <?php  } ?>
 
 <?php  //================================
    //modified by karen 2005-01-20
 ?>
 <?php  
 if(($Action=='new' || 'hold') && $Veri=='1' && $matchrow->VerifiedBy==$PHP_AUTH_USER){ 
 	for($j=1;$j<=$list_num;$j++){?> 
 		else if(document.InputForm.Options_<?php echo $j?>[0].checked==false && document.InputForm.Options_<?php echo $j?>[1].checked==false){
 			alert("Please choose options in Checklists for verifier - item <?php echo $j?>!");
 		}
 	<?php  }//end for
 }//end if ?> 
 <?php  //================================
 ?>
  
  
  else if(no!='1'){
    if(appr1name==appr2name || appr1name==appr3name || appr2name==appr3name){
      alert("Approver duplicate!");
    }else{
    	  firm = window.confirm("Are you sure to verify this application?");
	  if (firm==true){
	     <?php  //modified by karen 2004-09-13 ?>	
	     document.InputForm.Action.value="veri"; 
	     
	     document.InputForm.submit(); 
	     <?php  //modified by karen 2004-09-13 ?>	
	  }
    }
  } 
  else{
	  firm = window.confirm("Are you sure to verify this application?");
	  if (firm==true){
	     <?php  //modified by karen 2004-09-13 ?>	
	     document.InputForm.Action.value="veri";
	     //document.InputForm.Approver1.value="";
	     document.InputForm.submit(); 
	     <?php  //modified by karen 2004-09-13 ?>	
	  }
  }
  <?php //modified by karen 2004-09-22?> 
  
  
}

function hold(){
	
	<?php  //modified by karen 2005-03-09 ?> 
	document.InputForm.action="ShowSubmit_Hold.php?ID=<?php  echo $ID ?>&Approver=<?php  echo $PHP_AUTH_USER ?>&Action=new&FinAppr=<?php echo $FinAppr?>&Frm=<?php  echo $Frm; ?>";
	document.InputForm.Action.value="new";
	document.InputForm.submit(); 
}

//===================
// updating by harsh - 23-7-09 
// hold veri 
function holdVeri(){
	 
	document.InputForm.action="ShowSubmit_HoldVeri.php?ID=<?php  echo $ID ?>&Veri=<?php  echo $PHP_AUTH_USER ?>&Action=new&FinAppr=<?php echo $FinAppr?>&Frm=<?php  echo $Frm; ?>";
	document.InputForm.Action.value="new";
	document.InputForm.submit(); 
}

//  ============================

<?php  //modified by karen 2007-07-19 #436 ?>
function ChangeFinVeri(){
	this.FrmChngFinVeri.submit();
}

function ChangeFunVeri(){
	this.FrmChngFunVeri.submit();
}

function approve(){ <?php  //modified by Sri 2010-05-10 ?>
<?php if($FinAppr || $CfoAppr || $CeoAppr){ ?>
 firm = window.confirm("Are you sure to approve this application?");
  if (firm==true){
    <?php  //end - modified by karen 2004-09-12 ?>
    document.InputForm.Action.value="approve";
    document.InputForm.submit(); 
    <?php  //end - modified by karen 2004-09-12 ?>
  }
<?php } else{ ?>
    document.InputForm.Action.value="approve";
    document.InputForm.submit();
<?php  }?>
}

function exitbtn(){
  window.close();
}


<?php  //modified by karen 2004-09-20 ?>
function showoffset()
{
 
 var no;
 for (i=0;i<2;i++)
 {
  if (document.InputForm.OffSet[i].checked == true) {
     no=i+1;
  }
 }

 if (no==1) { // Yes
    document.all["off_amt"].style.display = "block";
 } else if (no==2) { // No
   <?php  for($i=1;$i<=$offset_number;$i++){?>   
    document.InputForm.OffsetAmt<?php echo $i?>.value = "";
    document.InputForm.OffsetTo<?php echo $i?>.value = "";
 
    <?php  } ?>
     document.all["off_amt"].style.display = "none";
 }
}

function Offset_Generate(){
 str = "ShowSubmit_edit.php";
 InputForm.action = str;
 document.InputForm.Action.value = "new";
 
 if (isNaN(document.InputForm.offset_number.value)){
   alert("Your input for number of record for offset is invalid! Please enter again.");
   document.InputForm.offset_number.value = "";
 }
 else if(document.InputForm.offset_number.value.length){
   document.InputForm.submit();
 }
}


function showapprover()
{
 //get the no of approvers
 var no;
 for (i=0;i<3;i++)
 {
  if (document.InputForm.Approver[i].checked == true) {
     no=i+1;
  }
 }

 if (no==1) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "none";
    document.all["approver3"].style.display = "none";

    document.InputForm.Approver2Name.value = "";
    document.InputForm.Approver2.value = "";
    document.InputForm.Approver3Name.value = "";
    document.InputForm.Approver3.value = "";
    
 } else if (no==2) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "block";  
    document.all["approver3"].style.display = "none";

    document.InputForm.Approver3Name.value = "";
    document.InputForm.Approver3.value = "";
    
 } else if (no==3) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "block";  
    document.all["approver3"].style.display = "block";
 }
}


function openWindow(file, width, height){       
  temp = "alwaysLowered=0,alwaysRaised=yes,dependent=no,directories=0,fullscreen=0,hotkeys=1,location=0,menubar=0,resizable=1,scrollbars=1, status=0,titlebar=1,toolbar=0,z-lock=0, width="+width+", height="+height+",left=0, top=0";
  window.open(file,'',temp);
}


<?php  //modified by karen 2004-10-14 
//Iris

?>

function chkAmt(input){
 if (isNaN(input.value)){
   alert("Your input is invalid! Please enter again.");
   input.value = "";
   return false;
 }
 else{
 	if (!isNaN(input.value))
 	{
 		if (input.value > 0)
 		{
 			 <?php  if ($matchrow->Ccy=='JPY' || $matchrow->Ccy=='KRW') { ?>
				 input.value = Math.round(parseFloat(input.value)*1)/1;
 			 <?php  } else { ?>
  				 input.value = Math.round(parseFloat(input.value)*100)/100;
  			<?php  } ?>
  		}
  
 	}
  	return true;
 }
}

function CalOffset(input){

 var offset_tol;
 offset_tol=0;
  		
 if(chkAmt(input)){
 	if(document.InputForm.ChqAmt.value==''){
 		alert("Please input payment amount first");
 		input.value="";
 	}else{
 		<?php  
 		   if(!$offset_number) $offset_number=1;
 		   for($j=1;$j<=$offset_number;$j++){?> 
  			amt=parseFloat(document.InputForm.OffsetAmt<?php echo $j?>.value);
  			if(amt) offset_tol=offset_tol+amt;
  		<?php  } ?>
  		
  		document.InputForm.PmtAfterOffset.value=parseFloat(document.InputForm.ChqAmt.value) - offset_tol;
  	}
 }
 
}

function CopyPayAmt(){
	document.InputForm.ChqAmt.value=document.InputForm.InvoiceAmt.value;
}
<?php  //modified by karen 2004-10-14 ?>

<?php 
	 //Ravi rai 09-11-06
 $VerBudg1=0;
 $VerBudg2=0;
 $VerBudg3=0;
 $AprBudg1=0;
 $AprBudg2=0;
 $AprBudg3=0;
 
//modified by karen 2007-03-05 add CoCode
$sqlv="select CoEntity, VerifiedBy, VerifiedBy2, VerifiedBy3, Approver1, Approver2, Approver3 from tblChqReq where ID=$ID";
$qryv=mysqli_query($insightDBLink,$sqlv);
$arrv=mysqli_fetch_array($qryv);

$CoCode=$arrv['CoEntity'];

if($arrv['VerifiedBy']=='xxxbrehart'  and $CoCode=='012')
	
	$VerBudg1=100000;
else if($arrv['VerifiedBy']=='xxxbrehart' and $CoCode<>'012')
	$VerBudg1=20000;
else if($arrv['VerifiedBy']<>'xxxbrehart' and $arrv['VerifiedBy']<>'')
	{
	$sqlv2="select BudgetTo from tblStaffGps where GroupID='CRV' and LoginName='$arrv[VerifiedBy]'";
$qryv2=mysqli_query($insightDBLink,$sqlv2);
$arrv2=mysqli_fetch_array($qryv2);
if($arrv2['BudgetTo'])
		$VerBudg1=$arrv2['BudgetTo'];
}//end of $arr['VerifiedBy']


if($arrv['VerifiedBy2']=='xxxbrehart'  and $CoCode=='012')
	$VerBudg2=100000;
else if($arrv['VerifiedBy2']=='xxxbrehart' and $CoCode<>'012')
	$VerBudg2=20000;
else if($arrv['VerifiedBy2']<>'xxxbrehart' and $arrv['VerifiedBy2']<>'')
	{
	$sqlv2="select BudgetTo from tblStaffGps where GroupID='CRV' and LoginName='$arrv[VerifiedBy2]'";
$qryv2=mysqli_query($insightDBLink,$sqlv2);
$arrv2=mysqli_fetch_array($qryv2);
if($arrv2['BudgetTo'])
		$VerBudg2=$arrv2['BudgetTo'];
}//end of $arr['VerifiedBy2']

 
if($arrv['VerifiedBy3']=='xxxbrehart'  and $CoCode=='012')
	$VerBudg3=100000;
else if($arrv['VerifiedBy3']=='xxxbrehart' and $CoCode<>'012')
	$VerBudg3=20000;
else if($arrv['VerifiedBy3']<>'xxxbrehart' and $arrv['VerifiedBy3']<>'')
	{
	$sqlv2="select BudgetTo from tblStaffGps where GroupID='CRV' and LoginName='$arrv[VerifiedBy3]'";
$qryv2=mysqli_query($insightDBLink,$sqlv2);
$arrv2=mysqli_fetch_array($qryv2);
if($arrv2['BudgetTo'])
		$VerBudg3=$arrv2['BudgetTo'];
}//end of $arr['VerifiedBy3']
 
//Ravi rai Approver limit 9-11-06 //
if($arrv['Approver1']=='xxxbrehart'  and $CoCode=='012')
	$AprBudg1=100000;
else if($arrv['Approver1']=='xxxbrehart' and $CoCode<>'012')
	$AprBudg1=20000;
else if($arrv['Approver1']<>'xxxbrehart' and $arrv['Approver1']<>'')
	{
	$sqlv2="select BudgetTo from tblStaffGps where GroupID='CR' and LoginName='$arrv[Approver1]'";
$qryv2=mysqli_query($insightDBLink,$sqlv2);
$arrv2=mysqli_fetch_array($qryv2);
if($arrv2['BudgetTo'])
		$AprBudg1=$arrv2['BudgetTo'];
}//end of $arr['VerifiedBy']
//Ravi rai Approver limit 9-11-06 //

//Ravi rai Approver 2 limit 9-11-06 //
if($arrv['Approver2']=='xxxbrehart'  and $CoCode=='012')
	$AprBudg2=100000;
else if($arrv['Approver2']=='xxxbrehart' and $CoCode<>'012')
	$AprBudg2=20000;
else if($arrv['Approver2']<>'xxxbrehart' and $arrv['Approver2']<>'')
	{
	$sqlv2="select BudgetTo from tblStaffGps where GroupID='CR' and LoginName='$arrv[Approver2]'";
$qryv2=mysqli_query($insightDBLink,$sqlv2);
$arrv2=mysqli_fetch_array($qryv2);
if($arrv2['BudgetTo'])
		$AprBudg2=$arrv2['BudgetTo'];
}//end of $arr['VerifiedBy']
//Ravi rai Approver limit 9-11-06 //

//Ravi rai Approver 3 limit 9-11-06 //
if($arrv['Approver3']=='xxxbrehart'  and $CoCode=='012')
	$AprBudg3=100000;
else if($arrv['Approver3']=='xxxbrehart' and $CoCode<>'012')
	$AprBudg3=20000;
else if($arrv['Approver3']<>'xxxbrehart' and $arrv['Approver3']<>'')
	{
	$sqlv2="select BudgetTo from tblStaffGps where GroupID='CR' and LoginName='$arrv[Approver3]'";
$qryv2=mysqli_query($insightDBLink,$sqlv2);
$arrv2=mysqli_fetch_array($qryv2);
if($arrv2['BudgetTo'])
		$AprBudg3=$arrv2['BudgetTo'];
}//end of $arr['VerifiedBy']
//Ravi rai Approver limit 9-11-06 //
 ?>



function init(){

  
  var approver1;
  var approver2;
  var approver3;
  var approver1id;
  var approver2id;
  var approver3id;
   var CFO_Approver;
  var CFO_ApproverID;
   var CEO_Approver;
  var CEO_ApproverID;
  numapp=<?php  echo $matchrow->NoOfApprover; ?>;
  
  
  for(i=0;i<LoginName.length;i++){
    if(numapp==1){
      if(LoginName[i]=='<?php  echo $matchrow->Approver1; ?>'){
        approver1=EnglishName[i];
        approver1id=LoginName[i];
      }

    }
    else if(numapp==2){
      if(LoginName[i]=='<?php  echo $matchrow->Approver1; ?>'){
        approver1=EnglishName[i];
        approver1id=LoginName[i];
      }
      
      if(LoginName[i]=='<?php  echo $matchrow->Approver2; ?>'){
        approver2=EnglishName[i];
        approver2id=LoginName[i];
      }
    }
    else if(numapp==3){
      
      if(LoginName[i]=='<?php  echo $matchrow->Approver1; ?>'){
        approver1=EnglishName[i];
        approver1id=LoginName[i];
      }
      
      if(LoginName[i]=='<?php  echo $matchrow->Approver2; ?>'){
        approver2=EnglishName[i];
        approver2id=LoginName[i];
      }
      
      if(LoginName[i]=='<?php  echo $matchrow->Approver3; ?>'){
        approver3=EnglishName[i];
        approver3id=LoginName[i];
      }
   }
  }
  if(LoginName[i]=='<?php  echo $matchrow->CFOApprover; ?>'){
        CFO_Approver=EnglishName[i];
        CFO_ApproverID=LoginName[i];
		
    }
  if(LoginName[i]=='<?php  echo $matchrow->CEOApprover; ?>'){
        CEO_Approver=EnglishName[i];
        CEO_ApproverID=LoginName[i];
		
    }
  //KIT CHU ADDED for CFO APPROVER
	displayCFO('<?php  echo (trim($matchrow->CFOApprover))?1:0; ?>');
   //KIT CHU ADDED for CFO APPROVER
   
  //RAVI ADDED for CEO APPROVER
	displayCEO('<?php  echo (trim($matchrow->CEOApprover))?1:0; ?>');
   //RAVI ADDED for CEO APPROVER
  if (numapp==1) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "none";
    document.all["approver3"].style.display = "none";

    document.InputForm.Approver2Name.value = "";
    document.InputForm.Approver2.value = "";
    document.InputForm.Approver3Name.value = "";
    document.InputForm.Approver3.value = "";
    
    document.InputForm.Approver1Name.value=approver1;
    document.InputForm.Approver1.value=approver1id;    
    
  } else if (numapp==2) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "block";  
    document.all["approver3"].style.display = "none";

    document.InputForm.Approver3Name.value = "";
    document.InputForm.Approver3.value = "";
    
    document.InputForm.Approver1Name.value=approver1;
    document.InputForm.Approver1.value=approver1id;    
    document.InputForm.Approver2Name.value=approver2;
    document.InputForm.Approver2.value=approver2id;    
    
  } else if (numapp==3) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "block";  
    document.all["approver3"].style.display = "block";
    
    document.InputForm.Approver1Name.value=approver1;
    document.InputForm.Approver1.value=approver1id;    
    document.InputForm.Approver2Name.value=approver2;
    document.InputForm.Approver2.value=approver2id;    
    document.InputForm.Approver3Name.value=approver3;
    document.InputForm.Approver3.value=approver3id;    
  }
  
  CalcUSD();

}

function chkOthers(){
	if(document.InputForm.PayMethod.value==3){
		document.all['Others'].style.display = "block";
	}else{
		document.InputForm.PayDesc.value='';
		document.all['Others'].style.display = "none";
	}
}
<?php  //modified by karen 2004-09-20 ?>

<?php  //modified by karen 2004-10-14 ?>
function del_attach(ID, Attachment) {
	if(window.confirm('Are you sure to delete the attachment?')) {
		FrmDelAttach.ID.value=ID;
		FrmDelAttach.Attachment.value=Attachment;
		<?php  if($Veri=='1'){ ?>
			FrmDelAttach.DelType.value="Veri";
		<?php  }else if($FinVeri=='1'){ ?>
			FrmDelAttach.DelType.value="FinVeri";
		<?php  } ?>
		FrmDelAttach.submit();
	}
}

function calLocal(){
    
    if(document.InputForm.Ccy.value==''){
     document.InputForm.Local_Amt.value=document.InputForm.ChqAmt.value;	 
     
    }
    else{
       amt = document.InputForm.Rate.value*document.InputForm.ChqAmt.value;
       amt = parseFloat(amt);
       amt = Math.round(amt*100)/100;
       document.InputForm.Local_Amt.value=amt;
   }
}
<?php  //modified by karen 2004-10-14 ?>

<?php  //modified by karen 2004-11-2 ?>
function del_lnk(ID, Attach_LnkType){
	if(window.confirm('Are you sure to delete the slave attachment?')) {
		FrmDelAttach_Lnk.ID.value=ID;
		FrmDelAttach_Lnk.Attach_LnkType.value=Attach_LnkType;
		FrmDelAttach_Lnk.submit();
	}
}
<?php  //modified by karen 2004-11-2 ?>

function CalcUSD()

{
 var usd_rate;
  
  //alert ("Inside CalcUSD");
  var chqamt;
  chqamt=0;
  var tmp1_ccy;
  chqamt=document.InputForm.ChqAmt.value;
  ccy=document.InputForm.Ccy.value;
  
  if(ccy!='') tmp1_ccy=ccy;
  
  for(i=0;i<CcyFrm.length;i++){
  	if(CcyFrm[i]==tmp1_ccy && CcyTo[i]=='USD') usd_rate=Rate[i];
  }
  
  usd_amt=chqamt*usd_rate;
  
  document.InputForm.USD_Amt.value=usd_amt;
   /*if (parseFloat(document.FrmCRApp.USD_Amt.value) >= 200)
	{
		this.document.all['CEO_app'].style.display="block";
		document.FrmCRApp.CEO_Approver.value=document.FrmCRApp.Hid_CEOLogin.value;
		document.FrmCRApp.CEO_ApproverName.value=document.FrmCRApp.Hid_CEOName.value;
		
	} else
	{
		this.document.all['CEO_app'].style.display="none";
		document.FrmCRApp.CEO_Approver.value=' ';
		document.FrmCRApp.CEO_ApproverName.value=' ';
		
	}*/
//RAVI RAI ADDED 7 AUG 2006
}

function chkApprlimit(){

 //ravi rai added 07-11-2006 Dan Lovatt Logic
//alert ("Inside CEO APPROVER");
var danl_found;
danl_found=0;
var MaxLimit;
//ravi Added for counting Approver
 var no;
 for (i=0;i<3;i++)
 {
  if (document.InputForm.Approver[i].checked == true) {
     no=i+1;
  }
 }
	
//ravi Added for counting Approver
//verifier_id=document.InputForm.Verifier.value;
//verifier2_id=document.InputForm.Verifier2.value;
//verifier3_id=document.InputForm.Verifier3.value;
approver1_id=document.InputForm.Approver1.value;
approver2_id=document.InputForm.Approver2.value;
approver3_id=document.InputForm.Approver3.value;

if(approver1_id=='marc') danl_found=1;
 
CRAmount=usd_amt;

//Budget1=parseFloat(document.FrmCRApp.VerBudg1.value);
//Budget2=parseFloat(document.FrmCRApp.VerBudg2.value);
//Budget3=parseFloat(document.FrmCRApp.VerBudg3.value);
Budget1=parseFloat(document.InputForm.BudgetTo1.value);
Budget2=parseFloat(document.InputForm.BudgetTo2.value);
Budget3=parseFloat(document.InputForm.BudgetTo3.value);
Maxlimit=0;
//alert(Maxlimit);
//alert (CRAmount);
 for (i=1;i<4;i++){
    	myvar="Budget"+i;
        
		if (eval(myvar) < Maxlimit)
    	{
			Maxlimit=Maxlimit;
    	}else
		{
		Maxlimit=eval(myvar);
		}
    }
	
	<?php  if($Veri){ // start: kit-20110506 disable checking for finance verifer ?>
	
	var alert_flag = 0;
	if ((document.InputForm.CFO_Radio[0].checked) && (CRAmount > Maxlimit)) {
		//if one of the approver in the whole list greater CRAmount
		var ApproverStr = checkBudgetApprover('CR', document.InputForm.USD_Amt.value, '<?php echo $matchrow->CoEntity?>');
		if (ApproverStr) {
			//check the whole list in approver
			var tmpStr = "The CR amount is more than the approval authority of the functional approver you selected. \nPlease pick the appropriate approver from this list.\n\n"+ApproverStr;
			alert(tmpStr);
			return false;
		} else {
			displayCFO(1);
			alert_flag = 1;
		}
	} else if (document.InputForm.CFO_Radio[1].checked && (CRAmount > Maxlimit)) {
		//if one of the approver in the whole list greater CRAmount
		var ApproverStr = checkBudgetApprover('CR', document.InputForm.USD_Amt.value, '<?php echo $matchrow->CoEntity?>');
		if (ApproverStr) {
			//check the whole list in approver
			var tmpStr = "The CR amount is more than the approval authority of the functional approver you selected. \nPlease pick the appropriate approver from this list.\n\n"+ApproverStr;
			alert(tmpStr);
			return false;
		}
	}
	
	//Check CEO Logic
	if ((CRAmount > Maxlimit) && (danl_found==0)){
		displayCEO(1);
		alert_flag = 1;
	}
	
	<?php  if($Veri || $FinVeri){ ?>
	var tmp_chqamt=parseFloat(document.InputForm.ChqAmt.value);
	var org_chqamt=parseFloat(document.InputForm.Org_ChqAmt.value);
	if(tmp_chqamt!=org_chqamt || document.InputForm.Approver1.value!='<?php echo $matchrow->Approver1?>' || document.InputForm.Approver2.value!='<?php echo $matchrow->Approver2?>' || document.InputForm.Approver3.value!='<?php echo $matchrow->Approver3?>'){
	<?php  } ?>
	if (alert_flag == 1) alert ("The CR amount is more than the approval authority of any approver. The CR will be directed to BU CFO and CEO approvers.");
	<?php  if($Veri || $FinVeri){ ?>
	}
	<?php  } ?>
	
	<?php  } // end: kit-20110506 disable checking for finance verifer ?>
	
	if ((CRAmount < Maxlimit) && (danl_found==0)){
		displayCEO(0);
	}
	
	if (approver2_id=='marc'){
		if (no==3)
		{
			document.InputForm.Approver2.value=document.InputForm.Approver3.value;
			document.InputForm.Approver2Name.value=document.InputForm.Approver3Name.value;
			//this.FrmECApp.Approver[2].checked = true;
			document.all["approver1"].style.display = "block";
			document.all["approver2"].style.display = "block";  
			document.all["approver3"].style.display = "none";

			document.InputForm.Approver3Name.value = "";
			document.InputForm.Approver3.value = "";
			
			this.document.all['CEO_app'].style.display="block";
			document.InputForm.CEO_Approver.value=document.InputForm.Hid_CEOLogin.value;;
			document.InputForm.CEO_ApproverName.value=document.InputForm.Hid_CEOName.value;;
		}
		if (no==2)
		{
			document.all["approver1"].style.display = "block";
			document.all["approver2"].style.display = "none";  
			document.all["approver3"].style.display = "none";

			document.InputForm.Approver2Name.value = "";
			document.InputForm.Approver2.value = "";

			this.document.all['CEO_app'].style.display="block";
			document.InputForm.CEO_Approver.value=document.InputForm.Hid_CEOLogin.value;;
			document.InputForm.CEO_ApproverName.value=document.InputForm.Hid_CEOName.value;;
		}
		
	} 
	if (approver3_id=='marc'){
			document.all["approver1"].style.display = "block";
			document.all["approver2"].style.display = "block";  
			document.all["approver3"].style.display = "none";
			document.InputForm.Approver3.value=''
			document.InputForm.Approver3Name.value=''
			this.document.all['CEO_app'].style.display="block";
		document.InputForm.CEO_Approver.value=document.InputForm.Hid_CEOLogin.value;;
		document.InputForm.CEO_ApproverName.value=document.InputForm.Hid_CEOName.value;;
		
	}
	if (danl_found==1)
	
	{
		this.document.all['CEO_app'].style.display="none";
		document.InputForm.CEO_Approver.value=' ';
		document.InputForm.CEO_ApproverName.value=' ';
		
		
	}
	//ravi rai added 07-11-2006 Dan Lovatt Logic
	
	return true;
}

<?php  // end Ravi check CEO?>

function displayCFO(value) {
	if (value=="1") {
		document.InputForm.CFO_Radio[1].checked='checked';
		this.document.all['CFO_app'].style.display="block";
		document.InputForm.CFO_Approver.value=document.InputForm.Hid_CFOLogin.value;
		document.InputForm.CFO_ApproverName.value=document.InputForm.Hid_CFOName.value;
		
	} else {
		document.InputForm.CFO_Radio[0].checked='checked';
		this.document.all['CFO_app'].style.display="none";
		document.InputForm.CFO_Approver.value=' ';
		document.InputForm.CFO_ApproverName.value=' ';
	}
}

function displayCEO(value) {
	if (value=="1") {
		this.document.all['CEO_app'].style.display="block";
		document.InputForm.CEO_Approver.value=document.InputForm.Hid_CEOLogin.value;
		document.InputForm.CEO_ApproverName.value=document.InputForm.Hid_CEOName.value;
		
	} else {
		this.document.all['CEO_app'].style.display="none";
		document.InputForm.CEO_Approver.value=' ';
		document.InputForm.CEO_ApproverName.value=' ';
	}
}


function chkAmtChng()
{
	
var count;
if((document.InputForm.Approver1.value=='') && (document.InputForm.Approver2.value=='') && (document.InputForm.Approver3.value==''))
	count=1;
else 
	count=0;
if(count==0)
	{
    	document.InputForm.Approver1.value='';
	document.InputForm.Approver1Name.value='';
	document.InputForm.Approver2.value='';
	document.InputForm.Approver2Name.value='';
	document.InputForm.Approver3.value='';
	document.InputForm.Approver3Name.value='';
	if (document.InputForm.CEO_Approver.value!='' && document.InputForm.CEO_Approver.value!=' ')
	displayCFO(0);
	displayCEO(0);
	alert("Approver(s) names have been reset as Payment Amount is changed");
	return false;
 }
 else 
	 return true;
}//end of function
<?php  // end Ravi check CEO?>


function PopUp_SubType(box1,box2,box3){
	with(window.document.InputForm){
	        var number = box1.value;
	        
	       
	        if (isNaN(number)) return;
	        var list;
	       
		list = SubType[number];
		
	        while (box2.options.length) box2.options[0] = null;
	        for(i=0;i<list.length;i+=2){
	                box2.options[i/2] = new Option(list[i+1],list[i]);
	        }
	        
	        while (box3.options.length) box3.options[0] = null;
	}
	
}


function PopUp_ChrType(box1,box2){
	with(window.document.InputForm){
	        var number = box1.value;
	        
	       
	        if (isNaN(number)) return;
	        var list;
	       
		list = ChrType[number];
		
	        while (box2.options.length) box2.options[0] = null;
	        for(i=0;i<list.length;i+=2){
	                box2.options[i/2] = new Option(list[i+1],list[i]);
	        }
	        
	    
	}
	
}

function chkCharge(Charge){

   //chk if charge is valid
   if(Charge.value){
   	if (isNaN(Charge.value)){
   		alert("Your input is invalid! Please enter again.");
   		Charge.value="";
   		Charge.focus();
   	}
   	else{
   		
   		sumTotal();
   	}
   }
}

function sumTotal(){
	tol=0;
	<?php  for($j=0;$j<$row_num;$j++){ ?>
		tmp=eval(document.InputForm.Charge_<?php  echo $j; ?>.value);
		if(!tmp) tmp=0;
		tol += tmp;
		
    	<?php  } ?>
    	document.InputForm.RecurTotal.value=tol;
    	document.InputForm.Hid_RecurTotal.value=tol;
}

<?php  for($j=0;$j<$row_num;$j++){ ?>
function SR_Details_<?php echo $j?>(){
	 if (document.InputForm.Chr_Type_<?php echo $j;?>.value == '12' || document.InputForm.Chr_Type_<?php echo $j;?>.value == '85')
 	   document.all["Show_SR_<?php echo $j;?>"].style.display = "block"; 
 	   
 	else{
    		document.InputForm.SRID_<?php echo $j;?>.value='';
    		document.InputForm.SRec_<?php echo $j;?>.value='';
    		document.all["Show_SR_<?php echo $j;?>"].style.display = "none"; 
    		
    	}
  
}
<?php  } ?>
function EditPurchaseDetails(){
	openWindow('purchase_details_edit.php?ID=<?php echo $ID?>',1100,500);
}

function DownloadPurchaseDetails() {
	openWindow('purchase_details_download.php?ChqReqID=<?php  echo $ID ?>',500,400); 
}

function UploadPurchaseDetails(){
	openWindow('purchase_details_upload.php?ChqReqID=<?php  echo $ID ?>&RoleUser=Verifier&CoEntity=<?php  echo $matchrow->CoEntity;?>',500,400); 
	//openWindow('AddAttach.php?ID=<?php echo $ID?>&AddType=Veri',790,240);
}

function ChargeIDPurchaseDetails(){
	openWindow('purchase_details_chargeid.php?CoEntity=<?php  echo $matchrow->CoEntity ?>&CoName=<?php  echo $matchrow->CoName ?>',800,400); 
	//openWindow('AddAttach.php?ID=<?php echo $ID?>&AddType=Veri',790,240);
}

<?php  //start - modified by karen 2008-11-20 #805 ?>
function SavePurchaseDetails(){
	
	
	firm = window.confirm("Are you sure to save the purchase details?");
	  if (firm==true){
	     document.InputForm.action="SavePurchaseDetails.php?ID=<?php  echo $ID ?>&Verifier=<?php  echo $PHP_AUTH_USER ?>&Frm=<?php  echo $Frm; ?>";
	     
	     document.InputForm.submit(); 
	  }
}
<?php  //end - modified by karen 2008-11-20 #805 ?>

</script>

<title>Payment requisition</title>	
</head>

<?php  //modified by karen 2004-09-23 ?>	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" 
alink="#336699" <?php if($Action!='view' && ($FinVeri || $Veri)) echo 'onLoad="init();"'; ?>>

<?php  //modified by karen 2004-09-12 ?>
<!-- <form name="InputFormDeny" action="VeriAction.php?ID=<?php  echo $ID ?>&Verifier=<?php  echo $PHP_AUTH_USER ?>&Action=deny&Frm=<?php  echo $Frm; ?>" method="post"></form> //-->
<!-- <form name="FrmDeny" action="ApprAction.php?ID=<?php  echo $ID ?>&Approver=<?php  echo $PHP_AUTH_USER ?>&Action=deny&Frm=<?php  echo $Frm; ?>" method="post"></form> //-->
<?php  //end - modified by karen 2004-09-12 ?>

<?php  //modified by karen 2004-10-14 ?>
<form name="FrmDelAttach" action="DelAttach.php" method="post" target="new">
<input type="hidden" name="ID">
<input type="hidden" name="Attachment">
<input type="hidden" name="DelType">
</form>
<?php  //modified by karen 2004-10-14 ?>

<?php  //modified by karen 2004-11-2 ?>
<form name="FrmDelAttach_Lnk" action="DelAttach_Lnk.php" method="post" target="new">
<input type="hidden" name="ID">
<input type="hidden" name="Attach_LnkType">
</form>
<?php  //modified by karen 2004-11-2 ?>


<?php  //modified by karen 2004-09-23?>
<form name="FrmHold" action="ShowSubmit_Hold.php?ID=<?php  echo $ID ?>&Approver=<?php  echo $PHP_AUTH_USER ?>&Action=new&FinAppr=<?php echo $FinAppr?>&Frm=<?php  echo $Frm; ?>" method="post">
</form>

<?php  //modified by harsh 2009-07-23?>
<form name="FrmHoldVeri" action="ShowSubmit_HoldVeri.php?ID=<?php  echo $ID ?>&Veri=<?php  echo $PHP_AUTH_USER ?>&Action=new&FinAppr=<?php echo $FinAppr?>&Frm=<?php  echo $Frm; ?>" method="post">
</form>


<?php  //modified by karen 2007-07-16 #436 ?>
<form name="FrmChngFinVeri" action="ChangeFinVeri.php?ID=<?php  echo $ID ?>&Verifier=<?php  echo $PHP_AUTH_USER ?>&Type=NotLPS&Act=" method="post">
</form>

<form name="FrmChngFunVeri" action="ChangeFunVeri.php?ID=<?php  echo $ID ?>&Verifier=<?php  echo $PHP_AUTH_USER ?>&Type=NotLPS&Act=" method="post">
</form>

<CENTER>
<?php  //==================================
   //modified by karen 2004-09-22
   if($Veri=='1' || $FinVeri=='1'){
?>
<form Enctype="multipart/form-data" name="InputForm" action="VeriAction.php?ID=<?php  echo $ID ?>&Verifier=<?php  echo $PHP_AUTH_USER ?>&Frm=<?php  echo $Frm; ?>" method="post" >
<?php  }else{?>
<form name="InputForm" action="ApprAction.php?ID=<?php  echo $ID ?>&Approver=<?php  echo $PHP_AUTH_USER ?>&Frm=<?php  echo $Frm; ?>" method="post">
<?php 
   }
 //==================================
?>

<?php  //modified by karen 2004-07-12 ?>
<input type="hidden" name="Veri" value="<?php echo $Veri?>">

<?php  //modified by karen 2004-09-23 ?>
<input type="hidden" name="FinVeri" value="<?php echo $FinVeri?>">
<input type="hidden" name="FinAppr" value="<?php echo $FinAppr?>">
<input type="hidden" name="CfoAppr" value="<?php echo $CfoAppr?>">
<input type="hidden" name="CeoAppr" value="<?php echo $CeoAppr?>">

<?php  //modified by karen 2004-10-14 ?>
<input type="hidden" name="Ccy" value="<?php echo $matchrow->Ccy?>">
<input type="hidden" name="Rate" value="<?php echo $matchrow->Rate?>">
<?php  //modified by karen 2004-10-14 ?>



<table width="1000" border="0" cellspacing="0" cellpadding="0">
 
<?php  //modified by karen 2004-09-12 ?>
<input type='hidden' name='Action'>
<?php  //modified by karen 2004-09-12 ?>

<?php  //modified by karen 2004-09-20 ?>
<input type='hidden' name='ID' value="<?php echo $ID?>">
<?php  //modified by karen 2004-09-20 ?>

<?php  //modified by karen 2004-09-18 ?>
      <tr><td><font color='red'><b>
      Functional verifier is to ensure invoice is valid and correct in terms of unit price, 
      quantity/no. of months and total price before passing to Finance for payment.  
      Functional verifiers are therefore responsible for ensuring adequate and proper supporting 
      documents are attached in Insight to support your verification.  
      Attachment of document is mandatory, except for some types of expense e.g. courier.  
      In such case, a remark should be made for reason of no attachment.
<br></font>
      </b></td></tr>
<?php  //modified by karen 2004-09-18 ?>

      <tr> 
        <td class="THeader" width="696">Payment Requisition Application</td>
      </tr>
      <tr class="TContent" valign="top"> 
        <td> 
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="100" height="25">Created By :</td>
              <td width="250" height="25"> 
                <?php  echo $creator ?>
              </td>
              <td width="150" height="25">Reference Number :</td>
      				<td height="25"> 
      					<?php  echo $matchrow->CRRefNo; ?> 
      					<?php  echo "<input type='hidden' name='RefNo' value='$ID'>"; ?>
      				</td>
            </tr>
            <tr> 
              <td width="100" height="25">Requester : </td>
              <td width="250" height="25"> 
                <?php  echo $requester; ?>
              </td>
              <td width="150" height="25">Request Date :</td>
      				<td height="25"><?php  echo $matchrow->ReqDate; ?></td>
            </tr>
            <tr> 
              <td width="100" height="25">Position : </td>
              <td width="250" height="25"> 
                <?php  echo $position; ?>
              </td>
              <td width="100" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
            <tr> 
              <td width="100" height="25">Department : </td>
              <td width="250" height="25"> 
                <?php  echo $deptname; ?>
              </td>
              <td width="100" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
            
             <?php  //modified by karen 2004-10-05 ?>   
            <tr> 
              <td width="100" height="25">Company : 
              </td>
              <td width="350" height="25"> 
               <?php echo $matchrow->CoName?>
              </td>
              <td width="100" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
           <?php  //modified by karen 2008-11-18 #805 CR phase 2 - remove RegionCode logic ?>
            
        <?php  //modified by karen 2004-10-05 ?>
        
          </table>
          <hr size="1" noshade>
          </td>
      </tr>
      
        <?php //modified by karen 2004-10-05 ?>
      <tr class="TContent">
      <td>
      	<table width="100%" border="1" cellspacing="0" cellpadding="2">
      	<tr>
      		<td width="300"><b>Please input reason if you want this to be expedited :</b></td>
      		<td><?php  echo str_replace("\r\n","<BR>",$matchrow->UrgentReason);?>&nbsp</td>
      	</tr>
      	</table>
      </td>
      </tr>
      <tr class="TContent" height="20"><td></td></tr>
      <?php //modified by karen 2004-10-05 ?>
      
        <tr class="TContent" height="20"><td>
        <?php  //modified by karen 2007-11-07 #448?>
        <table width="100%" border='1' cellspacing="0" cellpadding="0">
                  <tr>
                    <td width="200"><b><font size="1"><u>Purchase Type</u></font></b></td>
	    	    <td width="200"><b><font size="1"><u>Sub-Type</u></font></b></td>
                    <td width="200"><b><font size="1"><u>Charge-Type</u></font></b></td>
                    
                    <?php  //modified by karen 2008-11-18 #805 ?>
                    <td width="200"><b><font size="1"><u>Region Code</u></font></b></td>
                  
                      <td width="200"><b><font size="1"><u>Charge Description</u></font></b></td>
                    <td width="60"><b><font size="1"><u>Amount</u></font></b></td>
                   </tr>
 
         <?php  
         	 for($i=0;$i<$row_num;$i++){
        	 
        	 $tmpChargeID=$ChargeID[$i];
        	 
        	 //modified by karen 2008-11-17 #805 CR phase 2 - add EpicorCode
        	$SQL="SELECT EpicorCode, PurchaseType, tblChqReq_SubType.SubType, tblChqReq_ChargeType.ChargeType
			FROM tblChqReq_ChargeMapping , tblChqReq_SubType, tblChqReq_ChargeType
			WHERE tblChqReq_ChargeMapping.SubType = tblChqReq_SubType.ID
			AND tblChqReq_ChargeMapping.ChargeType = tblChqReq_ChargeType.ID
			AND tblChqReq_ChargeMapping.ID = '$tmpChargeID'
		";
		//echo "<BR>".$SQL;
        	$det_res=mysqli_query($insightDBLink,$SQL);
        	$det_row=mysqli_fetch_object($det_res);
        	 ?>
        	 
        	 <tr>
                    <td>
                    	<font size=1><?php echo $det_row->PurchaseType ?? ''?>&nbsp</font>
                    </td>
	    	    
	    	    <td>
	    	    	<font size=1><?php echo $det_row->SubType ?? ''?>&nbsp</font>
	    	    </td>
	    	     <td>
	    	    	<font size=1><?php echo $det_row->ChargeType ?? ''?>&nbsp
	    	    	<?php 
	    	    	if($SRID[$i]){
	    	    		//modified by karen 2008-12-03 #805
	    	    		echo " (SR".sprintf("%06d",$SRID[$i]).")-".$Epicor_Pd_ID[$i];
	    	    	}
	    	    	//modified by karen 2008-11-17 #805 CR phase 2 - add EpicorCode
        		if($det_row && $det_row->EpicorCode) echo " (".$det_row->EpicorCode.")";
	    	    	?>
	    	    	</font>
	    	    </td>
	    	    
	    	    <?php  //start - modified by karen 2008-11-18 #805 ?>
	    	    <td> <font size=1><?php 
                    	 echo $RegionCode[$i]; 
                    	 
                    	 //modified by karen 2009-02-20 #1095
        		if($SRID[$i]){
    				//Get product segment and subregionid of signedbdm
    				$SQL="SELECT Segment, SubRegionID 
    					FROM tblSale 
    					LEFT JOIN tblStaffInfo on tblStaffInfo.LoginName=tblSale.SignedBDM
    					left join tblProduct on tblProduct.ID=tblSale.ProductID
    					where tblSale.ID='$SRID[$i]'";
    				$seg_res=mysqli_query($insightDBLink,$SQL);
    				$seg_res=mysqli_fetch_object($seg_res);
    				$Segment=$seg_res->Segment;
    				$SubRegionID=$seg_res->SubRegionID;
    			
    				if($SubRegionID){
    					if($Segment=='W') $select_str="ACCode_W";
    					else if($Segment=='E') $select_str="ACCode_E";
    					if($Segment){
    						$SQL="SELECT $select_str FROM tblSubRegion 
    							WHERE ID='$SubRegionID'";
    						$reg_res=mysqli_query($insightDBLink,$SQL);
    						$reg_row=mysqli_fetch_object($reg_res);
    						$Epicor_Region_code=$reg_row->$select_str;
    					}//end if
				}else{
					$Epicor_Region_code='';
				}//end if-else
 	 		}else{
 	 			$Epicor_Region_code='';
 	 	 	
 	 	 	}//end if-else
 	 	 	if($Epicor_Region_code) echo "<BR>Epicor Region Code : ".$Epicor_Region_code;
                    	                    	
                    	?></font>
		    </td>
	    	    <?php  //end - modified by karen 2008-11-18 #805 ?>
	    	    
                    <td>
                    	<font size=1><?php   echo str_replace("\n", "<br>", $Charge_Desc[$i]); ?>&nbsp</font>
                    </td>
                    <td>
                     	<font size=1><?php  echo $Charge[$i]; ?>&nbsp</font>
                    </td>
                 </tr>
        	<?php  } ?>
         	<?php   if($row_num){ ?>
          	<tr>
         		<?php  //modified by karen 2008-11-18 #805 change colspan from 4 to 5?>
  
  
         		<td colspan="5" align="right"><b>Total in <?php echo $matchrow->Ccy?>:</b></td>
         		<td>
         		<font size=1><?php  echo $RecurTotal; ?>&nbsp</font>
         		</td>
         	</tr>
			
			
         	<?php  } ?>
			
         </table>
      
      			        <?php  if($Action=='new' && $Veri=='1' && ($verifierid==$PHP_AUTH_USER or $verifierid2==$PHP_AUTH_USER or $verifierid3==$PHP_AUTH_USER)){ ?>
					<tr class="TContent"><td>
					<input type="button" name="Button" class="W200" value="Edit Purchase Details" onClick="EditPurchaseDetails();">
					<input type="button" name="Button" class="W200" value="Download Purchase Details" onClick="DownloadPurchaseDetails();">
					<input type="button" name="Button" class="W200" value="Upload Purchase Details" onClick="UploadPurchaseDetails();">
					<br><br>
					<a href="javascript:ChargeIDPurchaseDetails()">ChargeID Reference</a>     		    
					</td></tr>
					<?php  } ?>

      </td></tr>
      
      <tr class="TContent"> 
	<td valign="top"> &nbsp
</td></tr>      
      <tr class="TContent"> 
	<td valign="top"> 
          <p><span class="Title">Payment</span> 
            <?php 
                  if($matchrow->PayType=='F') echo "-- -- Full payment";
                  else if($matchrow->PayType=='P') echo "-- -- Partial payment";
                ?>
          </p>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
            <?php  //modified by karen 2004-10-14 ?>
            <tr> 
              <td width="200">Invoice Amount *:</td>
              <td colspan= "3"> 
                <?php 
                  if($matchrow->Ccy){
                    echo $matchrow->Ccy." ".number_format($matchrow->InvoiceAmt,2); 
                  }else{
                    echo $currency." ".number_format($matchrow->InvoiceAmt,2);
                  }
                ?>
              </td>
              
            </tr>
            <?php  //modified by karen 2004-10-14 ?>
            
            <tr> 
               <?php  
               //====================================
               //modified by karen 2004-10-14 
               ?>
               <?php  if($Action=='view' || (!$FinVeri && !$Veri)){ ?>
               		<td class="Title" bgcolor="999999" width="200"><font color="#FFFFFF" size="3">Payment Amount* : </font></td>
              		<td bgcolor="999999" width="230"><font color="#FFFFFF" size="3"><b> 
                	<?php  
                	 
                	  if($matchrow->Ccy){
                	    echo $matchrow->Ccy." ".number_format($matchrow->ChqAmt,2); 
                	    $tmp_Ccy=$matchrow->Ccy;
                	  }else{
                	    echo $currency." ".number_format($matchrow->ChqAmt,2);
                	    $tmp_Ccy=$currency;
                	  }
                	?>
                	</b></font></td>
                	
                	<td class="Title" bgcolor="#999999" width="110"><font color="#FFFFFF"> 
                	Local Amount : </font> </td>
              		<?php  
              	  	if($matchrow->Rate!='0.00') $Local_Amt=$matchrow->ChqAmt*$matchrow->Rate; 
                	else $Local_Amt=$matchrow->ChqAmt;
                	$Local_Amt=round(($Local_Amt)*100)/100;

              		?>
					
              		<td width="140" bgcolor="999999"><font color="#FFFFFF"><b> 
                	<?php  echo $currency." ".number_format($Local_Amt,2); ?>
                	</b></font></td>
              		
               <?php  }else{?>
              		<td class="Title" bgcolor="999999" width="200"><font color="#FFFFFF" size="3">Payment Amount : </font></td>
              		<td bgcolor="999999" width="230"><font color="#FFFFFF" size="3"><b> 
               		<input type='text' name='ChqAmt' class='W100' onBlur="javascript:chkAmt(InputForm.ChqAmt);" value="<?php  echo $matchrow->ChqAmt; ?>" onChange="<?php  if($Veri=='1') echo "chkAmtChng();"; ?> CalcUSD();">
               		<?php  if($Veri || $FinVeri){ ?>
               		<input type='hidden' name='Org_ChqAmt' value="<?php  echo $matchrow->ChqAmt; ?>">
               		<?php  } ?>
               		</b></font></td>
	              	
	              	<td class="Title" bgcolor="#999999" width="150"> 
                	<input type="button" name="Button" class="W150" value="Calculate Local Amount"
                	onClick=calLocal()>
              		</td>
              		<td width="100" bgcolor="999999"> 
                	<?php 
                	  if($matchrow->Ccy) $Localamt=$matchrow->Rate*$matchrow->ChqAmt;
                	  else $Localamt=$matchrow->ChqAmt;
                	  $Localamt=round(($Localamt)*100)/100;
                  
                	?>
                		<input type='text' name='Local_Amt' class='W100' disabled value="<?php  echo $Localamt; ?>">
				<input type='hidden' name='USD_Amt' class='W100' disabled><!--Added by Ravi 7 Aug 2006-->
				<input type='hidden' name='L_Ccy' class='W100' disabled value="<?php  echo $currency; ?>"><!--Added by Ravi 7 Feb 2007-->
			</td>
              		
               <?php  } ?>
               
              
              
            </tr>
           
            <tr height="50"> 
              <td width="200" >Brief description of expenditure :</td>
              <td colspan="3"> 
                <?php  
                if($matchrow->Description)
                  echo str_replace("\n", "<br>", $matchrow->Description); 
                else echo "&nbsp;";
              ?>
              </td>
            </tr>
            <tr height="20"> 
              <td width="200"><b>Vendor :</b></td>
              <td colspan="3"><b> 
			    <?php  if ( $vip_count > 0) { ?> <span class="style1"> <?php   }  ?>&nbsp;<?php  echo  $matchrow->Vendor; ?><?php  if ( $vip_count > 0) { ?> </span><?php   }  ?>
               
                </b></td>
            </tr>
            <tr height="20"> 
              <td width="200"><b>Payee :</b></td>
              <td colspan="3"><b> 
                <?php  
                  if($matchrow->Payee) echo $matchrow->Payee; 
                  else echo "&nbsp;";
                ?>
                </b></td>
            </tr>
             <tr height="20"> 
              <td width="200">Invoice number :</td>
              <td colspan="3"> 
                <?php 
                //modified by karen 2007-07-19
                if($Action=='new' && $FinVeri=='1'){
                ?>	
                	<input type='hidden' name='Old_InvoiceNo' value='<?php echo $matchrow->InvoiceNo ?>'>
                	<input type='text' name='InvoiceNo' value='<?php echo $matchrow->InvoiceNo ?>'>
        	<?php 
        	}else{
        		echo $matchrow->InvoiceNo;
        		if($matchrow->InvoiceNo_Log) echo " (".$matchrow->InvoiceNo_Log.")";
        	}//end if-else
                ?>
               
                
              </td>
            </tr>
            
             <tr height="20"> 
              <td width="200">Invoice Date :</td>
              <td colspan="3"> 
                <?php  
                  echo $matchrow->InvoiceDate; 
                  
                ?>
              </td>
            </tr>
               
           <?php  //modified by karen 2004-09-23 ?> 
           <?php  if($Action=='view' || (!$FinVeri && !$Veri)){ ?>
          	 <tr height="20">
          	    <td width="200">Offset with Invoice :</td>
          	    <td colspan="3">
          	      <?php 
                	if($matchrow->OffSet=='Y'){
                		 echo "Yes";
                		 while($db_row=mysqli_fetch_object($db_result)){
                		 	
                		 	$OffsetAmt=$db_row->OffSetAmt;
                		 	$OffsetTo=$db_row->CoName;
                		 	//echo "<BR>offsetamt=".$OffsetAmt;
                		 	if($OffsetAmt){
                		 		echo "<br>Offset amount : ";
                				if($matchrow->Ccy!='') echo $matchrow->Ccy; 
                   				else echo $currency;
                				echo number_format($OffsetAmt,2);
                				echo " / Offet To : ".$OffsetTo;
                		 	}//end if
                		 }//end while
                		 
                		 //modified by karen 2004-10-14
                		echo "<BR>Payment after offset: ";
                		if($matchrow->Ccy!='') echo $matchrow->Ccy; 
                   		else echo $currency;
                		echo " ".number_format($matchrow->PmtAfterOffset,2);
              			//modified by karen 2004-10-14
                		 
                	}
                	else if($OffSet=='N')echo "No";
                	?>
              		</td>
            	</tr>
            <?php  }else{ ?>
             <?php  //modified by karen 2004-09-20 ?>  
          	<tr>
          	    <td width="200">Offset with Invoice * :</td>
          	    <td colspan="3">
                
          	      <input type="radio" name="OffSet" value="Y" 
          	      <?php  if ($matchrow->OffSet=='Y') echo "checked"; ?>
          	      onClick="showoffset()">
          	      Yes 
          	      <input type="radio" name="OffSet" value="N" 
          	      <?php  if ($matchrow->OffSet=='N') echo "checked"; ?>
          	      onClick="showoffset()">
          	      No
          	      <?php  if ($matchrow->OffSet=='Y'){ ?>
          	      <DIV ID="off_amt" STYLE="DISPLAY:BLOCK;">
          	      <?php  }else{ ?>
          	      <DIV ID="off_amt" STYLE="DISPLAY:NONE;">
          	      <?php  } ?>
	  	    		<?php 
	  	    		//////////////////////////////////
   				//start edit by karen 2004-09-22
   
   				$SQL="SELECT ChqReqID, OffSetAmt, DebtorID, InvoicePaymentID FROM tblChqReqOffset
   					WHERE ChqReqID='$ID'";
   				$db_result=mysqli_query($insightDBLink,$SQL);
   				$number=mysqli_num_rows($db_result);
   				if(!$offset_number) $offset_number=$number;
   
   				//end edit by karen 2004-09-22
   				//////////////////////////////////
   				?>
	  	    		
	  	    		<table border="0" cellspacing="0" cellpadding="0">
          	    		<tr>
          	    			<td height="19">Number of customers/partners:</td>
          		      		<td height="19">
          		      			<input type='text' name='offset_number' class='W50' value='<?php echo $offset_number?>'>
                				<input type="button" name="Button" class="W100" value="Generate"
                				onClick="Offset_Generate();">
              				</td>
                		</tr>
              		
              			<?php 
              			$j=1;
                		
                		
                		
                		
                		while($db_row=mysqli_fetch_object($db_result)){
                			$OffsetAmt=$db_row->OffSetAmt;
                			$OffsetTo=$db_row->InvoicePaymentID;
                		?>
              			<tr>
                			<td height="19">Offset amount (in payment currency):</td>
                			<td height="19">
                			<?php  //modified by karen 2004-10-14?>
                			$ <input type='text' class='W75' name='OffsetAmt<?php echo $j?>' size='10' onBlur="CalOffset(OffsetAmt<?php echo $j?>);" value="<?php echo $OffsetAmt?>">
                			<?php  //modified by karen 2004-10-14?>
                		
                			<select name="OffsetTo<?php echo $j?>" class="W300B">
                				<option value=''>-- Offset To --</option>
                				<?php
                                $table_str = '';
                					if($UserType=='CA') $table_str="tblInvoicePayment";
                					else if($UserType=='BTN') $table_str="tblInvoicePayment_BTN";
                					else if($UserType=='BTNA') $table_str="tblInvoicePayment_BTNA";

                                    if ($table_str) {
                                        $SQL="SELECT $table_str.ID, DebtorID, CONCAT(CoName,' (',Ccy,')') As CoName FROM $table_str
                                            left join tblDebtor on tblDebtor.ID=$table_str.DebtorID
                                            Order By CoName";

                                        /*
                                        $SQL="SELECT ID, CoName FROM tblDebtor
                                            WHERE type='$UserType'
                                            ORDER By CoName";
                                        */
                                        $dbt_res=mysqli_query($insightDBLink,$SQL);
                                        while($dbt_row=mysqli_fetch_object($dbt_res)){
                				?>
                						<option value='<?php echo $dbt_row->ID?>' <?php  if($dbt_row->ID==$OffsetTo) echo "selected";?>><?php echo $dbt_row->CoName?></option>
                				<?php 	
                					    }//end while
                                    }
                				?>
                			</select>
                			</td>
                		</tr>
              			<?php 
              			$j++; 
              			}//end while ?>
              			<?php  //modified by karen 2004-10-14?>
              			<tr>
              			<td height="19">Payment after offset: </td>
              			<td><input type='text' class='W75' name='PmtAfterOffset' size='10' readonly value="<?php echo $matchrow->PmtAfterOffset?>"></td>
              			</tr>
              			<?php  //modified by karen 2004-10-14?>
              			</table>
               		</DIV>
                	</td>
            	</tr>
            	<?php  //modified by karen 2004-09-20 ?>
            
            <?php  } ?>
            <?php  //modified by karen 2004-09-23 ?>
            
            <tr height="20"> 
              <td width="200">Payment Method :</td>
              <td colspan="3"> 
              <?php 
              	//modified by karen 2004-10-14 
              	if($Action=='view' || (!$FinVeri && !$Veri)){ 
          	   	if($matchrow->PayMethod==1) echo "By Cheque";
                	else if ($matchrow->PayMethod==2) echo "By Remittance";
                	else if ($matchrow->PayMethod==3) echo "Others -- ".$matchrow->PayDesc;
                 }else{ ?>
                	   <select name="PayMethod" onChange="chkOthers();" class="W100">
                		<option value="1" <?php  if($matchrow->PayMethod==1) echo "selected"; ?>>By Cheque</option>
                		<option value="2" <?php  if($matchrow->PayMethod==2) echo "selected"; ?>>By Remittance</option>
                		<option value="3" <?php  if($matchrow->PayMethod==3) echo "selected"; ?>>Others</option>
                   	   </select>
                	   <br>
                	   <?php  if($matchrow->PayMethod==3){ ?>
                		<DIV ID='Others' style="display:block;">
                	   <?php  }else{ ?>
                		<DIV ID='Others' style="display:none;">
                	   <?php  } ?>
                 			<table>
                 			<tr><td>Others Description : <input type="text" name="PayDesc" class="W200B" value="<?php  echo $matchrow->PayDesc; ?>"></td></tr>
                 			</table>
                 		</DIV>
                   <?php  } ?>
              </td>
            </tr>
            <tr height="20"> 
              <td width="200">Payment Due Date :</td>
              <td colspan="3"> 
                <?php  
                  echo $matchrow->DueDate; 
                  
                ?>
              </td>
            </tr>
            
             <?php  //modified by karen 2004-09-14 ?> 
            <TR class=TContent> 
        	<TD width="200">Supporting Doc. :</TD>
       		 <td colspan="3">
       		 <?php  if($matchrow->Attachment) { 
       		 	echo "<a href=javascript:openWindowForAttachment('".getFileLoc($matchrow->Attachment)."')>$matchrow->Attachment</a>"; 
       		 	
       		    } 
       		 ?>
       		 
       		 <?php  //modified by karen 2004-11-02 ?>
       		 <?php  if($matchrow->Attachment_lnk) { 
       		 	if($matchrow->Attachment) echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp/&nbsp&nbsp&nbsp";
       		 	echo "<a href=javascript:openWindowForAttachment('".getFileLoc($matchrow->Attachment_lnk)."')>$matchrow->Attachment_lnk</a> (slave)"; 
       		    } 
       		 ?>
       		 <?php  //modified by karen 2004-11-02 ?>
       		 </TD>
      	   </TR>
           <?php  //modified by karen 2004-09-14 ?> 
           
          
          <?php  //modified by karen 2004-09-22 ?> 
            <TR class=TContent> 
        	<TD width="200">Supporting Doc. by Verifier :</TD>
       		 <td colspan="3">
       		<?php  //modified by karen 2005-01-19 ?>
       		<?php  if(($Action=='view' || (!$FinVeri && !$Veri)) || $FinVeri=='1' || $verifierid!=$PHP_AUTH_USER){ 
   	    		if($matchrow->FunVeri_Attachment ) { 
       		 		echo "<a href=javascript:openWindowForAttachment('".getFileLoc($matchrow->FunVeri_Attachment)."')>$matchrow->FunVeri_Attachment </a>"; 
       		 		if($Veri=='1' && $matchrow->FormStatus=='VF'){ ?>
       		 			&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<a href="javascript:del_attach(<?php  echo $ID; ?>, '<?php  echo $matchrow->FunVeri_Attachment; ?>')">[ Delete ]</a>
       		 			<input type="hidden" name="Attachment" value="<?php echo $matchrow->FunVeri_Attachment?>">
       		 <?php 		}//end if
       		 	
       			}else{
       				if($Veri=='1'){
       		?>
       					<input type="button" name="UploadAttach" class="buttonflex" value="Upload Doc."
                			onClick="openWindow('AddAttach.php?ID=<?php echo $ID?>&AddType=Veri',790,240)">
       		<?php 
       				}//end if
       			}//end if-else
		 }else{?>
			<input type="file" name="userfile">
		<?php  }//end if-else ?>  
		
		
		<?php  //modified by karen 2005-01-19 ?>
		<?php  if(($Action=='view' || (!$FinVeri && !$Veri)) || $FinVeri=='1' || $verifierid!=$PHP_AUTH_USER){ 
   	    		if($matchrow->FunVeri_Attachment_lnk ) { 
       		 		if($matchrow->FunVeri_Attachment) echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp/&nbsp&nbsp&nbsp";
       		 		echo "<a href=javascript:openWindowForAttachment('".getFileLoc($matchrow->FunVeri_Attachment_lnk)."')>$matchrow->FunVeri_Attachment_lnk</a> (slave)"; 
       		 		if($Veri=='1' && $matchrow->FormStatus=='VF'){ ?>
       		 			&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<a href="javascript:del_lnk(<?php  echo $matchrow->ID; ?>, 'FunVeri_Attachment_lnk')">[ Delete ]</a>
       		 			<input type="hidden" name="doc_lnk" value="<?php echo $matchrow->FunVeri_Attachment_lnk?>">
       		<?php  
       		 		}//end if
       		 	
       			}else{
       				if($Veri=='1'){
       		?>
       					<input type="button" name="UploadLink" class="buttonflex" value="Select existing Doc."
                			onClick="openWindow('AddLink.php?ID=<?php echo $ID?>&AddType=Veri',790,240)">
       		<?php 
       				}//end if
       			}//end if-else
		 }else{?>
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OR&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;
       		 	browse from existing doc. >>
       		 	<input type="text" name="Attachment_lnk" readonly> 
       		 	<a href="javascript:openWindow('GetAttachmentLink.php?FormName=InputForm&FieldName=Attachment_lnk&Type=verifier',550,200)">
       		 	<img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'>
       		 	</a>
		<?php  }//end if-else ?>   
		<?php  //modified by karen 2004-11-2 ?>
		
		
		<?php  //modified by karen 2005-01-19 ?>
		<?php  if(($Action=='view' || (!$FinVeri && !$Veri)) || $FinVeri=='1' || $verifierid!=$PHP_AUTH_USER){ 
   	    		if($matchrow->FunVeri_NoDocReason) { 
   	    			echo "<BR><b>Remark: </b>".str_replace('\r\n','<BR>',$matchrow->FunVeri_NoDocReason);
   	    		}//end if
       		 }else{?>
			<br>OR &nbsp&nbsp&nbsp&nbspinput the reason here >> 
       		 	<textarea name="NoDocReason" rows='2' cols='50'></textarea> 
       		<?php  }//end if-else ?>   
		<?php  //modified by karen 2004-11-19 ?>
		     	
       		</TD>
      	   </TR>
      	   
      	      
      	    
      	     <TR class=TContent> 
        	<TD width="200">Supporting Doc. by Fin. Verifier :</TD>
       		 <td colspan="3">
       		<?php  if($Action=='view' || (!$FinVeri && !$Veri)){ 
   	    		if($matchrow->FinVeri_Attachment ) { 
       		 		echo "<a href=javascript:openWindowForAttachment('".getFileLoc($matchrow->FinVeri_Attachment)."')>$matchrow->FinVeri_Attachment </a>"; 
       		 		if($FinVeri=='1' && $matchrow->FormStatus=='W'){ ?>
       		 			&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<a href="javascript:del_attach(<?php  echo $ID; ?>, '<?php  echo $matchrow->FinVeri_Attachment; ?>')">[ Delete ]</a>
       		 			<input type="hidden" name="Attachment" value="<?php echo $matchrow->FinVeri_Attachment?>">
       		 <?php 		}//end if
       			}else{
       				if($FinVeri=='1'){
       		?>
       					<input type="button" name="UploadAttach" class="buttonflex" value="Upload Doc."
                			onClick="openWindow('AddAttach.php?ID=<?php echo $ID?>&AddType=FinVeri',790,240)">
       		<?php 
       				}//end if	
       			}//end if-else
		 }else{
			if($FinVeri=='1'){
		?>
			<input type="file" name="userfile">
		<?php 
			}//end if 
		  }//end if-else ?>  
		  
		  
		  
		<?php  if($Action=='view' || (!$FinVeri && !$Veri)){ 
   	    		if($matchrow->FinVeri_Attachment_lnk ) { 
       		 		
       		 		if($matchrow->FinVeri_Attachment) echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp/&nbsp&nbsp&nbsp";
       		 		
       		 		echo "<a href=javascript:openWindowForAttachment('".getFileLoc($matchrow->FinVeri_Attachment_lnk)."')>$matchrow->FinVeri_Attachment_lnk</a> (slave)"; 
       		 		if($FinVeri=='1' && $matchrow->FormStatus=='W'){ ?>
       		 			
       					&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<a href="javascript:del_lnk(<?php  echo $matchrow->ID; ?>, 'FinVeri_Attachment_lnk')">[ Delete ]</a>
       		 			<input type="hidden" name="doc_lnk" value="<?php echo $matchrow->FinVeri_Attachment_lnk?>">
       		 <?php 		}//end if
       			}else{
       				if($FinVeri=='1'){
       		?>
       					<input type="button" name="UploadLink" class="buttonflex" value="Select existing Doc."
                			onClick="openWindow('AddLink.php?ID=<?php echo $ID?>&AddType=FinVeri',790,240)">
       		<?php 
       				}//end if	
       			}//end if-else
		 }else{
			if($FinVeri=='1'){
		?>
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OR&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;
       		 	browse from existing doc. >>
       		 	<input type="text" name="Attachment_lnk" readonly> 
       		 	<a href="javascript:openWindow('GetAttachmentLink.php?FormName=InputForm&FieldName=Attachment_lnk&Type=finverifier',550,200)">
       		 	<img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'>
       		 	</a>
		<?php 
			}//end if 
		  }//end if-else ?>      
		  
		  
		  <?php  //modified by karen 2004-11-18 ?>
		  <?php  if($Action=='view' || (!$FinVeri && !$Veri)){ 
   	    		if($matchrow->FinVeri_NoDocReason ) { 
       		 		if($matchrow->FinVeri_NoDocReason ) { 
   	    				echo "<BR><b>Remark: </b>".str_replace("\r\n","<BR>",$matchrow->FinVeri_NoDocReason );
   	    			}//end if
       		 	}//end if
		 }else{
			if($FinVeri=='1'){
		?>
			<br>OR &nbsp&nbsp&nbsp&nbspinput the reason here >> 
       		 	<textarea name="NoDocReason" rows='2' cols='50'></textarea> 
		<?php 
			}//end if 
		  }//end if-else ?> 
		  <?php  //modified by karen 2004-11-18 ?>
		           	
       		</TD>
      	   </TR>
           <?php  //modified by karen 2004-09-22 ?> 
          
           
          </table>
          <p>&nbsp; </p>
         
          <p><span class="Title">Currency Setup</span></p>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="#999999">
            
             <tr height='20'> 
              <td class="Title" width="300" bgcolor="999999"><font color="#FFFFFF">Country 
                </font></td>
              <td class="Title" bgcolor="#999999" width="200"><font color="#FFFFFF">Ccy</font></td>
              <td class="Title" bgcolor="#999999"><font color="#FFFFFF">FX Rates</font></td>
            </tr>
            <tr height='20'> 
              <td width="300">Local</td>
              <td width="200"> 
                <?php  echo $currency; ?>
              </td>
              <td>1.000</td>
            </tr>
            <?php 
              if($matchrow->Ccy!=''){
                echo "<tr height='20'><td width='300'>Foreign currency :</td>";
                echo "<td width='200'>$matchrow->Ccy</td>";
                echo "<td>$matchrow->Rate</td></tr>";
              }	
            ?>
          </table>
          
        </td>
      </tr>
	  	<tr class="TContent"> 
        <td valign="top">
           <?php  if($Action=='hold'){ ?>
          	<table width="100%" border="0" cellspacing="0" cellpadding="0">
          	<tr><td height="10">&nbsp;</td></tr>
          	<tr><td width="210" valign="top"><span class="Title">Hold Reason :</span></td>
          	<td><font color="blue"><b><?php  echo str_replace("\r\n", "<br>", $matchrow->HoldReason); ?></b></font></td>
          	</tr>
          	</table>
          <?php  } ?> 
         
         
         <?php 
         //=================================
         //modified by karen 2005-01-19 
         ?>   
          <?php  	
          	 if(($Action=='view' || (!$FinVeri && !$Veri)) || $FinVeri=='1' || $verifierid!=$PHP_AUTH_USER){ 
          	 	
          		$SQL="SELECT tblCRXVeriChecklist.*, tblCRVeri_CheckList.* 
          			FROM tblCRXVeriChecklist, tblCRVeri_CheckList 
          			WHERE tblCRXVeriChecklist.ChecklistID = tblCRVeri_CheckList.ID AND
          			tblCRXVeriChecklist.ChqReqID='$matchrow->ID' 
          			ORDER By ChecklistID";
          		
          		$cl_res=mysqli_query($insightDBLink,$SQL);
          		if(mysqli_num_rows($cl_res)){
          ?>
         			<br><br><font color="red"><b>Checklists for verifier</font>
         			 <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
         			 <tr><td>No.</td><td>Description</td><td>Option</td></tr> 
          <?php 
          	 		while($cl_row=mysqli_fetch_object($cl_res)){
          ?>
          			 <tr>
          			 <td><?php echo $cl_row->ID?></td>
          			 <td><?php echo $cl_row->Description?></td>
          			 <td><?php  if($cl_row->Options=='1') echo "Yes"; else echo "N/A"; ?></td>
          			 </tr> 
          <?php 
          	 		}//end while
          ?>
          			</table>
          <?php 
          	 	}//end if
          		
          	 }else {?>
          		<?php  
          		//modified by karen 2004-10-18
          		if($verifierid==$PHP_AUTH_USER){ 
          		?>	
          			<br><br><font color="red"><b>Checklists for verifier</font>
         			 <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
         			 <tr><td>No.</td><td>Description</td><td>Yes</td><td>N/A</td></tr> 
         		<?php 	 
          			$SQL="SELECT * FROM tblCRVeri_CheckList 
          				WHERE Active=1
          				ORDER By ID";
          			$list_res=mysqli_query($insightDBLink,$SQL);
				while($list_row=mysqli_fetch_object($list_res)){
			?>
				<tr>
				<td><?php echo $list_row->ID?></td>
				<td><?php echo $list_row->Description?></td>
				<td><input type="radio" name="Options_<?php echo $list_row->ID?>" value="1"></td>
				<td><input type="radio" name="Options_<?php echo $list_row->ID?>" value="0"></td>
				</tr>
			<?php 		
				}//end while
          		?>
          			</table>	
          		
          		
          		<?php  }else{ ?>
          			&nbsp;
          		<?php  } ?>
          	<?php  } 
          	
          	?>
          
          <?php  
          //=================================
          ?>
         
         
          <?php //modified by karen 2004-10-18 ?>   
          <?php  if($verifierid){ ?>
          <p><p><font color="red"><b>Comments for verifier 1</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          
          <?php  	//====================================
          	//modified by karen 2005-01-19
          	 if(($Action=='view' || (!$FinVeri && !$Veri)) || $FinVeri=='1' || $verifierid!=$PHP_AUTH_USER){ 
          	 	if($matchrow->Veri_Comments)
          			echo str_replace("\r\n", "<br>", $matchrow->Veri_Comments);
          	 	else echo "&nbsp";
          	 }else {?>
          	 
          	 	
          		<?php  
          		//modified by karen 2004-10-18
          		if($verifierid==$PHP_AUTH_USER){ ?>
          			<textarea name='Veri_Comments' rows='2' cols='100'><?php echo $matchrow->Veri_Comments?></textarea>
          		<?php  }else{ ?>
          			&nbsp;
          		<?php  } ?>
          	<?php  } 
          	//====================================
          	?>
          </td></tr></table>
          <?php  } ?>
          
          <?php 
          //==================================
          //modified by karen 2005-01-19 
          ?>   
          <?php  if($verifierid2){ ?>
          <p><p><font color="red"><b>Comments for verifier 2</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          
          <?php  	//====================================
          	//modified by karen 2005-01-19
          	 if(($Action=='view' || (!$FinVeri && !$Veri)) || $FinVeri=='1' || $verifierid2!=$PHP_AUTH_USER){ 
          		if($matchrow->Veri_Comments2)
          			echo str_replace("\r\n", "<br>", $matchrow->Veri_Comments2);
          	 	else echo "&nbsp";
          	 }else {?>
          		<?php  
          		//modified by karen 2004-10-18
          		if($verifierid2==$PHP_AUTH_USER){ ?>
          			<textarea name='Veri_Comments2' rows='2' cols='100'><?php echo $matchrow->Veri_Comments2?></textarea>
          		<?php  }else{ ?>
          			&nbsp;
          		<?php  } ?>
          	<?php  } 
          	//====================================
          	?>
          </td></tr></table>
          <?php  } ?>
           
          <?php  if($verifierid3){ ?>
          <p><p><font color="red"><b>Comments for verifier 3</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          
          <?php  	//====================================
          	//modified by karen 2005-01-19
          	 if(($Action=='view' || (!$FinVeri && !$Veri)) || $FinVeri=='1' || $verifierid3!=$PHP_AUTH_USER){ 
          		if($matchrow->Veri_Comments3)
          			echo str_replace("\r\n", "<br>", $matchrow->Veri_Comments3);
          	 	else echo "&nbsp";
          	 }else {?>
          		<?php  
          		//modified by karen 2004-10-18
          		if($verifierid3==$PHP_AUTH_USER){ ?>
          			<textarea name='Veri_Comments3' rows='2' cols='100'><?php echo $matchrow->Veri_Comments3?></textarea>
          		<?php  }else{ ?>
          			&nbsp;
          		<?php  } ?>
          	<?php  } 
          	//====================================
          	?>
          </td></tr></table>
          <?php  } ?>
          <?php //modified by karen 2005-01-19 ?>   
          
          
          
          <?php  if($fin_verifierid){ ?>
          <p><font color="red"><b>Comments for fin. verifier</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
           <tr><td>
          
          <?php  	//====================================
          	//modified by karen 2004-10-18
          	if($Action=='view' || (!$FinVeri && !$Veri)){
          		if($matchrow->FinVeri_Comments)
          			echo str_replace("\r\n", "<br>", $matchrow->FinVeri_Comments);
          	 	else echo "&nbsp";
          	 }else {?>
          		<?php  
          		//modified by karen 2004-10-18
          		if($fin_verifierid==$PHP_AUTH_USER){ ?>
          			<textarea name='FinVeri_Comments' rows='2' cols='100'><?php echo $matchrow->FinVeri_Comments?></textarea>
          		<?php  }else{ ?>
          			&nbsp;
          		<?php  } ?>
          	<?php  } 
          	//====================================
          	?>
          </td></tr></table>
          <?php  } ?>
          
          <?php  if($approver1id){ ?>
          <p><font color="red"><b>Comments for approver 1</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <?php  	
          	if($matchrow->Appr1_Comments){
          		echo str_replace("\r\n", "<br>", $matchrow->Appr1_Comments);
          	//modified by karen 2006-03-31		
          	}else if($approver1id==$PHP_AUTH_USER && ($Action=='new' || $Action=='hold')){
          ?>	
          		<textarea name='Appr1_Comments' rows='2' cols='100'><?php echo $matchrow->Appr1_Comments?></textarea>
          <?php 	}else{
        		echo "&nbsp;";
        	}
          ?> 	
	  </td></tr></table>
          <?php  } ?>
          
          <?php  if($approver2id){ ?>
          <p><font color="red"><b>Comments for approver 2</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <?php  	
          	if($matchrow->Appr2_Comments){
          		echo str_replace("\r\n", "<br>", $matchrow->Appr2_Comments);
          	//modified by karen 2006-03-31		
          	}else if($approver2id==$PHP_AUTH_USER && ($Action=='new' || $Action=='hold')){
          ?>	
          		<textarea name='Appr2_Comments' rows='2' cols='100'><?php echo $matchrow->Appr2_Comments?></textarea>
          <?php 	}else{
        		echo "&nbsp;";
        	}
          ?> 	
	  </td></tr></table>
          <?php  } ?>
          
          <?php  if($approver3id){ ?>
          <p><font color="red"><b>Comments for approver 3</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <?php  	
          	if($matchrow->Appr3_Comments){
          		echo str_replace("\r\n", "<br>", $matchrow->Appr3_Comments);
          	//modified by karen 2006-03-31	
          	}else if($approver3id==$PHP_AUTH_USER && ($Action=='new' || $Action=='hold')){
          ?>	
          		<textarea name='Appr3_Comments' rows='2' cols='100'><?php echo $matchrow->Appr3_Comments?></textarea>
          <?php 	}else{
        		echo "&nbsp;";
        	}
          ?> 	
	  </td></tr></table>
          <?php  } ?>
       
       <?php  if($fin_approverid){ ?>
          <p><font color="red"><b>Comments for financial approver</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <?php  	
          	if($matchrow->FinAppr_Comments){
          		echo str_replace("\r\n", "<br>", $matchrow->FinAppr_Comments);
          	//modified by karen 2006-03-31		
          	}else if($fin_approverid==$PHP_AUTH_USER && ($Action=='new' || $Action=='hold')){
          ?>	
          		<textarea name='FinAppr_Comments' rows='2' cols='100'><?php echo $matchrow->FinAppr_Comments?></textarea>
          <?php 	}else{
        		echo "&nbsp;";
        	}
          ?> 	
	  </td></tr></table>

          <?php  } ?>
         
         <?php  
         if(isset($CFO_Approver)){
	 ?>
          <p><font color="red"><b>Comments for BU CFO approver</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <?php  	
          	if($matchrow->CFOAppr_Comments){
          		echo str_replace("\r\n", "<br>", $matchrow->CFOAppr_Comments);
          	//modified by karen 2006-03-31		
          	}else if($CFO_Approverid==$PHP_AUTH_USER && ($Action=='new' || $Action=='hold')){
          ?>	
          		<textarea name='CFOAppr_Comments' rows='2' cols='100'><?php echo $matchrow->CFOAppr_Comments?></textarea>
          <?php 	}else{
        		echo "&nbsp;";
        	}
          ?> 	
	  </td></tr></table>

          <?php  } ?>
         
         <?php  
         if(isset($CEO_Approver)){
	 ?>
          <p><font color="red"><b>Comments for CEO approver</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <?php  	
          	if($matchrow->CEOAppr_Comments){
          		echo str_replace("\r\n", "<br>", $matchrow->CEOAppr_Comments);
          	//modified by karen 2006-03-31		
          	}else if($CEO_Approverid==$PHP_AUTH_USER && ($Action=='new' || $Action=='hold')){
          ?>	
          		<textarea name='CEOAppr_Comments' rows='2' cols='100'><?php echo $matchrow->CEOAppr_Comments?></textarea>
          <?php 	}else{
        		echo "&nbsp;";
        	}
          ?> 	
	  </td></tr></table>

          <?php  } ?>

         <?php //modified by karen 2004-10-18 ?>
         
         <?php  //modified by karen 2004-12-16 ?>
         <br><br>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
         <tr>
              <td colspan="2">
              <b>Spending authorization<br>
              ==================================================================</b>
              </td>
         </tr>
         </table>
         <?php  //modified by karen 2004-12-16 ?>
         
         <?php  //modified by karen 2005-01-18 ?> 
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="210" height="25">No. of Verifier :</td>
              <td height="25"> 
               <?php  echo $matchrow->NoOfVerifier; ?>
                  <a href="javascript:openWindow('../eForm_Approver_List.xls',500,500)"> 
                     [ List of verifiers, approvers and processors ]</a></td>
            </tr>
             <?php  //modified by Karen 2004-07-12 ?>
			 <input type="hidden" name="VerBudg1" value='<?php echo $VerBudg1;?>'>
             <?php  if($verifierid){ ?>
               <tr> 
                <td width="210" height="19">Verifier 1: </td>
                <td height="19"> 
                  <?php echo $verifier?>
                  <?php 
                	for($i=0;$i<sizeof($StatusID);$i++){
				if($StatusID[$i]==$matchrow->VerifiedStatus){
		  			echo "<font color='red'> ( ".$StatusName[$i]." )</font>";
				}  
	      		}
                 ?>
                </td>
                <td height="19">&nbsp;</td>
                <?php  if($matchrow->VerifiedDate!='0000-00-00 00:00:00'){?>
                	<tr><td width='210' height='25'>Action Date : </td>
	        	<td><?php echo $matchrow->VerifiedDate?><td>
              	<?php  } ?>
              </tr>
             <?php  } ?>
             <input type="hidden" name="VerBudg2" value='<?php echo $VerBudg2;?>'>
             <?php  if($verifierid2){ ?>
               <tr> 
                <td width="210" height="19">Verifier 2: </td>
                <td height="19"> 
                  <?php echo $verifier2?>
                  <?php 
                	for($i=0;$i<sizeof($StatusID);$i++){
				if($StatusID[$i]==$matchrow->VerifiedStatus2){
		  			echo "<font color='red'> ( ".$StatusName[$i]." )</font>";
				}  
	      		}
                 ?>
                </td>
                <td height="19">&nbsp;</td>
                <?php  if($matchrow->VerifiedDate2!='0000-00-00 00:00:00'){?>
                	<tr><td width='210' height='25'>Action Date : </td>
	        	<td><?php echo $matchrow->VerifiedDate2?><td>
              	<?php  } ?>
              </tr>
             <?php  } ?>
             <input type="hidden" name="VerBudg3" value='<?php echo $VerBudg3;?>'>
             <?php  if($verifierid3){ ?>
               <tr> 
                <td width="210" height="19">Verifier 3: </td>
                <td height="19"> 
                  <?php echo $verifier3?>
                  <?php 
                	for($i=0;$i<sizeof($StatusID);$i++){
				if($StatusID[$i]==$matchrow->VerifiedStatus3){
		  			echo "<font color='red'> ( ".$StatusName[$i]." )</font>";
				}  
	      		}
                 ?>
                </td>
                <td height="19">&nbsp;</td>
                <?php  if($matchrow->VerifiedDate3!='0000-00-00 00:00:00'){?>
                	<tr><td width='210' height='25'>Action Date : </td>
	        	<td><?php echo $matchrow->VerifiedDate3?><td>
              	<?php  } ?>
              </tr>
             <?php  } ?>
          </table>  
         <?php  //modified by karen 2005-01-18 ?> 
         
         
        
         <?php  //end modified by karen 2004-07-12 ?>
         
         
       
         
         
         
         
         <?php //================================
              //modified by karen 2004-09-07
         ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
             <td colspan="3">
             	<br>**********************************************************************************************<br>
             	<font size="1">IMPORTANT : If the total amount requested > <font color='red'>US$100,000</font>.<br>
             	You should get further approval from PCCW group finance upon Insight approval</font><br>
               	**********************************************************************************************
             </td>
            </tr>
         </table>
         <?php   
              //================================
         ?> 
         
     
     
     <?php  //modified by karen 2004-12-17 
     	if($Action=='view' || (!$FinVeri && !$Veri)){
     ?>
    	  <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
			
              <td width="210" height="25">No. of Approver :</td>
              <td height="25"> 
               <?php  echo $matchrow->NoOfApprover; ?></td>
            </tr>
          </table>  
          <?php  
            if($matchrow->NoOfApprover>=1){
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='210' height='25'>Approver 1 : </td>";
              echo "<td>".$approver1." ";
              
              for($i=0;$i<sizeof($StatusID);$i++){
								if($StatusID[$i]==$matchrow->Status1){
		  						echo "<font color='red'> ( ".$StatusName[$i]." )</font>";
								}  
	      			}
	      			echo "</td></tr>";
	      			if($matchrow->Status1!='W' && $matchrow->Status1!='0'){
	        			echo "<tr><td width='210' height='25'>Action Date : </td>";
	        			echo "<td>".$matchrow->Date1."<td></tr></table>";
	        			
	      			}  
            }
              
            if($matchrow->NoOfApprover>=2){
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='210' height='25'>Approver 2 : </td>";
              echo "<td>".$approver2." ";
              for($i=0;$i<sizeof($StatusID);$i++){
								if($StatusID[$i]==$matchrow->Status2){
		  						echo "<font color='red'> ( ".$StatusName[$i]." )</font>";
								}  
	      			}
	      			echo "</td></tr>";
	      			if($matchrow->Status2!='W' && $matchrow->Status2!='0'){
	        			echo "<tr><td width='210' height='25'>Action Date : </td>";
	        			echo "<td>".$matchrow->Date2."<td></tr></table>";
	      			}  
            }

            if($matchrow->NoOfApprover==3){             
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='210' height='25'>Approver 3 : </td>";
              echo "<td>".$approver3." ";
              for($i=0;$i<sizeof($StatusID);$i++){
								if($StatusID[$i]==$matchrow->Status3){
		  						echo "<font color='red'> ( ".$StatusName[$i]." )</font>";
								}  
	      			}
	      			echo "</td></tr>";
	      			if($matchrow->Status3!='W' && $matchrow->Status3!='0'){
	        			echo "<tr><td width='210' height='25'>Action Date : </td>";
	        			echo "<td>".$matchrow->Date3."<td></tr></table>";
	      			}  
            }
          ?>
     <?php 	
	}else{
     ?>
     
       <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="210" height="25">No. of Approver :</td>
              <td height="25"> 
              <?php 
              		if($matchrow->NoOfApprover==1){
              			$chk_1="checked";
              			$chk_2="";
              			$chk_3="";
              		}else if($matchrow->NoOfApprover==2){
              			$chk_2="checked";
              			$chk_1="";
              			$chk_3="";
              		}else if($matchrow->NoOfApprover==3){
              			$chk_3="checked";
              			$chk_1="";
              			$chk_2="";
              		}
              			
              ?> 
                <input type="radio" name="Approver" value="1" 
      onClick="showapprover()" <?php  echo $chk_1; ?> <?php  if($FinVeri=='1') echo "disabled"; ?>>
                1 
                <input type="radio" name="Approver" value="2" 
      onClick="showapprover()" <?php  echo $chk_2; ?> <?php  if($FinVeri=='1') echo "disabled"; ?>>
                2 
                <input type="radio" name="Approver" value="3" 
      onClick="showapprover()" <?php  echo $chk_3; ?> <?php  if($FinVeri=='1') echo "disabled"; ?>>
                3 </td>
            </tr>
          </table>
          <DIV ID="approver1" STYLE="DISPLAY:BLOCK;">
			<table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width='210' height="19">Approver 1 : 
				<!-- Ravi Rai Added for Budget Value -->
			<input type="hidden" name="BudgetTo1" value='<?php echo $AprBudg1;?>'>
			<!-- Ravi Rai Added for Budget Value -->
                  <input type="hidden" name="Approver1" value="<?php echo $approver1id?>">
                </td>
                <td height="19"> 
                  <?php  
                  
                  echo "<input type='text' class='W200' name='Approver1Name' size='10' maxlength='30' disabled value='$approver1'>"; 
                  ?>
                  
                  <?php  if($FinVeri!='1'){ ?>
                  <a href="javascript:openWindow('GetApprover.php?FormName=InputForm&FieldName=Approver1Name&ID=Approver1&BudgetFldName=BudgetTo1&Type=CR&Tol=<?php echo $matchrow->ChqAmt?>&Requester=<?php echo $matchrow->Requester?>&CR_Ccy=<?php echo $tmp_Ccy?>&CoCode=<?php echo $matchrow->CoEntity?>',300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
                  <?php  } ?>
                  
                   <?php 
                  //===================
                  //modified by karen 2005-01-04
                  if($FinVeri)  {
                  	for($i=0;$i<sizeof($StatusID);$i++){
				if($StatusID[$i]==$matchrow->Status1){
		  			echo "<font color='red'> ( ".$StatusName[$i]." )</font>";
				}  
	      		}
                  }
                  //===================
                  ?>
                  </td>
                <td height="19">&nbsp;</td>
            </tr>
            
             <?php 
	     //===================
             //modified by karen 2005-01-04
	     if($FinVeri){
	     	if($Status1!='W' && $Status1!='0'){
	     		echo "<tr><td width='200' height='25'>Action Date : </td>";
	     		echo "<td>".$matchrow->Date1."<td></tr>";
	     	}
	     }	  
	     //===================
            ?>
          </table>
          </DIV>
          
          <DIV ID="approver2" STYLE="DISPLAY:NONE;">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td width='210' height="19">Approver 2 : 
				<input type="hidden" name="BudgetTo2" value='<?php echo $AprBudg2;?>'>
                  <input type="hidden" name="Approver2" value="<?php echo $approver2id?>">
                </td>
              <td> 
                <?php  echo "<input type='text' class='W200' name='Approver2Name' size='10' maxlength='30' disabled value='$approver2'>"; ?>
                <?php  if($FinVeri!='1'){ ?>
                <a href="javascript:openWindow('GetApprover.php?FormName=InputForm&FieldName=Approver2Name&ID=Approver2&BudgetFldName=BudgetTo2&Type=CR&Tol=<?php echo $matchrow->ChqAmt?>&Requester=<?php echo $matchrow->Requester?>&CR_Ccy==<?php echo $tmp_Ccy?>&CoCode=<?php echo $matchrow->CoEntity?>',300,200)"> 
                <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
                <?php  } ?>
                
                <?php 
                  //===================
                  //modified by karen 2005-01-04
                  if($FinVeri)  {
                  	for($i=0;$i<sizeof($StatusID);$i++){
				if($StatusID[$i]==$matchrow->Status2){
		  			echo "<font color='red'> ( ".$StatusName[$i]." )</font>";
				}  
	      		}
                  }
                  //===================
                  ?>
                </td>
              <td>&nbsp;</td>
            </tr>
             <?php 
	     //===================
             //modified by karen 2005-01-04
	     if($FinVeri){
	     	if($Status2!='W' && $Status2!='0'){
	     		echo "<tr><td width='200' height='25'>Action Date : </td>";
	     		echo "<td>".$matchrow->Date2."<td></tr>";
	     	}
	     }	  
	     //===================
            ?>
          </table>
          </DIV>
          
          <DIV ID="approver3" STYLE="DISPLAY:NONE;">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td width='210' height="19">Approver 3 : 
				<input type="hidden" name="BudgetTo3" value='<?php echo $AprBudg3;?>'>
                  <input type="hidden" name="Approver3" value="<?php echo $approver3id?>">
                </td>
              <td> 
                <?php  echo "<input type='text' class='W200' name='Approver3Name' size='10' maxlength='30' disabled value='$approver3'>"; ?>
                
                <?php  if($FinVeri!='1'){ ?>
                <a href="javascript:openWindow('GetApprover.php?FormName=InputForm&FieldName=Approver3Name&ID=Approver3&BudgetFldName=BudgetTo3&Type=CR&Tol=<?php echo $matchrow->ChqAmt?>&Requester=<?php echo $matchrow->Requester?>&CR_Ccy==<?php echo $tmp_Ccy?>&CoCode=<?php echo $matchrow->CoEntity?>',300,200)"> 
                <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
                <?php  } ?>
                
                 <?php 
                  //===================
                  //modified by karen 2005-01-04
                  if($FinVeri)  {
                  	for($i=0;$i<sizeof($StatusID);$i++){
				if($StatusID[$i]==$matchrow->Status3){
		  			echo "<font color='red'> ( ".$StatusName[$i]." )</font>";
				}  
	      		}
                  }
                  //===================
                  ?>
                </td>
              <td>&nbsp;</td>
            </tr>
            
             <?php 
	     //===================
             //modified by karen 2005-01-04
	     if($FinVeri){
	     	if($Status3!='W' && $Status3!='0'){
	     		echo "<tr><td width='200' height='25'>Action Date : </td>";
	     		echo "<td>".$matchrow->Date3."<td></tr>";
	     	}
	     }	  
	     //===================
            ?>
          </table>
          </DIV>
		  <table width="100%" border="0" cellspacing="0" cellpadding="0">
			<tr>
				<td width="210"></td>
				<td>
				<font color='red' size=1>
				BU CFO may be selected as functional approver. If selected as functional approver, BU CFO's name would display twice in the form, but approving the form only once would be sufficient.
				</font>
				</td>
			</tr>
          </table>
          <br><br><br>
     <?php 
	}
     ?> 
     <?php  //modified by Karen 2004-09-22 ?>
     
    
       <?php  //modified by karen 2004-12-16 ?>
      
       <table width="100%" border="0" cellspacing="0" cellpadding="0">
       <tr>
          <td colspan="2">
          <b>Payment authorization<br>
          ==================================================================</b>
          </td>
       </tr>
       </table>
       <?php  //modified by karen 2004-12-16 ?>
      
       <?php  //modified by Karen 2004-09-20 ?>
         <?php  if($fin_verifierid){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="210" height="19">Fin Verifier : </td>
                <td height="19"> 
                  <?php echo $fin_verifier?>
                  <?php 
                	for($i=0;$i<sizeof($StatusID);$i++){
				if($StatusID[$i]==$matchrow->FinVerifiedStatus){
		  			echo "<font color='red'> ( ".$StatusName[$i]." )</font>";
				}  
	      		}
                 ?>
                </td>
                <td height="19">&nbsp;</td>
                <?php  if($matchrow->FinVerifiedDate!='0000-00-00 00:00:00'){?>
                	<tr><td width='210' height='25'>Action Date : </td>
	        	<td><?php echo $matchrow->FinVerifiedDate?><td>
              	<?php  } ?>
              </tr>
         </table>
         <?php  } ?>
         <?php  //end modified by karen 2004-09-20 ?>
  
  
    <?php  //modified by karen 2004-11-26 
    if($matchrow->FinApprover=='NA'){
    ?> 
    
     <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="210" height="19">Fin Approver : </td>
                <td height="19"> 
                 (No need to select fin. approver)
                </td>
                <td height="19">&nbsp;</td>
                
              </tr>
              
               <?php  //modified by karen 2006-07-24 add note for fin. approval limit ?>
               <tr> 
                <td width="210"></td>
                <td><font color='red' size=1>
                For financial approval of over USD100,000, the Finance Controller must also seek an approved IGC from the Group CFO and/or the Group Director of Finance.
                </font>
                </td>
               </tr>
         </table>   
         
    <?php  //modified by karen 2004-11-26 ?> 
     <?php  //modified by Karen 2004-09-20 ?>
         <?php  } else if($fin_approver){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="210" height="19">Fin Approver : </td>
                <td height="19"> 
                  <?php 
                  //modified by karen 2007-07-19 #436
                  if($Action=='new' && $FinVeri=='1'){
                  ?>
                  	<input type="hidden" name="Fin_Approver" value='<?php   echo $fin_approverid; ?>'>
                  	<input type='text' class='W200' name='Fin_ApproverName' size='10' maxlength='30' disabled value='<?php  echo $fin_approver; ?>'>
        	 	<a href="javascript:openWindow('GetApprover.php?FormName=InputForm&FieldName=Fin_ApproverName&ID=Fin_Approver&Type=CRF&Tol='+InputForm.ChqAmt.value+'&Requester=<?php echo $matchrow->Requester?>&CR_Ccy=<?php echo $matchrow->Ccy?>',300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
        	  <?php 	
                   }else{
                   	echo $fin_approver;
                 	for($i=0;$i<sizeof($StatusID);$i++){
				if($StatusID[$i]==$matchrow->FinApprStatus){
		  			echo "<font color='red'> ( ".$StatusName[$i]." )</font>";
				}  
	      		}//end for
                 
                   }//end if-else?>
                 </td>
                <td height="19">&nbsp;</td>
                <?php  if($matchrow->FinApprDate!='0000-00-00 00:00:00'){?>
                	<tr><td width='210' height='25'>Action Date : </td>
	        	<td><?php echo $matchrow->FinApprDate?><td>
              	<?php  } ?>
              </tr>
              
              <?php  //modified by karen 2006-07-24 add note for fin. approval limit ?>
               <tr> 
                <td width="210"></td>
                <td><font color='red' size=1>
                For financial approval of over USD100,000, the Finance Controller must also seek an approved IGC from the Group CFO and/or the Group Director of Finance.
                </font>
                </td>
              </tr>
         </table>
         <?php  } ?>
         <?php  //end modified by karen 2004-09-20 ?>
          
         <?php 
			// kit chu on 2011-03-22  for cfo approval java script start
			
			if($Action =='new' ){
			$actionCfoApp = "new";
			}
			
			if($Action=='hold'){
			$actionCfoApp = "hold";
			}
			
            if(isset($CFO_Approver) && ($Veri!='1' or ($Veri=='1' && $Action!=$actionCfoApp)) && ($FinVeri!='1' or ($FinVeri=='1' && $Action!='new'))){
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='210' height='25'>BU CFO Approver :</td>";
              echo "<td height='25'>".$CFO_Approver." ";
              echo "<font color='red'> ( ";
              for($i=0;$i<sizeof($StatusID);$i++){
		  	if($StatusID[$i]==$matchrow->CFOAppStatus){
		    	echo $StatusName[$i];
		  	}  
	      }  
	      echo " )</font></td></tr>";  
             if($matchrow->CFOApprDate!='0000-00-00 00:00:00'){ 
              	echo "<tr><td width='210' height='25'>Approved Date :</td>";
              	echo "<td height='25'>".$matchrow->CFOApprDate;
              	echo "</td><td height='25'></td></tr>";
             }//end if 
             //================================
			 // kit chu on 2011-03-22  for cfo approval java script start
              echo "</table>";
            }else{
			////RAVI RAI ADDED 7 AUG 2006
          ?>
			<TABLE width="100%" border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td width="210" height="19">BU CFO Approver :</td>
					<td height="19">
						<input type="radio" name="CFO_Radio" value="0" onClick="displayCFO(this.value)" <?php  echo (!$CFOApprover)?'CHECKED':''; ?>> No
						<input type="radio" name="CFO_Radio" value="1" onClick="displayCFO(this.value)" <?php  echo ($CFOApprover)?'CHECKED':''; ?>> Yes
					</td>
					<td height="19">&nbsp;</td>
				</tr>
			</TABLE>

			<DIV ID="CFO_app" STYLE="DISPLAY:NONE;">
				<TABLE width="100%" border="0" cellspacing="0" cellpadding="0">
					<tr>                 
						<td width="210" height="19">BU CFO Approver :
						<input type="hidden" name="CFO_Approver" value="">
						</td>
						<td height="19">
							<input type='text' class='W200' name='CFO_ApproverName' size='10' maxlength='30' disabled value="">
							<input type='hidden' class='W200' name='Hid_CFOName' size='10' maxlength='30' disabled value='<?php  echo $CFONameEnglish; ?>'>
							<input type='hidden' class='W200' name='Hid_CFOLogin' size='10' maxlength='30' disabled value='<?php  echo $CFO_Login; ?>'>
						</td>
						<td height="19">&nbsp;</td>
					</tr>
				</TABLE>
			</DIV>
		<?php  } ?>
          
        <?php 
            //RAVI RAI ADDED 7 AUG 2006
            //modified by karen 2007-03-02
			
			//  modified by harsh  on 2009 - 12 -04  for ceo approval java script bug   start
			
			if($Action =='new' ){
			$actionCeoApp = "new";
			}
			
			if($Action=='hold'){
			$actionCeoApp = "hold";
			} 
			
            if(isset($CEO_Approver) && ($Veri!='1' or ($Veri=='1' && $Action!=$actionCeoApp)) && ($FinVeri!='1' or ($FinVeri=='1' && $Action!='new'))){
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='210' height='25'>CEO Approver :</td>";
              echo "<td height='25'>".$CEO_Approver." ";
              echo "<font color='red'> ( ";
              for($i=0;$i<sizeof($StatusID);$i++){
		  	if($StatusID[$i]==$matchrow->CEOAppStatus){
		    	echo $StatusName[$i];
		  	}  
	      }  
	      echo " )</font></td></tr>";  
             if($matchrow->CEOApprDate!='0000-00-00 00:00:00'){ 
              	echo "<tr><td width='210' height='25'>Approved Date :</td>";
              	echo "<td height='25'>".$matchrow->CEOApprDate;
              	echo "</td><td height='25'></td></tr>";
             }//end if 
             //================================
			 //  modified by harsh  on 2009 - 12 -04  for ceo approval java script bug   end
              echo "</table>";
            }else{  
			////RAVI RAI ADDED 7 AUG 2006
          ?>

	<DIV ID="CEO_app" STYLE="DISPLAY:NONE;">
         <TABLE width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>                 
                <td width="210" height="19">CEO Approver :
                <input type="hidden" name="CEO_Approver" value="">
                </td>
                <td height="19">
                <input type='text' class='W200' name='CEO_ApproverName' size='10' maxlength='30' disabled value="">
				<input type='hidden' class='W200' name='Hid_CEOName' size='10' maxlength='30' disabled value='<?php  echo $CEONameEnglish; ?>'>
				<input type='hidden' class='W200' name='Hid_CEOLogin' size='10' maxlength='30' disabled value='<?php  echo $CEO_Login; ?>'>
                </td>
                <td height="19">&nbsp;</td>
           </tr>
       </TABLE>
		  </DIV>
	<?php  } ?>

          <?php 
            //modified by karen 2004-09-23
            if($processedby){
          ?>  	
             <table width='100%' border='0' cellspacing='0' cellpadding='0'>
             <tr><td width='210' height='25'>Process By :</td>
             <td height='25'>
             <?php 
                  //modified by karen 2007-07-18 #436
                  if($Action=='new' && $FinVeri=='1'){
              ?>
              		 <input type="hidden" name="Processor" value='<?php  echo $processedid; ?>'>
              		 <input type='text' class='W200' name='ProcessorName' size='10' maxlength='30' disabled value='<?php  echo $processedby; ?>'>
                  	 <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetProcessor.php?FormName=InputForm&FieldName=ProcessorName&ID=Processor&Type=PCR',300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
              
              <?php  }else{ 
        		echo $processedby." ";
        	 }//end if-else
        	?>
             
             
             <?php 
              	for($i=0;$i<sizeof($StatusID);$i++){
			if($StatusID[$i]==$matchrow->ProcessStatus){
				echo "<font color='red'>(".$StatusName[$i].")</font>";
		  	}  
	        }  
	     ?>
	     </td></tr>
             
             <tr><td width='210' height='25'>Payment Process By :</td>
             <td height='25'>
                <?php 
                  //modified by karen 2007-07-18 #436
                  if($Action=='new' && $FinVeri=='1'){
               ?>
              		 <input type="hidden" name="Processor_2" value='<?php  echo $processedid_2; ?>'>
              		 <input type='text' class='W200' name='ProcessorName_2' size='10' maxlength='30' disabled value='<?php  echo $processedby_2; ?>'>
                	 <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetProcessor.php?FormName=InputForm&FieldName=ProcessorName_2&ID=Processor_2&Type=PCR',300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
                 <?php }else{
               		echo $processedby_2;
             	}//end if-else ?>
             
            
             </td></tr>
             
             <?php 
             if($matchrow->ProcessDate!='0000-00-00 00:00:00'){ 
              	echo "<tr><td width='210' height='25'>Process Date :</td>";
              	echo "<td height='25'>".$matchrow->ProcessDate;
              	echo "</td><td height='25'></td></tr>";
             }//end if
             ?> 
             </table>
          <?php 
            }  
          ?>
          
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="210" height="25">Form Status : </td>
              <td>
                <?php 
                  for($i=0;$i<sizeof($StatusID);$i++){
	                  if($StatusID[$i]==$matchrow->FormStatus){
	                    echo "<font color='red'>".$StatusName[$i]."</font>";
	                  }  
	                }
	              ?>
              </td>
            </tr>
            </table>
            <table width="100%" border="0" cellspacing="0" cellpadding="0"> 
            <tr>
              <td> 
                <div align="right"><?php  //button(printbtn); ?>
                	
                	 <?php 
// modified by  harsh  2009 - 07 - 27  task - hold functon in verifier. 

                	if($Action=='new' && $Veri=='1' && $matchrow->FormStatus=='V'){
                		echo "<input type=button value='Change functional verifier' onclick='ChangeFunVeri();' class='W200'>";
						echo "  <input type='button' value='Hold' onClick='javascript:holdVeri();' class='W100'> ";
			}
			?>
                	
                	<?php 
                	//modified by karen 2007-07-19 #436
                	if($Action=='new' && $FinVeri=='1' && $matchrow->FormStatus=='VF')
                	echo "<input type=button value='Change fin. verifier' onclick='ChangeFinVeri();' class='W150'>";
			?>
                
			<input type='button' value='Print' onClick='javascript:printbtn();' class='W100'>

                  <?php  
                  //=============================================
                  //modified by karen 2004-09-23
                  if($Action=='new' && (($matchrow->FormStatus=='W' && $ChkStatus=='W') || ($FinAppr=='1' && $matchrow->FormStatus=='WF') || ($CfoAppr=='1' && $matchrow->FormStatus=='WO') || ($CeoAppr=='1' && $matchrow->FormStatus=='WC') )){
                  //=============================================
                  
                    //button(approve); 
                    //button(hold); 
                    //button(deny); ?>
					  <input type='button' value='Approve' onClick='javascript:approve();' class='W100'>
					  <input type='button' value='Hold' onClick='javascript:hold();' class='W100'>
					  <input type='button' value='Deny' onClick='javascript:deny();' class='W100'>
				<?php 
                  }
                  
                  //=========================================
                  //modified by karen 2004-09-23
                  else if($Action=='new' && (($Veri=='1' && $matchrow->FormStatus=='V') || ($FinVeri=='1' && $matchrow->FormStatus=='VF')||($CfoAppr=='1' && $matchrow->FormStatus=='WO')||($CeoAppr=='1' && $matchrow->FormStatus=='WC'))){
                  	//button(verify);
                    //	button(deny); ?>
					  <input type='button' value='Verify' onClick='javascript:verify();' class='W100'>
					  <input type='button' value='Deny' onClick='javascript:deny();' class='W100'>

					<?php 
                  }
                  //end - modified by karen 2004-09-23
                  //=========================================
                  
                  else if($Action=='hold'){
                  	//button(approve); 
                    //button(deny); ?>

					<?php 

// modified by  harsh  2009 - 07 - 27  task - hold functon in verifier. 
// echo "if($Action=='hold' && (($Veri=='1' && $matchrow->FormStatus=='H'))){";

   if($Action=='hold' && (($Veri=='1' && $matchrow->FormStatus=='H'))){
                  	//button(verify);
                    //	button(deny); ?>
					  <input type='button' value='Verify' onClick='javascript:verify();' class='W100'>
					  <input type='button' value='Deny' onClick='javascript:deny();' class='W100'>

						<?php   } else   {?>


					  <input type='button' value='Approve' onClick='javascript:approve();' class='W100'>
					  <input type='button' value='Deny' onClick='javascript:deny();' class='W100'>
					<?php 
                  	}
				  }
                  ?>
                  <?php  //button(exitbtn); ?>
			    <input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>

		            </div>
              </td>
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
