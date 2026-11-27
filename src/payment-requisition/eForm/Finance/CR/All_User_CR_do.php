<?php 
  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
	
$Act = _request_function('Act');
$myregion = _request_function('myregion');
$mymonth = _request_function('mymonth');
$Vendor_id = _request_function('Vendor_id');
$crref = _request_function('crref');
$fin_approver = _request_function('fin_approver');
$processer = _request_function('processer');
$type = _request_function('type');
$row_count = _request_function('row_count', 0);

$approver = 0;
$processer = 0;
$verifier = 0;
$accountant = 0;
$fin_verifier = 0;
$fin_approver = 0;
$Ceo_approver = 0;

global $insightDBLink;
global $PHP_AUTH_USER;

  //modified by karen 2008-10-03
  // check if requester is approver or processor
  $SQL="SELECT LoginName, GroupID
    FROM tblStaffGps
    WHERE GroupID= 'CR' OR GroupID='PCR' OR GroupID='FIN' OR GroupID='CRVF' OR GroupID='CRF' OR GroupID='PRCA' OR GroupID='CRV'";
    
  $result=mysqli_query($insightDBLink,$SQL);
  while($aprow=mysqli_fetch_object($result)){
    if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CR'){
      $approver=1;
    }else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='PCR'){
      $processer=1;
    }else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='FIN'){
      $accountant=1;
    }else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CRVF'){
      		$fin_verifier=1;
    }else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CRF'){
      		$fin_approver=1;
    }else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='PRCA'){
      		$Ceo_approver=1;
    }else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CRV'){
      $verifier=1;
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

<?php 
//file holder karen 2007-09-07 7 region

// get requester's currency
  $SQL="SELECT tblCountry.Currency FROM tblStaffInfo 
    LEFT JOIN tblCountry ON OfficeLocation=tblCountry.ID
    WHERE LoginName='$PHP_AUTH_USER'";
  $result=mysqli_query($insightDBLink,$SQL); 
  $row=mysqli_fetch_object($result);
  $Local_ccy=$row->Currency;
$myclause = '';
if($crref){
	$myclause=" and tblChqReq.ID='$crref' ";
}else{
	if($myregion=='All' or $myregion=='') {
		$myclause="";
	}else if ($myregion<>'All'){
		//modified by karen 2007-09-07 7 region
		$SubRegion_Ary=Find_AllStaffRegion($myregion);
		for($j=0;$j<sizeof($SubRegion_Ary);$j++){
		   	//echo "<br>$j=".$SubRegion_Ary[$j];
		   	if($myclause) $myclause.=" or ";
		   	$myclause.="tblReportingLevel.StaffRegionID='".$SubRegion_Ary[$j]."'";
		}//end for
		if($myclause) $myclause=" and (".$myclause.")";	
		
	}

	if($mymonth=='') 
	 {$mymonth=date("n");
	  $myclause=$myclause."  and (month(tblChqReq.ReqDate)=$mymonth)";
	 }
	else if ($mymonth<>'All')
	 {$myclause=$myclause." and month(tblChqReq.ReqDate)=$mymonth";
	}

	if($Vendor_id){
	   $myclause.=" and tblChqReq.Vendor='$Vendor_id'";
	}
}//end if-else



// get ID, CRRefNo, ReqDate, Ccy, ChqAmt, formstatus from db

//================================
//modified by karen 2004-10-05
//modified status
//modified by karen 2004-10-05 - add Co Entities, Urgent Reason
//modified by karen 2004-11-11 add Requester
//modified by karen 2005-04-14 add InvoiceNo
//modified by karen 2007-09-07 7 region
if ($Act=="Search")
{
  $SQL="SELECT tblChqReq.ID, CRRefNo, ReqDate, Ccy, ChqAmt, Vendor, FormStatus, InvoiceNo,
    tblChqReq.Type, tblVendor.CoName AS SupplierCo,
    tblCo_Entities.CoName, UrgentReason ,
    tblChqReq.Requester
    FROM tblChqReq
    LEFT JOIN tblVendor ON tblChqReq.Vendor=tblVendor.ID
    left join tblStaffInfo on tblChqReq.Requester=tblStaffInfo.loginname
    LEFT JOIN tblCo_Entities ON tblCo_Entities.CoCode=tblChqReq.CoEntity
    left join tblReportingLevel on tblReportingLevel.LoginName=tblStaffInfo.LoginName
    where FormStatus!='' $myclause
    ORDER by tblChqReq.ID DESC";
    
 // echo date("H:m:s")."Karnem<br>$SQL<br>";
  $result=mysqli_query($insightDBLink,$SQL); 
  $tot_rec=mysqli_num_rows($result);
}  
?>

