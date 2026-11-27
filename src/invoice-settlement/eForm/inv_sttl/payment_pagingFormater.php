<?php 
  foreach ($InvLineDataPaging as $k=>$row ) {
  
  	$InvLineDataPaging[$k]['PaidAmount'] = calPaidOrPaymentAmount($InvLineDataPaging[$k]['ID'], "Paid", "d");
	$InvLineDataPaging[$k]['PaymentAmount'] = calPaidOrPaymentAmount($InvLineDataPaging[$k]['ID'], "Payment", "d");
	$InvLineDataPaging[$k]['CNOffSetAmount'] = ($InvLineDataPaging[$k]['CNOffSetAmount']==NULL)?0:$InvLineDataPaging[$k]['CNOffSetAmount'];
	//$InvLineDataPaging[$k]['WithHoldAmount'] = $InvLineDataPaging[$k]['InvAmount']-$InvLineDataPaging[$k]['PaidAmount']-$InvLineDataPaging[$k]['PaymentAmount']-$InvLineDataPaging[$k]['CNOffSetAmount'];	
	$InvLineDataPaging[$k]['WithHoldAmount'] = $InvLineDataPaging[$k]['InvAmount']-$InvLineDataPaging[$k]['PaidAmount']-$InvLineDataPaging[$k]['PaymentAmount'];
	//$InvLineDataPaging[$k]['VoucherNo'] = $VoucherNo;
  
	//$InvLineDataPaging[$k]['PeriodFrom'] = date('d-M-Y',strtotime($InvLineDataPaging[$k]['PeriodFrom']));	
	if($InvLineDataPaging[$k]['PeriodFrom']=='0000-00-00'){$InvLineDataPaging[$k]['PeriodFrom']="";}
	if($InvLineDataPaging[$k]['PeriodTo']=='0000-00-00'){$InvLineDataPaging[$k]['PeriodTo']="";}
	if($InvLineDataPaging[$k]['TaxFlag']=='0'){$InvLineDataPaging[$k]['TaxFlag']="";}
	$InvLineDataPaging[$k]['ItemCreateUser'] = getUserFullName($InvLineDataPaging[$k]['CreateUser']);
	$InvLineDataPaging[$k]['ItemLastUpdUser'] = getUserFullName($InvLineDataPaging[$k]['LastUpdUser']);
	$InvLineDataPaging[$k]['ItemCreateDate'] = date('d-M-Y H:i:s',strtotime($InvLineDataPaging[$k]['CreateDate']));
	$InvLineDataPaging[$k]['ItemLastUpdDate'] = date('d-M-Y H:i:s',strtotime($InvLineDataPaging[$k]['LastUpdDate']));
    // 处理货币并格式化
	//$InvLineDataPaging[$k]['PaidAmount']=formatNumber($InvLineDataPaging[$k]['PaidAmount'], 4, 1);
	
	//dispute amount = 0 when currentstep = 1
	$InvLineDataPaging[$k]['DisputeAmount'] = ($InvLineDataPaging[$k]['CurrentStep']==1)?0:$InvLineDataPaging[$k]['DisputeAmount'];
	
    $InvLineDataPaging[$k]['InvoiceAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineDataPaging[$k]['InvAmount'], 2, 1);
    $InvLineDataPaging[$k]['PaidAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineDataPaging[$k]['PaidAmount'], 2, 1);
	$InvLineDataPaging[$k]['PaymentAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineDataPaging[$k]['PaymentAmount'], 2, 1);
	$InvLineDataPaging[$k]['DisputeAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineDataPaging[$k]['DisputeAmount'], 2, 1);
	$InvLineDataPaging[$k]['CNOffSetAmountUSD']=formatNumber($currencyExchange[$InvCurrency]*$InvLineDataPaging[$k]['CNOffSetAmount'], 2, 1);
	$InvLineDataPaging[$k]['WithHoldAmountUSD'] = formatNumber($currencyExchange[$InvCurrency]*$InvLineDataPaging[$k]['WithHoldAmount'], 2, 1);
	
	$InvLineDataPaging[$k]['InvAmount']  =number_format($InvLineDataPaging[$k]['InvAmount'], $decimal);
	$InvLineDataPaging[$k]['PaidAmount'] = number_format($InvLineDataPaging[$k]['PaidAmount'], $decimal);
	$InvLineDataPaging[$k]['PaymentAmount'] = number_format($InvLineDataPaging[$k]['PaymentAmount'], $decimal);
	$InvLineDataPaging[$k]['DisputeAmount'] = number_format($InvLineDataPaging[$k]['DisputeAmount'], $decimal);
	$InvLineDataPaging[$k]['CNOffSetAmount'] = number_format($InvLineDataPaging[$k]['CNOffSetAmount'], $decimal);
	$InvLineDataPaging[$k]['WithHoldAmount'] = number_format($InvLineDataPaging[$k]['WithHoldAmount'], $decimal);
	
	$InvLineDataPaging[$k]['GLCode'] = formatAccCode($InvLineDataPaging[$k]['GLCode']);
        
        
        
        if ($InvLineDataPaging[$k]['ItemTaxCode'] != "" && $InvLineDataPaging[$k]['TaxFlag'] !='1') {
            
            $invLineTaxInfo = [];
            $invLineTaxAmt = 0;
            $taxRate = 0;
            
                       
            $sql = "SELECT SignedCo FROM tblISInvoice WHERE ID = '$id'";
            
            $res = mysqli_query($insightDBLink,$sql);
            $ResRow = mysqli_fetch_row($res);
            $signedCo = $ResRow[0] ?? 0;
            
            #$sql = "select Rate, TaxAccount, ReverseTaxAccount, NonDeductAccount from tblRefVATCode where TaxCode ='".$InvLineDataPaging[$k]['ItemTaxCode']."' and SignedCo = " . $signedCo;
            $sql = "select Rate, TaxAccount, ReverseTaxAccount, NonDeductAccount from tblRefVATCode where Category in ('AP','ALL') and TaxCode ='".$InvLineDataPaging[$k]['ItemTaxCode']."' and SignedCo = " . $signedCo;
           
            $invLineTaxInfo = getOneRow($sql);
            
            $InvLineDataPaging[$k]['Rate'] = "";
            $InvLineDataPaging[$k]['TaxAccount'] = "";
            $InvLineDataPaging[$k]['ReverseTaxAccount'] = "";
            $InvLineDataPaging[$k]['NonDeductAccount'] = "";
            $InvLineDataPaging[$k]['ReverseTaxAmt'] = "";


            if($invLineTaxInfo && $invLineTaxInfo["Rate"]) {
              $InvLineDataPaging[$k]['Rate'] = $invLineTaxInfo['Rate'];
            }

            if($invLineTaxInfo && $invLineTaxInfo["TaxAccount"]) {
              $InvLineDataPaging[$k]['TaxAccount'] = $invLineTaxInfo['TaxAccount'];
            }

            if($invLineTaxInfo && $invLineTaxInfo["ReverseTaxAccount"]) {
              $InvLineDataPaging[$k]['ReverseTaxAccount'] = $invLineTaxInfo['ReverseTaxAccount'];
            }

            if($invLineTaxInfo && $invLineTaxInfo["NonDeductAccount"]) {
              $InvLineDataPaging[$k]['NonDeductAccount'] = $invLineTaxInfo['NonDeductAccount'];
            }
            
            if (!empty($invLineTaxInfo) && $invLineTaxInfo['Rate'] > 0) {
                $taxRate = $invLineTaxInfo['Rate'] / 100;
            }
            
            $invLineTaxAmt = unformatAmount($InvLineDataPaging[$k]['InvAmount']) * $taxRate;
            
            
            
            $InvLineDataPaging[$k]['ItemTaxAmt'] = number_format($invLineTaxAmt, $decimal);
            
            if (!empty($invLineTaxInfo['ReverseTaxAccount'])) {
                $InvLineDataPaging[$k]['ReverseTaxAmt'] = number_format(0 - $invLineTaxAmt, $decimal);
            }
            
            
        } else {
            $InvLineDataPaging[$k]['ItemTaxAmt'] = '';
            
        }
        
	
    // 处理状态
    $InvLineDataPaging[$k]['Status']=$row['LineStatus'];
    if(!empty($row['LineStatus'])){
	  /*if($row['CurrentStep'] == $InvHeaderData['InvCurrentStep'] && $row['LineStatus'] == "On-hold"){
		//array_push($LineStatusDataArr, $row['LineStatus']);
		$OnHoldFind = true;
	  }*/
      $InvLineDataPaging[$k]['LineStatus'] = ($StatusDataArr[$row['CurrentStep']] ?? '') .' ('.$row['LineStatus'].')';
    } else {
      $InvLineDataPaging[$k]['LineStatus'] = $StatusDataArr[$row['CurrentStep']];
    }
	
	If ($InvLineDataPaging[$k]['PRID']!=''){
		$InvLineDataPaging[$k]['PRID'] = PRID($InvLineDataPaging[$k]['PRID']);
	}
	
	$InvLineStatus[$k]['ID'] = $InvLineDataPaging[$k]['ID'];
	$InvLineStatus[$k]['CurrentStep'] = $InvLineDataPaging[$k]['CurrentStep'];
	$InvLineStatus[$k]['LineStatus'] = $InvLineDataPaging[$k]['Status'];
 
  }
