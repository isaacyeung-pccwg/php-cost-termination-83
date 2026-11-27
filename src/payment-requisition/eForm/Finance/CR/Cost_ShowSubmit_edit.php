<?php 

  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once("CR_Common.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");

$ID = _request_function('ID');
  
  // ======= Added (26 Jan 2003) By Desmond  ========= //
// Get BtNA Product List (26 Jan 2003) By Desmond
$SQL = "SELECT * FROM tblProduct WHERE type='BTNA'";
$btnaprodrs = mysqli_query($insightDBLink,$SQL);
while($btnaprodrow=mysqli_fetch_object($btnaprodrs)){
        $btnaProd[]=$btnaprodrow->ID;
}

function isBtNAProd($inID){
	return btNAProd($inID);
}
?>
<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">
<script type="text/javascript" src="cr_common.js"></script>

<?php   
  
  //modified by karen 2004-10-05 - add UrgentReason, Company
  $SQL="SELECT *, tblCo_Entities.CoName, tblVendor.CoName AS Vendor
  FROM tblChqReq
  LEFT JOIN tblVendor ON tblChqReq.Vendor=tblVendor.ID
  LEFT JOIN tblCo_Entities ON tblCo_Entities.CoCode=tblChqReq.CoEntity
  WHERE tblChqReq.ID= '$ID'";
  $result=mysqli_query($insightDBLink,$SQL);
  $matchrow=mysqli_fetch_object($result);
  
  if($matchrow->CircuitInfo=='Y'){
      
      $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
        tblChqReqCost.CircuitID, tblSAle.CircuitPrefix, Amount 
        FROM tblChqReqCost
        LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
        LEFT JOIN tblSale ON tblChqReqCost.CircuitID=tblSale.CircuitID
        WHERE ChqReqID='$ID'";	
              
      $cir_result=mysqli_query($insightDBLink,$SQL);
      
      $number=mysqli_num_rows($cir_result);
      if(!$row_number) $row_number=$number;
      
  }
  
  //=========================================
  //modified by karen 2004-10-06
  $SQL="SELECT StaffRegionID FROM tblReportingLevel 
  	WHERE LoginName='$matchrow->Requester'";
  $type_res=mysqli_query($insightDBLink,$SQL);
  $type_row=mysqli_fetch_object($type_res);
  
  //modified by karen 2007-09-04 7 region
  $UserType=Find_StaffMainRegion($type_row->StaffRegionID); //file in /phpInc/function.inc.php

  //=========================================
  
  ////////////////////////////////
  //start edit by karen - 12-8-03
  if($matchrow->OffSet=='Y'){
  	
  	
  	if($UserType=='CA') $table_str="tblInvoicePayment";
        else if($UserType=='BTN') $table_str="tblInvoicePayment_BTN";
        else if($UserType=='BTNA') $table_str="tblInvoicePayment_BTNA";
        
        //=========================================
  	//modified by karen 2004-10-06
  	/*
  	$SQL="SELECT ChqReqID, OffSetAmt, CONCAT(tblDebtor.CoName, ' (', $table_str.Ccy,')') As CoName
  		FROM tblChqReqOffset
  		LEFT JOIN tblDebtor on tblDebtor.ID=tblChqReqOffset.DebtorID
  		LEFT JOIN $table_str on $table_str.ID=tblChqReqOffset.InvoicePaymentID
  		WHERE ChqReqID='$ID'";
  	*/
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
  //end edit by karen - 12-8-03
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
  //modified by karen 2004-09-23
  //  if(($PHP_AUTH_USER!=$matchrow->Approver1)&&($PHP_AUTH_USER!=$matchrow->Approver2)&&($PHP_AUTH_USER!=$matchrow->Approver3)&&!$match_pc){
  // if(($PHP_AUTH_USER!=$matchrow->Approver1)&&($PHP_AUTH_USER!=$matchrow->Approver2)&&($PHP_AUTH_USER!=$matchrow->Approver3)&&($PHP_AUTH_USER!=$matchrow->VerifiedBy)&&!$match_pc){
  if(($PHP_AUTH_USER!=$matchrow->Approver1)&&($PHP_AUTH_USER!=$matchrow->Approver2)&&($PHP_AUTH_USER!=$matchrow->Approver3)&&($PHP_AUTH_USER!=$matchrow->VerifiedBy)&&($PHP_AUTH_USER!=$matchrow->FinVerifiedBy)&&($PHP_AUTH_USER!=$matchrow->FinApprover)&&!$match_pc){
  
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
  //if($matchrow->FormStatus!='V' && $matchrow->FormStatus!='W' && $ChkStatus=='W'){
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
   
    //modified by karen - 2004-07-12
    if($LoginName[$i]==$matchrow->VerifiedBy){
        $verifier=$EnglishName[$i];
        $verifierid=$LoginName[$i];
  
    }
   //end - modified by karen - 2004-07-12
   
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
  
   //========================================
   
   
  }
  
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
        
        if($LoginName[$i]==$matchrow->ProcessedBy_2){
          $processedby_2=$EnglishName[$i];
          $processedid_2=$LoginName[$i];
        }
    }
  //=============================
  //modified by karen 2004-09-23  
  //}
  
  if($matchrow->POID){
    
    $SQL="SELECT PORefNo, Currency, Tol1, Tol2, Tol3, Tol4, Tol5, Tol6, Tol7, Tol8
          FROM tblPO WHERE ID='$matchrow->POID'";
    
    $result=mysqli_query($insightDBLink,$SQL);
    $porow=mysqli_fetch_object($result); 
    $potol=$porow->Tol1+$porow->Tol2+$porow->Tol3+$porow->Tol4+
           $porow->Tol5+$porow->Tol6+$porow->Tol7+$porow->Tol8;
  }
  
  $SQL="SELECT ACName FROM tblChqReqSer
      WHERE ACCode='$matchrow->PurchaseType'";
  $result=mysqli_query($insightDBLink,$SQL);
  $typerow=mysqli_fetch_object($result); 
  $purchasetype=$typerow->ACName;
    //$purchaseid=$Generaltype;
    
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

    if(strlen((string) $Str1)==0){
      $Str1 = "EnglishName = new Array( \"$StaffNameEnglish\" ";
    }else{
      $Str1=$Str1.", \"$StaffNameEnglish\" ";
    }
    
    if(strlen((string) $Str2)==0){
      $Str2 = "LoginName = new Array( \"$row->LoginName\" ";
    }else{
      $Str2=$Str2.", \"$row->LoginName\" ";
    }
    	
    if(strlen((string) $Str3)==0){
      $Str3 = "DeptID = new Array( \"$row->Department\" ";
    }else{
      $Str3=$Str3.", \"$row->Department\" ";
    } 
    
    if(strlen((string) $Str4)==0){
      $Str4 = "Dept = new Array( \"$row->DeptName\" ";
    }else{
      $Str4=$Str4.", \"$row->DeptName\" ";
    }
    
    if(strlen((string) $Str5)==0){
      $Str5 = "PositionID = new Array( \"$row->Title\" ";
    }else{
      $Str5=$Str5.", \"$row->Title\" ";
    } 
    
    if(strlen((string) $Str6)==0){
      $Str6 = "Position = new Array( \"$row->TitleName\" ";
    }else{
      $Str6=$Str6.", \"$row->TitleName\" ";
    }
    
    if(strlen((string) $Str7)==0){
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
//========================================
?>

function printbtn(){
	window.print();
}

function deny(){ 
  firm = window.confirm("Are you sure to deny this application?");
  if (firm==true){
     <?php  //modified by karen 2004-09-13 ?>	
    <?php  if($Veri=='1'){ ?>
    	 this.InputForm.Action.value="deny";
    	 this.InputForm.submit();
    <?php  }else{ ?>
    	 this.InputForm.Action.value="deny";
    	 this.InputForm.submit();
    <?php  } ?>
    <?php  //end-modified by karen 2004-09-13 ?>
  }
}

<?php  //modified by karen 2004-07-12 ?>
function verify(){
   <?php  //modified by karen 2004-09-22 ?>
  appr1name=this.InputForm.Approver1Name.value;
  appr2name=this.InputForm.Approver2Name.value;
  appr3name=this.InputForm.Approver3Name.value;
  var no;
  for (i=0;i<3;i++){
    if (document.InputForm.Approver[i].checked == true) {
      no=i+1;
    }
  }
  
  
  
  if(this.InputForm.userfile.value.length==""){
  	alert("Please upload the supporting doc.!");
  }
  <?php  //modified by karen 2004-10-14?>
  else if(this.InputForm.Local_Amt.value.length==0){
    alert("Local Amount missing!");
  }
  <?php  //modified by karen 2004-10-14?>
  <?php  for($j=1;$j<=$offset_number;$j++){?> 
  else if(this.InputForm.OffSet[0].checked == true && this.InputForm.OffsetAmt<?php echo $j?>.value==''){
  	alert("Please input offset amount!");
  }
  else if(this.InputForm.OffSet[0].checked == true && this.InputForm.OffsetTo<?php echo $j?>.value==''){
  	alert("Please input offset to!");
  }
 <?php  } ?>
 
  else if (this.InputForm.Approver1Name.value.length == 0) {
    alert("Please select an approver for Approver 1!");
  }
  else if(no!='1'){
    if(appr1name==appr2name || appr1name==appr3name || appr2name==appr3name){
      alert("Approver duplicate!");
    }else{
    	  firm = window.confirm("Are you sure to verify this application?");
	  if (firm==true){
	     <?php  //modified by karen 2004-09-13 ?>	
	     this.InputForm.Action.value="veri"; 
	     this.InputForm.submit(); 
	     <?php  //modified by karen 2004-09-13 ?>	
	  }
    }
  } 
  else{
	  firm = window.confirm("Are you sure to verify this application?");
	  if (firm==true){
	     <?php  //modified by karen 2004-09-13 ?>	
	     this.InputForm.Action.value="veri"; 
	     this.InputForm.submit(); 
	     <?php  //modified by karen 2004-09-13 ?>	
	  }
  }
  <?php //modified by karen 2004-09-22?>
}
<?php  //end-modified by karen 2004-07-12 ?>

function hold(){
	this.FrmHold.submit(); 
}

function approve(){ 
 firm = window.confirm("Are you sure to approve this application?");
  if (firm==true){
    <?php  //end - modified by karen 2004-09-20 ?>
    this.InputForm.Action.value="approve";
    this.InputForm.submit(); 
    <?php  //end - modified by karen 2004-09-20 ?>
  }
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


<?php  //modified by karen 2004-10-14 ?>
function chkAmt(input){

 if (isNaN(input.value)){
   alert("Your input is invalid! Please enter again.");
   input.value = "";
   return false;
 }else{
   return true;
 }
}

function CalOffset(input){
 var offset_tol;
 offset_tol=0;
  		
 if(chkAmt(input)){
 	if(this.InputForm.ChqAmt.value==''){
 		alert("Please input payment amount first");
 		input.value="";
 	}else{
 		<?php  for($j=1;$j<=$offset_number;$j++){?> 
  			amt=parseFloat(this.InputForm.OffsetAmt<?php echo $j?>.value);
  			if(amt) offset_tol=offset_tol+amt;
  		<?php  } ?>
  		
  		this.InputForm.PmtAfterOffset.value=parseFloat(this.InputForm.ChqAmt.value) - offset_tol;
  	}
 }
 
}

function CopyPayAmt(){
	this.InputForm.ChqAmt.value=this.InputForm.InvoiceAmt.value;
}
<?php  //modified by karen 2004-10-14 ?>




function init(){

  
  var approver1;
  var approver2;
  var approver3;
  var approver1id;
  var approver2id;
  var approver3id;
  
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
  
  if (numapp==1) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "none";
    document.all["approver3"].style.display = "none";

    document.InputForm.Approver2Name.value = "";
    document.InputForm.Approver2.value = "";
    document.InputForm.Approver3Name.value = "";
    document.InputForm.Approver3.value = "";
    
    this.InputForm.Approver1Name.value=approver1;
    this.InputForm.Approver1.value=approver1id;    
    
  } else if (numapp==2) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "block";  
    document.all["approver3"].style.display = "none";

    document.InputForm.Approver3Name.value = "";
    document.InputForm.Approver3.value = "";
    
    this.InputForm.Approver1Name.value=approver1;
    this.InputForm.Approver1.value=approver1id;    
    this.InputForm.Approver2Name.value=approver2;
    this.InputForm.Approver2.value=approver2id;    
    
  } else if (numapp==3) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "block";  
    document.all["approver3"].style.display = "block";
    
    this.InputForm.Approver1Name.value=approver1;
    this.InputForm.Approver1.value=approver1id;    
    this.InputForm.Approver2Name.value=approver2;
    this.InputForm.Approver2.value=approver2id;    
    this.InputForm.Approver3Name.value=approver3;
    this.InputForm.Approver3.value=approver3id;    
  }  
  
      
}

