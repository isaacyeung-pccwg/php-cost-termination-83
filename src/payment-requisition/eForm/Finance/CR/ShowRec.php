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
$show = _request_function('show');
$verifierid2 = _request_function('verifierid2');
$OffSet = _request_function('OffSet');
$verifierid3 = _request_function('verifierid3');
$approver2id = _request_function('approver2id');
$row_num = _request_function('row_num');
$approver3id = _request_function('approver3id');

  //Check if user is logistic officer
  $SQL="SELECT Count(*) AS Num FROM tblStaffGps
	 WHERE LoginName='$PHP_AUTH_USER' AND GroupID='LG'";
  $res=mysqli_query($insightDBLink,$SQL);
  $row=mysqli_fetch_object($res);
  if($row->Num) $LG_right=1;

  //modified by karen 2004-07-12 - add tblChqReq.VerifiedBy & VerifiedStatus
  //modified by karen 2004-08-15 - add tblChqReq.ChqDelivery & PmtReference
 
 //============================================
 //modified by karen 2004-09-12
 //modified by karen 2004-09-14 - add Attachment
 //modified by karen 2004-09-20 - add FinVerifiedBy, FinApprover, FunVeri_Attachment, FinVeri_Attachment
 //modified by karen 2004-10-05 - add Co Entities, Urgent Reason
 
 /*
  $SQL="SELECT
  	tblChqReq.ChqDelivery, tblChqReq.PmtReference,
        tblChqReq.ID, tblChqReq.ReqDate, tblChqReq.CRRefNo , 
  	tblChqReq.CreatedBy, tblChqReq.Requester, tblChqReq.Position, tblChqReq.Department,
  	tblChqReq.Type, tblChqReq.PurchaseType, tblChqReq.InvoiceNo, tblChqReq.DueDate, tblChqReq.CapexID,
  	tblChqReq.POID, tblChqReq.RecRef, tblChqReq.NoRecReason, tblChqReq.CircuitInfo,
  	tblChqReq.Ccy, tblChqReq.Rate, tblChqReq.PayType, tblChqReq.ChqAmt, tblChqReq.Description,
  	tblChqReq.Vendor, tblChqReq.Payee, tblChqReq.OffSet, 
  	tblChqReq.PayMethod, tblChqReq.PayDesc, tblChqReq.NoOfApprover,
  	tblChqReq.VerifiedBy,tblChqReq.VerifiedStatus, tblChqReq.VerifiedDate,
  	tblChqReq.Approver1, tblChqReq.Date1, tblChqReq.Status1,
  	tblChqReq.Approver2, tblChqReq.Date2, tblChqReq.Status2,
  	tblChqReq.Approver3, tblChqReq.Date3, tblChqReq.Status3,
  	tblChqReq.ProcessedBy, tblChqReq.ProcessDate, tblChqReq.ProcessStatus,
  	tblChqReq.FormStatus, tblChqReq.HoldReason,
  	tblVendor.CoName AS Vendor
    FROM tblChqReq 
    LEFT JOIN tblVendor ON tblChqReq.Vendor=tblVendor.ID
    WHERE tblChqReq.ID= '$ID'";
   */
    
    //modified by karen 2004-10-13 - add ProcessedBy_2
    //modified by karen 2004-10-14 - add InvoiceAmt, PmtAfterOffset
    //modified by karen 2004-10-18 - all Comments
    //modified by karen 2004-11-01 - add CapexRef, PORef
    //modified by karen 2004-11-02 - add Attachment_lnk, FunVeri_Attachment_lnk, FinVeri_Attachment_lnk
    //modified by karen 2004-11-11 - add payment reference
    //modified by karen 2004-11-19 - add FunVeri_NoDocReason, FinVeri_NoDocReason 
    //modified by karen 2005-01-19 - add NoOfVerifier, Verifier 2 and Verfier 3
    //modified by karen 2007-07-19 - add InvoiceNo_Log
    //modified by karen 2008-11-18 #805 remove RegionCode
    $SQL="SELECT
    	tblChqReq.InvoiceNo_Log,
    	tblChqReq.FinVerifiedBy, tblChqReq.FinVerifiedStatus, tblChqReq.FinVerifiedDate,
  	tblChqReq.FinApprover, tblChqReq.FinApprStatus, tblChqReq.FinApprDate,
  	tblChqReq.Veri_Comments, FinVeri_Comments, Appr1_Comments, Appr2_Comments, Appr3_Comments, FinAppr_Comments, 
	tblChqReq.CFOAppr_Comments, tblChqReq.CEOAppr_Comments,   
  	tblChqReq.Attachment, tblChqReq.Rate,
  	tblChqReq.FunVeri_Attachment, tblChqReq.FinVeri_Attachment,
  	tblChqReq.ID, tblChqReq.ReqDate, tblChqReq.CRRefNo , 
  	tblChqReq.CreatedBy, tblChqReq.Requester, tblChqReq.Position, tblChqReq.Department,
  	tblChqReq.Type, tblChqReq.InvoiceNo, tblChqReq.InvoiceDate, tblChqReq.DueDate, tblChqReq.CapexID,
  	tblChqReq.CircuitInfo,
  	tblChqReq.Ccy, tblChqReq.PayType, tblChqReq.ChqAmt, tblChqReq.Description,
  	tblChqReq.Vendor, tblChqReq.Payee, tblChqReq.OffSet, 
  	tblChqReq.PayMethod, tblChqReq.PayDesc, tblChqReq.NoOfApprover,
  	tblChqReq.VerifiedBy,tblChqReq.VerifiedStatus, tblChqReq.VerifiedDate,
  	tblChqReq.NoOfVerifier,
  	tblChqReq.VerifiedBy2,tblChqReq.VerifiedStatus2, tblChqReq.VerifiedDate2, tblChqReq.Veri_Comments2,
  	tblChqReq.VerifiedBy3,tblChqReq.VerifiedStatus3, tblChqReq.VerifiedDate3, tblChqReq.Veri_Comments3,
  	tblChqReq.Approver1, tblChqReq.Date1, tblChqReq.Status1,
  	tblChqReq.Approver2, tblChqReq.Date2, tblChqReq.Status2,
  	tblChqReq.Approver3, tblChqReq.Date3, tblChqReq.Status3,
	tblChqReq.CFOApprover, tblChqReq.CFOApprDate, tblChqReq.CFOAppStatus,
	tblChqReq.CEOApprover, tblChqReq.CEOApprDate, tblChqReq.CEOAppStatus,
  	tblChqReq.ProcessedBy, tblChqReq.ProcessedBy_2, tblChqReq.ProcessDate, tblChqReq.ProcessStatus,
  	tblChqReq.FormStatus, tblChqReq.HoldReason,
  	tblVendor.CoName AS Vendor,
  	tblCo_Entities.CoName, UrgentReason,
  	tblChqReq.InvoiceAmt, tblChqReq.PmtAfterOffset,
  	tblChqReq.CapexRef, tblChqReq.PORef,
  	tblChqReq.Attachment_lnk, tblChqReq.FunVeri_Attachment_lnk, tblChqReq.FinVeri_Attachment_lnk,
  	tblChqReq.VoucherProcBy, tblChqReq.VoucherProc, tblChqReq.VoucherReference, tblChqReq.VoucherProcLog,
  	tblChqReq.ChqDeliverBy, tblChqReq.ChqDelivery, tblChqReq.PmtReference, tblChqReq.ChqDeliveryLog,
  	tblChqReq.FunVeri_NoDocReason, tblChqReq.FinVeri_NoDocReason
    FROM tblChqReq 
    LEFT JOIN tblVendor ON tblChqReq.Vendor=tblVendor.ID
    LEFT JOIN tblCo_Entities ON tblCo_Entities.CoCode=tblChqReq.CoEntity
    WHERE tblChqReq.ID= '$ID'";
 //============================================
  
  $result=mysqli_query($insightDBLink,$SQL);
  $matchrow=mysqli_fetch_object($result);
      
  if($show<>1) //added on nov 5 task45
  {
  //modified by karen 2004-07-12
  if($PHP_AUTH_USER!=$matchrow->Requester && $PHP_AUTH_USER!=$matchrow->VerifiedBy && !$LG_right){
  //if($PHP_AUTH_USER!=$matchrow->Requester && !$LG_right){
  //end-modified by karen 2004-07-12	
    echo "<img src='".$insight_root."/error-icon.gif' align='absmiddle'><font color='red' face='arial'>
    Your input is wrong or do not have the right to view the application! Please try again!!</font>";
    exit();
  }
  }//end of $show<>1 //added on nov 5 task45
  
  
  ////////////////////////////////
  //start edit by karen - 14-8-03
  if($matchrow->OffSet=='Y'){
  	
  	//modified by karen 2007-09-05 7 region
  	$SQL="SELECT StaffRegionID FROM tblReportingLevel WHERE LoginName='$matchrow->Requester'";
  	$type_res=mysqli_query($insightDBLink,$SQL);
  	$type_row=mysqli_fetch_object($type_res);
  	
  	//modified by karen 2007-09-04 7 region
  	$UserType=Find_StaffMainRegion($type_row->StaffRegionID); //file in /phpInc/function.inc.php


      $table_str = '';
  	if($UserType=='CA') $table_str="tblInvoicePayment";
        else if($UserType=='BTN') $table_str="tblInvoicePayment_BTN";
        else if($UserType=='BTNA') $table_str="tblInvoicePayment_BTNA";
                					 
       
  	//=====================================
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
          //=====================================

          //echo $SQL;
          $db_result=mysqli_query($insightDBLink,$SQL);
          $number=mysqli_num_rows($db_result);
          if(!$offset_number) $offset_number=$number;
      }

  }
  //end edit by karen - 14-8-03
  ////////////////////////////////
  
  
  //=========================================
  //modified by karen 2007-11-07 #448
