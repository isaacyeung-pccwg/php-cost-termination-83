<?php 
  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
  
   $now=date("Y-m-d ");
  
$select = _request_function('select');
$match = _request_function('match');
$viewfile = _request_function('viewfile');
$accountant = _request_function('accountant');
$approver = _request_function('approver');
$Ceo_approver = _request_function('Ceo_approver');
$Cfo_approver = _request_function('Cfo_approver');
$fin_approver = _request_function('fin_approver');
$fin_verifier = _request_function('fin_verifier');
$processor = _request_function('processor');
  
  // get verifier username
  $SQL="SELECT LoginName
  FROM tblStaffGps
  WHERE GroupID= 'CRV' ";
  $result=mysqli_query($insightDBLink,$SQL);
  
  while($vr_row=mysqli_fetch_object($result)){
    if($PHP_AUTH_USER==$vr_row->LoginName)
      $match=1;
  }
  
  if($match!=1){
    echo "<img src='".$insight_root."/error-icon.gif' align='absmiddle'><font color='red' face='arial'>You do not have the right to access!!</font>";
    exit();
  }
  
  // check if requester is approver
  $SQL="SELECT LoginName, GroupID
    FROM tblStaffGps
    WHERE GroupID='CR' AND LoginName='$PHP_AUTH_USER'";
  $result=mysqli_query($insightDBLink,$SQL);
  if(mysqli_fetch_row($result)){
    $approver=1;
  }
  // check if requester is accountant
  $SQL="SELECT LoginName, GroupID
    FROM tblStaffGps
    WHERE (GroupID='FIN' or GroupID='ACR') AND LoginName='$PHP_AUTH_USER'";
  $result=mysqli_query($insightDBLink,$SQL);
  if(mysqli_fetch_row($result)){
    $accountant=1;
  }
  
  
   //==============================
    //modified by karen 2004-09-20
    $SQL="SELECT LoginName, GroupID
    FROM tblStaffGps
    WHERE (GroupID='CRVF' OR GroupID='CRF' OR GroupID='PCR' or GroupID='PRCFO' or GroupID='PRCA') AND LoginName='$PHP_AUTH_USER'";
    
    $result=mysqli_query($insightDBLink,$SQL);
    while($aprow=mysqli_fetch_object($result)){
    	if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CRVF'){
      		$fin_verifier=1;
    	}else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CRF'){
      		$fin_approver=1;
			//RAVI RAI Added for CFO Approver
	}else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='PRCFO'){
      		$Cfo_approver=1;
			//RAVI RAI Added for CFO Approver
			//RAVI RAI Added for CEO Approver
	}else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='PRCA'){
      		$Ceo_approver=1;
			//RAVI RAI Added for CEO Approver
      	}else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='PCR'){
      		$processor=1;
      	}
    }//end while
    //==============================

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


<script>
var NewArray = new Array();
var VeriArray = new Array();
var DenArray = new Array();
var HoldArray = new Array();

var SuperArray = "<td class = 'style1' align='center'> VIP</td>";

var SuperArray1 = "<td > </td>";


<?php 

//=======================================
//modified by karen 2004-10-05 - add UrgentReason, Co_Entities

// get refno, creator, req date, no of day, leave type and status from db
 // get refno, creator, req date, no of day, leave type and status from db

//========================================
//modified by karen 2005-01-18

