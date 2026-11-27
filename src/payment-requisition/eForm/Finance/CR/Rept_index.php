<?php 

  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once($insight_phpInc_path . "/optionbox.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");

$page = _request_function('page');
$first = _request_function('first');
$select = _request_function('select');
$officeloc = _request_function('officeloc');
$type = _request_function('type');
  
	
  // get processor username
  $SQL="SELECT LoginName
  FROM tblStaffGps
  WHERE GroupID= 'FIN' ";
  $result=mysqli_query($insightDBLink,$SQL);
  
  while($aprow=mysqli_fetch_object($result)){
    if($PHP_AUTH_USER==$aprow->LoginName)
      $match=1;
  }
  
  if($match!=1){
    echo "<img src='".$insight_root."/error-icon.gif' align='absmiddle'><font color='red' face='arial'>You do not have the right to access!!</font>";
    exit();
  }
  
   // check if requester is approver or processor
  $SQL="SELECT LoginName, GroupID
    FROM tblStaffGps
    WHERE (GroupID='CR' OR GroupID='PCR' or GroupID='PRCA') AND LoginName='$PHP_AUTH_USER'";
  $result=mysqli_query($insightDBLink,$SQL);
  
  while($aprow=mysqli_fetch_object($result)){

  	if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CR'){
     	$approver=1;
		//RAVI RAI Added for CEO Approver
		}else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='PRCA'){
      		$Ceo_approver=1;
			//RAVI RAI Added for CEO Approver
     }else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='PCR'){
      	$processer=1;
     }
  }//end while
  
  
  //==============================
    //modified by karen 2004-09-20
    $SQL="SELECT LoginName, GroupID
    FROM tblStaffGps
    WHERE (GroupID='CRVF' OR GroupID='CRF' OR GroupID='CRV') AND LoginName='$PHP_AUTH_USER'";
    
    $result=mysqli_query($insightDBLink,$SQL);
    while($aprow=mysqli_fetch_object($result)){
    	if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CRVF'){
      		$fin_verifier=1;
    	}else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CRF'){
      		$fin_approver=1;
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
<script src="<?php echo $insight_root?>/mainFunction.js"></script>
<?php 
    if($first==1) {
// get the info from table
   if ($select == "%" || $select == "") {
   //modified by karen 2004-10-03
   //$in_status = "'A','W','P','R','H'";
   $in_status = "'V','VF','W','WF','WC','A','P','R','H'";
   } else {
   $in_status = "'$select'";
   }
  if ($officeloc == "") {
   $office = "";
   }else {
    $office = "and tblStaffInfo.OfficeLocation = '$officeloc' ";
   }
   if ($type == "" ) {
     $type_status = "";
    } else {
     $type_status = "and tblChqReq.Type = '$type' ";
    } 




 //modified by karen 2004-10-05 - add Co Entities, Urgent Reason, tblVendor.coName as Vendor

//modified by karen 2006-04-21 - add Invoice amt
//modiied by karen 2006-08-10 - add VoucherProc, VoucherReference, ChqDelivery, PmtReference
  $SQL="SELECT CRRefNo, tblChqReq.ID, CreatedBy, 
    tblStaffInfo.StaffNameFirst AS Name_F, 
    tblStaffInfo.StaffNameLast AS Name_L, 
    tblStaffInfo.StaffNickname AS Name_N, 
    Date_Format(ReqDate,'%Y-%m-%d') as ReqDate, Ccy, ChqAmt,InvoiceAmt, FormStatus,
    Vendor, tblChqReq.Type,
    tblVendor.CoName as Vendor,
    tblCo_Entities.CoName, UrgentReason,
    VoucherProc, VoucherReference, ChqDelivery, PmtReference
    FROM tblChqReq
    LEFT JOIN tblStaffInfo on CreatedBy=tblStaffInfo.LoginName
    LEFT JOIN tblVendor on tblVendor.ID=tblChqReq.Vendor
    LEFT JOIN tblCo_Entities ON tblCo_Entities.CoCode=tblChqReq.CoEntity
    WHERE FormStatus IN ($in_status) $type_status $office
    ORDER by ReqDate DESC, ID DESC";
//  echo $SQL;
  $result=mysqli_query($insightDBLink,$SQL); 
  
  $c = 0;  
  while($row=mysqli_fetch_object($result)){
   	$SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
       LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       WHERE LoginName='$row->CreatedBy'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);   
     $ccy_row=mysqli_fetch_object($ccy_result);
   	
   	$StaffNameEnglish=$row->Name_L.", ".$row->Name_F;
     if($row->Name_N) { $StaffNameEnglish .= ", ".$row->Name_N; }

     
     $SQL="SELECT Department, 
       OfficeLocation, tblCountry.FinCtyCode, tblCountry.Currency AS Ccy FROM tblStaffInfo 
       LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       WHERE LoginName='$row->CreatedBy'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);   
     $ccy_row=mysqli_fetch_object($ccy_result);
     
     //==================
     //modified by karen 2004-10-05
     $CoEntity=$row->CoName;
     if($row->UrgentReason) $urgent="Yes";
     else $urgent="";
     $detail[$c]["urgent"] = $urgent;
     $detail[$c]["coentity"] = $CoEntity;
     //==================
     
     $detail[$c]["crref"] = $row->CRRefNo;
     $detail[$c]["id"] = $row->ID;
     $detail[$c]["requester"] = $StaffNameEnglish;
     $detail[$c]["local_cty"] = $ccy_row->OfficeLocation;
     $detail[$c]["reqdate"] = $row->ReqDate;
     if($row->Ccy) $detail[$c]["currency"] = $row->Ccy;
     else $detail[$c]["currency"] = $ccy_row->Ccy;
     $total = $row->ChqAmt;
     $detail[$c]["total2"] = number_format($total,2);
     
     //modified by karen 2006-04-21
     $invamt = $row->InvoiceAmt;
     $detail[$c]["invamt"] = number_format($invamt,2);
     
     $detail[$c]["type"]=$row->Type;  
     
     //$detail[$c]["vendorco"] = $row->CoName;
     //modified by karen 2004-10-06
     $detail[$c]["vendorco"] = str_replace('"', '\"', $row->Vendor);
     
     //===============================
     //modified by karen 2006-08-10
     if($select=='R'){
     	$VoucherProc=$row->VoucherProc;
     	if($VoucherProc=='0000-00-00') $VoucherProc='';
     	$ChqDelivery=$row->ChqDelivery;
     	if($ChqDelivery=='0000-00-00') $ChqDelivery='';
     	
     	$detail[$c]["VoucherProc"]=$VoucherProc; 
     	$detail[$c]["VoucherReference"]=$row->VoucherReference; 
     	$detail[$c]["ChqDelivery"]=$ChqDelivery; 
     	$detail[$c]["PmtReference"]=$row->PmtReference; 
     }
     //===============================	

     switch($row->FormStatus) {
     
     //===============================
     //modified by karen 2004-10-03
     case "V": $detail[$c]["status"] = "Awaiting Verification";break;
     case "VF": $detail[$c]["status"] = "Awaiting Fin. Verification";break;
     case "WF": $detail[$c]["status"] = "Awaiting Fin. Approval";break;
	 case "WC": $detail[$c]["status"] = "Awaiting CEO Approval";break;
     //===============================
     
      case "W": $detail[$c]["status"] = "Awaiting Approval";break;
      case "A": $detail[$c]["status"] = "Approved";break;
      case "P": $detail[$c]["status"] = "Processed";break;
      case "R": $detail[$c]["status"] = "Pre-Processed";break;
      case "H": $detail[$c]["status"] = "On Hold";break;

     }


     $c++;     