function chkOthers(){
	if(this.InputForm.PayMethod.value==3){
		document.all['Others'].style.display = "block";
	}else{
		this.InputForm.PayDesc.value='';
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
    
    if(this.InputForm.Ccy.value==''){
     this.InputForm.Local_Amt.value=this.InputForm.ChqAmt.value;	 
     
    }
    else{
       amt = this.InputForm.Rate.value*this.InputForm.ChqAmt.value;
       amt = parseFloat(amt);
       amt = Math.round(amt*100)/100;
       this.InputForm.Local_Amt.value=amt;
   }
}
<?php  //modified by karen 2004-10-14 ?>
</script>

<title>Payment requisition</title>	
</head>

<?php  //modified by karen 2004-09-23 ?>		
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" 
alink="#336699" <?php if($Action!='view' && ($FinVeri || $Veri)) echo 'onLoad="init();"'; ?>>

<?php  //modified by karen 2004-09-12 ?>
<!-- <form name="FrmVeriDeny" action="VeriAction.php?ID=<?php  echo $ID ?>&Verifier=<?php  echo $PHP_AUTH_USER ?>&Action=deny&Frm=<?php  echo $Frm; ?>" method="post"></form> //-->
<!-- <form name="FrmDeny" action="ApprAction.php?ID=<?php  echo $ID ?>&Approver=<?php  echo $PHP_AUTH_USER ?>&Action=deny&Frm=<?php  echo $Frm; ?>" method="post"></form> //-->
<?php  //end - modified by karen 2004-09-12 ?>

<?php  //modified by karen 2004-10-14 ?>
<form name="FrmDelAttach" action="DelAttach.php" method="post" target="new">
<input type="hidden" name="ID">
<input type="hidden" name="Attachment">
<input type="hidden" name="DelType">
</form>
<?php  //modified by karen 2004-10-14 ?>

<?php  //modified by karen 2004-09-23?>
<form name="FrmHold" action="Cost_ShowSubmit_Hold.php?ID=<?php  echo $ID ?>&Approver=<?php  echo $PHP_AUTH_USER ?>&Action=new&FinAppr=<?php echo $FinAppr?>&Frm=<?php  echo $Frm; ?>" method="post">
</form>

<CENTER>
<?php  //==================================
    //modified by karen 2004-09-22
   if($Veri=='1' || $FinVeri=='1'){
?>
<form Enctype="multipart/form-data"  name="InputForm" action="VeriAction.php?ID=<?php  echo $ID ?>&Verifier=<?php  echo $PHP_AUTH_USER ?>&Frm=<?php  echo $Frm; ?>" method="post">
<?php  }else{ ?>
<form name="InputForm" action="ApprAction.php?ID=<?php  echo $ID ?>&Approver=<?php  echo $PHP_AUTH_USER ?>&Frm=<?php  echo $Frm; ?>" method="post">

<?php 
  }
  //==================================
?>

<?php  //modified by karen 2004-07-12 ?>
<input type="hidden" name="Veri" value="<?php echo $Veri?>">
<?php  //end - modified by karen 2004-07-12 ?>


<?php  //modified by karen 2004-09-23 ?>
<input type="hidden" name="FinVeri" value="<?php echo $FinVeri?>">
<input type="hidden" name="FinAppr" value="<?php echo $FinAppr?>">

<?php  //modified by karen 2004-10-14 ?>
<input type="hidden" name="Ccy" value="<?php echo $matchrow->Ccy?>">
<input type="hidden" name="Rate" value="<?php echo $matchrow->Rate?>">
<?php  //modified by karen 2004-10-14 ?>

<table width="700" border="0" cellspacing="0" cellpadding="0">
    
 <?php  //modified by karen 2004-09-13 ?>
 <input type="hidden" name="Action">
 <?php  //modified by karen 2004-09-13 ?>
 
 <?php  //modified by karen 2004-09-20 ?>
<input type='hidden' name='ID' value="<?php echo $ID?>">
<?php  //modified by karen 2004-09-20 ?>


 
   <?php  //modified by karen 2004-09-18 ?>
      <tr><td><font color='red'><b>To Verifier : Verification by you indicates that you attest to the accuracy and validity of this business expenses.<br></font>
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
           <?php  //modified by karen 2004-10-05 ?>
        
          </table>
          <hr size="1" noshade>
          <table width="100%" border="0" cellspacing="0" cellpadding="2">
            <tr> 
              <td width="110"><span class="Title">Type </span></td>
              <td>Cost Payment Requisition </td>
            </tr>
          </table>
        </td>
      </tr>
      
        <?php //modified by karen 2004-10-05 ?>
      <tr class="TContent">
      <td>
      	<table width="100%" border="1" cellspacing="0" cellpadding="2">
      	<tr>
      		<td width="300"><b>Please input reason if you wish to move to urgent case :</b></td>
      		<td><?php  echo str_replace("\r\n","<BR>",$matchrow->UrgentReason);?></td>
      	</tr>
      	</table>
      </td>
      </tr>
      <tr class="TContent" height="20"><td></td></tr>
      <?php //modified by karen 2004-10-05 ?>
      
      <tr class="TContent"> 
	  
        <td valign="top"> 
          <p><br>
          </p>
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
               		<td class="Title" bgcolor="999999" width="200"><font color="#FFFFFF" size="3">Payment Amount : </font></td>
              		<td bgcolor="999999" width="230"><font color="#FFFFFF" size="3"><b> 
               		<input type='text' name='ChqAmt' class='W100' onBlur="chkAmt(InputForm.ChqAmt);" value="<?php  echo $ChqAmt; ?>">
               		</b></font></td>
	              	<td class="Title" bgcolor="#999999" width="150"> 
                	<input type="button" name="Button" class="W150" value="Calculate Local Amount"
                	onClick=calLocal()>
              		</td>
              		<td width="100" bgcolor="999999"> 
                	<?php 
                	  if($matchrow->Ccy) $Localamt=$matchrow->Rate*$ChqAmt;
                	  else $Localamt=$ChqAmt;
                	  $Localamt=round(($Localamt)*100)/100;
                  
                	?>
                	<input type='text' name='Local_Amt' class='W100' disabled value="<?php  echo $Localamt; ?>">
                	</td>
               
            </tr>
            
            <tr height="20"> 
              <td width="200" >Purchasing Type :</td>
              <td colspan="3"> 
                <?php  echo $purchasetype; ?>
              </td>
            </tr>
            <tr height="50"> 
              <td width="200" >Brief Description of expenditure incurred for :</td>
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
              <td colspan="3"> <b> 
                <?php  echo $matchrow->Vendor; ?>
                </b></td>
            </tr>
            <tr height="20"> 
              <td width="200"><b>Payee :</b></td>
              <td colspan="3"> <b> 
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
                  echo $matchrow->InvoiceNo; 
                  
                ?>
              </td>
            </tr>
             <?php  //modified by karen 2004-09-23 ?> 
          
             <?php  //modified by karen 2004-09-20 ?>  
          	<tr>
          	    <td width="200">Offset with Invoice * :</td>
          	    <td colspan="3">
                
          	      <input type="radio" name="OffSet" value="Y" 
          	      <?php  if ($OffSet=='Y') echo "checked"; ?>
          	      onClick="showoffset()">
          	      Yes 
          	      <input type="radio" name="OffSet" value="N" 
          	      <?php  if ($OffSet=='N') echo "checked"; ?>
          	      onClick="showoffset()">
          	      No
          	      <?php  if ($OffSet=='Y'){ ?>
          	      <DIV ID="off_amt" STYLE="DISPLAY:BLOCK;">
          	      <?php  }else{ ?>
          	      <DIV ID="off_amt" STYLE="DISPLAY:NONE;">
          	      <?php  } ?>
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
              			for ($j=1;$j<=$offset_number;$j++) { 
              				$OffsetAmt = "OffsetAmt".$j;
${$OffsetAmt} = $_POST[$OffsetAmt] ?? "";
              	  			$OffsetAmt = ${$OffsetAmt};
              	  			
              	  			$OffsetTo = "OffsetTo".$j;
${$OffsetTo} = $_POST[$OffsetTo] ?? "";
              	  			$OffsetTo = ${$OffsetTo};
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
                					if($UserType=='CA') $table_str="tblInvoicePayment";
                					else if($UserType=='BTN') $table_str="tblInvoicePayment_BTN";
                					else if($UserType=='BTNA') $table_str="tblInvoicePayment_BTNA";
                						 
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
                				?>
                			</select>
                			</td>
                		</tr>
<?php 
              			
              			}//end for?>
              			<?php  //modified by karen 2004-10-14?>
              			<tr>
              			<td height="19">Payment after offset: </td>
              			<td><input type='text' class='W75' name='PmtAfterOffset' size='10' readonly ></td>
              			</tr>
              			<?php  //modified by karen 2004-10-14?>
              			</table>
               		</DIV>
                	</td>
            	</tr>
            	<?php  //modified by karen 2004-09-20 ?>
            
           
            <?php  //modified by karen 2004-09-23 ?>
            <tr height="20"> 
              <td width="200">Payment Method :</td>
              <td colspan="3"> 
               	   
                	   <select name="PayMethod" onChange="chkOthers();" class="W100">
                		<option value="1" <?php  if($PayMethod==1) echo "selected"; ?>>By Cheque</option>
                		<option value="2" <?php  if($PayMethod==2) echo "selected"; ?>>By Remittance</option>
                		<option value="3" <?php  if($PayMethod==3) echo "selected"; ?>>Others</option>
                   	   </select>
                	   <br>
                	   <?php  if($PayMethod==3){ ?>
                		<DIV ID='Others' style="display:block;">
                	   <?php  }else{ ?>
                		<DIV ID='Others' style="display:none;">
                	   <?php  } ?>
                 			<table>
                 			<tr><td>Others Description : <input type="text" name="PayDesc" class="W200B" value="<?php  echo $PayDesc; ?>"></td></tr>
                 			</table>
                 		</DIV>
                  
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
       		 </TD>
      	   </TR>
           <?php  //modified by karen 2004-09-14 ?> 
           
           <?php  //modified by karen 2004-09-22 ?> 
            <TR class=TContent> 
        	<TD width="200">Supporting Doc. by Verifier :</TD>
       		 <td colspan="3">
       		<?php  if($Action=='view' || $FinVeri=='1'){ 
   	    		if($matchrow->FunVeri_Attachment ) { 
       		 		echo "<a href=javascript:openWindowForAttachment('".getFileLoc($matchrow->FunVeri_Attachment)."')>$matchrow->FunVeri_Attachment </a>"; 
       		 	}
		 }else{?>
		<input type="file" name="userfile">
		<?php  } ?>       	
       		</TD>
      	   </TR>
      	   
      	     <TR class=TContent> 
        	<TD width="200">Supporting Doc. by Fin. Verifier :</TD>
       		 <td colspan="3">
       		<?php  if($Action=='view'){ 
   	    		if($matchrow->FinVeri_Attachment ) { 
       		 		echo "<a href=javascript:openWindowForAttachment('".getFileLoc($matchrow->FinVeri_Attachment)."')>$matchrow->FinVeri_Attachment </a>"; 
       		 	}
		 }else{
			if($FinVeri=='1'){
		?>
			<input type="file" name="userfile">
		<?php 
			}//end if 
		  }//end if-else ?>      	
       		</TD>
      	   </TR>
           <?php  //modified by karen 2004-09-22 ?> 
           
          </table>
          <p>
            <?php  $attach=0; ?>
              <p>&nbsp;</p>
              <p><span class='Title'>Attachment</span></p>
              <?php  if ($matchrow->POID){ ?>
                <table width='100%' border='1' cellspacing='0' cellpadding='2' bordercolor='999999'>
                <tr height='30'> 
                  <td width='50%'>P.O. Reference No. : <?php  echo $porow->PORefNo; ?></td>
                  <td align='right' width='50%'> 
                    <div align='left'>Amount in P.O. : <?php  echo $porow->Currency." ".number_format($potol,2); ?></div>
                  </td></tr>
                </table>
                <?php $attach=1;
              } ?>
	      <table width='100%' border='1' cellspacing='0' cellpadding='2' bordercolor='999999'>
           <?php    if($matchrow->CircuitInfo=='Y'){
                $i=1;
                while($row=mysqli_fetch_object($cir_result)){
                  if($row->Customer=='CA_USE'){
                      // get description
                      $SQL="SELECT Description FROM tblIntUse WHERE ID='$row->CircuitID'";
                      $des_res=mysqli_query($insightDBLink,$SQL);
                      $des_row=mysqli_fetch_object($des_res);
                      $CircuitName=$des_row->Description;
                  }
                  else{
                      //Chk if it is BTNA Product
                      $SQL="SELECT ProductID, siteserial, serviceid, serviceserial FROM tblSale
            	  		WHERE CircuitID='$row->CircuitID'";
            	  	
            		  $btna_result=mysqli_query($insightDBLink,$SQL);
            		  $btna_row=mysqli_fetch_object($btna_result);
            		  if(isBtNAProd($btna_row->ProductID)) $CircuitName=formServiceID($row->Customer,$btna_row->siteserial,$btna_row->serviceid,$btna_row->serviceserial);
		  		  else $CircuitName=$row->Customer."-".$row->CircuitID."-".$row->CircuitPrefix;
		  		  
                      
                  }
                  echo"<tr height='30'>
  	          <td width='310'>Customer : $row->CustomerName</td>
                  <td width='250'>Desc : $CircuitName</td>
                  <td width='200'> Circuit Charge : ".number_format($row->Amount,2)."</td>
                  </tr>";
                  $i++;
  	        }
  	        $attach=1;
  	      }  ?>
  	      </table>
  	      <?php  if(!$attach) echo "<font size='2'>-- No attachment --</font>";
  	    ?>
          <br>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
            <?php  if($matchrow->RecRef){ ?>
            <tr height='30'> 
              <td colspan="2">Good Receive Note No. : 
                <?php  echo $matchrow->RecRef; ?>
              </td>
            </tr>
            <?php  } ?>
            <?php  if($matchrow->NoRecReason){?>
            <tr height='30'> 
              <td colspan="2">Reason for missing REC : 
                <?php  echo $matchrow->NoRecReason; ?>
              </td>
            </tr>
            <?php  } ?>
          </table>
          <p> <br>
            <span class="Title">Currencies Setup</span></p>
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
          	<tr><td height="10">&nbsp</td></tr>
          	<tr><td width="175" valign="top"><span class="Title">Hold Reason :</span></td>
          	<td><font color="blue"><b><?php  echo str_replace("\r\n", "<br>", $matchrow->HoldReason); ?></b></font></td>
          	</tr>
          	</table>
          <?php  } ?>  
          
          
          <?php //modified by karen 20040912?>   
          <p><p><font color="red"><b>Comments/Remarks for verifier and approver <br>(Please specify your name with the comments as well)</b></font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <textarea name='Comments' rows='4' cols='100'><?php echo $Comments?></textarea>
          </td></tr>
          </table>
         <?php //modified by karen 20040912?>
       
       
          
           <?php  //modified by Karen 2004-07-12 ?>
         <?php  if($verifierid){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="175" height="19">Verifier : </td>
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
                	<tr><td width='175' height='25'>Action Date : </td>
	        	<td><?php echo $matchrow->VerifiedDate?><td>
              	<?php  } ?>
              </tr>
         </table>
         <?php  } ?>
         <?php  //end modified by karen 2004-07-12 ?>
         
          <?php  //modified by Karen 2004-09-20 ?>
         <?php  if($fin_verifierid){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="175" height="19">Fin Verifier : </td>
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
                	<tr><td width='175' height='25'>Action Date : </td>
	        	<td><?php echo $matchrow->FinVerifiedDate?><td>
              	<?php  } ?>
              </tr>
         </table>
         <?php  } ?>
         <?php  //end modified by karen 2004-09-20 ?>
          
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
          
       <?php  //modified by karen 2004-09-23 
     	if($Action=='view' || (!$FinVeri && !$Veri)){
     ?>
    	  <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="175" height="25">No. of Approver :</td>
              <td height="25"> 
               <?php  echo $matchrow->NoOfApprover; ?></td>
            </tr>
          </table>  
          <?php  
            if($matchrow->NoOfApprover>=1){
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='175' height='25'>Approver 1 : </td>";
              echo "<td>".$approver1." ";
              
              for($i=0;$i<sizeof($StatusID);$i++){
								if($StatusID[$i]==$matchrow->Status1){
		  						echo "<font color='red'> ( ".$StatusName[$i]." )</font>";
								}  
	      			}
	      			echo "</td></tr>";
	      			if($matchrow->Status1!='W' && $matchrow->Status1!='0'){
	        			echo "<tr><td width='175' height='25'>Action Date : </td>";
	        			echo "<td>".$matchrow->Date1."<td></tr></table>";
	        			
	      			}  
            }
              
            if($matchrow->NoOfApprover>=2){
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='175' height='25'>Approver 2 : </td>";
              echo "<td>".$approver2." ";
              for($i=0;$i<sizeof($StatusID);$i++){
								if($StatusID[$i]==$matchrow->Status2){
		  						echo "<font color='red'> ( ".$StatusName[$i]." )</font>";
								}  
	      			}
	      			echo "</td></tr>";
	      			if($matchrow->Status2!='W' && $matchrow->Status2!='0'){
	        			echo "<tr><td width='175' height='25'>Action Date : </td>";
	        			echo "<td>".$matchrow->Date2."<td></tr></table>";
	      			}  
            }

            if($matchrow->NoOfApprover==3){             
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='175' height='25'>Approver 3 : </td>";
              echo "<td>".$approver3." ";
              for($i=0;$i<sizeof($StatusID);$i++){
								if($StatusID[$i]==$matchrow->Status3){
		  						echo "<font color='red'> ( ".$StatusName[$i]." )</font>";
								}  
	      			}
	      			echo "</td></tr>";
	      			if($matchrow->Status3!='W' && $matchrow->Status3!='0'){
	        			echo "<tr><td width='175' height='25'>Action Date : </td>";
	        			echo "<td>".$matchrow->Date3."<td></tr></table>";
	      			}  
            }
          ?>
     <?php 	
	}else{
     ?>
     
       <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="180" height="25">No. of Approver :</td>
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
      onClick="showapprover()" <?php  echo $chk_1; ?>>
                1 
                <input type="radio" name="Approver" value="2" 
      onClick="showapprover()" <?php  echo $chk_2; ?>>
                2 
                <input type="radio" name="Approver" value="3" 
      onClick="showapprover()" <?php  echo $chk_3; ?>>
                3 </td>
            </tr>
          </table>
          <DIV ID="approver1" STYLE="DISPLAY:BLOCK;">
					  <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td height="19">Approver 1 : 
                  <input type="hidden" name="Approver1" value="<?php echo $approver1id?>">
                </td>
                <td height="19"> 
                  <?php  
                  
                  echo "<input type='text' class='W200' name='Approver1Name' size='10' maxlength='30' disabled value='$approver1'>"; 
                  ?>
                  <a href="javascript:openWindow('GetApprover.php?FormName=InputForm&FieldName=Approver1Name&ID=Approver1&Type=CR&Tol=<?php echo $matchrow->ChqAmt?>&Requester=<?php $matchrow->Requester?>&CR_Ccy=<?php echo $tmp_Ccy?>',300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
                <td height="19">&nbsp;</td>
            </tr>
          </table>
          </DIV>
          
          <DIV ID="approver2" STYLE="DISPLAY:NONE;">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td >Approver 2 : 
                  <input type="hidden" name="Approver2" value="<?php echo $approver2id?>">
                </td>
              <td> 
                <?php  echo "<input type='text' class='W200' name='Approver2Name' size='10' maxlength='30' disabled value='$approver2'>"; ?>
                <a href="javascript:openWindow('GetApprover.php?FormName=InputForm&FieldName=Approver2Name&ID=Approver2&Type=CR&Tol=<?php echo $matchrow->ChqAmt?>&Requester=<?php $matchrow->Requester?>&CR_Ccy==<?php echo $tmp_Ccy?>',300,200)"> 
                <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
              <td>&nbsp;</td>
            </tr>
          </table>
          </DIV>
          
          <DIV ID="approver3" STYLE="DISPLAY:NONE;">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td >Approver 3 : 
                  <input type="hidden" name="Approver3" value="<?php echo $approver3id?>">
                </td>
              <td> 
                <?php  echo "<input type='text' class='W200' name='Approver3Name' size='10' maxlength='30' disabled value='$approver3'>"; ?>
                <a href="javascript:openWindow('GetApprover.php?FormName=InputForm&FieldName=Approver3Name&ID=Approver3&Type=CR&Tol=<?php echo $matchrow->ChqAmt?>&Requester=<?php $matchrow->Requester?>&CR_Ccy==<?php echo $tmp_Ccy?>',300,200)"> 
                <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
              <td>&nbsp;</td>
            </tr>
          </table>
          </DIV>
     <?php 
	}
     ?> 
     <?php  //modified by Karen 2004-09-22 ?>
     
     <?php  //modified by Karen 2004-09-20 ?>
         <?php  if($fin_approver){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="175" height="19">Fin Approver : </td>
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
                	<tr><td width='175' height='25'>Action Date : </td>
	        	<td><?php echo $matchrow->FinApprDate?><td>
              	<?php  } ?>
              </tr>
         </table>
         <?php  } ?>
         <?php  //end modified by karen 2004-09-20 ?>
          
          
          <?php 
            //modified by karen 2004-09-23
            if($processedby){
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='175' height='25'>Process By :</td>";
              echo "<td height='25'>".$processedby." ";
              echo "<font color='red'> ( ";
              for($i=0;$i<sizeof($StatusID);$i++){
		  					if($StatusID[$i]==$matchrow->ProcessStatus){
		    					echo $StatusName[$i];
		  					}  
	        		}  
	      			echo " )</font></td></tr>";  
              //================================
             //modified by karen 2004-09-23 
             if($matchrow->ProcessDate!='0000-00-00 00:00:00'){ 
              	echo "<tr><td width='175' height='25'>Process Date :</td>";
              	echo "<td height='25'>".$matchrow->ProcessDate;
              	echo "</td><td height='25'></td></tr>";
             }//end if 
             
              echo "<tr><td width='175' height='25'>Payment Process By :</td>";
              echo "<td height='25'>".$processedby_2;
              echo "</td></tr>";
              
             //================================
              echo "</table>";
            }  
          ?>
          
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="175" height="25">Form Status : </td>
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
                <div align="right"><?php  button(printbtn); ?>
                  <?php  
                  //=============================================
                  //modified by karen 2004-09-23
                  if($Action=='new' && (($matchrow->FormStatus=='W' && $ChkStatus=='W') || ($FinAppr=='1' && $matchrow->FormStatus=='WF') )){
                  //=============================================  
                    button(approve); 
                    button(hold); 
                    button(deny); 
                  }
                  
                  //=========================================
                  //modified by karen 2004-09-23
                  else if($Action=='new' && (($Veri=='1' && $matchrow->FormStatus=='V') || ($FinVeri=='1' && $matchrow->FormStatus=='VF'))){
                  	button(verify);
                    	button(deny);
                  }
                  //end - modified by karen 2004-09-23
                  //=========================================
                  
                  else if($Action=='hold'){
                  	button(approve); 
                    	button(deny); 
                  	}
                  ?>
                  <?php  button(exitbtn); ?>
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