$RecurTotal = 0;
  $SQL="SELECT * FROM tblChqReq_Details 
  	WHERE ChqReqID='$ID' order by ID";
  $des_res=mysqli_query($insightDBLink,$SQL);
  while($des_row=mysqli_fetch_object($des_res)){
  	
  	$Details_ID[]=$des_row->ID;
  	
  	$ChargeID[]=$des_row->ChargeID;
  	
  	$SRID[]=$des_row->SalesID;
  	
  	//modified by karen 2008-11-18 #805 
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
  
   
  //create status array
  $SQL="SELECT *
  FROM tblAppStatus";
  $result=mysqli_query($insightDBLink,$SQL);
  while($statusrow=mysqli_fetch_object($result)){
    $StatusID[]=$statusrow->ID;
    $StatusName[]=$statusrow->StatusName;
  }
  
 
 
?>

<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">
<script type="text/javascript" src="cr_common.js"></script>

<style type="text/css">
<!--
.style1 {color: #FF0000}
-->
</style>


<?php  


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
   
   //modified by karen - 2004-07-05
    if($LoginName[$i]==$matchrow->VerifiedBy){
        $verifier=$EnglishName[$i];
        $verifierid=$LoginName[$i];
  
   }
   //end - modified by karen - 2004-07-05
   
   //=================================
   //modified by karen 2005-01-19
    if($LoginName[$i]==$matchrow->VerifiedBy2){
        $verifier2=$EnglishName[$i];
        $verifierid2=$LoginName[$i];
    }
    if($LoginName[$i]==$matchrow->VerifiedBy3){
        $verifier3=$EnglishName[$i];
        $verifierid3=$LoginName[$i];
    }
    //=================================
   
   //========================================
   //modified by karen - 2004-09-20
    if($LoginName[$i]==$matchrow->FinVerifiedBy){
        $fin_verifier=$EnglishName[$i];
        $fin_verifierid=$LoginName[$i];
    }
    
    if($LoginName[$i]==$matchrow->FinApprover){
        $fin_approver=$EnglishName[$i];
        $fin_approverid=$LoginName[$i];
    }
	//KIT CHU ADDED 2011-03-26
	 if($LoginName[$i]==$matchrow->CFOApprover){
        $CFO_Approver=$EnglishName[$i];
        $CFO_Approverid=$LoginName[$i];
    }
	//KIT CHU ADDED 2011-03-26
	//RAVI RAI ADDED 7 AUG 2006
	 if($LoginName[$i]==$matchrow->CEOApprover){
        $CEO_Approver=$EnglishName[$i];
        $CEO_Approverid=$LoginName[$i];
    }
	//RAVI RAI ADDED 7 AUG 2006
    //end - modified by karen - 2004-09-20
  
   //========================================
  }
  

//=====================================
//modified by karen 2004-09-23
/*
  if($matchrow->ProcessStatus=='P' || $matchrow->ProcessStatus=='D' ||
     $matchrow->ProcessStatus=='C'){
*/
    
    for($i=0;$i<sizeof($LoginName);$i++){
      if($LoginName[$i]==$matchrow->ProcessedBy){
          $processedby=$EnglishName[$i];
          $processedid=$LoginName[$i];
        }
      
      if($LoginName[$i]==$matchrow->ProcessedBy_2){
          $processedby_2=$EnglishName[$i];
          $processedid_2=$LoginName[$i];
      }  
    }
//modified by karen 2004-09-23
//  }
  
  //============================================================
  //modified by karen 2004-09-06
  $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo
       LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       WHERE LoginName='$matchrow->Requester'";
  $ccy_result=mysqli_query($insightDBLink,$SQL);
  $ccy_row=mysqli_fetch_object($ccy_result);
  
   if($matchrow->Ccy=='') $tmp_Ccy=$ccy_row->Ccy;
   else $tmp_Ccy=$matchrow->Ccy;
     
   //1 - get USD rate
   $SQL="SELECT Rate from tblExchange where CurrencyFrom='$tmp_Ccy' and CurrencyTo='USD'";
   $res=mysqli_query($insightDBLink,$SQL);
   $row=mysqli_fetch_object($res);
   $usd_rate=$row->Rate;
   //echo "<BR>usd rate=".$usd_rate;
	
   //2 - calculate the tol in USD
   $USD_Tol=$matchrow->ChqAmt*$usd_rate;
   //echo "<BR>usd tol=".$USD_Tol;
  
  //============================================================
  
      $sql_count = "Select count(*) from tblVendorAttr where VendorID = 
 (Select Vendor from tblChqReq where ID = '$ID') and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
 $DBT1_max_id = mysqli_query($insightDBLink,$sql_count);
 $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
 $vip_count = $DBTrow_2[0];
  
?>

<script>
function printbtn(){
	window.print();
}

function deny(){ 
  firm = window.confirm("Are you sure to deny this application?");
  if (firm==true){
    this.FrmDeny.submit(); 
  }
}

function cancel(){ 
 firm = window.confirm("Are you sure to cancel this application?");
  if (firm==true){
    this.FrmCRApp.submit(); 
  }
}

function exitbtn(){
  window.close();
}

</script>

<title>Payment Requisition</title>	
</head>
	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" 
alink="#336699" >

<form name="FrmDeny" action="ApprAction.php?ID=<?php  echo $ID ?>&Approver=<?php  echo $PHP_AUTH_USER ?>&Action=deny" method="post">
</form>


<CENTER>
<form name="FrmCRApp" action="CR_Cancel.php?ID=<?php  echo $ID ?>&RefNo=<?php  echo $matchrow->CRRefNo ?>" method="post">
     <table width="700" border="0" cellspacing="0" cellpadding="0">
 <?php  	if($USD_Tol>100000){ ?>
  		<tr><td><font color='red'><b>IMPORTANT : Since the total amount is greater than US$100,000, you should get further approval from PCCW group finance upon Insight approval!!<br></font>
  		</b></td></tr>
<?php   	} ?>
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
      		<?php  echo "<input type='hidden' name='RefNo' value='$matchrow->ID'>"; ?>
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
        <?php  //modified by karen 2004-10-05 ?>
        
        <?php  //modified by karen 2008-11-18 #805 CR phase 2 remove RegionCode ?>
    
        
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
      		<td><?php  echo str_replace("\r\n","<BR>",$matchrow->UrgentReason);?></td>
      	</tr>
      	</table>
      </td>
      </tr>
      <tr class="TContent" height="20"><td></td></tr>
      <?php //modified by karen 2004-10-05 ?>
      
      <tr class="TContent"> 
	  
        <td valign="top"> 
          <p> 
         
         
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
          <p>&nbsp;</p>
          
          
       
        <?php  //modified by karen 2007-11-07 #448?>
        <?php   if($row_num){ ?>
        <table width="100%" border="1" cellspacing="0" cellpadding="0">
                  <tr>
                    <td width="200"><b><font size="1"><u>Purchase Type</u></font></b></td>
	    	    <td width="100"><b><font size="1"><u>Sub-Type</u></font></b></td>
                    <td width="200"><b><font size="1"><u>Charge-Type</u></font></b></td>
          
                    <?php  //modified by karen 2008-11-18 #805 ?>
                    <td width="200"><b><font size="1"><u>Region Code</u></font></b></td>
          
                    <td width="200"><b><font size="1"><u>Charge Description</u></font></b></td>
                    <td width="60"><b><font size="1"><u>Amount</u></font></b></td>
                   </tr>
        
        
        	<?php 
         	 for($i=0;$i<$row_num;$i++){
        	 
        	 $tmpChargeID=$ChargeID[$i];
        	 //modified by karen 2008-11-17 #805 - Get EpicorCode
        	 $SQL="SELECT PurchaseType, EpicorCode, tblChqReq_SubType.SubType, tblChqReq_ChargeType.ChargeType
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
                    	<font size=1><?php echo $det_row->PurchaseType?></font>
                    </td>
	    	    
	    	    <td>
	    	    	<font size=1><?php echo $det_row->SubType?></font>
	    	    </td>
	    	     <td>
	    	    	<font size=1><?php echo $det_row->ChargeType?>
	    	    	
	    	    	<?php 
	    	    	if($SRID[$i]){
	    	    		echo " (SR".sprintf("%06d",$SRID[$i]).")";
	    	    		//modified by karen 2008-12-03 #805 get epicor product id
  				$SQL="SELECT ID_for_Epicor from tblProduct, tblSale
  					WHERE tblProduct.ID=tblSale.ProductID and
  					tblSale.ID='$SRID[$i]'";
  				//echo "<BR>".$SQL;
  				$epd_res=mysqli_query($insightDBLink,$SQL);
  				$epd_row=mysqli_fetch_object($epd_res);
  				echo "-".$epd_row->ID_for_Epicor;
	    	    	}//end if
	    	    	
	    	    	 //modified by karen 2008-11-17 #805 CR phase 2
                    	 if($det_row->EpicorCode) echo " (".$det_row->EpicorCode.")";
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
                    	<font size=1><?php 
                    	 echo str_replace("\n", "<br>", $Charge_Desc[$i]); 
                    	
                    	?></font>
                    </td>
                    <td>
                     	<font size=1><?php  echo $Charge[$i]; ?></font>
                    </td>
                 </tr>
        	<?php  } ?>
         	<tr>
         		<?php  //modified by karen 2008-11-18 #805 change colspan from 4 to 5?>
         		<td colspan="5" align="right"><b>Total in <?php echo $matchrow->Ccy?>:</b></td>
         		<td>
         		<font size=1><?php  echo $RecurTotal; ?></font>
         		</td>
         	</tr>
         	
         </table>
      	 <?php  } ?>
      
          
          
          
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
                   if($matchrow->Ccy!='') echo $matchrow->Ccy; 
                   else echo $currency;
                   
                   echo " ".number_format($matchrow->InvoiceAmt,2);
                ?>
              </td>
              
            </tr>
            <?php  //modified by karen 2004-10-14 ?>
            
            <tr> 
              <td class="Title" bgcolor="999999" width="200"><font color="#FFFFFF">Payment 
                Amount : </font></td>
              <td bgcolor="999999" width="250"><font color="#FFFFFF"><b> 
                <?php  if($matchrow->Ccy!='') echo $matchrow->Ccy; 
                   else echo $currency;
                   echo " ".number_format($matchrow->ChqAmt,2); 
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
              <td width="200">Vendor :</td>
              <td colspan="3"> 
              <?php  if ( $vip_count > 0) { ?> <span class="style1"> <?php   }  ?>&nbsp;<?php  echo  $matchrow->Vendor; ?><?php  if ( $vip_count > 0) { ?> </span><?php   }  ?>
              </td>
            </tr>
            <tr height="20"> 
              <td width="200">Payee :</td>
              <td colspan="3"> 
                <?php  
                  if($matchrow->Payee) echo $matchrow->Payee; 
                  else echo "&nbsp;";
                ?>
              </td>
            </tr>
             <tr height="20"> 
              <td width="200">Invoice number :</td>
              <td colspan="3"> 
                <?php  
                  echo $matchrow->InvoiceNo; 
                  if($matchrow->InvoiceNo_Log) echo " (".$matchrow->InvoiceNo_Log.")";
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
            <tr height="20">
              <td width="200">Payment Method :</td>
              <td colspan="3">
                <?php 
                	if($matchrow->PayMethod==1)  echo "By Cheque";
                    else if($matchrow->PayMethod==2)  echo "By Remittance";
                    else if($matchrow->PayMethod==3){
                  	  echo "Others -- ".$matchrow->PayDesc;
                    }
                ?>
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
           
            <?php  //modified by karen 2004-09-20 ?> 
            <TR class=TContent> 
        	<TD width="200">Supporting Doc. by Verifier :</TD>
       		 <td colspan="3">
       		 <?php  if($matchrow->FunVeri_Attachment) { 
       		 	echo "<a href=javascript:openWindowForAttachment('".getFileLoc($matchrow->FunVeri_Attachment)."')>$matchrow->FunVeri_Attachment</a>"; 
       		 
       		    } 
       		 ?>
       		 
       		 <?php  //modified by karen 2004-11-02 ?>
       		 <?php  if($matchrow->FunVeri_Attachment_lnk) { 
       		 	if($matchrow->FunVeri_Attachment) echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp/&nbsp&nbsp&nbsp";
       		 	echo "<a href=javascript:openWindowForAttachment('".getFileLoc($matchrow->FunVeri_Attachment_lnk)."')>$matchrow->FunVeri_Attachment_lnk</a> (slave)"; 
       		    } 
       		 ?>
       		 <?php  //modified by karen 2004-11-02 ?>
       		 
       		  <?php  //modified by karen 2004-11-19 ?>
       		 <?php  if($matchrow->FunVeri_NoDocReason ) { 
       		 	if($matchrow->FunVeri_NoDocReason ) { 
   	    			echo "<BR><b>Remark: </b>".str_replace("\r\n","<BR>",$matchrow->FunVeri_NoDocReason );
   	    		}//end if
       		    } 
       		 ?>
       		 <?php  //modified by karen 2004-11-19 ?>
       		 </TD>
      	   </TR>
      	   <TR class=TContent> 
        	<TD width="200">Supporting Doc. by Fin. Verifier :</TD>
       		 <td colspan="3">
       		 <?php  if($matchrow->FinVeri_Attachment) { 
       		 	echo "<a href=javascript:openWindowForAttachment('".getFileLoc($matchrow->FinVeri_Attachment)."')>$matchrow->FinVeri_Attachment</a>"; 
       		 
       		    } 
       		 ?>
       		 
       		 <?php  //modified by karen 2004-11-02 ?>
       		 <?php  if($matchrow->FinVeri_Attachment_lnk) { 
       		 	if($matchrow->FinVeri_Attachment) echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp/&nbsp&nbsp&nbsp";
       		 	echo "<a href=javascript:openWindowForAttachment('".getFileLoc($matchrow->FinVeri_Attachment_lnk)."')>$matchrow->FinVeri_Attachment_lnk</a> (slave)"; 
       		    } 
       		 ?>
       		 <?php  //modified by karen 2004-11-02 ?>
       		 
       		 <?php  //modified by karen 2004-11-19 ?>
       		 <?php  if($matchrow->FinVeri_NoDocReason ) { 
       		 	if($matchrow->FinVeri_NoDocReason ) { 
   	    			echo "<BR><b>Remark: </b>".str_replace("\r\n","<BR>",$matchrow->FinVeri_NoDocReason );
   	    		}//end if
       		    } 
       		 ?>
       		 <?php  //modified by karen 2004-11-19 ?>
       		 </TD>
      	   </TR>
           <?php  //modified by karen 2004-09-20 ?> 
            
          </table>
          
          
         
          
           <p><p>
           <table width="100%" border="0" cellspacing="0" cellpadding="5">
            <?php  
            //====================================
            //modified by karen 2004-11-11 
            if($matchrow->VoucherProcBy){
            	$sql="Select StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo
            		WHERE LoginName='$matchrow->VoucherProcBy'";
            	$vou_res=mysqli_query($insightDBLink,$sql);
            	$vou_row=mysqli_fetch_object($vou_res);
            	$VoucherProcBy=$vou_row->StaffNameLast.", ".$vou_row->StaffNameFirst;
    		if($vou_row->StaffNickname) { $VoucherProcBy .= ", ".$vou_row->StaffNickname; }
            ?>
            <tr> 
              <td><font size=2><b>(1) Payment Voucher processed by:  : </b></font></td>
              <td><?php  echo $VoucherProcBy; ?></td>
            </tr>
            <?php  } ?>
            <tr> 
              <td width=300><font size=2><b>Payment Voucher Process Date : : </b></font></td>
              <td>
              <?php  if($matchrow->VoucherProc!='0000-00-00') echo $matchrow->VoucherProc;?>
	      </td>
            </tr>
            
            <tr> 
              <td><font size=2><b>Voucher Ref. : </b></font></td>
              <td><?php echo $matchrow->VoucherReference;?></td>
            </tr>
            
            <?php  if($matchrow->VoucherProcLog){ ?>
            <tr> 
              <td><font size=2><b>Payment Voucher Log. : </b></font></td>
              <td><?php  echo str_replace("\r\n","<br>",$matchrow->VoucherProcLog);?></td>
            </tr>
            <?php  } ?>
            <tr><td colspan="2"><hr></td></tr>
             
            
            <?php  //modified by karen 2004-11-11 
            if($matchrow->ChqDeliverBy){
            	$sql="Select StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo
            		WHERE LoginName='$matchrow->ChqDeliverBy'";
            	$del_res=mysqli_query($insightDBLink,$sql);
            	$del_row=mysqli_fetch_object($del_res);
            	$ChqDeliveryBy=$del_row->StaffNameLast.", ".$del_row->StaffNameFirst;
    		if($del_row->StaffNickname) { $ChqDeliveryBy .= ", ".$del_row->StaffNickname; }
            ?>
            <tr> 
              <td><font size=2><b>(2) Cheque Delivery By : </b></font></td>
              <td><?php  echo $ChqDeliveryBy;?></td>
            </tr>
            <?php  }
             //=========================================== 
             ?>
            
            <tr> 
              <td><font size=2><b>Cheque Delivery Date : </b></font></td>
              <td>
              <?php  if($matchrow->ChqDelivery!='0000-00-00') echo $matchrow->ChqDelivery;?>
	      </td>
            </tr>
            <tr> 
              <td><font size=2><b>Payment Ref. : </b></font></td>
              <td><?php echo $matchrow->PmtReference;?></td>
            </tr>
            <?php  
            //==================================
            //modified by karen 2004-11-11 
            if($matchrow->ChqDeliveryLog){
            ?>
            <tr> 
              <td><font size=2><b>Cheque Delivery Log. : </b></font></td>
              <td><?php  echo str_replace("\r\n","<br>",$matchrow->ChqDeliveryLog);?></td>
            </tr>
            <?php  
            
            //==================================
            } ?>
          </table>
         
         
          <?php 
         	//=================================
         	//modified by karen 2004-12-20 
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
          	//=================================
          ?>
         
          <?php //modified by karen 2004-10-18 ?>   
          <?php  if($verifierid){ ?>
          <p><p><font color="red"><b>Comments for verifier 1</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          
          <?php  	
          	if($matchrow->Veri_Comments)
          			echo str_replace("\r\n", "<br>", $matchrow->Veri_Comments);
       	 	else echo "&nbsp";
       	 ?>
          </td></tr></table>
          <?php  } ?>
          
          <?php  //modified by karen 2005-01-19?>
          <?php  if($verifierid2){ ?>
          <p><p><font color="red"><b>Comments for verifier 2</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          
          <?php  	
          	if($matchrow->Veri_Comments2)
          			echo str_replace("\r\n", "<br>", $matchrow->Veri_Comments2);
       	 	else echo "&nbsp";
       	 ?>
          </td></tr></table>
          <?php  } ?>
          
           <?php  if($verifierid3){ ?>
          <p><p><font color="red"><b>Comments for verifier 3</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          
          <?php  	
          	if($matchrow->Veri_Comments3)
          			echo str_replace("\r\n", "<br>", $matchrow->Veri_Comments3);
       	 	else echo "&nbsp";
       	 ?>
          </td></tr></table>
          <?php  } ?>
          <?php  //modified by karen 2005-01-19?>
          
           <?php  if($fin_verifierid){ ?>
          <p><font color="red"><b>Comments for fin. verifier</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
           <tr><td>
          <?php  	if($matchrow->FinVeri_Comments)
          			echo str_replace("\r\n", "<br>", $matchrow->FinVeri_Comments);
          	 	else echo "&nbsp";
          ?>
          </td></tr></table>
          <?php  } ?>
          <?php  if($approver1id){ ?>
          <p><font color="red"><b>Comments for approver 1</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <?php  	if($matchrow->Appr1_Comments)
          		echo str_replace("\r\n", "<br>", $matchrow->Appr1_Comments);
          	else echo "&nbsp";
          ?>
          </td></tr></table>
          <?php  } ?>
          
          <?php  if($approver2id){ ?>
          <p><font color="red"><b>Comments for approver 2</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <?php  	if($matchrow->Appr2_Comments)
          		echo str_replace("\r\n", "<br>", $matchrow->Appr2_Comments);
          	else echo "&nbsp";
          ?>
          </td></tr></table>
          <?php  } ?>
          
          <?php  if($approver3id){ ?>
          <p><font color="red"><b>Comments for approver 3</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
           <tr><td>
          <?php  	if($matchrow->Appr3_Comments)
          		echo str_replace("\r\n", "<br>", $matchrow->Appr3_Comments);
          	 else echo "&nbsp";
          ?>
          </td></tr></table>
          <?php  } ?>
         <?php //modified by karen 2004-10-18 ?>
       
       <?php  if(isset($fin_approverid)){ ?>
          <p><font color="red"><b>Comments for finanical approver</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
           <tr><td>
          <?php  	if($matchrow->FinAppr_Comments)
          		echo str_replace("\r\n", "<br>", $matchrow->FinAppr_Comments);
          	 else echo "&nbsp";
          ?>
          </td></tr></table>
          <?php  } ?>
         <?php //modified by karen 2004-10-18 ?>
         
         <?php  
         if(isset($CFO_Approver)){
	 ?>
          <p><font color="red"><b>Comments for BU CFO approver</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <?php  	if($matchrow->CFOAppr_Comments)
          		echo str_replace("\r\n", "<br>", $matchrow->CFOAppr_Comments);
          	 else echo "&nbsp";
          ?>
	  </td></tr></table>

          <?php  } ?>
         
         <?php  
         if(isset($CEO_Approver)){
	 ?>
          <p><font color="red"><b>Comments for CEO approver</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <?php  	if($matchrow->CEOAppr_Comments)
          		echo str_replace("\r\n", "<br>", $matchrow->CEOAppr_Comments);
          	 else echo "&nbsp";
          ?>
	  </td></tr></table>

          <?php  } ?>
       
       
          <p>&nbsp;</p>
	</td>
      </tr>
	<tr class="TContent"> 
        <td valign="top">
          
          <?php  if($Action=='hold'){ ?>
          	<table width="100%" border="0" cellspacing="0" cellpadding="0">
          	<tr><td height="10">&nbsp</td></tr>
          	<tr><td width="175" valign="top"><span class="Title">Hold Reason :</span></td>
          	<td><font color="blue"><b><?php  echo str_replace("\r\n", "<br>", $matchrow->HoldReason); ?></b></font></td>
          	</tr>
          	<tr><td height="10">&nbsp</td></tr>
          	</table>
          <?php  } ?>  
          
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
         
         <?php  //modified by karen 2005-01-19 ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="210" height="25">No. of Verifier :</td>
              <td height="25"> 
               <?php  echo $matchrow->NoOfVerifier; ?></td>
            </tr>
          </table>  
        <?php  //modified by karen 2005-01-19 ?>
         
         <?php  //modified by Karen 2004-07-12 ?>
         <?php  if($verifierid){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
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
         </table>
         <?php  } ?>
         <?php  //end modified by karen 2004-07-12 ?>
         
         <?php  //modified by Karen 2005-01-19 ?>
         <?php  if($verifierid2){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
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
         </table>
         <?php  } ?>
         <?php  if($verifierid3){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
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
         </table>
         <?php  } ?>
         <?php  //end modified by karen 2005-01-19 ?>
         
         <?php //================================
              //modified by karen 2004-09-07
         ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
             <td colspan="3">
             	<br>**********************************************************************************************<br>
             	<font size="1">IMPORTANT : If the total amount requested > <font color='red'>US$100,000</font>.<br>
             	you should get further approval from PCCW group finance upon Insight approval</font><br>
               	**********************************************************************************************
             </td>
            </tr>
         </table>
         <?php   
              //================================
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
          
         <?php  //modified by karen 2004-12-16 ?>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr><td colspan="2"><br><br><br></td></tr>
            <tr>
            <td>
            <b>Payment Authorization<br>
            ==================================================================</b>
            </td>
            </tr>
         </table>
            <?php  //modified by karen 2004-12-16 ?>
             
         <?php  //modified by Karen 2004-09-20 ?>
         <?php  if($fin_verifierid){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="210" height="19">Fin Verifier *: </td>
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
        
           <?php  //modified by Karen 2004-09-20 ?>
         <?php  if($fin_approver){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="210" height="19">Fin Approver *: </td>
                <td height="19"> 
                  <?php echo $fin_approver?>
                  <?php 
                	for($i=0;$i<sizeof($StatusID);$i++){
				if($StatusID[$i]==$matchrow->FinApprStatus){
		  			echo "<font color='red'> ( ".$StatusName[$i]." )</font>";
				}  
	      		}
                 ?>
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
           //KIT CHU Added 2011-03-26
            if(isset($CFO_Approver)){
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
              	echo "<tr><td width='210' height='25'>Action Date :</td>";
              	echo "<td height='25'>".$matchrow->CFOApprDate;
              	echo "</td><td height='25'></td></tr>";
              }
              echo "</table>";
            }  
			//KIT CHU Added 2011-03-26
          ?>
		
		 <?php 
		 
           //Ravi Rai Added 7 Aug 2006
            if(isset($CEO_Approver)){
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
              	echo "<tr><td width='210' height='25'>Action Date :</td>";
              	echo "<td height='25'>".$matchrow->CEOApprDate;
              	echo "</td><td height='25'></td></tr>";
              }
              echo "</table>";
            }  
			//Ravi Rai Added 7 Aug 2006
          ?>
			 

          <?php 
            //modified by karen 2004-09-20
            if($processedby){
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='210' height='25'>Process By :</td>";
              echo "<td height='25'>".$processedby." ";
              echo "<font color='red'> ( ";
              for($i=0;$i<sizeof($StatusID);$i++){
		  	if($StatusID[$i]==$matchrow->ProcessStatus){
		    			echo $StatusName[$i];
		  	}  
	      }  
	      echo " )</font></td></tr>";  
	      
	      echo "<tr><td width='210' height='25'>Payment Process By :</td>";
              echo "<td height='25'>".$processedby_2;
              echo "</td></tr>";  
	      
	      
	      
              if($matchrow->ProcessDate!='0000-00-00 00:00:00'){
              	echo "<tr><td width='210' height='25'>Process Date :</td>";
              	echo "<td height='25'>".$matchrow->ProcessDate;
              	echo "</td><td height='25'></td></tr>";
              }
              echo "</table>";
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
            <tr>
              <td width="210" height="25">&nbsp;</td>
              <td> 
                <div align="right"><input type="button" value="Print" onclick="printbtn()" class="W100">
                  <?php  
                  if($Action=='wait'){
                    echo "<input type='button' value='Cancel' onclick='cancel()' class='W100'>";
                  }
                  ?>
                  <input type="button" value="Exit" onclick="exitbtn()" class="W100">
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