/*     if($type=='Cost_R'){
     	$viewfile="CostR_Details.php?ID=$id&Act=view";
     }
     else if($type=='Cost') {
     	$viewfile="Cost_ShowApprove.php";
     }
     else{
        $viewfile="ShowApprove.php";
     }
  */   
   } //end while
   
/*   $SQL="SELECT CountryID, tblCountry.CountryName
         From tblCAOffice 
         LEFT JOIN tblCountry ON CountryID=tblCountry.ID
         ORDER BY CountryName ASC";
   $result = mysqli_query($insightDBLink,$SQL);
   while($row = mysqli_fetch_object($result)){
      $CtyID[]=$row->CountryID;
      $CtyName[]=$row->CountryName;      
   }
*/

   
                $count = mysqli_num_rows($result);
//print("the count : ".$count."<BR>");
// *********** set page number***********************
     $recperpage = 20;
       if(!isset($page)) $page=1;
       $startfrom = $page * $recperpage - $recperpage;
       $endat = $page * $recperpage -1;





   //page tage start from here

        $totalPage = 0;
             if($count > 0){
                     // Count total no. of pages for all the records
                     if($count > $recperpage){
                             $tmp1 = $count/$recperpage;
                             $tmp2 = floor($count/$recperpage);
                             if($tmp1 != $tmp2){
                                     $totalPage = $tmp2+1;
                             }else{
                                     $totalPage = $tmp2;
                             }
                     }

                     // calculate the last displayed record index of each page
                    if($count <= $endat) $endat = $count-1;

                     // check startfrom error in case someone have deleted the record while another one is browsing
                     if($endat < $startfrom){
                             $startfrom = 0;
                             $endat = ($endat>$recperpage)?(recperpage-1):$endat;
                     }
             }



} //~ end if($first == 1....
   
   
?>
<script>
<!--


