<?php 
 $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
  
$select = _request_function('select');
$match = _request_function('match');
$accountant = _request_function('accountant');
$Ceo_approver = _request_function('Ceo_approver');
$Cfo_approver = _request_function('Cfo_approver');
$fin_approver = _request_function('fin_approver');
$fin_verifier = _request_function('fin_verifier');
$processor = _request_function('processor');
$verifier = _request_function('verifier');

	
  // get approver username
  $SQL="SELECT LoginName
  FROM tblStaffGps
  WHERE GroupID= 'CR' ";
  $result=mysqli_query($insightDBLink,$SQL);
  
  while($aprow=mysqli_fetch_object($result)){
    if($PHP_AUTH_USER==$aprow->LoginName)
      $match=1;
  }
  
  if($match!=1){
    echo "<img src='".$insight_root."/error-icon.gif' align='absmiddle'><font color='red' face='arial'>You do not have the right to access!!</font>";
    exit();
  }
  
  // check if requester is processor 
  $SQL="SELECT LoginName, GroupID
    FROM tblStaffGps
    WHERE GroupID='PCR' AND LoginName='$PHP_AUTH_USER'";
  $result=mysqli_query($insightDBLink,$SQL);
  if(mysqli_fetch_row($result)){
    $processor=1;
  }
  // check if requester is processor 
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
    WHERE (GroupID='CRVF' OR GroupID='CRF' OR GroupID='CRV' OR GroupID='PRCFO' OR GroupID='PRCA') AND LoginName='$PHP_AUTH_USER'";
    
    $result=mysqli_query($insightDBLink,$SQL);
    while($aprow=mysqli_fetch_object($result)){
    	if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CRVF'){
      		$fin_verifier=1;
    	}else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CRF'){
      		$fin_approver=1;
			//KIT CHU Added for CFO Approver
		}else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='PRCFO'){
      		$Cfo_approver=1;
			//KIT CHU Added for CFO Approver
			//RAVI RAI Added for CEO Approver
		}else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='PRCA'){
      		$Ceo_approver=1;
			//RAVI RAI Added for CEO Approver
      	}else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CRV'){
      		$verifier=1;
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
var ApprArray = new Array();
var DenArray = new Array();
var HoldArray = new Array();

var SuperArray = "<td class = 'style1' align='center'> VIP</td>";

var SuperArray1 = "<td > </td>";


<?php 

//=======================================
//modified by karen 2004-10-05 - add UrgentReason, Co_Entities
// get refno, creator, req date, no of day, leave type and status from db

//modified by karen 2008-11-15 CR phase 2 #805 - add if-else condition
if($select=='W'){

//modified by karen 2006-04-21 - add invoice amt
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
    WHERE (Approver1='$PHP_AUTH_USER' OR Approver2='$PHP_AUTH_USER' OR Approver3='$PHP_AUTH_USER' )
    AND FormStatus='W'
    ORDER by ReqDate DESC";

  $new_result=mysqli_query($insightDBLink,$SQL); 

//modified by karen 2008-11-15 CR phase 2 #805 - add if-else condition
}else if($select=='D'){
  
  //modified by karen 2006-04-21 - add invoice amt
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
    WHERE (Approver1='$PHP_AUTH_USER' OR Approver2='$PHP_AUTH_USER' OR Approver3='$PHP_AUTH_USER' )
    AND FormStatus='D'
    ORDER by ReqDate DESC";
  $den_result=mysqli_query($insightDBLink,$SQL); 

//modified by karen 2008-11-15 CR phase 2 #805 - add if-else condition
}else if($select=='H'){
  
   //modified by karen 2006-04-21 - add invoice amt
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
    WHERE (Approver1='$PHP_AUTH_USER' OR Approver2='$PHP_AUTH_USER' OR Approver3='$PHP_AUTH_USER' )
    AND FormStatus='H'
    ORDER by ReqDate DESC";
  $hold_result=mysqli_query($insightDBLink,$SQL); 
  
//modified by karen 2008-11-15 CR phase 2 #805 - add if-else condition
}else if($select=='A'){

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
    WHERE ((Approver1='$PHP_AUTH_USER' AND Status1='A') OR 
    	   (Approver2='$PHP_AUTH_USER' AND Status2='A') OR 
    	   (Approver3='$PHP_AUTH_USER' AND Status3='A') )    
    ORDER by ReqDate DESC";  
  //=====================================================
  $appr_result=mysqli_query($insightDBLink,$SQL);
  
}//end if-else    //modified by karen 2008-11-15 CR phase 2 #805 - add if-else condition

  
  $newtol=0;
  $apprtol=0;
  $dentol=0;
  $holdtol=0;
  
  