//modified by karen 2008-11-15 CR phase 2 #805 - add if-else condition
if($select=='V'){
 //modified by karen 2006-04-21 - add Invoice amount
  $SQL="SELECT tblChqReq.ID, CRRefNo, Requester, 
    UrgentReason, tblCo_Entities.CoName,
    tblStaffInfo.StaffNameFirst AS Name_F, 
    tblStaffInfo.StaffNameLast AS Name_L, 
    tblStaffInfo.StaffNickname AS Name_N, 
    ReqDate, Ccy, ChqAmt, InvoiceAmt, tblVendor.CoName AS Vendor, tblChqReq.Type,
    Approver1, Status1, Approver2, Status2, Approver3, Status3, FormStatus
    FROM tblChqReq
    LEFT JOIN tblVendor ON tblChqReq.Vendor=tblVendor.ID
    LEFT JOIN tblStaffInfo on Requester=tblStaffInfo.LoginName
    LEFT JOIN tblCo_Entities On tblCo_Entities.CoCode=tblChqReq.CoEntity
    WHERE FormStatus='V' AND 
    ((VerifiedBy='$PHP_AUTH_USER' AND VerifiedStatus='V') OR
     (VerifiedBy2='$PHP_AUTH_USER' AND VerifiedStatus2='V') OR
     (VerifiedBy3='$PHP_AUTH_USER' AND VerifiedStatus3='V')
    )
    ORDER by ReqDate DESC";

  $new_result=mysqli_query($insightDBLink,$SQL); 
//========================================

}else if($select=='D'){ 
  
//========================================
//modified by karen 2005-01-18

//modified by karen 2006-04-21 - add Invoice amount
 
   $SQL="SELECT tblChqReq.ID, CRRefNo, Requester, 
    UrgentReason, tblCo_Entities.CoName,
    tblStaffInfo.StaffNameFirst AS Name_F, 
    tblStaffInfo.StaffNameLast AS Name_L, 
    tblStaffInfo.StaffNickname AS Name_N, 
    ReqDate, Ccy, ChqAmt, InvoiceAmt, tblVendor.CoName AS Vendor, tblChqReq.Type,
    Approver1, Status1, Approver2, Status2, Approver3, Status3, FormStatus
    FROM tblChqReq
    LEFT JOIN tblVendor ON tblChqReq.Vendor=tblVendor.ID
    LEFT JOIN tblStaffInfo on Requester=tblStaffInfo.LoginName
    LEFT JOIN tblCo_Entities On tblCo_Entities.CoCode=tblChqReq.CoEntity
    WHERE FormStatus='D' AND 
    ((VerifiedBy='$PHP_AUTH_USER' AND VerifiedStatus='D') OR
     (VerifiedBy2='$PHP_AUTH_USER' AND VerifiedStatus2='D') OR
     (VerifiedBy3='$PHP_AUTH_USER' AND VerifiedStatus3='D') 
    )
    ORDER by ReqDate DESC";

  $den_result=mysqli_query($insightDBLink,$SQL); 
//========================================
  
}else if($select=='W'){
  
 //modified by karen 2004-09-23 - add FormStatus='WF' and 'VF"
//========================================
//modified by karen 2005-01-18

 //modified by karen 2006-04-21 - add Invoice amount

  $SQL="SELECT tblChqReq.ID, CRRefNo, Requester, 
    UrgentReason, tblCo_Entities.CoName,
    tblStaffInfo.StaffNameFirst AS Name_F, 
    tblStaffInfo.StaffNameLast AS Name_L, 
    tblStaffInfo.StaffNickname AS Name_N, 
    ReqDate, Ccy, ChqAmt, InvoiceAmt, tblVendor.CoName AS Vendor, tblChqReq.Type,
    Approver1, Status1, Approver2, Status2, Approver3, Status3, FormStatus
    FROM tblChqReq
    LEFT JOIN tblVendor ON tblChqReq.Vendor=tblVendor.ID
    LEFT JOIN tblStaffInfo on Requester=tblStaffInfo.LoginName
    LEFT JOIN tblCo_Entities On tblCo_Entities.CoCode=tblChqReq.CoEntity
    WHERE 
   (VerifiedBy='$PHP_AUTH_USER' AND VerifiedStatus='F') OR
         (VerifiedBy2='$PHP_AUTH_USER' AND VerifiedStatus2='F') OR
         (VerifiedBy3='$PHP_AUTH_USER' AND VerifiedStatus3='F')
    ORDER by ReqDate DESC";  
 $veri_result=mysqli_query($insightDBLink,$SQL);
//========================================

// modified by  harsh  2009 - 07 - 27  task - hold functon in verifier. 

} else if($select=='H'){
  
 //modified by karen 2004-09-23 - add FormStatus='WF' and 'VF"
//========================================
//modified by karen 2005-01-18

 //modified by karen 2006-04-21 - add Invoice amount

  $SQL="SELECT tblChqReq.ID, CRRefNo, Requester, 
    UrgentReason, tblCo_Entities.CoName,
    tblStaffInfo.StaffNameFirst AS Name_F, 
    tblStaffInfo.StaffNameLast AS Name_L, 
    tblStaffInfo.StaffNickname AS Name_N, 
    ReqDate, Ccy, ChqAmt, InvoiceAmt, tblVendor.CoName AS Vendor, tblChqReq.Type,
    Approver1, Status1, Approver2, Status2, Approver3, Status3, FormStatus
    FROM tblChqReq
    LEFT JOIN tblVendor ON tblChqReq.Vendor=tblVendor.ID
    LEFT JOIN tblStaffInfo on Requester=tblStaffInfo.LoginName
    LEFT JOIN tblCo_Entities On tblCo_Entities.CoCode=tblChqReq.CoEntity
    WHERE FormStatus='H' AND 
   (VerifiedBy='$PHP_AUTH_USER' AND VerifiedStatus='H') OR
         (VerifiedBy2='$PHP_AUTH_USER' AND VerifiedStatus2='H') OR
         (VerifiedBy3='$PHP_AUTH_USER' AND VerifiedStatus3='H')
    ORDER by ReqDate DESC";  
 $holding_result=mysqli_query($insightDBLink,$SQL);
//========================================
}//end if-else
  
  $ccnn = $SQL;

  $newtol=0;
  $veritol=0;
  $dentol=0;
   $holdtol=0;
  
