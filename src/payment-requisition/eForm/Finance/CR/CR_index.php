<?php 
$ModKey="EFM";

  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
  
$mystatus = _request_function('mystatus');
$approver = _request_function('approver');
$processer = _request_function('processer');
$verifier = _request_function('verifier');
$fin_verifier = _request_function('fin_verifier');
$Cfo_approver = _request_function('Cfo_approver');
$Ceo_approver = _request_function('Ceo_approver');
$fin_approver = _request_function('fin_approver');
$accountant = _request_function('accountant');
$ravisql = _request_function('ravisql');

  $now=date("Y-m-d ");
  
 	
  // check if requester is approver or processor
  
  //==============================
  //modified by karen 2004-09-20
  $SQL="SELECT LoginName, GroupID
    FROM tblStaffGps
    WHERE GroupID= 'CR' OR GroupID='PCR' OR GroupID='CRV' OR GroupID='FIN' OR GroupID='CRVF' OR 
    GroupID='CRF' OR GroupID='PRCFO' OR GroupID='PRCA' OR GroupID='ACR'";
  //==========RAVI RAI ADDED CNCA for CEO APPROVER====================
  
  /*
  $SQL="SELECT LoginName, GroupID
    FROM tblStaffGps
    WHERE GroupID= 'CR' OR GroupID='PCR' OR GroupID='FIN'";
  */
  
  $result=mysqli_query($insightDBLink,$SQL);
  while($aprow=mysqli_fetch_object($result)){
    if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CR'){
      $approver=1;
    }else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='PCR'){
      $processer=1;
    
    //modified by karen 2004-07-12    
    }else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CRV'){
      $verifier=1;
    //end modified by karen 2004-07-12
    
    //==============================
    //modified by karen 2004-09-20
    }else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CRVF'){
      $fin_verifier=1;
	  //KIT HCU Added for CFO Approver
     }else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='PRCFO'){
      $Cfo_approver=1;
		//KIT CHU Added for CFO Approver
	  //RAVI RAI Added for CEO Approver
     }else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='PRCA'){
      $Ceo_approver=1;
		//RAVI RAI Added for CEO Approver
    }else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CRF'){
      $fin_approver=1;
    //==============================
    
    }else if($PHP_AUTH_USER==$aprow->LoginName && ($aprow->GroupID=='FIN' || $aprow->GroupID=='ACR') ){
      $accountant=1;
    }
  }
  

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
var SaveArray = new Array();

<?php  //modified by karen 2004-07-12 ?>
var VeriArray = new Array();
<?php  //end - modified by karen 2004-07-12 ?>

<?php  //modified by karen 2004-09-20 ?>
var Fin_VeriArray = new Array();
var Fin_WaitArray = new Array();
var Cfo_WaitArray= new Array();//Added KIT CHU 2011-03-26
var Ceo_WaitArray= new Array();//Added Ravi Rai 18 Aug 2006
<?php  //end - modified by karen 2004-09-20 ?>

var WaitArray = new Array();
var ApprArray = new Array();

<?php  //modified by karen 2008-11-13 #805 add PreProcArray ?>
var PreProcArray = new Array();

var ProcArray = new Array();
var DenArray = new Array();
var CanArray = new Array();
var HoldArray = new Array();

var SuperArray = "<td class = 'style1' align='center'> VIP</td>";

var SuperArray1 = "<td > </td>";
<?php 
// get requester's currency
  $SQL="SELECT tblCountry.Currency FROM tblStaffInfo 
    LEFT JOIN tblCountry ON OfficeLocation=tblCountry.ID
    WHERE LoginName='$PHP_AUTH_USER'";
  $result=mysqli_query($insightDBLink,$SQL); 
  $row=mysqli_fetch_object($result);
  $Local_ccy=$row->Currency;
  
 
//=========================================
//modified by karen 2004-10-05
// get ID, CRRefNo, ReqDate, Ccy, ChqAmt, formstatus from db
/*
  $SQL="SELECT tblChqReq.ID, CRRefNo, ReqDate, Ccy, ChqAmt, Vendor, FormStatus,
    tblChqReq.Type, tblVendor.CoName AS SupplierCo 
    FROM tblChqReq
    LEFT JOIN tblVendor ON tblChqReq.Vendor=tblVendor.ID
    WHERE Requester='$PHP_AUTH_USER'
    ORDER by ReqDate DESC";
*/
//Modified by Ravi 09-11-05
if ($mystatus!=='') 
	//$mystatus='S';

