<?php  
#file holder jm task no. 28194
// File Holder Joseph Task no.35656 
    $verISql="select * from tblISInvLine WHERE InvoiceID=".$id." ORDER BY InvoiceLine asc,ID asc"; 
	$verISql=mysqli_query($insightDBLink,$verISql);
	$invl=1;
		 $n_invLine=0;
	while($is_row=mysqli_fetch_array($verISql)){
		$is_row['InvAmount']=unformatAmount($is_row['InvAmount']);
		$is_row['DisputeAmount']=unformatAmount($is_row['DisputeAmount']);
		$is_row['PaidAmount']=unformatAmount($is_row['PaidAmount']);
		$is_row['PaymentAmount']=unformatAmount($is_row['PaymentAmount']);
		$is_row['CNOffSetAmount']=unformatAmount($is_row['CNOffSetAmount']);
		$is_row['ItemTaxAmt']=unformatAmount($is_row['ItemTaxAmt']);
		$is_row['ReverseTaxAmt']=unformatAmount($is_row['ReverseTaxAmt']);
		$data_arr = [];
		$fields = '';
		$fields .= "InvoiceID='".intval($is_row['InvoiceID'])."',";
 
	 	$n_invLine=$n_invLine+1;	
	 
 

		$fields .= "InvoiceLine='$n_invLine',";
		$fields .= "Description='".preg_replace("/[\'\"]/", "", $is_row['Description'])."',"; // special characters list: ~!@#$%^&*()_+`:"|;'\<>?/,.=-[]{}
		$fields .= "PeriodFrom='".$is_row['PeriodFrom']."',";
		$fields .= "PeriodTo='".$is_row['PeriodTo']."',";
		$fields .= "ChargeQty='".$is_row['ChargeQty']."',";
		$fields .= "VendorRef='".$is_row['VendorRef']."',";
		$fields .= "PONum='".$is_row['PONum']."',";
		$fields .= "InvAmount='".$is_row['InvAmount']."',";
		$fields .= "DisputeAmount='".$is_row['DisputeAmount']."',";
		if (isset($is_row['NettingFlag'])){
			$fields .= "NettingFlag='".$NettingFlag."',";
		}
		else{
			$fields .= "NettingFlag='".$is_row['NettingFlag']."',";
			
			}
		
		
		
		if($is_row['TaxFlag']==''){$is_row['TaxFlag']='0';}
        $fields .= "TaxFlag='".$is_row['TaxFlag']."',";
		$fields .= "GLCode='".unformatAccCode($is_row['GLCode'])."',";
        $fields .= "TaxCode='".$is_row['TaxCode']."',";
        
        $ItemTaxAmt = $is_row['ItemTaxAmt'] + $is_row['ReverseTaxAmt'];
        
        //$fields .= "TaxAmount='".unformatAmount($is_row['ItemTaxAmt'])."',";
        if ($is_row['TaxFlag'] != '1') {
            $fields .= "TaxAmount='".$is_row['TaxAmount']."',";
        } else {
            $fields .= "TaxAmount=0.0000,";
        }
	
		/*$rowDisputeAmount = formatNumber($is_row['DisputeAmount'], 4, 1);
		$rowInvAmount = formatNumber($is_row['InvAmount'], 4, 1);
		$rowPaidAmount = formatNumber($is_row['PaidAmount'], 4, 1);
		$rowPaymentAmount = formatNumber($is_row['PaymentAmount'], 4, 1);
		$rowCNOffSetAmount = formatNumber($is_row['CNOffSetAmount'], 4, 1);*/
		
		$rowDisputeAmount = $is_row['DisputeAmount'];
		$rowInvAmount = $is_row['InvAmount'];
		$rowPaidAmount = $is_row['PaidAmount'];
		$rowPaymentAmount = $is_row['PaymentAmount'];
		$rowCNOffSetAmount = $is_row['CNOffSetAmount'];	
		
		if ($rowInvAmount>=0){
			$fields .= "RecordType='Charge',";
			$RecordType = "Charge";
		} elseif ($rowInvAmount<0){
			$fields .= "RecordType='CN',";
			$RecordType = "CN";
		}
		
		$dataid = intval($is_row['dataid']);
		if ($is_row['TaxFlag']>0 && $dataid >0 && $RecordType=="Charge"){
			$MatchSum = 0;		
			
			$data_level3_temp = $_POST['data_level_row3'];
			$data_arr3_temp = [];
			if($data_level3_temp) {
				foreach($data_level3_temp as $row1 ) {
					$rowdata_temp = parse_data_row($row1);
					$data_arr3_temp[] = $rowdata_temp;
				}			
				foreach($data_arr3_temp as $j=>$row2) {
					if($dataid == $row2['parentdataid']){					
						$MatchSum += floatval(unformatAmount($row2['PaAmount']));
					}
				}
			}
			
			$MatchAmount = round(($rowInvAmount-$rowPaidAmount-$MatchSum-$rowDisputeAmount+$rowCNOffSetAmount),4);
			
			$rowPaymentAmount = round(($MatchAmount + $MatchSum),4);		
	
		}
	
		//if ($rowDisputeAmount>0 && $rowPaymentAmount == 0 && $rowDisputeAmount == $rowInvAmount-$rowPaidAmount-$rowCNOffSetAmount){
		if ($rowDisputeAmount>0 && $rowPaymentAmount == 0 && $rowDisputeAmount >= round(($rowInvAmount-$rowPaidAmount+$rowCNOffSetAmount),4)){
			$fields .= "LineStatus='Disputed',";
		} elseif(substr_count($is_row['LineStatus'],"Disputed")>=1) {
			$fields .= "LineStatus='',";
		}
		$fields .= "PRRequester='".$is_row['PRRequester']."', ";
		$fields .= "LastUpdUser='".$PHP_AUTH_USER."',";
		$fields .= "LastUpdDate='".date('Y-m-d H:i:s')."',";
		//$fields .= "PayAmount='".$is_row['PayAmount']."',";
		// 处理 CurrentStep
		if($is_row['CurrentStep']=='' || $is_row['CurrentStep']=='undefined') {
		  $is_row['CurrentStep']='1';
		}
 
		
	
		//if($NextStep == true){
		$InvLineID = intval($is_row['dataid']);
		$NextStepParm = $_POST['nextaction_parm'];
		$objstep = intval($_POST['nextaction_objstep']);
		$currentstep = intval($is_row['CurrentStep']);
		
	if($NextStep == true && ($NextStepParm == $InvLineID || $NextStepParm == "ALL") && $objstep == $currentstep){			
	
		if($rowInvAmount>=0){
			
			if ($currentstep==1){
				//$WithHoldAmount = $rowInvAmount-$rowPaidAmount-$rowPaymentAmount-$rowCNOffSetAmount;
				//$WithHoldAmount = $rowInvAmount-$rowPaidAmount-$rowPaymentAmount+$rowCNOffSetAmount;
				$WithHoldAmount = round(($rowInvAmount-$rowPaidAmount-$rowPaymentAmount+$rowCNOffSetAmount),4);
				
				$TaxFlagValue = $is_row['TaxFlag'];
				if ($rowInvAmount==0){
					$NextStepValue = getNextISSequence(12,$RecordType,$id,"");
				//} else if(($WithHoldAmount==0 && $TaxFlagValue !="1") || ($TaxFlagValue =="1" && $TaxRate >= $rowInvAmount/$InvoiceAmount)){
				} else if(($WithHoldAmount==0 && $TaxFlagValue =="0") || ($TaxFlagValue > 0 && $TaxRate >= $rowInvAmount/$InvoiceAmount)){
					$NextStepValue = getNextISSequence(4,$RecordType,$id,"");
				} else {
					$NextStepValue = getNextISSequence($currentstep,$RecordType,$id,"");
				}
				$fields .= "LineStatus='', CurrentStep='$NextStepValue'";
				//$NextStepDebug .= "WH=".$WithHoldAmount."TF=".$TaxFlagValue;
			} else {
				/*if ($rowPaymentAmount <= 0 && $WithHoldAmount !=0){
					$NextStepValue = $currentstep;
					$fields .= "CurrentStep='$currentstep'";
					//$NextStepDebug .= "NO UPDATE";
				} else {
					$NextStepValue = getNextISSequence($currentstep,$RecordType);
					$fields .= "LineStatus='', CurrentStep='$NextStepValue'";
					//$NextStepDebug .= "UPDATED";
				}*/
				if ($rowPaymentAmount==0){
					if ($rowDisputeAmount == 0){
						$NextStepValue = getNextISSequence(12,$RecordType,$id,"");
						$fields .= "LineStatus='', CurrentStep='$NextStepValue'";
					}else{
						$fields .= "LineStatus='Disputed', CurrentStep='4'";
					}
				}else{
					$NextStepValue = getNextISSequence($currentstep,$RecordType,$id,"");
					$fields .= "LineStatus='', CurrentStep='$NextStepValue'";
				}
			}
			
		} elseif ($rowInvAmount<0){
			if ($currentstep==10){
				$data_level3a_temp = $_POST['data_level_row3a'];
				$data_arr3a_temp = [];
				$offsetAmount = 0;
				$RefundFlag = false;
				if($data_level3a_temp) {
					foreach($data_level3a_temp as $row4 ) {
						$rowdataCN_temp = parse_data_row($row4);
						$data_arr3a_temp[] = $rowdataCN_temp;
					}	
					
					foreach($data_arr3a_temp as $m=>$row5) {
						if($InvLineID == $row5['parentdataid']){					
							if($row5['OriginalInvLineID']==""){
								$RefundFlag = true;
								break;
							} elseif(intval($row5['OriginalInvLineID'])>0){									
								$offsetAmount += floatval(unformatAmount($row5['CrAmount']));									
							}
						}
					}
					
					if (abs($offsetAmount-$rowInvAmount) < 0.00001 && !$RefundFlag){
						//[20150811:Remove:Ken] Because of new handshake logic, the credit note item will handshake to Epicor also.
                                                //$NextStepValue = 13;
                                                
                                                $NextStepValue = getNextISSequence($currentstep,$RecordType,$id,"");
					} else {
						$NextStepValue = getNextISSequence($currentstep,$RecordType,$id,"");
					}
					
				} else {
					$NextStepValue = getNextISSequence($currentstep,$RecordType,$id,"");
				}
			} else {
				$NextStepValue = getNextISSequence($currentstep,$RecordType,$id,"");
			}
			$fields .= "LineStatus='', CurrentStep='$NextStepValue'";
		}
		
		//Add event log in each item when status changed
		if($currentstep!=$NextStepValue){
			/*$StatusDataArr = array();
			$ButtonArr = array();
			foreach($RoleAndStatusArr as $r) {
				$StatusDataArr[$r['Sequence']]=$r['Status'];
				$ButtonArr[$r['Sequence']]=$r['Button'];
			}
			
			$CurrentstepStatus = $StatusDataArr[$currentstep];
			$NextStepStatus = $StatusDataArr[$NextStepValue];
			$CurrentstepAction = $ButtonArr[$currentstep];*/
			
			//createInvLineStatusChangeEventLog($InvLineID, $CurrentstepStatus, $NextStepStatus, $CurrentstepAction);
			$InvLineIDArr[]=$InvLineID;
			createInvLineStatusChangeEventLog($InvLineIDArr, $currentstep, $NextStepValue);
			unset($InvLineIDArr);
		}
		
	//}		
				
	} else {
		$fields .= "CurrentStep='".$is_row['CurrentStep']."'";
		//$NextStepDebug .= "NO UPDATE";
	}
 
    
     $newid = intval($is_row['ID']);
	 #echo "<BR><B>".$n_invLine."</b> ".$is_row['Description']." <br>";
	 $upInvLine = "UPDATE tblISInvLine SET ".$fields." WHERE ID=".$newid."";
     mysqli_query($insightDBLink,$upInvLine) or die(" ERROR! CHECK! NOW! ".mysqli_error($insightDBLink));	  
  
	
	if ($is_row['TaxFlag']>0 && $newid !='' && $RecordType=="Charge" && $currentstep<10){
		
		if($MatchAmount>0){
		
			$select_sql = "SELECT ID FROM tblISMatchCI WHERE CostItemID=0 AND VoucherID = 0 AND InvLineID ='".$newid."'";
			$MatchCIID = getOneCell($select_sql);			
	
			$MatchCILastUpdUser=$PHP_AUTH_USER;
			$MatchCILastUpdDate=date('Y-m-d H:i:s');
                        
                        // [20150813:Ken:IT28187] Get a GLCode by function
                        $invLineGLCode = getInvLineGLCode($newid,$_POST['SignedCo']);
                        
				
			if($MatchCIID==''){
				/* $result_sql = "INSERT INTO tblISMatchCI SET InvLineID ='$newid', CostItemID=0, Quantity =1, Amount='$MatchAmount', 
							   GLCode = (SELECT Description FROM tblGenericCode WHERE CodeType = 'SysDefault' AND CodeCat = 'ISTrxCode' AND CodeValue=(SELECT TaxFlag FROM tblISInvLine WHERE ID = '$newid') AND (Sequence=(SELECT SignedCo FROM tblISInvoice WHERE ID = '$id') OR Sequence=0) ORDER BY Sequence DESC limit 1), 
							   LastUpdUser='$MatchCILastUpdUser', LastUpdDate='$MatchCILastUpdDate', CreateUser='$MatchCILastUpdUser', CreateDate='$MatchCILastUpdDate'";
                               
				$result_sql = "INSERT INTO tblISMatchCI SET InvLineID ='$newid', CostItemID=0, Quantity =1, Amount='$MatchAmount', 
							   GLCode = '$invLineGLCode', 
							   LastUpdUser='$MatchCILastUpdUser', LastUpdDate='$MatchCILastUpdDate', CreateUser='$MatchCILastUpdUser', CreateDate='$MatchCILastUpdDate'";
                                 */

			} else {
                                /*
				$result_sql = "UPDATE tblISMatchCI SET Quantity =1, Amount='$MatchAmount', 
							   GLCode = (SELECT Description FROM tblGenericCode WHERE CodeType = 'SysDefault' AND CodeCat = 'ISTrxCode' AND CodeValue=(SELECT TaxFlag FROM tblISInvLine WHERE ID = '$newid') AND (Sequence=(SELECT SignedCo FROM tblISInvoice WHERE ID = '$id') OR Sequence=0) ORDER BY Sequence DESC limit 1), 
							   LastUpdUser='$MatchCILastUpdUser', LastUpdDate='$MatchCILastUpdDate' WHERE CostItemID=0 AND VoucherID = 0 AND InvLineID ='$newid' AND ID='$MatchCIID'";
                            
                                
				$result_sql = "UPDATE tblISMatchCI SET Quantity =1, Amount='$MatchAmount', 
							   GLCode = '$invLineGLCode', 
							   LastUpdUser='$MatchCILastUpdUser', LastUpdDate='$MatchCILastUpdDate' WHERE CostItemID=0 AND VoucherID = 0 AND InvLineID ='$newid' AND ID='$MatchCIID'";
                                    */
                                //echo $result_sql;
                                
                                
			}
			//echo $result_sql;
			//$result = mysqli_query($insightDBLink,$result_sql);

		} else {
			remove_costitem_with_taxflag($newid);
		}
	}
	
    if ($is_row['TaxFlag']=="0" && $newid !='' && $RecordType=="Charge"){
		remove_costitem_with_taxflag($newid);
	}
	
  }