function openWindow(file, width, height){       
  temp = "toolbar=no,location=no,directories=no,status=yes,scrollbars=yes,resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
  window.open(file,'',temp);
}
function goPage(page){
        document.FrmCA.action = "Rept_index.php?page="+page;
        document.FrmCA.submit();
        return;
}
function formSubmit() {
       if(document.FrmCA.select.value =="Z") {
         alert("please select \"Status\"");
         return;
        }

        document.FrmCA.action = "Rept_index.php";
        document.FrmCA.submit();
        return;

}


//-->
</script>

<TITLE>Check Requisition Application</TITLE>	
</HEAD>
	
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">

<form name="FrmCA" method="post">
<input type="hidden" name="first" value="1">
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
    //==============================
	//Ravi Rai Added 13 Aug 2006
         if($Ceo_approver){
         echo "<a href='Ceo_ApprIndex.php'><img src='../../approver_ceo-off.GIF' width='107' height='20' border=0></a>";
         $num++;
        }
		 //Ravi Rai Added 13 Aug 2006
     if($processer){
         echo "<a href='PCindex.php'><img src='../../hr-off.gif' width='107' height='20' border=0></a>";
         $num++;
     }
     $length=475-107*$num;  
     echo "<img src='../../acc-on.gif' width='107' height='20' border=0><img src='../../right.gif' width='".$length."' height='20'></p>";
  ?>
  
  <table width="880" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr>
                <td class='' width='300'><img src='spacer.gif'></td>
                <td class='' width='250'><img src='spacer.gif'></td>
                <td class='' width='320'><img src='spacer.gif'></td>
    </tr>
    <tr>
      <td valign="absmiddle"><b>Status :</b>
        <select name="select" onChange="formSubmit()">
       <?php  if($first=="") { ?>
          <option value="Z"  "selected" > ---Select---- </option>
       <?php  } ?>

          <?php  //modified by karen 2004-10-03 ?>
          <option value="V" <?php echo  ($select == 'V') ? "selected" : "" ?> >Awaiting Verification</option>
          <option value="VF" <?php echo  ($select == 'VF') ? "selected" : "" ?> >Awaiting Fin. verification</option>
          <option value="W" <?php echo  ($select == 'W') ? "selected" : "" ?> >Awaiting Approval</option>
          <option value="WF" <?php echo  ($select == 'WF') ? "selected" : "" ?> >Awaiting Fin. Approval</option>
		   <option value="WC" <?php echo  ($select == 'WC') ? "selected" : "" ?> >Awaiting CEO Approval</option>
          <option value="A" <?php echo  ($select == 'A') ? "selected" : "" ?> >Approved</option>
          <option value="P" <?php echo  ($select == 'P') ? "selected" : "" ?> >Processed</option>
          <option value="R" <?php echo  ($select == 'R') ? "selected" : "" ?> >Pre-Processed</option>
          <option value="H" <?php echo  ($select == 'H') ? "selected" : "" ?> >On Hold</option>
          <?php  //modified by karen 2004-10-03 ?>
          
        </select>
      </td>
      <td valign="absmiddle"><b>Office Location :</b>
          <select name="officeloc" onChange="formSubmit()">
          <?php echo  formOptionBox_all_2tbl('WebHynet','WebHynet','tblCountry','tblCAOffice','CountryName','ID','CountryID','CountryID',$officeloc) ?>

          <?php  // = formOptionBox_all('WebHynet','tblCAOffice','EmailGp','CountryID',$officeloc) ?>
          </select>
      </td>
      <td valign="absmiddle"><b>Type :</b>
         <select name="type" onChange="formSubmit()">
          <option value="" <?php echo  ($type == '') ? "selected" : "" ?> > -----All----- </option>
          <option value="Cost" <?php echo  ($type == 'Cost') ? "selected" : "" ?> >Cost</option>
          <option value="Cost_R" <?php echo  ($type == 'Cost_R') ? "selected" : "" ?> >Cost (LPS)</option>
          <option value="Capex" <?php echo  ($type == 'Capex') ? "selected" : "" ?> >Capex</option>
          <option value="General" <?php echo  ($type == 'General') ? "selected" : "" ?> >General</option>
        </select>

    </tr>
      <tr>
      <td colspan="3" align="right" height="20" valign="bottom"><b>Payment Requisition Application(s)</b></td>
    </tr>
  </table>

  <table width="780" border="0" cellspacing="2" cellpadding="0" align="center">

    <tr>
                <td class='' width='70'><img src='spacer.gif'></td>
                <td class='' width='140'><img src='spacer.gif'></td>
                <td class='' width='100'><img src='spacer.gif'></td>
                <td class='' width='150'><img src='spacer.gif'></td>
                <td class='' width='50'><img src='spacer.gif'></td>
                <td class='' width='50'><img src='spacer.gif'></td>
                <td class='' width='70'><img src='spacer.gif'></td>
                <?php  //modified by karen 2004-10-05?>
                <td class='' width='70'><img src='spacer.gif'></td>
                <td class='' width='70'><img src='spacer.gif'></td>
                <?php  //modified by karen 2004-10-05?>
                <td class='' width='50'><img src='spacer.gif'></td>
    </tr>
    <tr>
                <td class='THeader' height="20">RefNo</td>
                <td class='THeader' >Requester</td>
                <td class='THeader' >Request Date</td>
                <td class='THeader' >Vendor</td>
                <td class='THeader' >Currency</td>
                <td class='THeader' >Payment Amt</td>
                <?php  //modified by karen 2006-04-21 ?>
                <td class='THeader' >Invoice Amt</td>
                
                <td class='THeader' >Status</td>
                <?php  //modified by karen 2004-10-05?>
                <td class='THeader' >Company</td>
                
                <?php  
                //==============================
                //modified by karen 2006-08-10
                
                if($select=='R'){ ?>
              	<td class='THeader'>Voucher Process Date</td>
              	<td class='THeader'>Voucher Ref.</td>
              	<td class='THeader'>Cheque Delivery Date</td>
              	<td class='THeader'>Payment Ref</td>
                <?php  
                //==============================
                } ?>
                
                
                <td class='THeader' >Urgent Case</td>
                <?php  //modified by karen 2004-10-05?>
                <td class='THeader' >Options</td>
    </tr>