//modified by karen 2008-11-15 CR phase 2 #805 - add if-else condition
if($select=='W'){
  
  // create new list
  while($row=mysqli_fetch_object($new_result)){
     $StaffNameEnglish=$row->Name_L.", ".$row->Name_F;
     if($row->Name_N) { $StaffNameEnglish .= ", ".$row->Name_N; }
     
     $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
       LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       WHERE LoginName='$row->Requester'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);   
     $ccy_row=mysqli_fetch_object($ccy_result);
     
     $id = $row->ID;
     $ref = $row->CRRefNo;
     $name = $StaffNameEnglish;
     $reqdate = $row->ReqDate;
     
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
     
     
     //modified by karen 2004-08-26
     $vendor = str_replace('"', '\"', $vendor);
     
     //modified by karen 2006-04-21
     $invamt = $row->InvoiceAmt;
     $invamt = number_format($invamt,2);
     
     //==================
     //modified by karen 2004-10-05
     $CoEntity=$row->CoName;
     if($row->UrgentReason) $urgent="Yes";
     else $urgent="";
     //==================
     
     $approver1 = $row->Approver1;
     $status1 = $row->Status1;
     $approver2 = $row->Approver2;
     $status2 = $row->Status2;
     $approver3 = $row->Approver3;
     $status3 = $row->Status3;
     
     if(($approver1==$PHP_AUTH_USER && $status1=='W')||
        ($approver2==$PHP_AUTH_USER && $status2=='W')||
        ($approver3==$PHP_AUTH_USER && $status3=='W')){
       
       //modified by karen 2004-10-05 - add UrgentReason, Co_Entities
       //modified by karen 2006-04-21 - add $invamt
       echo "NewArray[$newtol] = new Array( \"$ref\",\"$name\",\"$reqdate\", \"$currency\", \"$chqamt\", \"$invamt\", \"$vendor\", \"$CoEntity\", \"$urgent\")\n";
       $NewID[]=$id;
       $NewType[]=$row->Type;
       $View_newfile[]=$viewfile;
       //modified by karen 2004-10-14
       $NewUrgent[]=$urgent;
       $newtol++; 
     }
     
   } //end while

//modified by karen 2008-11-15 CR phase 2 #805 - add if-else condition
}else if($select=='A'){
   
   // create approve list
   while($row=mysqli_fetch_object($appr_result)){
     $StaffNameEnglish=$row->Name_L.", ".$row->Name_F;
     if($row->Name_N) { $StaffNameEnglish .= ", ".$row->Name_N; }
     
     $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
       LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       WHERE LoginName='$row->Requester'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);   
     $ccy_row=mysqli_fetch_object($ccy_result);
     
     $id = $row->ID;
     $ref = $row->CRRefNo;
     $name = $StaffNameEnglish;
     $reqdate = $row->ReqDate;
     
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
     
     $approver1 = $row->Approver1;
     $status1 = $row->Status1;
     $approver2 = $row->Approver2;
     $status2 = $row->Status2;
     $approver3 = $row->Approver3;
     $status3 = $row->Status3;
     
     if(($approver1==$PHP_AUTH_USER && $status1=='A')||
        ($approver2==$PHP_AUTH_USER && $status2=='A')||
        ($approver3==$PHP_AUTH_USER && $status3=='A')){
      //modified by karen 2004-10-05 - add UrgentReason, Co_Entities
      //modified by karen 2006-04-21 - add $invamt
       echo "ApprArray[$apprtol] = new Array( \"$ref\",\"$name\",\"$reqdate\", \"$currency\", \"$chqamt\", \"$invamt\", \"$vendor\", \"$CoEntity\", \"$urgent\")\n";
       $ApprID[]=$id;
       $ApprType[]=$row->Type;
       $View_apprfile[]=$viewfile;
       //modified by karen 2004-10-14
       $ApprUrgent[]=$urgent;
       $apprtol++; 
     }
   } //end while