<TITLE>Cheque Requisition</TITLE>	
</HEAD>
	
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" 
ALINK="#336699" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" >
<script language=javascript>
function openWindow(file, width, height){       
  temp = "toolbar=no,location=no,directories=no,status=yes,scrollbars=yes,resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
  window.open(file,'',temp);
}

function submitmyform()
{
	if(document.FrmCR.crref.value=='' && document.FrmCR.Vendor_name.value=='') alert("Vendor name cannot be empty!!");
	else{
		document.FrmCR.action="All_User_CR_do.php";
		document.FrmCR.Act.value="Search";
		document.FrmCR.submit();
	}
}

</script>
<form name="FrmCR" action="" method="post">
  <p>&nbsp;</p>
  <p align="center"><a href="CR_index.php"><img src="../../user-off.gif" width="106" height="20" border=0></a><?php 
        $num=0;
        
        //modified by karen 2008-10-03
        if($verifier){
         echo "<a href='VR_index.php'><img src='../../verifier-off.gif' width='106' height='20' border=0></a>";
         $num++;
     	}
        if($fin_verifier){
         echo "<a href='Fin_VR_index.php'><img src='../../verifier_fin-off.gif' width='106' height='20' border=0></a>";
         $num++;
     	}
        
        if($approver){
         echo "<a href='ApprIndex.php'><img src='../../approver-off.gif' width='107' height='20' border=0></a>";
         $num++;
        }
        if($fin_approver){
         echo "<a href='Fin_ApprIndex.php'><img src='../../approver_fin-off.gif' width='107' height='20' border=0></a>";
         $num++;
     	}
     	if($Ceo_approver){
         echo "<a href='Ceo_ApprIndex.php'><img src='../../approver_ceo-off.GIF' width='107' height='20' border=0></a>";
         $num++;
        }
        if($processer){
         echo "<a href='PCindex.php'><img src='../../hr-off.gif' width='107' height='20' border=0></a>";
         $num++;
        }
        
        //modified by karen 2008-10-03
        /*
        if($accountant){
         echo "<a href='Rept_index.php'><img src='../../acc-off.gif' width='107' height='20' border=0></a>";
         $num++;
        }
        */
		echo "<img src='../../all_user_on.gif' border=0>";
		$num++;
        $length=582-107*$num;
        echo "<img src='../../right.gif' width='".$length."' height='20'>"; 
        ?>

<table border='0' cellspacing='2' cellpadding='0'>
<tr><td bgcolor="#BDD6DD">Select Region
	  <select name=myregion>
	  <option value="All" <?php if($myregion=='All' or $myregion=='') {echo "selected";}?>>All</option>

 <?php 
  	//modified by karen 2008-10-14 #546
        $SQL="SELECT * FROM tblSalesRegion order by OrderID";
        $region_res=mysqli_query($insightDBLink,$SQL);
        $Region_num=mysqli_num_rows($region_res);
        while($region_row=mysqli_fetch_object($region_res)){
  ?>      	
          <option value="<?php echo $region_row->ID?>" <?php if($myregion==$region_row->ID) {echo "selected";}?>><?php echo $region_row->Description?></option>
  <?php 
        }//end while
   ?>

	  </select>