{
	
  //modified by karen 2006-04-21 - get invoice amount as well	
  $SQL="SELECT tblChqReq.ID, CRRefNo, ReqDate, Ccy, ChqAmt, Vendor, FormStatus, InvoiceAmt,
    tblChqReq.Type, tblVendor.CoName AS SupplierCo,
    UrgentReason, tblCo_Entities.CoName
    FROM tblChqReq
    LEFT JOIN tblVendor ON tblChqReq.Vendor=tblVendor.ID
    LEFT JOIN tblCo_Entities ON tblCo_Entities.CoCode=tblChqReq.CoEntity
    WHERE Requester='$PHP_AUTH_USER' and FormStatus='$mystatus'
    ORDER by ID DESC";
    
//$ravisql=$SQL;	
  $result=mysqli_query($insightDBLink,$SQL); 
}////Modified by Ravi 09-11-05
  $savetol=0;
  $waittol=0;
  $apprtol=0;
  
  //modified by karen 2008-11-15 #805 CR phase 2
  $preproctol=0;
  
  $proctol=0;
  $dentol=0;
  $cantol=0;
  $holdtol=0;
  
  //modified by karen 2004-07-12
  $veritol=0;
  //end - modified by karen 2004-07-12
  
  //================================
  //modified by karen 2004-09-20
  $fin_veritol=0;
  $fin_waittol=0;
  $Cfo_waittol=0;//KIT CHU Added 2011-03-26
  $Ceo_waittol=0;//RAVI RAI Added 18 Aug 2006
  //end - modified by karen 2004-09-20
  //================================
  
  
  while($row=mysqli_fetch_object($result)){
     $id = $row->ID;
     $ref = $row->CRRefNo;
     $reqdate = $row->ReqDate;
     $chqamt = $row->ChqAmt;
     $chqamt = number_format($chqamt,2);
     $vendor = $row->SupplierCo;
	 
	 
     
     //modified by karen 2006-04-21
     $invamt = $row->InvoiceAmt;
     $invamt = number_format($invamt,2);
     
     //modified by karen 2004-08-26
     $vendor = str_replace('"', '\"', $row->SupplierCo);
     
     $formstatus = $row->FormStatus;
     //need to handle type=Cost_R separately
     //==============
     $type= $row->Type;
     //==============
     
     if($row->Type=='Cost') {
     	$editfile="Cost_ShowSave.php";
     	$copyfile="Cost_Copy.php";
     	$viewfile="Cost_ShowRec.php";
     
     }else{
        $editfile="ShowSave.php";
        $copyfile="Copy.php";
        $viewfile="ShowRec.php";
     }   
     
     //search local amount
     if($row->Ccy==''){
     	$ccy = $Local_ccy;
     }
     else{
        $ccy = $row->Ccy;
     }
     
     //==================
     //modified by karen 2004-10-05
     $CoEntity=$row->CoName;
     if($row->UrgentReason) $urgent="Yes";
     else $urgent="";
     
     //==================
     
     //modified by karen 2004-10-05 - Add CoEntity and urgent          
     if ($formstatus=='S'){
     
       //modified by karen 2006-04-21 - Add InvoiceAmt	
       echo "SaveArray[$savetol] = new Array(\"$ref\", \"$reqdate\", \"$vendor\", \"$ccy\", \"$chqamt\", \"$invamt\", \"$CoEntity\", \"$urgent\")\n";
       $SaveID[]=$id;
       $Edit_file[]=$editfile;
       $S_Copyfile[]=$copyfile;
       $S_Type[]=$type;
       //modified by karen 2004-10-14
       $S_Urgent[]=$urgent;
       $savetol++; 
     } 
     else if ($formstatus=='W'){
         echo "WaitArray[$waittol] = new Array(\"$ref\", \"$reqdate\", \"$vendor\", \"$ccy\", \"$chqamt\", \"$invamt\", \"$CoEntity\", \"$urgent\")\n";
       $WaitID[]=$id;
       $View_waitfile[]=$viewfile;
       $W_Editfile[]=$editfile;
       $W_Copyfile[]=$copyfile;
       $W_Type[]=$type;
       //modified by karen 2004-10-14
       $W_Urgent[]=$urgent;
       $waittol++; 
     } 
   
     //modified by karen 2008-11-13 #805 CR phase 2 - remove || $formstatus=='R'
     else if ($formstatus=='A'){
       echo "ApprArray[$apprtol] = new Array(\"$ref\", \"$reqdate\", \"$vendor\", \"$ccy\", \"$chqamt\", \"$invamt\", \"$CoEntity\", \"$urgent\")\n";
       $ApprID[]=$id;
       $View_apprfile[]=$viewfile;
       $AR_Copyfile[]=$copyfile;
       $AR_Type[]=$type;
       //modified by karen 2004-10-14
       $AR_Urgent[]=$urgent;
       $apprtol++;
     }
     
     //modified by karen 2008-11-13 #805 CR phase 2 - add pre-process logic
     else if ($formstatus=='R'){
       echo "PreProcArray[$preproctol] = new Array(\"$ref\", \"$reqdate\", \"$vendor\", \"$ccy\", \"$chqamt\", \"$invamt\", \"$CoEntity\", \"$urgent\")\n";
       $PreProcID[]=$id;
       $View_procfile[]=$viewfile;
       $PP_Copyfile[]=$copyfile;
       $PP_Type[]=$type;
       //modified by karen 2004-10-14
       $PP_Urgent[]=$urgent;
       $preproctol++; 
     }
     
     else if ($formstatus=='P'){
       echo "ProcArray[$proctol] = new Array(\"$ref\", \"$reqdate\", \"$vendor\", \"$ccy\", \"$chqamt\", \"$invamt\", \"$CoEntity\", \"$urgent\")\n";
       $ProcID[]=$id;
       $View_procfile[]=$viewfile;
       $P_Copyfile[]=$copyfile;
       $P_Type[]=$type;
       //modified by karen 2004-10-14
       $P_Urgent[]=$urgent;
       $proctol++; 
     }
     else if ($formstatus=='D'){
       echo "DenArray[$dentol] = new Array(\"$ref\", \"$reqdate\", \"$vendor\", \"$ccy\", \"$chqamt\", \"$invamt\", \"$CoEntity\", \"$urgent\")\n";
       $DenID[]=$id;
       $View_denfile[]=$viewfile;
       $D_Copyfile[]=$copyfile;
       $D_Type[]=$type;
       //modified by karen 2004-10-14
       $D_Urgent[]=$urgent;
       $dentol++; 
     }
     else if ($formstatus=='C'){
       
       echo "CanArray[$cantol] = new Array(\"$ref\", \"$reqdate\", \"$vendor\", \"$ccy\", \"$chqamt\", \"$invamt\", \"$CoEntity\", \"$urgent\")\n";
       $CanID[]=$id;
       $View_canfile[]=$viewfile;
       $C_Copyfile[]=$copyfile;
       $C_Type[]=$type;
       //modified by karen 2004-10-14
       $C_Urgent[]=$urgent;
       $cantol++; 
     }
     else if ($formstatus=='H'){
       
       echo "HoldArray[$holdtol] = new Array(\"$ref\", \"$reqdate\", \"$vendor\", \"$ccy\", \"$chqamt\", \"$invamt\", \"$CoEntity\", \"$urgent\")\n";
       $HoldID[]=$id;
       $Edit_holdfile[]=$editfile;
       $View_holdfile[]=$viewfile;
       $H_Copyfile[]=$copyfile;
       $H_Type[]=$type;
       //modified by karen 2004-10-14
       $H_Urgent[]=$urgent;
       $holdtol++; 
     }
     
     
      //modified by karen 2004-07-12
      else if ($formstatus=='V'){
       echo "VeriArray[$veritol] = new Array(\"$ref\", \"$reqdate\", \"$vendor\", \"$ccy\", \"$chqamt\", \"$invamt\", \"$CoEntity\", \"$urgent\")\n";
       $VeriID[]=$id;
       $Edit_verifile[]=$editfile;
       $View_verifile[]=$viewfile;
       $V_Copyfile[]=$copyfile;
       $V_Type[]=$type;
       //modified by karen 2004-10-14
       $V_Urgent[]=$urgent;
       $veritol++; 
       
     }
     //end - modified by karen 2004-07-12
     //=======================================        
     //modified by karen 2004-09-20
      else if ($formstatus=='VF'){  //financial verification
       echo "Fin_VeriArray[$fin_veritol] = new Array(\"$ref\", \"$reqdate\", \"$vendor\", \"$ccy\", \"$chqamt\", \"$invamt\", \"$CoEntity\", \"$urgent\")\n";
       $Fin_VeriID[]=$id;
       $Fin_Edit_verifile[]=$editfile;
       $Fin_View_verifile[]=$viewfile;
       $Fin_V_Copyfile[]=$copyfile;
       $Fin_V_Type[]=$type;
       //modified by karen 2004-10-14
       $Fin_V_Urgent[]=$urgent;
       $fin_veritol++; 
       
     }
     
      else if ($formstatus=='WF'){  //financial approved
       echo "Fin_WaitArray[$fin_waittol] = new Array(\"$ref\", \"$reqdate\", \"$vendor\", \"$ccy\", \"$chqamt\", \"$invamt\", \"$CoEntity\", \"$urgent\")\n";
       $Fin_WaitID[]=$id;
       $Fin_View_waitfile[]=$viewfile;
       $Fin_W_Editfile[]=$editfile;
       $Fin_W_Copyfile[]=$copyfile;
       $Fin_W_Type[]=$type;
       //modified by karen 2004-10-14
       $Fin_W_Urgent[]=$urgent;
       $fin_waittol++; 
       
     }
	 else if ($formstatus=='WO'){  //Awaiting CFO approval KIT CHU 2011-03-26
       echo "Cfo_WaitArray[$Cfo_waittol] = new Array(\"$ref\", \"$reqdate\", \"$vendor\", \"$ccy\", \"$chqamt\", \"$invamt\", \"$CoEntity\", \"$urgent\")\n";
       $Cfo_WaitID[]=$id;
       $Cfo_View_waitfile[]=$viewfile;
       $Cfo_W_Editfile[]=$editfile;
       $Cfo_W_Copyfile[]=$copyfile;
       $Cfo_W_Type[]=$type;
       //modified by karen 2004-10-14
       $Cfo_W_Urgent[]=$urgent;
       $Cfo_waittol++; 
       
     }
	 else if ($formstatus=='WC'){  //Awaiting CEO approval Ravi rai Addee 18 Aug 2006
       echo "Ceo_WaitArray[$Ceo_waittol] = new Array(\"$ref\", \"$reqdate\", \"$vendor\", \"$ccy\", \"$chqamt\", \"$invamt\", \"$CoEntity\", \"$urgent\")\n";
       $Ceo_WaitID[]=$id;
       $Ceo_View_waitfile[]=$viewfile;
       $Ceo_W_Editfile[]=$editfile;
       $Ceo_W_Copyfile[]=$copyfile;
       $Ceo_W_Type[]=$type;
       //modified by karen 2004-10-14
       $Ceo_W_Urgent[]=$urgent;
       $Ceo_waittol++; 
       
     }
     //=======================================
   } //end while
   

  
?>