//modified by karen 2008-11-13 CR phase 2 #805
if($select=='V'){
  
  // create new list
  while($row=mysqli_fetch_object($new_result)){
     $StaffNameEnglish=$row->Name_L.", ".$row->Name_F;
     if($row->Name_N) { $StaffNameEnglish .= ", ".$row->Name_N; }

     $id = $row->ID;
     $ref = $row->CRRefNo;
     $name = $StaffNameEnglish;
     $reqdate = $row->ReqDate;
     
     $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
       LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       WHERE LoginName='$row->Requester'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);   
     $ccy_row=mysqli_fetch_object($ccy_result);
     
     
     if($row->Type=='Cost') {
     	$viewfile="Cost_ShowSubmit.php";
     }
     else{
        $viewfile="ShowSubmit.php";
     }  
     
     if($row->Ccy) $currency = $row->Ccy;
     else $currency = $ccy_row->Ccy;
     
     $chqamt = $row->ChqAmt;
     $chqamt = number_format($chqamt,2);
     $vendor = $row->Vendor;
     
     //modified by karen 2006-04-21
     $invamt = $row->InvoiceAmt;
     $invamt = number_format($invamt,2);
     
     //==================
     //modified by karen 2004-10-05
     $CoEntity=$row->CoName;
     if($row->UrgentReason) $urgent="Yes";
     else $urgent="";
     
     //==================
     
     //modified by karen 2004-10-05 - add UrgentReason, Co_Entities
     //modified by karen 2006-04-21 - add Invoice amt
     echo "NewArray[$newtol] = new Array( \"$ref\",\"$name\",\"$reqdate\", \"$currency\", \"$chqamt\", \"$invamt\", \"$vendor\", \"$CoEntity\", \"$urgent\")\n";
      
     $NewID[]=$id;
     $NewType[]=$row->Type;
     $View_newfile[]=$viewfile;
     
     //modified by karen 2004-10-14
     $NewUrgent[]=$urgent;
     $newtol++; 
   } //end while
   

}else if($select=='W'){   //modified by karen 2008-11-13 CR phase 2 #805
   
   // create verified list
   while($aprow=mysqli_fetch_object($veri_result)){
     $StaffNameEnglish=$aprow->Name_L.", ".$aprow->Name_F;
     if($aprow->Name_N) { $StaffNameEnglish .= ", ".$aprow->Name_N; }

     $id = $aprow->ID;
     $ref = htmlspecialchars($aprow->CRRefNo);
     $name = htmlspecialchars($StaffNameEnglish);
     $reqdate = htmlspecialchars($aprow->ReqDate);
     
      $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
       LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       WHERE LoginName='$aprow->Requester'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);   
     $ccy_row=mysqli_fetch_object($ccy_result);
     
     
     if($aprow->Type=='Cost') {
     	$viewfile="Cost_ShowSubmit.php";
     }
     else{
        $viewfile="ShowSubmit.php";
     }  
     
     if($aprow->Ccy) $currency = htmlspecialchars($aprow->Ccy);
     else $currency = htmlspecialchars($ccy_row->Ccy);
     
     $chqamt = $aprow->ChqAmt;
     $chqamt = htmlspecialchars(number_format($chqamt,2));
     $vendor = htmlspecialchars($aprow->Vendor);
     
     //modified by karen 2006-04-21
     $invamt = $aprow->InvoiceAmt;
     $invamt = htmlspecialchars(number_format($invamt,2));
     
     //==================
     //modified by karen 2004-10-05
     $CoEntity=htmlspecialchars($aprow->CoName);
     if($aprow->UrgentReason) htmlspecialchars($urgent="Yes");
     else $urgent="";
     
     //==================
     //modified by karen 2004-10-05 - add UrgentReason, Co_Entities
     //modified by karen 2006-04-21 - add invamt
     echo "VeriArray[$veritol] = new Array( \"$ref\",\"$name\",\"$reqdate\", \"$currency\", \"$chqamt\", \"$invamt\", \"$vendor\", \"$CoEntity\", \"$urgent\");\n";
      
     $VeriID[]=$id;
     $VeriType[]=$aprow->Type;
     $View_verifile[]=$viewfile;
     //modified by karen 2004-10-14
     $VeriUrgent[]=$urgent;
     $veritol++; 
   } //end while
   
} else if($select=='H'){   //modified by karen 2008-11-13 CR phase 2 #805
   
   // create verified list
   while($hold_row=mysqli_fetch_object($holding_result)){
     $StaffNameEnglish=$hold_row->Name_L.", ".$hold_row->Name_F;
     if($hold_row->Name_N) { $StaffNameEnglish .= ", ".$hold_row->Name_N; }

     $id = $hold_row->ID;
     $ref = $hold_row->CRRefNo;
     $name = $StaffNameEnglish;
     $reqdate = $hold_row->ReqDate;
     
      $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
       LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       WHERE LoginName='$hold_row->Requester'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);   
     $ccy_row=mysqli_fetch_object($ccy_result);
     
     
     if($hold_row->Type=='Cost') {
     	$viewfile="Cost_ShowSubmit.php";
     }
     else{
        $viewfile="ShowSubmit.php";
     }  
     
     if($hold_row->Ccy) $currency = $hold_row->Ccy;
     else $currency = $ccy_row->Ccy;
     
     $chqamt = $hold_row->ChqAmt;
     $chqamt = number_format($chqamt,2);
     $vendor = $hold_row->Vendor;
     
     //modified by karen 2006-04-21
     $invamt = $hold_row->InvoiceAmt;
     $invamt = number_format($invamt,2);
     
     //==================
     //modified by karen 2004-10-05
     $CoEntity=$hold_row->CoName;
     if($hold_row->UrgentReason) $urgent="Yes";
     else $urgent="";
     
     //==================
     //modified by karen 2004-10-05 - add UrgentReason, Co_Entities
     //modified by karen 2006-04-21 - add invamt
     echo "HoldArray[$holdtol] = new Array( \"$ref\",\"$name\",\"$reqdate\", \"$currency\", \"$chqamt\", \"$invamt\", \"$vendor\", \"$CoEntity\", \"$urgent\");\n";
      
     $HoldID[]=$id;
     $HoldType[]=$hold_row->Type;
     $View_holdfile[]=$viewfile;
     //modified by karen 2004-10-14
     $HoldUrgent[]=$urgent;
     $holdtol++; 
	 } //end while
   
}else if($select=='D'){   //modified by karen 2008-11-13 CR phase 2 #805

   // create deny list
   while($denrow=mysqli_fetch_object($den_result)){
     $StaffNameEnglish=$denrow->Name_L.", ".$denrow->Name_F;
     if($denrow->Name_N) { $StaffNameEnglish .= ", ".$denrow->Name_N; }

     $id = $denrow->ID;
     $ref = $denrow->CRRefNo;
     $name = $StaffNameEnglish;
     $reqdate = $denrow->ReqDate;
     
     $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
       LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       WHERE LoginName='$denrow->Requester'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);   
     $ccy_row=mysqli_fetch_object($ccy_result);
     
   if($denrow->Type=='Cost') {
     	$viewfile="Cost_ShowSubmit.php";
     }
     else{
        $viewfile="ShowSubmit.php";
     }  
     
     if($denrow->Ccy) $currency = $denrow->Ccy;
     else $currency = $ccy_row->Ccy;
     
     $chqamt = $denrow->ChqAmt;
     $chqamt = number_format($chqamt,2);
     $vendor = $denrow->Vendor;
     
     //modified by karen 2006-04-21
     $invamt = $denrow->InvoiceAmt;
     $invamt = number_format($invamt,2);
     
     //==================
     //modified by karen 2004-10-05
     $CoEntity=$denrow->CoName;
     if($denrow->UrgentReason) $urgent="Yes";
     else $urgent="";
     
     //==================
    //modified by karen 2004-10-05 - add UrgentReason, Co_Entities
    //modified by karen 2006-04-21 - add $invamt
    echo "DenArray[$dentol] = new Array( \"$ref\",\"$name\",\"$reqdate\", \"$currency\", \"$chqamt\", \"$invamt\", \"$vendor\", \"$CoEntity\", \"$urgent\")\n";
      
     $DenID[]=$id;
     $DenType[]=$denrow->Type;
     $View_denfile[]=$viewfile;
     //modified by karen 2004-10-14
     $DenUrgent[]=$urgent;
     $dentol++; 
   } //end while
   
}//end if-else
?>