<?php 
$month_arr=["1"=>"Jan", "2"=>"Feb", "3"=>"Mar", "4"=>"Apr", "5"=>"May", "6"=>"Jun", "7"=>"July", "8"=>"Aug", "9"=>"Sep", "10"=>"Oct", "11"=>"Nov", "12"=>"Dec"];
?>
&nbsp;Select Month &nbsp;
<select name=mymonth>
<option value='All' <?php if($mymonth=='All') {echo "selected";}?>>All</option>
<?php for($month=1;$month<=12;$month++){
?>
<option value="<?php echo $month?>" <?php if($mymonth==$month) {echo "selected";}?>><?php echo $month_arr[$month];?></option>
<?php }//end of for?>
</select>	  
&nbsp;

<?php  //modified by karen 2004-11-3 ?>
Select Vendor
<input type="text" name="Vendor_name" readonly> 
<a href="javascript:openWindow('GetVendor.php?FormName=FrmCR&FieldName=Vendor_name&ID=Vendor_id',550,200)">
<img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'>
</a>
<input type="hidden" name="Vendor_id">
&nbsp;
</td>
<td>
CR ref.
<input type="text" name="crref" class="W50B">
<input type="hidden" name="Act" class="W50B">
<?php  //modified by karen 2004-11-3 ?>       		 	

<input type="button" class=buttonflex onclick="javascript:submitmyform();" value="Go"><br><font size='1'> (Pls put "1234"for CR001234)</font> </td></tr>
</table>
<?php if($Act=='Search'){ ?>

<table border='0' cellspacing='2' cellpadding='0'>
<tr><td align='center' class='THeader'>RefNo</td>
<td align='center' class='THeader'>Request Date</td>
<td align='center' class='THeader'>Vendor</td>
<td align='center' class='THeader'>VIP</td>
<td align='center' class='THeader'>Currency</td>
<td align='center' class='THeader'>Payment Amount</td>
<?php  //modified by karen 2005-04-14 ?> 
<td width=12% align='center' class='THeader'>Invoice No</td>
<td align='center' class='THeader'>Type</td>
<td align='center' class='THeader'>Status</td>
<?php  //modified by karen 2004-10-05?>
<td align='center' class='THeader'>Company</td>
<td align='center' class='THeader'>Urgent Case</td>
<?php  //modified by karen 2004-10-05?>
<td align="center" class='THeader'>Options</td>
</tr>
<?php if($tot_rec==0){
echo "<tr><td colspan=5>Sorry No matching records found</td></tr>";
echo "</table>";
die();
}//end of if $tot_rec==0
}
$rowcount=0;

//===========================
//modified by karen 2004-10-05
/*
$status_arr=Array("W"=>"Awaiting Approval", "A"=>"Approved", "R"=>"Approved", "P"=>"Processed","H"=>"On Hold");
$status_arr2=Array("W"=>"wait", "A"=>"appr", "R"=>"appr", "P"=>"proc","H"=>"hold");
*/

//=================================
//modified by karen 2004-12-16
$SQL="Select * FROM tblAppStatus";
$status_res=mysqli_query($insightDBLink,$SQL);
while($status_row=mysqli_fetch_object($status_res)){
$status_arr[$status_row->ID]=$status_row->StatusName;
//$status_arr2[$status_row->ID]=$status_row->ID;
}//end while


$status_arr2=["W"=>"wait", "A"=>"appr", "R"=>"appr", "P"=>"proc", "H"=>"hold", "D"=>"den", "C"=>"can", "V"=>"appr", "VF"=>"appr", "WF"=>"wait"];


