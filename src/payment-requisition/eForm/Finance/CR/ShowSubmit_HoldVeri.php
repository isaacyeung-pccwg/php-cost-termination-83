<?php 
 

  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");

$ID = _request_function('ID');
$Veri = _request_function('Veri');
$Action = _request_function('Action');
$FinAppr = _request_function('FinAppr');
$Frm = _request_function('Frm');
$CeoAppr = _request_function('CeoAppr');
$RefNo = _request_function('RefNo');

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
  $SQL="SELECT *, tblVendor.CoName AS Vendor
  FROM tblChqReq
  LEFT JOIN tblVendor ON tblChqReq.Vendor=tblVendor.ID
  WHERE tblChqReq.ID= '$ID'";
  $result=mysqli_query($insightDBLink,$SQL);
  $matchrow=mysqli_fetch_object($result);
  
  
    $sql_count = "Select count(*) from tblVendorAttr where VendorID = 
 (Select Vendor from tblChqReq where ID = '$ID') and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
 $DBT1_max_id = mysqli_query($insightDBLink,$sql_count);
 $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
 $vip_count = $DBTrow_2[0];
  
  ////////////////////////////////
  //start edit by karen - 14-8-03
  if($matchrow->OffSet=='Y'){
  	//==================================
  	//modified by karen 2007-9-7 7 region
  	$SQL="SELECT StaffRegionID FROM tblReportingLevel 
  		WHERE LoginName='$matchrow->Requester'";
  	$type_res=mysqli_query($insightDBLink,$SQL);
  	$type_row=mysqli_fetch_object($type_res);
  	
  	//modified by karen 2007-09-04 7 region
	$UserType=Find_StaffMainRegion($type_row->StaffRegionID); //file in /phpInc/function.inc.php

      $table_str = '';
  	if($UserType=='CA') $table_str="tblInvoicePayment";
        else if($UserType=='BTN') $table_str="tblInvoicePayment_BTN";
        else if($UserType=='BTNA') $table_str="tblInvoicePayment_BTNA";

        if ($table_str) {
            $SQL="SELECT ChqReqID, OffSetAmt, CONCAT(tblDebtor.CoName, ' (', $table_str.Ccy,')') As CoName
  		FROM tblChqReqOffset
  		LEFT JOIN $table_str on $table_str.ID=tblChqReqOffset.InvoicePaymentID
  		LEFT JOIN tblDebtor on tblDebtor.ID=$table_str.DebtorID
  		WHERE ChqReqID='$ID'";
            /*
            $SQL="SELECT ChqReqID, OffSetAmt, tblDebtor.CoName
                FROM tblChqReqOffset
                LEFT JOIN tblDebtor on tblDebtor.ID=tblChqReqOffset.DebtorID
                WHERE ChqReqID='$ID'";
            */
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
    	
  //modified by karen 2007-10-22 CEOApprover 
    if(($PHP_AUTH_USER!=$matchrow->VerifiedBy)&&($PHP_AUTH_USER!=$matchrow->VerifiedBy2)&&($PHP_AUTH_USER!=$matchrow->VerifiedBy3)&&($PHP_AUTH_USER!=$matchrow->CEOApprover)&&($PHP_AUTH_USER!=$matchrow->FinApprover)&&!$match_pc){
      echo "<img src='".$insight_root."/error-icon.gif' align='absmiddle'><font color='red' face='arial'>Your input is wrong or do not have the right to view the application! Please try again!!</font>";
      exit();
    }
  
  if($PHP_AUTH_USER==$matchrow->VerifiedBy){
    $ChkStatus = $matchrow->VerifiedStatus;
    
  }
  else if($PHP_AUTH_USER==$matchrow->VerifiedBy2){
    $ChkStatus = $matchrow->VerifiedStatus2;
    
  }
  else if($PHP_AUTH_USER==$matchrow->VerifiedBy3){
    $ChkStatus = $matchrow->VerifiedStatus3;
    
  }
  
  
  if($matchrow->FormStatus!='V' && $ChkStatus=='V'){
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

// modified by  harsh  2009 - 07 - 27  task - hold functon in verifier. 
  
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
  
  $numapp=$matchrow->NoOfVerifier;
  
  for($i=0;$i<sizeof($LoginName);$i++){
    if($numapp==1){
      if($LoginName[$i]==$matchrow->VerifiedBy){
        $approver1=$EnglishName[$i];
        $approver1id=$LoginName[$i];
      }
    }
    else if($numapp==2){
     
      if($LoginName[$i]==$matchrow->VerifiedBy){
        $approver1=$EnglishName[$i];
        $approver1id=$LoginName[$i];
      }
      if($LoginName[$i]==$matchrow->VerifiedBy2){
        $approver2=$EnglishName[$i];
        $approver2id=$LoginName[$i];
      }
    }
    else if($numapp==3){
      
      if($LoginName[$i]==$matchrow->VerifiedBy){
        $approver1=$EnglishName[$i];
        $approver1id=$LoginName[$i];
      }
      if($LoginName[$i]==$matchrow->VerifiedBy2){
        $approver2=$EnglishName[$i];
        $approver2id=$LoginName[$i];
      }
      if($LoginName[$i]==$matchrow->VerifiedBy3){
        $approver3=$EnglishName[$i];
        $approver3id=$LoginName[$i];
      }
   }
  }
  
  if($matchrow->ProcessStatus=='P' || $matchrow->ProcessStatus=='D' ||
     $matchrow->ProcessStatus=='C'){
    
    for($i=0;$i<sizeof($LoginName);$i++){
      if($LoginName[$i]==$matchrow->ProcessedBy){
          $processedby=$EnglishName[$i];
          $processedid=$LoginName[$i];
        }
    }
  }
  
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
    $purchasetype=$typerow->Name;
    //$purchaseid=$Capextype;
  }else if($matchrow->Type=='General'){
    $SQL="SELECT ACName FROM tblChqReqSer
          WHERE ACCode='$matchrow->PurchaseType'";
    $result=mysqli_query($insightDBLink,$SQL);
    $typerow=mysqli_fetch_object($result); 
    $purchasetype=$typerow->ACName;
    //$purchaseid=$Generaltype;
  }  
?>

<script>
function printbtn(){
	window.print();
}

function save(){ 
  if(document.FrmCA.HoldReason.value==''){
  	alert("Please input hold reason!");
  }else{
	
	document.FrmCA.submit();
  }
}


function exitbtn(){
  window.close();
}

</script>

<title>Payment requisition</title>	
</head>
	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" 
alink="#336699" >


<CENTER>
  
  <form name="FrmCA" action="ApprAction.php?ID=<?php  echo $ID ?>&vChk=1&Verifier=<?php  echo $PHP_AUTH_USER ?>&Action=hold&Frm=<?php  echo $Frm; ?>" method="post">
<?php  //modified by karen 2004-09-23 ?>
<input type="hidden" name="FinAppr" value="<?php echo $FinAppr?>">
<input type="hidden" name="CeoAppr" value="<?php echo $CeoAppr?>">
<input type="hidden" name="Veri" value="<?php echo $Veri?>">

    <table width="700" border="0" cellspacing="0" cellpadding="0">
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
          </table>
          <hr size="1" noshade>
          </td>
      </tr>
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
              <td class="Title" bgcolor="999999" width="200"><font color="#FFFFFF" size="3">Payment 
                Amount : </font></td>
              <td bgcolor="999999" width="230" colspan="3"><font color="#FFFFFF" size="3"><b> 
                <?php  
                  if($matchrow->Ccy)
                    echo $matchrow->Ccy." ".number_format($matchrow->ChqAmt,2); 
                  else
                    echo $currency." ".number_format($matchrow->ChqAmt,2); 
                ?>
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
              <td width="200"><b>Vendor :</b></td>
              <td colspan="3"><b> 
               
				<?php  if ( $vip_count > 0) { ?> <span class="style1"> <?php   }  ?>&nbsp;<?php  echo $matchrow->Vendor; ?><?php  if ( $vip_count > 0) { ?> VIP</span><?php   }  ?>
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
                  echo $matchrow->InvoiceNo; 
                  if($matchrow->InvoiceNo_Log) echo " (".$matchrow->InvoiceNo_Log.")";
                  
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
          </table>
          <p>&nbsp; </p>
          <p>
            <?php  if($matchrow->Type=='Capex'){ ?>
              <p><span class='Title'>Type</span> -- -- Capex</p>
              <table width='100%' border='1' cellspacing='0' cellpadding='2' bordercolor='999999'>
                <tr height='30'> 
                  <td width='50%'>Capex Reference No. : <?php  echo $cprow->CPRefNo; ?></td>
                  <td width='50%'>Amount in Capex : <?php  echo $cprow->Currency." ".number_format($cptol,2); ?></td></tr>
                  
                <tr height='30'> 
                  <td width='50%'>P.O. Reference No. : <?php  echo $porow->PORefNo; ?></td>
                  <td width='50%'>Amount in P.O. : <?php  $porow->Currency." ".number_format($potol,2); ?></td></tr>
                  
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
              <p>&nbsp;</p>
            <?php  }else if ($matchrow->Type=='General'){ ?>
            	<p><span class='Title'>Type</span> -- -- General Office</p>
            	<?php  if ($matchrow->POID){ ?>
                <table width='100%' border='1' cellspacing='0' cellpadding='2' bordercolor='999999'>
                <tr height='30'> 
                  
              <td width='50%'>P.O. Reference No. : 
                <?php  echo $porow->PORefNo; ?>
              </td>
                  <td align='right' width='50%'> 
                    <div align='left'>Amount in P.O. : <?php  echo $porow->Currency." ".number_format($potol,2); ?></div>
                  </td></tr>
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
            
          <?php     
              }  
            }
          ?>
          <p><span class="Title">Currency Setup</span></p>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="#999999">
           
            
            <?php 
              if($matchrow->Ccy!=''){
                echo "<tr height='20'><td width='300'>Currency :</td>";
                echo "<td width='200'>$matchrow->Ccy</td>";
                echo "<td>$matchrow->Rate</td></tr>";
              }	
            ?>
          </table>
          
        </td>
      </tr>
	  	<tr class="TContent"> 
        <td valign="top">
          
          <p><span class="Title">Please input hold reason</span><br>
            <br>
            <textarea name="HoldReason" rows="4" class="W400B"></textarea>
          </p>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="175" height="25">No. of Verifier :</td>
              <td height="25"> 
               <?php  echo $matchrow->NoOfVerifier; ?></td>
            </tr>
          </table>  
          <?php  
		  // modified by  harsh  2009 - 07 - 27  task - hold functon in verifier. 
            if($matchrow->NoOfVerifier>=1){
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='175' height='25'>Verifier 1 : </td>";
              echo "<td>".$approver1." ";
              
              for($i=0;$i<sizeof($StatusID);$i++){
								if($StatusID[$i]==$matchrow->VerifiedStatus){
		  						echo "<font color='red'> ( ".$StatusName[$i]." )</font>";
								}  
	      			}
	      			echo "</td></tr>";
	      			if($matchrow->VerifiedStatus!='V'){
	        			echo "<tr><td width='175' height='25'>Action Date : </td>";
	        			echo "<td>".$matchrow->VerifiedDate."<td></tr></table>";
	      			}  
            }
           
		   if($matchrow->NoOfVerifier>=2){
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='175' height='25'>Verifier 2 : </td>";
              echo "<td>".$approver2."  ";
              for($i=0;$i<sizeof($StatusID);$i++){
								if($StatusID[$i]==$matchrow->verifiedStatus2){
		  						echo "<font color='red'> ( ".$StatusName[$i]." )</font>";
								}  
	      			}
	      			echo "</td></tr>";
	      			if($matchrow->verifiedStatus2!='V'){
	        			echo "<tr><td width='175' height='25'>Action Date : </td>";
	        			echo "<td>".$matchrow->VerifiedDate2."<td></tr></table>";
	      			}  
            }

            if($matchrow->NoOfVerifier==3){             
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='175' height='25'>Verifier 3 : </td>";
              echo "<td>".$approver3." ";
              for($i=0;$i<sizeof($StatusID);$i++){
								if($StatusID[$i]==$matchrow->verifiedStatus3){
		  						echo "<font color='red'> ( ".$StatusName[$i]." )</font>";
								}  
	      			}
	      			echo "</td></tr>";
	      			if($matchrow->VerifiedDate3!='V'){
	        			echo "<tr><td width='175' height='25'>Action Date : </td>";
	        			echo "<td>".$matchrow->verifieddate3."<td></tr></table>";
	      			}  
            }
          ?>
          
          <?php 
            if($matchrow->ProcessStatus=='P' || 
               $matchrow->ProcessStatus=='D' ||
               $matchrow->ProcessStatus=='C'){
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
              echo "<tr><td width='175' height='25'>Process Date :</td>";
              echo "<td height='25'>".$matchrow->ProcessDate;
              echo "</td><td height='25'></td></tr>";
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
            <tr>
              <td width="175" height="25">&nbsp;</td>
              <td> 
                <div align="right"><?php  //button(printbtn); ?>
			  <input type='button' value='Print' onClick='javascript:printbtn();' class='W100'>

                  <?php  
                  if($Action=='new' && ( ($matchrow->FormStatus=='V' && $ChkStatus=='V') || ($FinAppr=='1' && $matchrow->FormStatus=='WF') ||($matchrow->FormStatus=='WC' && $ChkStatus=='WC') || ($CeoAppr=='1' && $matchrow->FormStatus=='WC'))){
                    //button(save); ?>
				  <input type='button' value='Save' onClick='javascript:save();' class='W100'>

					<?php 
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