function openWindow(file, width, height){       
  temp = "toolbar=no,location=no,directories=no,status=yes,scrollbars=yes,resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
  window.open(file,'',temp);
}

// modified by  harsh  2009 - 07 - 27  task - hold functon in verifier. 

function init(){
   this.document.all['CRAppHead'].style.display = "block";
   this.document.all['CRAppNew'].style.display = "block";
   
   <?php  //modified by karen 2008-11-13 #805 CR phase 2?>
   this.document.all['CRAppVeri'].style.display = "block";
   this.document.all['CRAppDen'].style.display = "block";
   this.document.all['CRAppHold'].style.display = "block";
   
}

function EnableDiv(){
 chk=this.document.FrmCRApp.select.value;
 if (chk=='V'){
   if(<?php  echo $newtol; ?>){
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "block";
     this.document.all['CRAppVeri'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
	 this.document.all['CRAppHold'].style.display = "none";
   }else alert("Sorry, no record in awaiting verification!");
 }
 else if (chk=='W'){
   if(<?php  echo $veritol; ?>){
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "none";
     this.document.all['CRAppVeri'].style.display = "block";
     this.document.all['CRAppDen'].style.display = "none";
	 this.document.all['CRAppHold'].style.display = "none";
   }else alert("Sorry, no verified record!");

 }
 else if (chk=='D'){
   if(<?php  echo $dentol; ?>){
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "none";
     this.document.all['CRAppVeri'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "block";
	 this.document.all['CRAppHold'].style.display = "none";
   }else alert("Sorry, no denied record!");
 } else if (chk=='H'){
   if(<?php  echo $holdtol; ?>){
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "none";
     this.document.all['CRAppVeri'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
	 this.document.all['CRAppHold'].style.display = "block";
   }else alert("Sorry, no hold record!");
 }
}


//-->
</script>

<TITLE>Payment Requisition Application</TITLE>	
</HEAD>
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" 
ALINK="#336699" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" onload="init();">
<form name="FrmCRApp" action="" method="post">
  <p>&nbsp;</p>
  
  <p align="center">
  <a href='CR_index.php'><img src="../../user-off.gif" width="106" height="20" border="0"></a><img src='../../verifier-on.gif' width='107' height='20' border=0><?php 
    $num=0;
    
     //==============================
     //modified by karen 2004-09-20
     if($fin_verifier){
         echo "<a href='Fin_VR_index.php'><img src='../../verifier_fin-off.gif' width='106' height='20' border=0></a>";
         $num++;
     }
     //end - modified by karen 2004-09-20
     //==============================
    
    
    if($approver){
     	 echo "<a href='ApprIndex.php'><img src='../../approver-off.gif' width='107' height='20' border=0></a>";
       $num++;
     }  
     
     //==============================
     //modified by karen 2004-09-20
     if($fin_approver){
         echo "<a href='Fin_ApprIndex.php'><img src='../../approver_fin-off.gif' width='107' height='20' border=0></a>";
         $num++;
     }
     //KIT CHU Added 2011-03-26
         if($Cfo_approver){
         echo "<a href='Cfo_ApprIndex.php'><img src='../../approver_bucfo-off.gif' width='107' height='20' border=0></a>";
         $num++;
        }
		 //KIT CHU Added 2011-03-26
      //Ravi Rai Added 13 Aug 2006
         if($Ceo_approver){
         echo "<a href='Ceo_ApprIndex.php'><img src='../../approver_ceo-off.GIF' width='107' height='20' border=0></a>";
         $num++;
        }
		 //Ravi Rai Added 13 Aug 2006
      if($processor){
         echo "<a href='PCindex.php'><img src='../../hr-off.gif' width='107' height='20' border=0></a>";
         $num++;
        }
     //end - modified by karen 2004-09-20
     //============================== 
     
    //modified by karen 2008-10-03
    if($accountant){
    	echo "<a href='All_User_CR.php'><img src='../../all_user_off.gif' border=0></a>";
	//echo "<a href='AccntIndex.php'><img src='../../acc-off.gif' width='107' height='20' border=0></a>";
       	$num++;
     }  

     $length=475-107*$num;
     echo "<img src='../../right.gif' width='".$length."' height='20'></p>";


  ?>
  
  <table width="700" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td valign="absmiddle" width="200"> 
      <?php  //modified by karen 2008-11-13 CR phase 2 #805 remove onChange="EnableDiv()";
	  
	  // modified by  harsh  2009 - 07 - 27  task - hold functon in verifier. 
	  ?>
        <select name="select">
          <option value="%"> - Select Status -</option>
          <?php  //modified by karen 2008-11-13 CR phase 2 #805 add selected code ?>
          <option value="V" <?php  if($select=='V') echo "selected"; ?>>Verify Request</option>
          <option value="W" <?php  if($select=='W') echo "selected"; ?>>Verified</option>
          <option value="D" <?php  if($select=='D') echo "selected"; ?>>Denied</option>
		   <option value="H" <?php  if($select=='H') echo "selected"; ?>>On Hold</option>
        </select>
        <?php  //modified by karen 2008-11-13 #805 CR phase 2?>
        <input type=submit value="Go">
      </td>
      <td valign="absmiddle">&nbsp; 
       
      </td>
    </tr>
  </table>
  <table width="900" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr>
      <td> 
        <p><br>
          
          <div id="CRAppHead" style="display:none;">
          <?php 
         //modified by karen 2008-11-13 #805 CR phase 2
          
     /*       if($dento1){
              echo "<b>The following Payment Requisition Application(s) are waiting for your verification.</b></p>";
            }else{
              echo "<b>No Payment Requisition Application(s) are waiting for your verification.</b></p>";
            } 
       */  
          ?>
		 <?php  // echo $ccnn; ?>
          </div>
          
          <div id="CRAppNew" style="display:none;">
          <?php   
          if($select=='V'){ //modified by karen 2008-11-13 #805 CR phase 2
            
            if($newtol){
              echo "<b>The following Payment Requisition Application(s) are waiting for your verification.</b></p>";
         
              echo "<p></p>Form Status : awaiting verification<br>";
              echo "<table width='100%' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='100'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>"; 
              echo "<div align='center'>Requester</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency </div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21 - add Invoice Amount
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Invoice Amount</div>";
              echo "</td>";
              
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
			  echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";
              
               //==============================
              //modified by karen 2004-10-05
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Company</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Urgent Case</div>";
              echo "</td>";
              //==============================
              
              echo "<td class='THeader' width='50'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$newtol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
                
    	        //modified by karen 2004-10-05
    	        for($j=0;$j<9;$j++){
    	          echo "<td height='20'>";
    	          
				  
				  $sql_due = "Select DueDate from tblChqReq where ID   =  '$NewID[$i]' ";
 
   $result=mysqli_query($insightDBLink,$sql_due);
   
   $row=mysqli_fetch_object($result);
   $CR_DueDate=$row->DueDate;
  //echo $PR_DueDate." ".$now;
  
   $start = strtotime($CR_DueDate); 
   $end = strtotime($now); 
   $CR_due = ''; 
   if ($start-$end > 0)   
    $CR_due = '';  else   $CR_due = 'yes';
  //echo $CR_DueDate." ".$now." ".$CR_due ;
				  
				  
				 if($NewUrgent[$i]=='Yes' || $CR_due == 'yes') echo "<font color='red'>"; 
				  
				  
				  
				 // if($NewUrgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'><script>";
    	         
				 
				 // echo "document.write(NewArray[$i][$j]);";
				 //task 12056
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$NewID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				if ($vip_count > 0) {
								 
				 if ($j == 6) {
					 
				 echo "document.write(NewArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "document.write(NewArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 6) {
				 echo "document.write(NewArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "document.write(NewArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056        

    	          
				  
				  echo "</script></div>";
    	          if($NewUrgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        
    	        if($NewType[$i]=='Cost_R')
    	        		//modified by karen 2004-10-08
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_ShowSubmit.php?ID=$NewID[$i]&Act=view&Veri=1&New=1',800,550)\">View</a></td>";
    	        else
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$View_newfile[$i]?ID=$NewID[$i]&Action=new&Veri=1',800,550)\">View</a></td>";
    	        echo "</TR>";
              }
              echo "</table>";	
              
            //modified by karen 2008-11-13 CR phase 2 #805
            }else{
                echo "<b>No Payment Requisition Application(s) are waiting for your verification.</b></p>";
            }//end if-else end of new checking
          
          }//end if  //modified by karen 2008-11-13 #805 CR phase 2
          ?>
          </div>  



		   <div id="CRAppHold" style="display:none;">
          <?php   
		  // modified by  harsh  2009 - 07 - 27  task - hold functon in verifier. 
          if($select=='H'){ //modified by karen 2008-11-13 #805 CR phase 2
            

 if($holdtol){
              echo "<p></p>Form Status : hold<br>";
              echo "<table width='100%' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='100'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>"; 
              echo "<div align='center'>Requester</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency </div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Invoice Amount</div>";
              echo "</td>";
              
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
			  
			  echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";
              //==============================
              //modified by karen 2004-10-05
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Company</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Urgent Case</div>";
              echo "</td>";
              //==============================
              echo "<td class='THeader' width='50'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$holdtol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
                
                //modified by karen 2004-10-05
    	        for($j=0;$j<9;$j++){
    	          echo "<td height='20'>";
    	          
				   $sql_due = "Select DueDate from tblChqReq where ID   =  '$HoldID[$i]' ";
 
   $result=mysqli_query($insightDBLink,$sql_due);
   
   $row=mysqli_fetch_object($result);
   $CR_DueDate=$row->DueDate;
  //echo $PR_DueDate." ".$now;
  
   $start = strtotime($CR_DueDate); 
   $end = strtotime($now); 
   $CR_due = ''; 
   if ($start-$end > 0)   
    $CR_due = '';  else   $CR_due = 'yes';
  //echo $CR_DueDate." ".$now." ".$CR_due ;
				  
				  
				 //if($HoldUrgent[$i]=='Yes' || $CR_due == 'yes') echo "<font color='red'>";
				  if($HoldUrgent[$i]=='Yes' ) echo "<font color='red'>";
				  
				  
				 // if($HoldUrgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'><script>";
    	         
				 // echo "document.write(HoldArray[$i][$j]);";
				 
				 //task 12056
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$HoldID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				if ($vip_count > 0) {
								 
				 if ($j == 6) {
					 
				 echo "document.write(HoldArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "document.write(HoldArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 6) {
				 echo "document.write(HoldArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "document.write(HoldArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    

    	          
				  
				  echo "</script></div>";
    	          if($HoldUrgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        
    	        if($HoldType[$i]=='Cost_R')
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_ShowSubmit.php?ID=$HoldID[$i]&Act=view&Veri=1',800,550)\">View</a></td>";
    	        else
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$View_holdfile[$i]?ID=$HoldID[$i]&Action=hold&Veri=1',800,550)\">View</a></td>";
    	        echo "</TR>";
              }
             
              echo "</table>";
            }else{
       	         echo "<b>No Payment Requisition Application(s) are hold.</b></p>";
            }//end if // end of denied checking
            
          //modified by karen 2008-11-13 #805 CR phase 2
          

            }//end if  //modified by karen 2008-11-13 #805 CR phase 2
          ?>
          </div>  
         
          
          <div id="CRAppVeri" style="display:none;">
          <?php   
          if($select=='W'){ //modified by karen 2008-11-13 #805 CR phase 2
    
            if($veritol){
              echo "<p></p>Form Status : verified<br>";
              echo "<table width='100%' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='100'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>"; 
              echo "<div align='center'>Requester</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency </div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Invoice Amount</div>";
              echo "</td>";
              
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
			  
			  echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";
              //==============================
              //modified by karen 2004-10-05
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Company</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Urgent Case</div>";
              echo "</td>";
              //==============================
              echo "<td class='THeader' width='50'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$veritol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
    	        
    	        //modified by karen 2004-10-05
    	        for($j=0;$j<9;$j++){
    	          echo "<td height='20'>";
    	          
				   $sql_due = "Select DueDate from tblChqReq where ID   =  '$VeriID[$i]' ";
 
   $result=mysqli_query($insightDBLink,$sql_due);
   
   $row=mysqli_fetch_object($result);
   $CR_DueDate=$row->DueDate;
  //echo $PR_DueDate." ".$now;
  
   $start = strtotime($CR_DueDate); 
   $end = strtotime($now); 
   $CR_due = ''; 
   if ($start-$end > 0)   
    $CR_due = '';  else   $CR_due = 'yes';
  //echo $CR_DueDate." ".$now." ".$CR_due ;
				  
				  
				 if($VeriUrgent[$i]=='Yes' || $CR_due == 'yes') echo "<font color='red'>";
				  
				  //if($VeriUrgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'><script>";
    	          
				  //echo "document.write(VeriArray[$i][$j]);";
				  
				  //task 12056
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$VeriID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				 if ($vip_count > 0) {
								 
				 if ($j == 6) {
					 
				 echo "document.write(VeriArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "document.write(VeriArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 6) {
				 echo "document.write(VeriArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "document.write(VeriArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    

    	         
				 
				  echo "</script></div>";
    	          if($VeriUrgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        
    	        if($VeriType[$i]=='Cost_R')
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_ShowSubmit.php?ID=$VeriID[$i]&Act=view&Veri=1',800,550)\">View</a></td>";
    	        else
    	        		//modified by karen 2004-09-23
    	        		//echo "<td height='20'><a href=\"javascript:openWindow('$View_verifile[$i]?ID=$VeriID[$i]&Action=new&Veri=1',800,550)\">View</a></td>";
				echo "<td height='20'><a href=\"javascript:openWindow('$View_verifile[$i]?ID=$VeriID[$i]&Action=view&Veri=1',800,550)\">View</a></td>";
    	        echo "</TR>";
              }
              echo "</table>";
            }else{
       	         echo "<b>No Payment Requisition Application(s) are verified.</b></p>";
            }//end if  // end of approved checking
          
          //modified by karen 2008-11-13 #805 CR phase 2
          }
          ?> 
          </div>
          
          <div id="CRAppDen" style="display:none;">
          <?php   
          if($select=='D'){ //modified by karen 2008-11-13 #805 CR phase 2
    
            if($dentol){
              echo "<p></p>Form Status : denied<br>";
              echo "<table width='100%' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='100'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>"; 
              echo "<div align='center'>Requester</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency </div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Invoice Amount</div>";
              echo "</td>";
              
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
			  
			  echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";
              //==============================
              //modified by karen 2004-10-05
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Company</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Urgent Case</div>";
              echo "</td>";
              //==============================
              echo "<td class='THeader' width='50'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$dentol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
                
                //modified by karen 2004-10-05
    	        for($j=0;$j<9;$j++){
    	          echo "<td height='20'>";
    	         
				  $sql_due = "Select DueDate from tblChqReq where ID   =  '$DenID[$i]' ";
 
   $result=mysqli_query($insightDBLink,$sql_due);
   
   $row=mysqli_fetch_object($result);
   $CR_DueDate=$row->DueDate;
  //echo $PR_DueDate." ".$now;
  
   $start = strtotime($CR_DueDate); 
   $end = strtotime($now); 
   $CR_due = ''; 
   if ($start-$end > 0)   
    $CR_due = '';  else   $CR_due = 'yes';
  //echo $CR_DueDate." ".$now." ".$CR_due ;
				  
				  
				// if($DenUrgent[$i]=='Yes' || $CR_due == 'yes') echo "<font color='red'>";
				
				 if($DenUrgent[$i]=='Yes' ) echo "<font color='red'>";
				 
				 
				  //if($DenUrgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'><script>";
    	         
				 // echo "document.write(DenArray[$i][$j]);";
				 
				 //task 12056
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$DenID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 if ($vip_count > 0) {
								 
				 if ($j == 6) {
					 
				 echo "document.write(DenArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "document.write(DenArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 6) {
				 echo "document.write(DenArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "document.write(DenArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    

    	         
				 
				  echo "</script></div>";
    	          if($DenUrgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        
    	        if($DenType[$i]=='Cost_R')
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_ShowSubmit.php?ID=$DenID[$i]&Act=view&Veri=1',800,550)\">View</a></td>";
    	        else
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$View_denfile[$i]?ID=$DenID[$i]&Action=view&Veri=1',800,550)\">View</a></td>";
    	        echo "</TR>";
              }
             
              echo "</table>";
            }else{
       	         echo "<b>No Payment Requisition Application(s) are denied.</b></p>";
            }//end if // end of denied checking
            
          //modified by karen 2008-11-13 #805 CR phase 2
          } ?> 
          </div>
         
      </td>
    </tr>
  </table>
</form>
</BODY>
</HTML>

