<?php 

include_once("IS_Common.php");

// 查询变量
$ParentObject = ($_REQUEST['to'] ?? "");
$SearchData = [];

  if(($_POST['IsSearch'] ?? "")=='Y') {
    $where='1=1 ';
	$having='1=1 ';
    //if($_POST['InvoiceLineID']!='') {
      // $where.="and SignedCo='".$_POST['SignedCo']."' ";
    //}
	if($_POST['SignedCo']!='') {
		$query = "SELECT CodeValue, FilterCode FROM tblISInvGenericCode WHERE CodeValue IN (SELECT CoCode FROM tblCo_Entities WHERE SignedCo = ".$_POST['SignedCo']." AND Active = 1) AND CodeType = 'CROSS_ENTITIES_MAPPING' AND CodeCat = 'CreditNote' AND ActiveFlag = 1";
		$result = mysqli_query($insightDBLink,$query);
		if (mysqli_num_rows($result)) {
			$CodeValue = mysql_result($result, 0, "CodeValue");
			$FilterCodes = mysql_result($result, 0, "FilterCode");
			if ($FilterCodes != "ALL") {
				$FilterCodesArr = explode(",", $FilterCodes);
				$codes = "'".$CodeValue."'";
				foreach ($FilterCodesArr as $code)
					$codes .= ",'".$code."'";
				$where .= "AND iv.SignedCo IN (SELECT SignedCo FROM tblCo_Entities WHERE CoCode IN (".$codes.") AND Active = 1) ";
			}
		}
		else {
      $where.="and iv.SignedCo='".$_POST['SignedCo']."' ";
		}
    }
    if($_POST['VendorCode']!='') {
      $where.="and iv.VendorCode='".$_POST['VendorCode']."' ";
    }
	if($_POST['Currency']!='') {
      $where.="and iv.Currency='".$_POST['Currency']."' ";
    }
	if($_POST['ISID']!='') {
      $where.="and iv.ID='".$_POST['ISID']."' ";
    }

    if($_POST['InvoiceNum']!='' || $_POST['ISID']!='') {
		$InvoiceNum = strtoupper(preg_replace("/[^A-Za-z0-9]/", "", $_POST['InvoiceNum']));
		$where.="and iv.NormalizedInvoiceNum like '%".$InvoiceNum."%' ";
		
		//$CNOffSetInvIDSQL = "SELECT ID FROM tblISInvLine WHERE InvoiceID in(SELECT InvoiceID FROM tblISInvLine WHERE ID in(SELECT OriginalInvLineID FROM tblISMatchCI WHERE InvLineID =".$_POST['InvoiceLineID'].")) AND tblISInvLine.RecordType = 'Charge'";
		//$CNOffSetInvIDSQL = "SELECT il.ID FROM tblISInvoice as iv, tblISInvLine as il WHERE iv.ID = il.InvoiceID AND il.RecordType='Charge' AND ".$where." AND ".$having;

		// following line remarked by Ming 24-Mar-2011
		//$CNOffSetInvIDSQL = "SELECT il.ID FROM tblISInvoice as iv, tblISInvLine as il WHERE iv.ID = il.InvoiceID AND il.RecordType='Charge' AND iv.InvCurrentStep = il.CurrentStep AND iv.InvCurrentStep = '2' AND ".$where." AND ".$having; 
		//$CNOffSetInvIDSQL = "SELECT il.ID FROM tblISInvoice as iv, tblISInvLine as il WHERE iv.ID = il.InvoiceID AND il.RecordType='Charge' AND iv.InvCurrentStep = il.CurrentStep AND ".$where." AND ".$having;
		//$CNOffSetInvIDSQL = "SELECT il.ID FROM tblISInvoice as iv, tblISInvLine as il WHERE iv.ID = il.InvoiceID AND il.RecordType='Charge' AND il.CurrentStep = 2 AND ".$where." AND ".$having;
		//For Task 12797
		$CNOffSetInvIDSQL = "SELECT il.ID FROM tblISInvoice as iv, tblISInvLine as il WHERE iv.ID = il.InvoiceID AND il.RecordType='Charge' AND il.CurrentStep IN (4,11,12) AND ".$where." AND ".$having;
		
		//echo $CNOffSetInvIDSQL;
		$InvIDResult = [];
		$InvIDResult = getQueryResult($CNOffSetInvIDSQL);
		
		if (count($InvIDResult)>0){
			$filed2 = 'il.InvoiceID,il.InvoiceLine,il.ID as InvoiceLnID,il.VendorRef,iv.InvoiceNum,il.PONum,iv.Currency,il.InvAmount as UnitPrice';
			for ($k=0 ;$k<count($InvIDResult);$k++){
				$InvLineWithHoldAmount = calInvLineWithholdAmount($InvIDResult[$k]['ID']);
				//echo $InvLineWithHoldAmount;
				if ($InvLineWithHoldAmount>0){
					$CNOffSetSQL = "";
					//$CNOffSetSQL .= "SELECT (".$_POST['InvoiceLineID'].") as InvLineID, il.InvoiceID as OriginalInvoiceID, il.InvoiceLine as OriginalInvLineID, ";
					//$CNOffSetSQL .= "($InvLineWithHoldAmount) as WithholdAmount, il.ChargeQty as CrdAmount ";
					$CNOffSetSQL .= "SELECT ".$filed2." ";
					$CNOffSetSQL .= "FROM tblISInvoice as iv, tblISInvLine as il ";
					$CNOffSetSQL .= "WHERE iv.ID = il.InvoiceID AND ".$where." AND ".$having;
					$CNOffSetSQL .= "AND il.ID ='".$InvIDResult[$k]['ID']."' "; 
					//echo $CNOffSetSQL;
					$CNOffSetresult = [];
					$CNOffSetresult = getQueryResult($CNOffSetSQL);
					//var_dump($CNOffSetresult);
					if (count($CNOffSetresult)>0){
						array_splice($SearchData, count($SearchData), 0, $CNOffSetresult);
					}
					
					//echo "<br/><br/>".$CNOffSetSQL."<br/><br/>";
				}
			}
		}
	}
	
	if($_POST['VendorRef']!='') {
      //$where.="and ppc.VendorRef like '%".$_POST['VendorRef']."%' ";
	  $where.="and (ppc.VendorDocNum like '%".$_POST['VendorRef']."%' or ppc.VendorCircuitID like '%".$_POST['VendorRef']."%') ";
    }
    if($_POST['PONum']!='') {
      $where.="and ppc.PONum like '%".$_POST['PONum']."%' ";
    }
	if($_POST['CostItemID']) {
      $where.="and m.CostItemID='".$_POST['CostItemID']."' ";
    }
	$filed = 'il.ID,il.InvoiceID,il.VendorRef,iv.InvoiceNum,iv.NormalizedInvoiceNum,iv.InvoiceAmount as UnitPrice,ppc.ID,ppc.SignedCo,ppc.VendorCode,ppc.SRNum,ppc.UniversalServiceNumber,ppc.PONum,ppc.Currency,ppc.UnitCost,ppc.Quantity,ppc.StartDate,'.
    'ppc.EndDate,ppc.ItemStatus, ppc.RequestUser,ppc.PopID,ppc.PCCWGServiceID';
	
    //$search_sql = "SELECT ".$filed." FROM tblPCCostItem WHERE ".$where;
	//$search_sql = "SELECT ".$filed." FROM tblISInvLine as il, tblISMatchCI as m, tblPCCostItem as ppc WHERE InvLineID IN (SELECT il.ID FROM tblISInvoice as iv, tblISInvLine as il WHERE iv.ID = il.InvoiceID AND iv.ID IN (SELECT OriginalInvoiceID FROM tblISMatchCI WHERE InvLineID = ".$_POST['InvoiceLineID'].")) AND il.ID = m.InvLineID AND m.CostItemID = ppc.ID GROUP BY m.CostItemID";
    //$search_sql = "SELECT ".$filed." FROM tblISInvoice as iv, tblISInvLine as il, tblISMatchCI as m, tblPCCostItem as ppc WHERE InvLineID IN (SELECT il.ID FROM tblISInvoice as iv, tblISInvLine as il WHERE iv.ID = il.InvoiceID AND iv.ID IN (SELECT OriginalInvoiceID FROM tblISMatchCI WHERE InvLineID = ".$_POST['InvoiceLineID'].")) AND iv.ID = il.ID AND il.ID = m.InvLineID AND m.CostItemID = ppc.ID ".$where." GROUP BY m.CostItemID";
	//$search_sql = "SELECT ".$filed." FROM tblISInvoice as iv, tblISInvLine as il, tblISMatchCI as m, tblPCCostItem as ppc, tblISVoucher as v WHERE iv.ID = il.InvoiceID AND il.ID = m.InvLineID AND m.CostItemID = ppc.ID AND v.ID = m.VoucherID AND il.RecordType='Charge' AND v.DisbursementID > 0 AND ".$where." GROUP BY iv.ID, m.CostItemID HAVING ".$having;
	$search_sql = "SELECT ".$filed." FROM tblISInvoice as iv, tblISInvLine as il, tblISMatchCI as m, tblPCCostItem as ppc, tblISVoucher as v WHERE iv.ID = il.InvoiceID AND il.ID = m.InvLineID AND m.CostItemID = ppc.ID AND v.ID = m.VoucherID AND il.RecordType='Charge' AND v.VoucherPostDate is NOT NULL AND ".$where." GROUP BY iv.ID, m.CostItemID HAVING ".$having;
	$search_sql_result = [];
	$search_sql_result = getQueryResult($search_sql);
	if (count($search_sql_result)>0){
		array_splice($SearchData, count($SearchData), 0, $search_sql_result);
	}
	//echo $search_sql;
    
  }
  
  
  