function openWindow(file, width, height){       
  temp = "toolbar=no,location=no,directories=no,status=yes,scrollbars=yes,resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
  window.open(file,'',temp);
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

function openWinSubmit(file, ChqReqID,width, height){ 
		temp=CheckInput(ChqReqID);
		if (temp)
		{
			alert(temp);
			return;
		}
  firm = window.confirm("Are you sure to submit this application?");
  if (firm==true){
    temp = "toolbar=no,location=no,directories=no,status=yes,scrollbars=yes,resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
    window.open(file,'',temp);
  }
}

function openWinCancel(file, width, height){       
  firm = window.confirm("Are you sure to cancel this application?");
  if (firm==true){
    temp = "toolbar=no,location=no,directories=no,status=yes,scrollbars=yes,resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
    window.open(file,'',temp);
  }
}

function cr_new1(){
  openWindow('CR_App.php', 800, 550);
}

function cr_new2(){
  openWindow('Cost_App.php', 800, 550);
}

function cr_new3(){
  openWindow('CostR_Details.php', 800, 550);
}

function init(){
   this.document.all['CRAppHead'].style.display = "block";
   this.document.all['CRAppSave'].style.display = "block";
   this.document.all['CRAppWait'].style.display = "block";
   this.document.all['CRAppAppr'].style.display = "block";
}

function EnableDiv(){
 chk=this.document.FrmCR.select.value;
 if(chk=='S'){
  if(<?php  echo $savetol; ?>){
     this.document.all['CRAppSave'].style.display = "block";
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppWait'].style.display = "none";
     this.document.all['CRAppAppr'].style.display = "none";
    
    <?php  //modified by karen 2008-11-13 #805 CR phase 2 ?>
     this.document.all['CRAppPreProc'].style.display = "none";
     
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppHold'].style.display = "none";
     <?php //modified by karen 2004-07-12?>
     this.document.all['CRAppVeri'].style.display = "none";
     <?php //end - modified by karen 2004-07-12?>
     
      <?php //modified by karen 2004-09-20?>
     this.document.all['CRAppVeri_Fin'].style.display = "none";
     this.document.all['CRAppWait_Fin'].style.display = "none";
     <?php //end - modified by karen 2004-09-20?>
     
  }else alert("Sorry, no saved record!");
  
 }
 else if (chk=='W'){
   if(<?php  echo $waittol; ?>){
     this.document.all['CRAppSave'].style.display = "none";
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppWait'].style.display = "block";
     this.document.all['CRAppAppr'].style.display = "none";
     
     <?php  //modified by karen 2008-11-13 #805 CR phase 2 ?>
     this.document.all['CRAppPreProc'].style.display = "none";
   
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppHold'].style.display = "none";
      <?php //modified by karen 2004-07-12?>
     this.document.all['CRAppVeri'].style.display = "none";
     <?php //end - modified by karen 2004-07-12?>
     
      <?php //modified by karen 2004-09-20?>
     this.document.all['CRAppVeri_Fin'].style.display = "none";
     this.document.all['CRAppWait_Fin'].style.display = "none";
     <?php //end - modified by karen 2004-09-20?>
     
   }else alert("Sorry, no record in awaiting approval!");
 }
 else if (chk=='A'){
   if(<?php  echo $apprtol; ?>){
     this.document.all['CRAppSave'].style.display = "none";
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppWait'].style.display = "none";
     this.document.all['CRAppAppr'].style.display = "block";
     
     <?php  //modified by karen 2008-11-13 #805 CR phase 2 ?>
     this.document.all['CRAppPreProc'].style.display = "none";
   
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppHold'].style.display = "none";
      <?php //modified by karen 2004-07-12?>
     this.document.all['CRAppVeri'].style.display = "none";
     <?php //end - modified by karen 2004-07-12?>
     
      <?php //modified by karen 2004-09-20?>
     this.document.all['CRAppVeri_Fin'].style.display = "none";
     this.document.all['CRAppWait_Fin'].style.display = "none";
     <?php //end - modified by karen 2004-09-20?>
     
   }else alert("Sorry, no approved record!");
 }
 <?php  //start - modified by karen 2008-11-13 #805 CR phase 2 ?>
  else if (chk=='R'){
   if(<?php  echo $preproctol; ?>){
     this.document.all['CRAppSave'].style.display = "none";
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppWait'].style.display = "none";
     this.document.all['CRAppAppr'].style.display = "none";
     this.document.all['CRAppPreProc'].style.display = "block";
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppHold'].style.display = "none";
     this.document.all['CRAppVeri'].style.display = "none";
     this.document.all['CRAppVeri_Fin'].style.display = "none";
     this.document.all['CRAppWait_Fin'].style.display = "none";
     
   }else alert("Sorry, no pre-processed record!");
 }
 <?php  //end - modified by karen 2008-11-13 #805 CR phase 2 ?>

 else if (chk=='P'){
   if(<?php  echo $proctol; ?>){
     this.document.all['CRAppSave'].style.display = "none";
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppWait'].style.display = "none";
     this.document.all['CRAppAppr'].style.display = "none";
     
     <?php  //modified by karen 2008-11-13 #805 CR phase 2 ?>
     this.document.all['CRAppPreProc'].style.display = "none";
   
     this.document.all['CRAppProc'].style.display = "block";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppHold'].style.display = "none";
      <?php //modified by karen 2004-07-12?>
     this.document.all['CRAppVeri'].style.display = "none";
     <?php //end - modified by karen 2004-07-12?>
     
      <?php //modified by karen 2004-09-20?>
     this.document.all['CRAppVeri_Fin'].style.display = "none";
     this.document.all['CRAppWait_Fin'].style.display = "none";
     <?php //end - modified by karen 2004-09-20?>
     
   }else alert("Sorry, no processed record!");
 }
 else if (chk=='D'){
   if(<?php  echo $dentol; ?>){
     this.document.all['CRAppSave'].style.display = "none";
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppWait'].style.display = "none";
     this.document.all['CRAppAppr'].style.display = "none";
     
     <?php  //modified by karen 2008-11-13 #805 CR phase 2 ?>
     this.document.all['CRAppPreProc'].style.display = "none";
   
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "block";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppHold'].style.display = "none";
      <?php //modified by karen 2004-07-12?>
     this.document.all['CRAppVeri'].style.display = "none";
     <?php //end - modified by karen 2004-07-12?>
     
      <?php //modified by karen 2004-09-20?>
     this.document.all['CRAppVeri_Fin'].style.display = "none";
     this.document.all['CRAppWait_Fin'].style.display = "none";
     <?php //end - modified by karen 2004-09-20?>
     
   }else alert("Sorry, no denied record!");
 }
 else if (chk=='C'){
   if(<?php  echo $cantol; ?>){
     this.document.all['CRAppSave'].style.display = "none";
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppWait'].style.display = "none";
     this.document.all['CRAppAppr'].style.display = "none";
     
     <?php  //modified by karen 2008-11-13 #805 CR phase 2 ?>
     this.document.all['CRAppPreProc'].style.display = "none";
   
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "block";
     this.document.all['CRAppHold'].style.display = "none";
      <?php //modified by karen 2004-07-12?>
     this.document.all['CRAppVeri'].style.display = "none";
     <?php //end - modified by karen 2004-07-12?>
     
      <?php //modified by karen 2004-09-20?>
     this.document.all['CRAppVeri_Fin'].style.display = "none";
     this.document.all['CRAppWait_Fin'].style.display = "none";
     <?php //end - modified by karen 2004-09-20?>
     
   }else alert("Sorry, no cancelled record!");  
 }
 else if (chk=='H'){
   if(<?php  echo $holdtol; ?>){
     this.document.all['CRAppSave'].style.display = "none";
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppWait'].style.display = "none";
     this.document.all['CRAppAppr'].style.display = "none";
     
     <?php  //modified by karen 2008-11-13 #805 CR phase 2 ?>
     this.document.all['CRAppPreProc'].style.display = "none";
   
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppHold'].style.display = "block";
      <?php //modified by karen 2004-07-12?>
     this.document.all['CRAppVeri'].style.display = "none";
     <?php //end - modified by karen 2004-07-12?>
     
      <?php //modified by karen 2004-09-20?>
     this.document.all['CRAppVeri_Fin'].style.display = "none";
     this.document.all['CRAppWait_Fin'].style.display = "none";
     <?php //end - modified by karen 2004-09-20?>
     
   }else alert("Sorry, no on hold record!");  
 }
 <?php //modified by karen 2004-07-12 ?>
 else if (chk=='V'){
   if(<?php  echo $veritol; ?>){
     this.document.all['CRAppSave'].style.display = "none";
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppWait'].style.display = "none";
     this.document.all['CRAppAppr'].style.display = "none";
     
     <?php  //modified by karen 2008-11-13 #805 CR phase 2 ?>
     this.document.all['CRAppPreProc'].style.display = "none";
   
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppHold'].style.display = "none";
      <?php //modified by karen 2004-07-12?>
     this.document.all['CRAppVeri'].style.display = "block";
     <?php //end - modified by karen 2004-07-12?>
     
     <?php //modified by karen 2004-09-20?>
     this.document.all['CRAppVeri_Fin'].style.display = "none";
     this.document.all['CRAppWait_Fin'].style.display = "none";
     <?php //end - modified by karen 2004-09-20?>
     
   }else alert("Sorry, no record in awaiting verification!");  
 }
  <?php //end - modified by karen 2004-07-12 ?>
  
<?php //modified by karen 2004-09-20 ?>
 else if (chk=='VF'){
   if(<?php  echo $fin_veritol; ?>){
     this.document.all['CRAppSave'].style.display = "none";
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppWait'].style.display = "none";
     this.document.all['CRAppAppr'].style.display = "none";
     
     <?php  //modified by karen 2008-11-13 #805 CR phase 2 ?>
     this.document.all['CRAppPreProc'].style.display = "none";
   
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppHold'].style.display = "none";
     this.document.all['CRAppVeri'].style.display = "none";
     this.document.all['CRAppVeri_Fin'].style.display = "block";
     this.document.all['CRAppWait_Fin'].style.display = "none";
   }else alert("Sorry, no record in awaiting fin. verification!");  
 }
 
  else if (chk=='WF'){
   if(<?php  echo $fin_waittol; ?>){
     this.document.all['CRAppSave'].style.display = "none";
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppWait'].style.display = "none";
     this.document.all['CRAppAppr'].style.display = "none";
     
     <?php  //modified by karen 2008-11-13 #805 CR phase 2 ?>
     this.document.all['CRAppPreProc'].style.display = "none";
   
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppHold'].style.display = "none";
      <?php //modified by karen 2004-07-12?>
     this.document.all['CRAppVeri'].style.display = "none";
     <?php //end - modified by karen 2004-07-12?>
     
      <?php //modified by karen 2004-09-20?>
     this.document.all['CRAppVeri_Fin'].style.display = "none";
     this.document.all['CRAppWait_Fin'].style.display = "block";
     <?php //end - modified by karen 2004-09-20?>
     
   }else alert("Sorry, no record in awaiting fin. approval!");
 }
 //KIT CHU Added 2011-03-26
 else if (chk=='WO'){
   if(<?php  echo $Cfo_waittol; ?>){
     this.document.all['CRAppSave'].style.display = "none";
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppWait'].style.display = "none";
     this.document.all['CRAppAppr'].style.display = "none";
     
     <?php  //modified by karen 2008-11-13 #805 CR phase 2 ?>
     this.document.all['CRAppPreProc'].style.display = "none";
   
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppHold'].style.display = "none";
     this.document.all['CRAppVeri'].style.display = "none";
     this.document.all['CRAppVeri_Fin'].style.display = "none";
     this.document.all['CRAppWait_Fin'].style.display = "block";
          
   }else alert("Sorry, no record in awaiting Cfo. approval!");
 }
 //KIT CHU Added 2011-03-26
 else if (chk=='WC'){
   if(<?php  echo $Ceo_waittol; ?>){
     this.document.all['CRAppSave'].style.display = "none";
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppWait'].style.display = "none";
     this.document.all['CRAppAppr'].style.display = "none";
     
     <?php  //modified by karen 2008-11-13 #805 CR phase 2 ?>
     this.document.all['CRAppPreProc'].style.display = "none";
   
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppHold'].style.display = "none";
     this.document.all['CRAppVeri'].style.display = "none";
     this.document.all['CRAppVeri_Fin'].style.display = "none";
     this.document.all['CRAppWait_Fin'].style.display = "block";
          
   }else alert("Sorry, no record in awaiting CEO. approval!");
 }
  <?php //end - modified by karen 2004-09-20 ?>  
}


//-->
</script>

<TITLE>Cheque Requisition</TITLE>	
</HEAD>
	
<!--<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" 
ALINK="#336699" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" onload="init();">-->
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" 
ALINK="#336699" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<form name="FrmCR" action="" method="post">
  <p>&nbsp;</p>
  <p align="center"><img src="../../user-on.gif" width="106" height="20"><?php 
        $num=0;
        
        //modified by karen 2004-07-12
        if($verifier){
         echo "<a href='VR_index.php'><img src='../../verifier-off.gif' width='106' height='20' border=0></a>";
         $num++;
        }
        //end - modified by karen 2004-07-12
        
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
        //end - modified by karen 2004-09-20
        //==============================
        
         //modified by karen 2004-09-20
		 //KIT CHU Added 2011-03-26
         if($Cfo_approver){
         echo "<a href='Cfo_ApprIndex.php'><img src='../../approver_bucfo-off.gif' width='107' height='20' border=0></a>";
         $num++;
        }
		 //KIT CHU Added 2011-03-26
         if($Ceo_approver){
         echo "<a href='Ceo_ApprIndex.php'><img src='../../approver_ceo-off.GIF' width='107' height='20' border=0></a>";
         $num++;
        }
		 //Ravi Rai Added 13 Aug 2006
        //end - modified by karen 2004-09-20
        if($processer){
         echo "<a href='PCindex.php'><img src='../../hr-off.gif' width='107' height='20' border=0></a>";
         $num++;
        }
        
        //modified by karen 2008-10-03
        if($accountant){
        	echo "<a href='All_User_CR.php'><img src='../../all_user_off.gif' border=0></a>";
	
        	//echo "<a href='Rept_index.php'><img src='../../acc-off.gif' width='107' height='20' border=0></a>";
         	$num++;
        }
	/*
	echo "<a href='All_User_CR.php'><img src='../../all_user_off.gif' border=0></a>";
	$num++;
        */
        
        $length=582-107*$num;
        echo "<img src='../../right.gif' width='".$length."' height='20'>"; 
        ?>
  <table width="700" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td valign="absmiddle"> 
         <select name="mystatus">
          <option value="%"> - Select Status -</option>
          <option value="S" <?php if($mystatus=='S') echo "selected";?>>Saved</option>
          <?php  //modified by karen - 2004-07-12 ?>
           <option value="V" <?php if($mystatus=='V') echo "selected";?>>Awaiting Verification</option>
          <?php  //end - modified by karen - 2004-07-12 ?>
          <option value="W" <?php if($mystatus=='W') echo "selected";?>>Awaiting Approval</option>
          <?php  //modified by karen - 2004-09-20 ?>
           <option value="VF" <?php if($mystatus=='VF') echo "selected";?>>Awaiting Fin. Verification</option>
          <?php  //end - modified by karen - 2004-09-20 ?>
          <?php  //modified by karen - 2004-09-20 ?>
           <option value="WF" <?php if($mystatus=='WF') echo "selected";?>>Awaiting Fin. Approval</option>
          <?php  //end - modified by karen - 2004-09-20 ?>
           <option value="WO" <?php if($mystatus=='WO') echo "selected";?>>Awaiting BU CFO Approval</option>
           <option value="WC" <?php if($mystatus=='WC') echo "selected";?>>Awaiting CEO Approval</option>
          <option value="A" <?php if($mystatus=='A') echo "selected";?>>Approved</option>
        
          <?php  //modified by karen 2008-11-13 #805 CR phase 2 - add pre-processed ?>
          <option value="R" <?php if($mystatus=='R') echo "selected";?>>Pre-Processed</option>
        
          <option value="P" <?php if($mystatus=='P') echo "selected";?>>Processed</option>
          <option value="D" <?php if($mystatus=='D') echo "selected";?>>Denied</option>
          <option value="C" <?php if($mystatus=='C') echo "selected";?>>Cancelled</option>
          <option value="H" <?php if($mystatus=='H') echo "selected";?>>On hold</option>
        </select>
	<input type=submit value="Go">
    
        <input type='button' value='New Request' onClick='javascript:cr_new1();' class='W100'>
	<?php  //modified by karen 2007-10-31 #448 ?>
	<!--	<input type='button' value='Cost (others)' onClick='javascript:cr_new2();' class='W100'> //-->
	<?php  //modified by karen 2007-10-31 #448 ?>
	<!--	<input type='button' value='Cost (LPS)' onClick='javascript:cr_new3();' class='W100'> //-->

   <?php  //modified by karen 2013-01-16 #17107 ?>
	<a href="javascript:openWindow('../eForm_Approver_List.xls',800,300)">Approver list guideline</a>
    </tr>
   
  </table>
  <table width="700" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr>
      <td> 
        <p><br>
          
          <div id="CRAppHead" style="display:block;">
          <?php 
   //modified by karen 2008-11-13 #805 CR phase 2
   /*         
           //modified by karen 2004-07-12
           if($savetol||$veritol||$waittol||$apprtol){
          //end - modified by karen 2004-07-12
          
              echo "<b>The following Payment Requisition Application(s) have not been processed.</b></p>";
            }else{
              echo "<b>No Payment Requisition Application(s) which have not been processed.</b></p>";
            } 
     */
          ?>
          </div>
          
          <div id="CRAppSave" style="display:block;">
          <?php   
            if($savetol){
              echo "<p></p>Form Status : saved<br>";
              
              //modified by karen 2004-10-05 Width="900"
              echo "<table width='900' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='50'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
			  echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Invoice Amount</div>";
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
              
              echo "<td class='THeader' width='200'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$savetol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
    	        
    	        //modified by karen 2004-10-05
    	        //for($j=0;$j<5;$j++){
    	        for($j=0;$j<8;$j++){
    	          echo "<td height='20'>";
    	          
				  
				  $sql_due = "Select DueDate from tblChqReq where ID   =  '$SaveID[$i]' ";
 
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
				  
				  
				 //if($S_Urgent[$i]=='Yes' || $CR_due == 'yes') echo "<font color='red'>";
    	          if($S_Urgent[$i]=='Yes' ) echo "<font color='red'>";
    	            
				  
				  
				  echo "<div align='center'><script>";
    	          
				  
				  //echo "document.write(SaveArray[$i][$j]);";
				  
				  //task 12056
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$SaveID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				 if ($vip_count > 0) {
								 
				 if ($j == 2) {
					 
				 echo "document.write(SaveArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "document.write(SaveArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 2) {
				 echo "document.write(SaveArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "document.write(SaveArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    

				  
				  
    	          
				  
				  echo "</script></div>";
    	          if($S_Urgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        } 
    	        //=======================
    	        //need to handle type=Cost_R separately
    	        //=======================
    	        
    	        if($S_Type[$i]=='Cost_R'){
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_Details.php?ID=$SaveID[$i]&Act=edit',800,500)\">Edit | </a>"; 
    	        		echo "<a href=\"javascript:openWinSubmit('CostR_Submit.php?ID=$SaveID[$i]',$SaveID[$i],800,400)\">Submit | </a>";
    	        		echo "<a href=\"javascript:openWinCancel('CR_Cancel.php?ID=$SaveID[$i]',800,400)\">Cancel</a></td>";
    	        		
    	        }else{
    	     			echo "<td height='20'><a href=\"javascript:openWindow('$Edit_file[$i]?ID=$SaveID[$i]',800,500)\">Edit | </a>"; 
    	        		echo "<a href=\"javascript:openWinSubmit('CR_Submit.php?RefID=$SaveID[$i]',$SaveID[$i],800,400)\">Submit | </a>";
    	        		echo "<a href=\"javascript:openWinCancel('CR_Cancel.php?ID=$SaveID[$i]',800,400)\">Cancel |</a><br>";
    	        	//modified by karen 2007-11-12 #448
    	        	if($S_Type[$i]=='General') echo "<a href=\"javascript:openWindow('$S_Copyfile[$i]?ID=$SaveID[$i]',800,500)\">Copy data to new request</a></td>";
    	        }//end if-else	
    	        
    	        echo "</TR>";
              }
              echo "</table>";
            } // end of saved checking
          ?>
          </div>  
          
          <div id="CRAppWait" style="display:block;">
          <?php   
            if($waittol){
              echo "<p></p>Form Status : awaiting approval<br>";
              
              //modified by karen 2004-10-05 Width="900"
              echo "<table width='900' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='50'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
			  
			  echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Invoice Amount</div>";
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
              
              echo "<td class='THeader' width='200'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$waittol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
    	       //modified by karen 2004-10-05
    	        //for($j=0;$j<5;$j++){
    	       
			   
			    for($j=0;$j<8;$j++){
    	          echo "<td height='20'>";
    	        
				//  if($W_Urgent[$i]=='Yes' ) echo "<font color='red'>";
				
				 $sql_due = "Select DueDate from tblChqReq where ID   =  '$WaitID[$i]' ";
 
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
				  
				  
				 if($W_Urgent[$i]=='Yes' || $CR_due == 'yes') echo "<font color='red'>";
				  
    	          echo "<div align='center'><script>";
				
				
				 //task 12056
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$WaitID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 //$sql_vip = "Select Vendor from tblChqReq where ID   =  '$WaitID[$i]' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				if ($vip_count > 0) {
								 
				 if ($j == 2) {
					 
				 echo "document.write(WaitArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "document.write(WaitArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 2) {
				 echo "document.write(WaitArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "document.write(WaitArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    
								  
				  echo "</script></div>";
    	          if($W_Urgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        } 
    	        // for j loop
    	        if($W_Type[$i]=='Cost_R'){
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_Details.php?ID=$WaitID[$i]&Act=view',800,550)\">View | </a>";
    	        		//modified by karen 2004-10-09
    	        		//echo "<a href=\"javascript:openWindow('CostR_Details.php?ID=$WaitID[$i]&Act=edit',800,500)\">Edit</a></td>";
    	        		
    	        }else{
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$View_waitfile[$i]?ID=$WaitID[$i]&Action=wait',800,550)\">View | </a>";
    	        		//modified by karen 2004-10-09
    	        		//echo "<a href=\"javascript:openWindow('$W_Editfile[$i]?ID=$WaitID[$i]',800,500)\">Edit | </a><br>";
    	        		//modified by karen 2007-11-12
    	        		if($W_Type[$i]=='General') echo "<a href=\"javascript:openWindow('$W_Copyfile[$i]?ID=$WaitID[$i]',800,500)\">Copy data to new request</a></td>";
    	        }//end if-else
    	        echo "</TR>";
              }
              echo "</table>";
            } // end of wait checking
          ?> 
          </div>
          
          <div id="CRAppAppr" style="display:block;">
          <?php   
            if($apprtol){
              echo "<p></p>Form Status : Approved<br>";
              
              //modified by karen 2004-10-05 Width="900"
              echo "<table width='900' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='50'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='120'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='200'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
              
			  echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";
			  echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Invoice Amount</div>";
              echo "</td>";
              
               //==============================
              //modified by karen 2004-10-05
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Company</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Urgent Case</div>";
              echo "</td>";
              //==============================
              
              echo "<td class='THeader' width='180'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$apprtol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
    	        //modified by karen 2004-10-05
    	        //for($j=0;$j<5;$j++){
    	        for($j=0;$j<8;$j++){
    	          echo "<td height='20'>";
    	          
				  
				 
				  
				   $sql_due = "Select DueDate from tblChqReq where ID   =  '$ApprID[$i]' ";
 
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
				  
				 //if($AR_Urgent[$i]=='Yes') echo "<font color='red'>";  
				 if($AR_Urgent[$i]=='Yes' || $CR_due == 'yes') echo "<font color='red'>";
    	         
				 
				  echo "<div align='center'><script>";
    	          
				  
				 // echo "document.write(ApprArray[$i][$j]);";
				 
				 //task 12056
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$ApprID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				if ($vip_count > 0) {
								 
				 if ($j == 2) {
					 
				 echo "document.write(ApprArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "document.write(ApprArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 2) {
				 echo "document.write(ApprArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "document.write(ApprArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    

    	        
				
				  echo "</script></div>";
    	          if($AR_Urgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        
    	        if($AR_Type[$i]=='Cost_R'){
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_Details.php?ID=$ApprID[$i]&Act=view',800,550)\">View</a>";
    	        		echo "<a href=\"javascript:openWinCancel('CR_Cancel.php?ID=$ApprID[$i]',800,400)\"> | Cancel</a></td>";
    	        }else{
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$View_apprfile[$i]?ID=$ApprID[$i]&Action=appr',800,550)\">View</a>";
    	        		echo "<a href=\"javascript:openWinCancel('CR_Cancel.php?ID=$ApprID[$i]',800,400)\"> | Cancel</a><br>";
    	        		if($AR_Type[$i]=='General') echo "<a href=\"javascript:openWindow('$AR_Copyfile[$i]?ID=$ApprID[$i]',800,500)\">Copy data to new request</a></td>";
    	        }
    	        
    	        echo "</TR>";
              }
              echo "</table>";
            } // end of approved checking
          ?> 
          </div>
          
          <?php  //start - modified by karen 2008-11-13 #805 CR phase 2 ?>
          <div id="CRAppPreProc" style="display:block;">
          <?php   
            if($preproctol){
              echo "<p></p>Form Status : pre-processed<br>";
              
              //modified by karen 2004-10-05 Width="900"
              echo "<table width='900' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='50'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
             
			 echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";
			  echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Invoice Amount</div>";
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
              
              echo "<td class='THeader' width='200'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$preproctol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
    	        //modified by karen 2004-10-05
    	        //for($j=0;$j<5;$j++){
    	        for($j=0;$j<8;$j++){
    	          echo "<td height='20'>";
    	        
    	          $sql_due = "Select DueDate from tblChqReq where ID   =  '$PreProcID[$i]' ";
 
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
				  
				    //if($PP_Urgent[$i]=='Yes') echo "<font color='red'>";
				 //if($PP_Urgent[$i]=='Yes' || $CR_due == 'yes') echo "<font color='red'>";
				 if($PP_Urgent[$i]=='Yes' ) echo "<font color='red'>";
				 
				 
				 
				  echo "<div align='center'><script>";
    	         
				 
				 // echo "document.write(PreProcArray[$i][$j]);";
				 
				 //task 12056
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$PreProcID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				 if ($vip_count > 0) {
								 
				 if ($j == 2) {
					 
				 echo "document.write(PreProcArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "document.write(PreProcArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 2) {
				 echo "document.write(PreProcArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "document.write(PreProcArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    

				 
				 
    	         
				 
				  echo "</script></div>";
    	          if($PP_Urgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        
    	        if($PP_Type[$i]=='Cost_R'){
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_Details.php?ID=$PreProcID[$i]&Act=view',800,550)\">View</a></td>";
    	        }else{
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$View_procfile[$i]?ID=$PreProcID[$i]&Action=proc',800,550)\">View |</a><br>";
		  	     	if($PP_Type[$i]=='General') echo "<a href=\"javascript:openWindow('$PP_Copyfile[$i]?ID=$PreProcID[$i]',800,500)\">Copy data to new request</a></td>";
    	        }
    	        
    	        echo "</TR>";
              }
              echo "</table>";
            } // end of pre-processed checking
          ?> 
          </div>
          <?php  //end - modified by karen 2008-11-13 #805 CR phase 2 ?>
        
          
          <div id="CRAppProc" style="display:block;">
          <?php   
            if($proctol){
              echo "<p></p>Form Status : processed<br>";
              
              //modified by karen 2004-10-05 Width="900"
              echo "<table width='900' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='50'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
              
			  echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";
			  
			  echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Invoice Amount</div>";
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
              
              echo "<td class='THeader' width='200'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$proctol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
    	        //modified by karen 2004-10-05
    	        //for($j=0;$j<5;$j++){
    	        for($j=0;$j<8;$j++){
    	          echo "<td height='20'>";
    	         
				  $sql_due = "Select DueDate from tblChqReq where ID   =  '$ProcID[$i]' ";
 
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
				  
				  
				// if($P_Urgent[$i]=='Yes' || $CR_due == 'yes') echo "<font color='red'>";
				  if($P_Urgent[$i]=='Yes' ) echo "<font color='red'>";
				 
				 // if($P_Urgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'><script>";
    	         
				 // echo "document.write(ProcArray[$i][$j]);";
				  //task 12056
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$ProcID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				 if ($vip_count > 0) {
								 
				 if ($j == 2) {
					 
				 echo "document.write(ProcArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "document.write(ProcArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 2) {
				 echo "document.write(ProcArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "document.write(ProcArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056       

    	         
				 
				 
				  echo "</script></div>";
    	          if($P_Urgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        
    	        if($P_Type[$i]=='Cost_R'){
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_Details.php?ID=$ProcID[$i]&Act=view',800,550)\">View</a></td>";
    	        }else{
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$View_procfile[$i]?ID=$ProcID[$i]&Action=proc',800,550)\">View |</a><br>";
		  	     	if($P_Type[$i]=='General') echo "<a href=\"javascript:openWindow('$P_Copyfile[$i]?ID=$ProcID[$i]',800,500)\">Copy data to new request</a></td>";
    	        }
    	        
    	        echo "</TR>";
              }
              echo "</table>";
            } // end of processed checking
          ?> 
          </div>
          
          <div id="CRAppDen" style="display:block;">
          <?php   
            if($dentol){
              echo "<p></p>Form Status : denied<br>";
              
              //modified by karen 2004-10-05 Width="900"
              echo "<table width='900' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='50'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='200'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
             
			 echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";
			  echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency</div>";
              echo "</td>";
              echo "<td class='THeader' width='70'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='70'>";
              echo "<div align='center'>Invoice Amount</div>";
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
              
              echo "<td class='THeader' width='180'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$dentol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
    	        //modified by karen 2004-10-05
    	        //for($j=0;$j<5;$j++){
    	        for($j=0;$j<8;$j++){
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
				  
				  
				 //if($D_Urgent[$i]=='Yes' || $CR_due == 'yes') echo "<font color='red'>";
				  if($D_Urgent[$i]=='Yes' ) echo "<font color='red'>";
				 
				 
				 
				 
				  //if($D_Urgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'><script>";
    	          
				  //echo "document.write(DenArray[$i][$j]);";
				  
				  //task 12056
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$DenID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				if ($vip_count > 0) {
								 
				 if ($j == 2) {
					 
				 echo "document.write(DenArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "document.write(DenArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 2) {
				 echo "document.write(DenArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "document.write(DenArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    

    	         
				 
				  echo "</script></div>";
    	          if($D_Urgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        
    	        if($D_Type[$i]=='Cost_R'){
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_Details.php?ID=$DenID[$i]&Act=view',800,550)\">View</a></td>";
    	        }else{
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$View_denfile[$i]?ID=$DenID[$i]&Action=den',800,550)\">View |</a><br>";
    	        		if($D_Type[$i]=='General') echo "<a href=\"javascript:openWindow('$D_Copyfile[$i]?ID=$DenID[$i]',800,500)\">Copy data to new request</a></td>";
    	        }//end if-else
    	        
    	        echo "</TR>";
              }
              echo "</table>";
            } // end of denied checking
          ?> 
          </div>
          
          <div id="CRAppCan" style="display:block;">
          <?php   
            if($cantol){
              echo "<p></p>Form Status : cancelled<br>";
              
              //modified by karen 2004-10-05 Width="900"
              echo "<table width='900' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='50'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
              
			  echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";

			  echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Invoice Amount</div>";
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
              
              echo "<td class='THeader' width='200'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$cantol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
    	        //modified by karen 2004-10-05
    	        //for($j=0;$j<5;$j++){
    	        for($j=0;$j<8;$j++){
    	          echo "<td height='20'>";
    	          
				 $sql_due = "Select DueDate from tblChqReq where ID   =  '$CanID[$i]' ";
 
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
				  
				  
				// if($C_Urgent[$i]=='Yes' || $CR_due == 'yes') echo "<font color='red'>";  
				 if($C_Urgent[$i]=='Yes' ) echo "<font color='red'>";
				  
				  
				  
				  //if($C_Urgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'><script>";
    	         
				 // echo "document.write(CanArray[$i][$j]);";
				 
				 //task 12056
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$CanID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				if ($vip_count > 0) {
								 
				 if ($j == 2) {
					 
				 echo "document.write(CanArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "document.write(CanArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 2) {
				 echo "document.write(CanArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "document.write(CanArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    

    	          
				  
				  echo "</script></div>";
    	          if($C_Urgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        if($C_Type[$i]=='Cost_R'){
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_Details.php?ID=$CanID[$i]&Act=view',800,550)\">View</a></td>";
    	        }else{
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$View_canfile[$i]?ID=$CanID[$i]&Action=can',800,550)\">View | </a><br>";
    	        		if($C_Type[$i]=='General') echo "<a href=\"javascript:openWindow('$C_Copyfile[$i]?ID=$CanID[$i]',800,500)\">Copy data to new request</a></td>";
    	        }//end if-else
    	        
    	        echo "</TR>";
              }
              echo "</table>";
            } // end of cancelled checking
          ?> 
          </div>
          
          <div id="CRAppHold" style="display:block;">
          <?php   
            if($holdtol){
              echo "<p></p>Form Status : on hold<br>";
              
              //modified by karen 2004-10-05 Width="900"
              echo "<table width='900' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='50'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
             
			 echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";

			  echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Invoice Amount</div>";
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
              
              echo "<td class='THeader' width='200'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$holdtol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
    	        //modified by karen 2004-10-05
    	        //for($j=0;$j<5;$j++){
    	        for($j=0;$j<8;$j++){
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
				  
				  
				 //if($H_Urgent[$i]=='Yes' || $CR_due == 'yes') echo "<font color='red'>";
				  if($H_Urgent[$i]=='Yes' ) echo "<font color='red'>";
				  
				 // if($H_Urgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'><script>";
    	          
				  
				  //echo "document.write(HoldArray[$i][$j]);";
				  
				   //task 12056
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$HoldID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				 if ($vip_count > 0) {
								 
				 if ($j == 2) {
					 
				 echo "document.write(HoldArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "document.write(HoldArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 2) {
				 echo "document.write(HoldArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "document.write(HoldArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    

    	         
				 
				 
				  echo "</script></div>";
    	          if($H_Urgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        if($H_Type[$i]=='Cost_R'){
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_Details.php?ID=$HoldID[$i]&Act=view',800,550)\">View</a>";
    	        		echo "<a href=\"javascript:openWindow('CostR_Details.php?ID=$HoldID[$i]&Act=edit',800,550)\"> | Edit</a></td>";
    	        }else{
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$View_holdfile[$i]?ID=$HoldID[$i]&Action=hold',800,550)\">View | </a>";
    	        		echo "<a href=\"javascript:openWindow('$Edit_holdfile[$i]?ID=$HoldID[$i]&Action=hold',800,500)\">Edit | </a><br>"; 
    	        		if($H_Type[$i]=='General') echo "<a href=\"javascript:openWindow('$H_Copyfile[$i]?ID=$HoldID[$i]',800,500)\">Copy data to new request</a></td>";
    	        }//end if-else
    	        
    	        echo "</TR>";
              }
              echo "</table>";
            } // end of on hold checking
          ?> 
          </div>
          
          
            <?php  //modified by karen 2004-07-12 ?>
          <div id="CRAppVeri" style="display:block;">
          <?php   
            if($veritol){
              echo "<p></p>Form Status : Awaiting Verification<br>";
              
              //modified by karen 2004-10-05 Width="900"
              echo "<table width='900' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='50'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='120'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='200'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
             
			 echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";

			  echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Invoice Amount</div>";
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
              
              echo "<td class='THeader' width='180'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$veritol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
    	        //modified by karen 2004-10-05
    	        //for($j=0;$j<5;$j++){
    	        for($j=0;$j<8;$j++){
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
				  
				  
				 if($V_Urgent[$i]=='Yes' || $CR_due == 'yes') echo "<font color='red'>";
				  
				  
				 // if($V_Urgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'><script>";
    	          
				 // echo "document.write(VeriArray[$i][$j]);";
				 
				 //task 12056
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$VeriID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				if ($vip_count > 0) {
								 
				 if ($j == 2) {
					 
				 echo "document.write(VeriArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "document.write(VeriArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 2) {
				 echo "document.write(VeriArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "document.write(VeriArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    

    	          
				  
				  echo "</script></div>";
    	          if($V_Urgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        
    	        if($V_Type[$i]=='Cost_R'){
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_Details.php?ID=$VeriID[$i]&Act=view',800,550)\">View</a>";
    	      			
    	      			//=============================
    	      			//modified by karen 2004-10-06
    	      			echo "<a href=\"javascript:openWindow('CostR_Details.php?ID=$VeriID[$i]&Act=edit',800,500)\"> | Edit</a>";
    	       			//=============================
    	        		echo "<a href=\"javascript:openWinCancel('CR_Cancel.php?ID=$VeriID[$i]',800,400)\"> | Cancel</a></td>";
    	      
    	        }else{
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$View_verifile[$i]?ID=$VeriID[$i]&Action=appr',800,550)\">View</a>";
    	        		//=============================
    	      			//modified by karen 2004-10-06
    	        		echo "<a href=\"javascript:openWindow('$Edit_verifile[$i]?ID=$VeriID[$i]',800,500)\"> | Edit</a>";
    	        		//=============================
    	      			
    	        		echo "<a href=\"javascript:openWinCancel('CR_Cancel.php?ID=$VeriID[$i]',800,400)\"> | Cancel</a><br>";
    	        		if($V_Type[$i]=='General') echo "<a href=\"javascript:openWindow('$V_Copyfile[$i]?ID=$VeriID[$i]',800,500)\">Copy data to new request</a></td>";
    	        }
    	        
    	        echo "</TR>";
              }
              echo "</table>";
            } // end of awaiting verification
          ?> 
          </div>
           <?php  //modified by karen 2004-07-12 ?> 
           
           
          <?php  //modified by karen 2004-09-20 ?>
          <div id="CRAppVeri_Fin" style="display:block;">
          <?php   
            if($fin_veritol){
              echo "<p></p>Form Status : Awaiting Financial Verification<br>";
              
              //modified by karen 2004-10-05 Width="900"
              echo "<table width='900' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='50'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='120'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='200'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
             
			 echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";

			  echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Invoice Amount</div>";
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
              
              echo "<td class='THeader' width='180'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$fin_veritol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
    	        //modified by karen 2004-10-05
    	        //for($j=0;$j<5;$j++){
    	        for($j=0;$j<8;$j++){
    	          echo "<td height='20'>";
    	        
				 $sql_due = "Select DueDate from tblChqReq where ID   =  '$Fin_VeriID[$i]' ";
 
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
				  
				  
				 if($Fin_V_Urgent[$i]=='Yes' || $CR_due == 'yes') echo "<font color='red'>";
				
				
				
				 // if($Fin_V_Urgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'><script>";
    	         
				 
				 // echo "document.write(Fin_VeriArray[$i][$j]);";
    	        
				//task 12056
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$Fin_VeriID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				if ($vip_count > 0) {
								 
				 if ($j == 2) {
					 
				 echo "document.write(Fin_VeriArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "document.write(Fin_VeriArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 2) {
				 echo "document.write(Fin_VeriArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "document.write(Fin_VeriArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    

				 
				 
				  echo "</script></div>";
    	          if($Fin_V_Urgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        
    	        if($Fin_V_Type[$i]=='Cost_R'){
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_Details.php?ID=$Fin_VeriID[$i]&Act=view',800,550)\">View</a>";
    	       			 //=============================
    	      			//modified by karen 2004-10-06
    	      			echo "<a href=\"javascript:openWindow('CostR_Details.php?ID=$Fin_VeriID[$i]&Act=edit',800,500)\"> | Edit</a>";
    	       			//=============================
    	        
    	        		echo "<a href=\"javascript:openWinCancel('CR_Cancel.php?ID=$Fin_VeriID[$i]',800,400)\"> | Cancel</a></td>";
    	        }else{
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$Fin_View_verifile[$i]?ID=$Fin_VeriID[$i]&Action=appr',800,550)\">View</a>";
    	        		//=============================
    	      			//modified by karen 2004-10-06
    	        		echo "<a href=\"javascript:openWindow('$Fin_Edit_verifile[$i]?ID=$Fin_VeriID[$i]',800,500)\"> | Edit</a>";
    	        		//=============================
    	      			
    	        		echo "<a href=\"javascript:openWinCancel('CR_Cancel.php?ID=$Fin_VeriID[$i]',800,400)\"> | Cancel</a><br>";
    	        		if($Fin_V_Type[$i]=='General') echo "<a href=\"javascript:openWindow('$Fin_V_Copyfile[$i]?ID=$Fin_VeriID[$i]',800,500)\">Copy data to new request</a></td>";
    	        }
    	        
    	        echo "</TR>";
              }
              echo "</table>";
            } // end of awaiting verification (financial)
          ?> 
          </div>
          
          
           <div id="CRAppWait_Fin" style="display:block;">
          <?php   
            if($fin_waittol){
              echo "<p></p>Form Status : Awaiting Financial Approval<br>";
              
              //modified by karen 2004-10-05 Width="900"
              echo "<table width='900' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='50'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
              
			  echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";

			  echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Invoice Amount</div>";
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
              
              echo "<td class='THeader' width='200'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$fin_waittol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
    	        //modified by karen 2004-10-05
    	        //for($j=0;$j<5;$j++){
    	        for($j=0;$j<8;$j++){
    	          echo "<td height='20'>";
    	         
				 $sql_due = "Select DueDate from tblChqReq where ID   =  '$Fin_WaitID[$i]' ";
 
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
				  
				  
				 if($Fin_W_Urgent[$i]=='Yes' || $CR_due == 'yes') echo "<font color='red'>"; 
				 
				 
				  //if($Fin_W_Urgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'><script>";
    	         
				 
				  //echo "document.write(Fin_WaitArray[$i][$j]);";
    	         //task 12056
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$Fin_WaitID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				if ($vip_count > 0) {
								 
				 if ($j == 2) {
					 
				 echo "document.write(Fin_WaitArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "document.write(Fin_WaitArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 2) {
				 echo "document.write(Fin_WaitArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "document.write(Fin_WaitArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    

				 
				 
				  echo "</script></div>";
    	          if($Fin_W_Urgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        
    	        if($Fin_W_Type[$i]=='Cost_R'){
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_Details.php?ID=$Fin_WaitID[$i]&Act=view',800,550)\">View | </a>";
    	        		//modified by karen 2004-10-09
    	        		//echo "<a href=\"javascript:openWindow('CostR_Details.php?ID=$Fin_WaitID[$i]&Act=edit',800,500)\">Edit</a></td>";
    	        		
    	        }else{
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$Fin_View_waitfile[$i]?ID=$Fin_WaitID[$i]&Action=wait',800,550)\">View | </a>";
    	        		//modified by karen 2004-10-09
    	        		//echo "<a href=\"javascript:openWindow('$Fin_W_Editfile[$i]?ID=$Fin_WaitID[$i]',800,500)\">Edit | </a><br>";
    	        		if($Fin_W_Type[$i]=='General') echo "<a href=\"javascript:openWindow('$Fin_W_Copyfile[$i]?ID=$Fin_WaitID[$i]',800,500)\">Copy data to new request</a></td>";
    	        }//end if-else
    	        echo "</TR>";
              }
              echo "</table>";
            } // end of wait checking
			// KIT CHU ADDED 2011-03-26
			 if($Cfo_waittol){
              echo "<p></p>Form Status : Awaiting CFO Approval<br>";
              
              //modified by karen 2004-10-05 Width="900"
              echo "<table width='900' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='50'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
             
			 echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";

			  echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Invoice Amount</div>";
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
              
              echo "<td class='THeader' width='200'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$Cfo_waittol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
    	        //modified by karen 2004-10-05
    	        //for($j=0;$j<5;$j++){
    	        for($j=0;$j<8;$j++){
    	          echo "<td height='20'>";
    	         
				  $sql_due = "Select DueDate from tblChqReq where ID   =  '$Cfo_WaitID[$i]' ";
 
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
				  
				  
				// if($Fin_W_Urgent[$i]=='Yes' || $CR_due == 'yes') echo "<font color='red'>";
				 
				 
				 
				  if($Fin_W_Urgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'><script>";
    	          
				  
				  //echo "document.write(Cfo_WaitArray[$i][$j]);";
				  
				  //task 12056
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$Cfo_WaitID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				 if ($vip_count > 0) {
								 
				 if ($j == 2) {
					 
				 echo "document.write(Cfo_WaitArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "document.write(Cfo_WaitArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 2) {
				 echo "document.write(Cfo_WaitArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "document.write(Cfo_WaitArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    

    	        
				
				  echo "</script></div>";
    	          if($Cfo_W_Urgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        
    	        if($Cfo_W_Type[$i]=='Cost_R'){
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_Details.php?ID=$Cfo_WaitID[$i]&Act=view',800,550)\">View | </a>";
    	        		//modified by karen 2004-10-09
    	        		//echo "<a href=\"javascript:openWindow('CostR_Details.php?ID=$Fin_WaitID[$i]&Act=edit',800,500)\">Edit</a></td>";
    	        		
    	        }else{
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$Cfo_View_waitfile[$i]?ID=$Cfo_WaitID[$i]&Action=wait',800,550)\">View | </a>";
    	        		//modified by karen 2004-10-09
    	        		//echo "<a href=\"javascript:openWindow('$Fin_W_Editfile[$i]?ID=$Fin_WaitID[$i]',800,500)\">Edit | </a><br>";
    	        		if($Cfo_W_Type[$i]=='General') echo "<a href=\"javascript:openWindow('$Cfo_W_Copyfile[$i]?ID=$Cfo_WaitID[$i]',800,500)\">Copy data to new request</a></td>";
    	        }//end if-else
    	        echo "</TR>";
              }
              echo "</table>";
            }
			// KIT CHU ADDED 2011-03-26
			 if($Ceo_waittol){
              echo "<p></p>Form Status : Awaiting CEO Approval<br>";
              
              //modified by karen 2004-10-05 Width="900"
              echo "<table width='900' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='50'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
              
			  echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";

			  echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Invoice Amount</div>";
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
              
              echo "<td class='THeader' width='200'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$Ceo_waittol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
    	        //modified by karen 2004-10-05
    	        //for($j=0;$j<5;$j++){
    	        for($j=0;$j<8;$j++){
    	          echo "<td height='20'>";
    	         
				  $sql_due = "Select DueDate from tblChqReq where ID   =  '$Ceo_WaitID[$i]' ";
 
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
				  
				  
				 if($Fin_W_Urgent[$i]=='Yes' || $CR_due == 'yes') echo "<font color='red'>";
				 
				  //if($Fin_W_Urgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'><script>";
    	         
				 
				 // echo "document.write(Ceo_WaitArray[$i][$j]);";
				 
				 //task 12056
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$Ceo_WaitID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				 if ($vip_count > 0) {
								 
				 if ($j == 2) {
					 
				 echo "document.write(Ceo_WaitArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "document.write(Ceo_WaitArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 2) {
				 echo "document.write(Ceo_WaitArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "document.write(Ceo_WaitArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    
    	         
				 
				  echo "</script></div>";
    	          if($Ceo_W_Urgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        
    	        if($Ceo_W_Type[$i]=='Cost_R'){
    	        		echo "<td height='20'><a href=\"javascript:openWindow('CostR_Details.php?ID=$Ceo_WaitID[$i]&Act=view',800,550)\">View | </a>";
    	        		//modified by karen 2004-10-09
    	        		//echo "<a href=\"javascript:openWindow('CostR_Details.php?ID=$Fin_WaitID[$i]&Act=edit',800,500)\">Edit</a></td>";
    	        		
    	        }else{
    	        		echo "<td height='20'><a href=\"javascript:openWindow('$Ceo_View_waitfile[$i]?ID=$Ceo_WaitID[$i]&Action=wait',800,550)\">View | </a>";
    	        		//modified by karen 2004-10-09
    	        		//echo "<a href=\"javascript:openWindow('$Fin_W_Editfile[$i]?ID=$Fin_WaitID[$i]',800,500)\">Edit | </a><br>";
    	        		if($Ceo_W_Type[$i]=='General') echo "<a href=\"javascript:openWindow('$Ceo_W_Copyfile[$i]?ID=$Ceo_WaitID[$i]',800,500)\">Copy data to new request</a></td>";
    	        }//end if-else
    	        echo "</TR>";
              }
              echo "</table>";
            }
          ?> 
          </div>
           <?php  //modified by karen 2004-09-20 ?> 
          
      </td>
    </tr>
  </table>
</form>
<!--<?php  echo "Hello   ".$ravisql;?>-->
</BODY>
</HTML>