//modified by karen 2008-11-15 CR phase 2 #805 - add if-else condition
}else if($select=='D'){
   
   // create deny list
   while($row=mysqli_fetch_object($den_result)){
     $StaffNameEnglish=$row->Name_L.", ".$row->Name_F;
     if($row->Name_N) { $StaffNameEnglish .= ", ".$row->Name_N; }
     
     
     $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
       LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       WHERE LoginName='$row->Requester'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);   
     $ccy_row=mysqli_fetch_object($ccy_result);
     
     $id = $row->ID;
     $ref = $row->CRRefNo;
     $name = $StaffNameEnglish;
     $reqdate = $row->ReqDate;
     
     if($row->Ccy) $currency = $row->Ccy;
     else $currency = $ccy_row->Ccy;
     
     if($row->Type=='Cost') {
     	$viewfile="Cost_ShowSubmit.php";
     }
     else{
        $viewfile="ShowSubmit.php";
     }
     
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
     
     $approver1 = $row->Approver1;
     $status1 = $row->Status1;
     $approver2 = $row->Approver2;
     $status2 = $row->Status2;
     $approver3 = $row->Approver3;
     $status3 = $row->Status3;
     
     if(($approver1==$PHP_AUTH_USER && $status1=='D')||
        ($approver2==$PHP_AUTH_USER && $status2=='D')||
        ($approver3==$PHP_AUTH_USER && $status3=='D')){
       
       //modified by karen 2004-10-05 - add UrgentReason, Co_Entities
       //modified by karen 2006-04-21 add $invamt
       echo "DenArray[$dentol] = new Array( \"$ref\",\"$name\",\"$reqdate\", \"$currency\", \"$chqamt\", \"$invamt\", \"$vendor\", \"$CoEntity\", \"$urgent\")\n";
       $DenID[]=$id;
       $DenType[]=$row->Type;
       $View_denfile[]=$viewfile;
       //modified by karen 2004-10-14
       $DenUrgent[]=$urgent;
       $dentol++; 
     }
   } //end while

//modified by karen 2008-11-15 CR phase 2 #805 - add if-else condition
}else if($select=='H'){
   
   // create hold list
   while($row=mysqli_fetch_object($hold_result)){
     $StaffNameEnglish=$row->Name_L.", ".$row->Name_F;
     if($row->Name_N) { $StaffNameEnglish .= ", ".$row->Name_N; }
     
     
     $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
       LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       WHERE LoginName='$row->Requester'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);   
     $ccy_row=mysqli_fetch_object($ccy_result);
     
     $id = $row->ID;
     $ref = $row->CRRefNo;
     $name = $StaffNameEnglish;
     $reqdate = $row->ReqDate;
     
     if($row->Ccy) $currency = $row->Ccy;
     else $currency = $ccy_row->Ccy;
     
     if($row->Type=='Cost') {
     	$viewfile="Cost_ShowSubmit.php";
     }
     else{
        $viewfile="ShowSubmit.php";
     }
     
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
     
     $approver1 = $row->Approver1;
     $status1 = $row->Status1;
     $approver2 = $row->Approver2;
     $status2 = $row->Status2;
     $approver3 = $row->Approver3;
     $status3 = $row->Status3;
     
     if(($approver1==$PHP_AUTH_USER && $status1=='H')||
        ($approver2==$PHP_AUTH_USER && $status2=='H')||
        ($approver3==$PHP_AUTH_USER && $status3=='H')){
       
       //modified by karen 2004-10-05 - add UrgentReason, Co_Entities
       //modified by karen 2006-04-21 add $invamt
       echo "HoldArray[$holdtol] = new Array( \"$ref\",\"$name\",\"$reqdate\", \"$currency\", \"$chqamt\", \"$invamt\", \"$vendor\", \"$CoEntity\", \"$urgent\")\n";
       $HoldID[]=$id;
       $HoldType[]=$row->Type;
       $View_holdfile[]=$viewfile;
       //modified by karen 2004-10-14
       $HoldUrgent[]=$urgent;
       $holdtol++; 
     }
   } //end while