<?php 
   if($count > 0) {
        $cnt = 0;
        for($j=$startfrom; $j<=$endat; $j++){
                if($cnt%2==0) {$css = "TEven";
                }else{ $css = "TOdd";
                }
                $cnt++;
?>

   <tr>
        <td class="<?php echo $css?>" height="20">
        	<?php  //modified by karen 2004-10-13 ?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "<font color='red'>"; ?>
        	<?php echo $detail[$j]["crref"]?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "</font>"; ?>
        </td>
        <td class="<?php echo $css?>">
        	<?php  //modified by karen 2004-10-13 ?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "<font color='red'>"; ?>
        	<?php echo $detail[$j]["requester"]?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "</font>"; ?>
        </td>
        <td class="<?php echo $css?>">
        	<?php  //modified by karen 2004-10-13 ?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "<font color='red'>"; ?>
        	<?php echo $detail[$j]["reqdate"]?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "</font>"; ?>
        </td>
        <td class="<?php echo $css?>">
        	<?php  //modified by karen 2004-10-13 ?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "<font color='red'>"; ?>
        	<?php echo $detail[$j]["vendorco"]?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "</font>"; ?>
        </td>
        <td class="<?php echo $css?>">
        	<?php  //modified by karen 2004-10-13 ?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "<font color='red'>"; ?>
        	<?php echo $detail[$j]["currency"]?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "</font>"; ?>
        </td>
        <td class="<?php echo $css?>">
        	<?php  //modified by karen 2004-10-13 ?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "<font color='red'>"; ?>
        	<?php echo $detail[$j]["total2"]?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "</font>"; ?>
        </td>
        
        <?php  //modified by karen 2006-04-21 ?>
        <td class="<?php echo $css?>">
        	<?php  //modified by karen 2004-10-13 ?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "<font color='red'>"; ?>
        	<?php echo $detail[$j]["invamt"]?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "</font>"; ?>
        </td>
        
        <td class="<?php echo $css?>">
        	<?php  //modified by karen 2004-10-13 ?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "<font color='red'>"; ?>
        	<?php echo $detail[$j]["status"]?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "</font>"; ?>
        </td>
        
        <?php  //modified by karen 2004-10-05?>
        <td class="<?php echo $css?>">
        	<?php  //modified by karen 2004-10-13 ?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "<font color='red'>"; ?>
        	<?php echo $detail[$j]["coentity"]?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "</font>"; ?>
        </td>
        
        <?php  
         //======================================
         //modified by karen 2006-08-10
         if($select=='R'){ ?>
         <td class="<?php echo $css?>">
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "<font color='red'>"; ?>
        	<?php echo $detail[$j]["VoucherProc"]?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "</font>"; ?>
         </td>
         <td class="<?php echo $css?>">
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "<font color='red'>"; ?>
        	<?php echo $detail[$j]["VoucherReference"]?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "</font>"; ?>
         </td>
         <td class="<?php echo $css?>">
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "<font color='red'>"; ?>
        	<?php echo $detail[$j]["ChqDelivery"]?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "</font>"; ?>
         </td>
         <td class="<?php echo $css?>">
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "<font color='red'>"; ?>
        	<?php echo $detail[$j]["PmtReference"]?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "</font>"; ?>
         </td>
        <?php  
        //======================================
        } ?>
        
     
        
        <td class="<?php echo $css?>">
        	<?php  //modified by karen 2004-10-13 ?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "<font color='red'>"; ?>
        	<?php echo $detail[$j]["urgent"]?>
        	<?php  if($detail[$j]["urgent"]=='Yes') echo "</font>"; ?>
        </td>
        <?php  //modified by karen 2004-10-05?>
        
        
        <td class="<?php echo $css?>" align="center">
       <?php  if($detail[$j]["type"]=="Cost"){ ?>
    <a href="javascript:openWindow('AccntShowCost.php?ID=<?php echo $detail[$j]["id"]?>',790,500)"; >View</a></td>
<?php  } else if ($detail[$j]["type"]=="Cost_R"){ ?>
     <a href="javascript:openWindow('AccntShowCostR.php?Act=view&ID=<?php echo $detail[$j]["id"]?>',790,500)"; >View</a></td>
<?php  } else { ?>
     <a href="javascript:openWindow('AccntShowRec.php?ID=<?php echo $detail[$j]["id"]?>',790,500)"; >View</a></td>
<?php  } ?>

</tr>

<?php       }
   }else{
    if($first==1) {
 ?>
<tr>
        <td class="formData" colspan="8">No record found!</td>
</tr>
<?php  } }?>
<tr>
<td colspan="7" height="10"></td>
</tr>

<?php  if($count > 0){ ?>
<tr>
   <td class="" colspan=2><span class=distext>Display
        <?php  if($startfrom==$endat){
                print($startfrom+1);
           }else{
                print(($startfrom+1)."-".($endat+1));
           }
        ?>
        of <?php echo $count ?: 0 ?>
   </span></td>
<?php  }else{ ?>
  <tr>
   <td class="" colspan=2>&nbsp;</td>
<?php  } ?>

   <td class="" colspan=6><span >
<?php       if($totalPage>1){
                if($page > 1) print "<a href=\"javascript:goPage(".($page-1).")\"><<</a>&nbsp;";
                for($i=1; $i<=$totalPage; $i++){
                        if($i != $page){
                             if (!is_integer($i/25)) {
                                print "<a href=\"javascript:goPage($i)\">$i</a>&nbsp;";
                             }else {
                                print "<a href=\"javascript:goPage($i)\">$i</a><br>";
                             }
                        }else{
                                print "$i&nbsp;";
                        }
                }
                if($page < $totalPage) print "<a href=\"javascript:goPage(".($page+1).")\">>></a>&nbsp;";
        }else  print "&nbsp;";
?>
</span></td>
</tr>







  </table>
</form>
</BODY>
</HTML>
