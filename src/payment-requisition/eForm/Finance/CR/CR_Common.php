<?php

include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/hash_file_name.php");

function getFileLoc ($attachment) {
	global $pct_common_url;
	$file_hash = hash_file_name ('encode', "/Attachment/".$attachment);
	$open_file_url = $pct_common_url."/open_file.php";
	return $open_file_url."?preview=0&hash=".$file_hash;
}

function Create_Receipt_during_ApproveCR ($ID) {
    global $insightDBLink;

    $SQL="select * from tblChqReqOffset where ChqReqID='$ID'";
    $res=mysqli_query($insightDBLink, $SQL);
    while ($row=mysqli_fetch_object($res)) {
        $SQL="select * from tblChqReq where ID='$ID'";
        $chqreq=mysqli_query($insightDBLink, $SQL);
        $get=mysqli_fetch_object($chqreq);

        if ($get->Ccy=='') {
            $SQL="select tblStaffInfo.OfficeLocation , tblCountry.Currency
		      from tblStaffInfo, tblCountry
		      where tblStaffInfo.OfficeLocation=tblCountry.ID and 
		  	    tblStaffInfo.LoginName='$get->Requester'";
            $office=mysqli_query($insightDBLink, $SQL);
            $location=mysqli_fetch_object($office);

            $ccy=$location->Currency;
        } else {
            $ccy=$get->Ccy;
        }

        $SQL="select type from tblDebtor where ID='$row->DebtorID'";
        $deb=mysqli_query($insightDBLink, $SQL);
        $debtor_type=mysqli_fetch_object($deb);


        if ($debtor_type->type=='CA') {
            $ReceiveDate=explode("-", $get->ReqDate);
            $date=explode(" ", $ReceiveDate[2]);
            $RD=mktime(0, 0, 0, $ReceiveDate[1], $date[0], $ReceiveDate[0]);
    
            $SQL="insert into tblInvoiceReceipt set 
	      InvoicePaymentID='$row->InvoicePaymentID',
	      PaidType='9',
	      Description='$get->CRRefNo',
	      Ccy='$ccy',
	      Amount='$row->OffSetAmt',
	      ReceiveDate='$RD'";
            mysqli_query($insightDBLink, $SQL);
            $inserted_id=mysqli_insert_id();
        } elseif ($debtor_type->type=='BTN') {
            $ReceiveDate=explode("-", $get->ReqDate);
            $date=explode(" ", $ReceiveDate[2]);
            $RD=mktime(0, 0, 0, $ReceiveDate[1], $date[0], $ReceiveDate[0]);
    
            $SQL="insert into tblInvoiceReceipt_BTN set 
	      InvoicePaymentID='$row->InvoicePaymentID',
	      PaidType='9',
	      Description='$get->CRRefNo',
	      Ccy='$ccy',
	      Amount='$row->OffSetAmt',
	      ReceiveDate='$RD'";
            mysqli_query($insightDBLink, $SQL);
            $inserted_id=mysqli_insert_id();
        } elseif ($debtor_type->type=='BTNA') {
            $ReceiveDate=explode("-", $get->ReqDate);
            $date=explode(" ", $ReceiveDate[2]);
            $RD=mktime(0, 0, 0, $ReceiveDate[1], $date[0], $ReceiveDate[0]);
    
            $SQL="insert into tblInvoiceReceipt_BTNA set 
	      InvoicePaymentID='$row->InvoicePaymentID',
	      PaidType='9',
	      Description='$get->CRRefNo',
	      Ccy='$ccy',
	      Amount='$row->OffSetAmt',
	      ReceiveDate='$RD'";
            mysqli_query($insightDBLink, $SQL);
            $inserted_id=mysqli_insert_id($insightDBLink);
        }

        $sql="update tblChqReqOffset set ReceiptID='$inserted_id' where ID='$row->ID'";
        mysqli_query($insightDBLink, $sql);
    }	//end while
}

function formServiceID($CustID,$SiteSerial,$ServiceID,$ServiceSerial){
	$padsite = 4;
	$padsrv = 2;
	$srvID = $CustID;
	$strno = strval($SiteSerial);
	$serialno = $strno;
	for($z=strlen($strno); $z<$padsite; $z++){
		$serialno = "0".$serialno;
	}
	$srvID .= ".".$serialno;		
	$srvID .= ".".$ServiceID;
	$strno = strval($ServiceSerial);
	$serialno = $strno;
	for($z=strlen($strno); $z<$padsrv; $z++){
		$serialno = "0".$serialno;
	}
	$srvID .= ".".$serialno;		
	return $srvID;
}