//modified by karen 2008-11-15 CR phase 2 #805 - add if-else condition
}//end if-else

   

?>

function openWindow(file, width, height){       
  temp = "toolbar=no,location=no,directories=no,status=yes,scrollbars=yes,resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
  window.open(file,'',temp);
}


function init(){
   this.document.all['CRAppHead'].style.display = "block";
   this.document.all['CRAppNew'].style.display = "block";

   <?php  //modified by karen 2008-11-13 #805 CR phase 2?>   
   this.document.all['CRAppAppr'].style.display = "block";
   this.document.all['CRAppDen'].style.display = "block";
   this.document.all['CRAppHold'].style.display = "block";

}

function EnableDiv(){
 chk=this.document.FrmCRApp.select.value;
 if (chk=='W'){
   if(<?php  echo $newtol; ?>){
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "block";
     this.document.all['CRAppAppr'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppHold'].style.display = "none";
   }else alert("Sorry, no record in awaiting approval!");
 }
 else if (chk=='A'){
   if(<?php  echo $apprtol; ?>){
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "none";
     this.document.all['CRAppAppr'].style.display = "block";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppHold'].style.display = "none";
   }else alert("Sorry, no approved record!");
 }
 else if (chk=='D'){
   if(<?php  echo $dentol; ?>){
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "none";
     this.document.all['CRAppAppr'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "block";
     this.document.all['CRAppHold'].style.display = "none";
   }else alert("Sorry, no denied record!");
 }
 else if (chk=='H'){
   if(<?php  echo $holdtol; ?>){
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "none";
     this.document.all['CRAppAppr'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppHold'].style.display = "block";
   }else alert("Sorry, no on hold record!");
 }
}


//-->
</script>

<TITLE>Payment Requisition Application</TITLE>	
</HEAD>
	
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" 
ALINK="#336699" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" onLoad="init()">
<form name="FrmCRApp" action="" method="post">
  <p>&nbsp;</p>
  
  <p align="center">
  <a href='CR_index.php'><img src="../../user-off.gif" width="106" height="20" border="0"></a><?php 
    $num=0;
     
     //==============================
     //modified by karen 2004-09-20
     if($verifier){
         echo "<a href='VR_index.php'><img src='../../verifier-off.gif' width='106' height='20' border=0></a>";
         $num++;
     }
     
     if($fin_verifier){
         echo "<a href='Fin_VR_index.php'><img src='../../verifier_fin-off.gif' width='106' height='20' border=0></a>";
         $num++;
     }
     //end - modified by karen 2004-09-20
     //==============================
   ?><img src='../../approver-on.gif' width='107' height='20' border=0><?php 
    //==============================
    //modified by karen 2004-09-20
    if($fin_approver){
         echo "<a href='Fin_ApprIndex.php'><img src='../../approver_fin-off.gif' width='107' height='20' border=0></a>";
         $num++;
    }
    //==============================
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
       
    if($accountant){
       //modified by karen 2008-10-03
       echo "<a href='All_User_CR.php'><img src='../../all_user_off.gif' border=0></a>";
	
       //echo "<a href='Rept_index.php'><img src='../../acc-off.gif' width='107' height='20' border=0></a>";
       $num++;
     }  
     $length=475-107*$num;
     echo "<img src='../../right.gif' width='".$length."' height='20'></p>";
  ?>
  
  <table width="900" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td valign="absmiddle" width="180"> 
        <?php  //modified by karen 2008-11-13 #805 CR phase 2 - remove  onChange="EnableDiv()" ?>
        <select name="select">
          <option value="%"> - Select Status -</option>
          <?php  //modified by karen 2008-11-13 #805 CR phase 2 - add select logic ?>
          <option value="W" <?php  if($select=='W') echo "selected"; ?> >Approve Request</option>
          <option value="A" <?php  if($select=='A') echo "selected"; ?> >Approved</option>
          <option value="D" <?php  if($select=='D') echo "selected"; ?> >Denied</option>
          <option value="H" <?php  if($select=='H') echo "selected"; ?> >On hold</option>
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
        /*
           if($newtol){
              echo "<b>The following Payment Requisition Application(s) are waiting for your approval.</b></p>";
            }else{
              echo "<b>No Payment Requisition Application(s) are waiting for your approval.</b></p>";
            } 
        */
          ?>
          </div>
          
          <div id="CRAppNew" style="display:none;">
          <?php   
          if($select=='W'){ //modified by karen 2008-11-13 #805 CR phase 2
        
            if($newtol){
              echo "<p></p>Form Status : awaiting approval<br>";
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
    	          if($NewUrgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'><script>";
    	        
				 // echo "document.write(NewArray[$i][$j]);";
				 
				 //task 12689
  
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
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_ShowSubmit.php?ID=$NewID[$i]&Act=view',800,550)\">View</a></td>";
    	        else
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$View_newfile[$i]?ID=$NewID[$i]&Action=new',800,550)\">View</a></td>";
    	        echo "</TR>";
              }
              echo "</table>";
            //modified by karen 2008-11-13 CR phase 2 #805
            }else{
                echo "<b>No Payment Requisition Application(s) are waiting for your approval.</b></p>";
            }//end if-else end of new checking
          
          }//end if
          ?>
          </div>  
          
          <div id="CRAppAppr" style="display:none;">
          <?php   
          if($select=='A'){ //modified by karen 2008-11-13 #805 CR phase 2
            if($apprtol){
              echo "<p></p>Form Status : approved<br>";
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
          
              for($i=0;$i<$apprtol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
                 //modified by karen 2004-10-05
    	        for($j=0;$j<9;$j++){
    	          echo "<td height='20'>";
    	          if($ApprUrgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'><script>";
    	         
				  //echo "document.write(ApprArray[$i][$j]);";
				  
				  //task 12689
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$ApprID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				 if ($vip_count > 0) {
								 
				 if ($j == 6) {
					 
				 echo "document.write(ApprArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "document.write(ApprArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 6) {
				 echo "document.write(ApprArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "document.write(ApprArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    

    	         
				 
				  echo "</script></div>";
    	          if($ApprUrgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        
		   if($ApprType[$i]=='Cost_R')
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_ShowSubmit.php?ID=$ApprID[$i]&Act=view',800,550)\">View</a>";
    	        else
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$View_apprfile[$i]?ID=$ApprID[$i]&Action=appr',800,550)\">View</a>";
    	        echo "</TR>";
              }
              echo "</table>";
            
            //modified by karen 2008-11-13 CR phase 2 #805
            }else{
                echo "<b>No Payment Requisition Application(s) are approved.</b></p>";
            }//end if-else end of new checking
         
          }//end if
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
    	          if($DenUrgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'><script>";
    	          
				  //echo "document.write(DenArray[$i][$j]);";
				  
				   //task 12689
  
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
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_ShowSubmit.php?ID=$DenID[$i]&Act=view',800,550)\">View</a>";
    	        else
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$View_denfile[$i]?ID=$DenID[$i]&Action=den',800,550)\">View</a>";
    	        echo "</TR>";
              }
              echo "</table>";
            
            //modified by karen 2008-11-13 CR phase 2 #805
            }else{
                echo "<b>No Payment Requisition Application(s) are denied.</b></p>";
            }//end if-else end of new checking
         
          }
          ?> 
          </div>
          
          <div id="CRAppHold" style="display:none;">
          <?php   
          if($select=='H'){ //modified by karen 2008-11-13 #805 CR phase 2
        
            if($holdtol){
              echo "<p></p>Form Status : on hold<br>";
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
    	          if($HoldUrgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'><script>";
    	          
				  
				 // echo "document.write(HoldArray[$i][$j]);";
				 
				 //task 12689
  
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
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_ShowSubmit.php?ID=$HoldID[$i]&Act=view',800,550)\">View</a>";
    	        else
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$View_holdfile[$i]?ID=$HoldID[$i]&Action=hold',800,550)\">View</a>";
    	        echo "</TR>";
              }
              echo "</table>";
            
            //modified by karen 2008-11-13 CR phase 2 #805
            }else{
                echo "<b>No Payment Requisition Application(s) are on hold.</b></p>";
            }//end if-else end of new checking
         
          }//end if
          ?> 
          </div>
         
      </td>
    </tr>
  </table>
</form>
</BODY>
</HTML>