//=================================
/*
$status_arr=Array("W"=>"Awaiting Approval", "A"=>"Approved", "R"=>"Approved", "P"=>"Processed","H"=>"On Hold","V"=>"Awaiting Verification","VF"=>"Awaiting Fin. Verification","WF"=>"Awaiting Fin. Approval");
$status_arr2=Array("W"=>"wait", "A"=>"appr", "R"=>"appr", "P"=>"proc","H"=>"hold","V"=>"appr","VF"=>"appr","WF"=>"appr");
*/
//===========================
  while($row=mysqli_fetch_object($result)){
     $id = $row->ID;
     $ref = $row->CRRefNo;
     $reqdate = $row->ReqDate;
     $chqamt = $row->ChqAmt;
     $chqamt = number_format($chqamt,2);
     $vendor = $row->SupplierCo;
     
     //modified by karen 2004-08-26
     $vendor = str_replace('"', '\"', $vendor);
     
     //modified by karen 2005-04-14
     $inv_no = $row->InvoiceNo;
     
     //==================
     //modified by karen 2004-10-05
     $CoEntity=$row->CoName;
     if($row->UrgentReason) $urgent="Yes";
     else $urgent="";
     //==================
     
     
     $formstatus = $row->FormStatus;
     //need to handle type=Cost_R separately
     //==============
     $type= $row->Type;
     //==============
	 
	   $sql_count = "Select count(*) from tblVendorAttr where VendorID = 
 (Select Vendor from tblChqReq where ID = '$id') and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
 $DBT1_max_id = mysqli_query($insightDBLink,$sql_count);
 $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
 $vip_count = $DBTrow_2[0];
 
     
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
     	
     	//===========================
     	//modified by karen 2004-11-11
     	$SQL="SELECT tblCountry.Currency FROM tblStaffInfo 
    		LEFT JOIN tblCountry ON OfficeLocation=tblCountry.ID
    		WHERE LoginName='$row->Requester'";
  	$req_res=mysqli_query($insightDBLink,$SQL); 
  	$req_row=mysqli_fetch_object($req_res);
  	$Local_ccy=$req_row->Currency;
  	//===========================
     	
     	$ccy = $Local_ccy;
     }
     else{
        $ccy = $row->Ccy;
     }
	 $row_count=$row_count+1;
	 if(($row_count%2)==0)
		 {$myclass='TOdd'; }
     else{$myclass='TEven'; }
?>
<tr class=<?php echo $myclass;?>>
<td align='center'><?php echo $ref;?></td>
<td align='center'><?php echo $reqdate;?></td>
<td align='center'>

&nbsp;<?php  echo $vendor; ?>
	    

</td>

<td align='center'>

<?php  if ( $vip_count > 0) { ?> <span class="style1"> <?php   }  ?><?php  if ( $vip_count > 0) { ?> VIP</span><?php   }  ?>
	    

</td>
<td align='center'><?php echo $ccy;?></td>
<td align='center'><?php echo $chqamt;?></td>

<?php  //modified by karen 2005-04-14 ?>
<td align='center'><?php echo $inv_no;?></td>

<td align='center'><?php echo $type;?></td>
<td align='center'><?php echo $status_arr[$formstatus];?></td>
<?php  //modified by karen 2004-10-05?>
<td align='center'><?php echo $CoEntity;?></td>
<td align='center'><?php echo $urgent;?></td>
<?php  //modified by karen 2004-10-05?>

<td align='center'>
<?php if($type=="Cost_R"){
	$myfile="CostR_Details.php";
        $myvar="Act=view";
  }
  else if ($type=="Cost") {
	$myfile="Cost_ShowRec.php";
        $myvar="Action=$status_arr2[$formstatus]";
       
       //modified by karen 2004-12-15
       $copyfile="Cost_Copy.php";
  }
  else {
  	$myfile="ShowRec.php";
        $myvar="Action=$status_arr2[$formstatus]";
        
        //modified by karen 2004-12-15
        $copyfile="Copy.php";
  }
 
?>
<a href="javascript:openWindow('<?php echo $myfile?>?ID=<?php echo $id;?>&<?php echo $myvar;?>&show=1',800,500)">View</a>
<?php  //modified by karen 2004-12-15 ?>
<?php  if($type!="Cost_R"){ ?>
<br>| <a href="javascript:openWindow('<?php echo $copyfile?>?ID=<?php echo $id;?>',800,500)">Copy data to new request</a>
<?php  } ?>
<?php  //modified by karen 2004-12-15 ?>


</td>
</tr>
               
<?php  } //end while ?>

</table>
  
</form>
</BODY>
</HTML>
