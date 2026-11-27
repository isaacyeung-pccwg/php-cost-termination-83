<?php
$GpsAuth = NULL;
include_once(getenv("INSIGHT_CONFIG"));
global $insight_phpInc_path;
include_once($insight_phpInc_path . "/encrypt.inc.php");
include_once($insight_phpInc_path . "/auth.inc.php");
include_once($insight_phpInc_path . "/function.inc.php");
include_once($insight_phpInc_path . "/email.inc.php");
include_once("CR_Common.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
include_once($_SERVER['DOCUMENT_ROOT'] . '/pctCommon/logger.php');
global $logger;
global $insightDBLink;
global $PHP_AUTH_USER;

$ID = _request_function('ID');
$Approver = _request_function('Approver');
$Frm = _request_function('Frm');
$Action = _request_function('Action');
$CFO_Radio = _request_function('CFO_Radio');
$CfoAppr = _request_function('CfoAppr');
$CFOAppr_Comments = _request_function('CFOAppr_Comments');
$CeoAppr = _request_function('CeoAppr');
$CEOAppr_Comments = _request_function('CEOAppr_Comments');
$FinAppr = _request_function('FinAppr');
$FinAppr_Comments = _request_function('FinAppr_Comments');
$Appr1_Comments = _request_function('Appr1_Comments');
$Appr2_Comments = _request_function('Appr2_Comments');
$Appr3_Comments = _request_function('Appr3_Comments');
$HoldReason = _request_function('HoldReason');
$message = _request_function('message');
$select_str = _request_function('select_str');
$Cc = _request_function('Cc');
$subject = _request_function('subject');
$Appr1_Comments = _request_function('Appr1_Comments');
$FinAppr_Comments = _request_function('FinAppr_Comments');
$Appr3_Comments = _request_function('Appr3_Comments');
$Appr2_Comments = _request_function('Appr2_Comments');
$FinAppr_Comments = _request_function('FinAppr_Comments');
$vChk = _request_function('vChk');
$CfoAppr_Comments = _request_function('CfoAppr_Comments');
$CeoAppr_Comments = _request_function('CeoAppr_Comments');

//echo "<BR>Appr1_comments=".$Appr1_Comments;
//echo "<BR>// modified by  harsh  2009 - 07 - 27  task - hold functon in verifier. Appr2_comments=".$Appr2_Comments;
//echo "<BR>Appr3_comments=".$Appr3_Comments;

// get action date
$date = date("Y-m-d H:i:s");

//---test email duplicate
//$i=0;
//------end test

// get the all info

//===================================
//modified by karen 2004-09-23
$SQL = "SELECT tblChqReq.*, 
    tblChqReqSer.ACName,
    tblVendor.CoName AS VendorName
    FROM tblChqReq 
    LEFT JOIN tblChqReqSer  ON tblChqReqSer.ACCode=tblChqReq.PurchaseType
    LEFT JOIN tblVendor ON tblVendor.ID=tblChqReq.Vendor 
    WHERE tblChqReq.ID='$ID'";
/*
  $SQL="SELECT *
  FROM tblChqReq
  WHERE ID= '$ID' ";
  */
//===================================

$result = mysqli_query($insightDBLink, $SQL);
$matchrow = mysqli_fetch_object($result);
$requester = $matchrow->Requester;
$crref = $matchrow->CRRefNo;
$formtype = $matchrow->Type;
$offset = $matchrow->OffSet;

//===================================
//modified by karen 2004-09-23
$Approver = $matchrow->NoOfApprover;
$Approver1 = $matchrow->Approver1;
$Approver2 = $matchrow->Approver2;
$Approver3 = $matchrow->Approver3;
$ReqDate = $matchrow->ReqDate;

//modified by karen 2004-12-16
$Fin_Verifier = $matchrow->FinVerifiedBy;
$Verifier = $matchrow->VerifiedBy;
$CFO_Approver = trim($matchrow->CFOApprover);
$CEO_Approver = trim($matchrow->CEOApprover);

$SQL = "SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo
       	LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       	WHERE LoginName='$matchrow->Requester'";
$ccy_result = mysqli_query($insightDBLink, $SQL);
$ccy_row = mysqli_fetch_object($ccy_result);
if ($matchrow->Ccy == '') $Ccy = $ccy_row->Ccy;
else $Ccy = $matchrow->Ccy;

$PurchaseID = $matchrow->PurchaseType;
$PurchaseType = $matchrow->ACName;
$ChqAmt = $matchrow->ChqAmt;
$Description = $matchrow->Description;
$Vendor = $matchrow->VendorName;
$Payee = $matchrow->Payee;
$DueDate = $matchrow->DueDate;
$CircuitInfo = $matchrow->CircuitInfo;
$FinApprover = $matchrow->FinApprover;
$Processor = $matchrow->ProcessedBy;
$Processor_2 = $matchrow->ProcessedBy_2;
//===================================

$str = '';

if (trim($Action) == 'approve') {

    // KIT CHU 2011-03-24
    if ($CFO_Radio) {
        $SQL = "UPDATE tblChqReq SET CFOApprover='$CFO_Approver' WHERE ID=" . $ID;
        $list_res = mysqli_query($insightDBLink, $SQL);
    }

    if (EmailFrmAppr('approved')) {

        //echo "<br>$Action<br>";
        //=======KIT CHU ADDED 2011-03-23=================
        if ($CfoAppr == '1') {
            //echo "Inside BU CFO Approver";
            $SQL = "UPDATE tblChqReq SET CFOAppr_Comments='$CFOAppr_Comments', CFOAppStatus ='AO', CFOApprDate='$date', FormStatus='A'
			WHERE ID=" . $ID;

            //echo "<BR>".$SQL;
            $result = mysqli_query($insightDBLink, $SQL);
            if (trim($CEO_Approver) == '') {
                $SQL = "UPDATE tblChqReq SET CFOAppr_Comments='$CFOAppr_Comments', CFOAppStatus='AO', CFOApprDate='$date', FormStatus='A'
				WHERE ID=" . $ID;

                //echo "<BR>".$SQL;
                $result = mysqli_query($insightDBLink, $SQL);
                EmailToProc();
            } else if (trim($CEO_Approver) != '') {
                $SQL = "UPDATE tblChqReq SET CFOAppr_Comments='$CFOAppr_Comments', CFOAppStatus='AO', CFOApprDate='$date', CEOAppStatus='WC', FormStatus='WC'
				WHERE ID=" . $ID;

                //echo "<BR>".$SQL;
                $result = mysqli_query($insightDBLink, $SQL);
                EmailToCEOApprover();
            }//IF !=CEO APPROVER
        }
        //=======KIT CHU ADDED 2011-03-23=================
        //=======RAVI RAI ADDED 9 Aug 2006=================
        else if ($CeoAppr == '1') {
            //echo "Inside CEO Approver";
            $SQL = "UPDATE tblChqReq SET CEOAppr_Comments='$CEOAppr_Comments', CEOAppStatus ='A', CEOApprDate='$date', FormStatus='A'
    	 	WHERE ID=" . $ID;

            //echo "<BR>".$SQL;
            $result = mysqli_query($insightDBLink, $SQL);
            EmailToProc();
        }
        //=======RAVI RAI ADDED 9 Aug 2006=================
        //modified by karen 2004-10-18 - FinAppr_Comments
        else if ($FinAppr == '1') {
            //=======KIT CHU ADDED 2011-03-23=================
            if (trim($CFO_Approver) == '') {
                if (trim($CEO_Approver) == '') {
                    $SQL = "UPDATE tblChqReq SET FinAppr_Comments='$FinAppr_Comments', FinApprStatus='A', FinApprDate='$date', FormStatus='A'
				WHERE ID=" . $ID;

                    //echo "<BR>".$SQL;
                    $result = mysqli_query($insightDBLink, $SQL);
                    EmailToProc();
                } else if (trim($CEO_Approver) != '') {
                    $SQL = "UPDATE tblChqReq SET FinAppr_Comments='$FinAppr_Comments', FinApprStatus='A', FinApprDate='$date',CEOAppStatus='WC', FormStatus='WC'
				WHERE ID=" . $ID;

                    //echo "<BR>".$SQL;
                    $result = mysqli_query($insightDBLink, $SQL);
                    EmailToCEOApprover();
                }//IF !=CEO APPROVER
            } else if (trim($CFO_Approver) != '') {
                $sql = "select 
				Date1, Date2, Date3, VerifiedDate, VerifiedDate2, VerifiedDate3,
				Approver1, Approver2, Approver3, VerifiedBy, VerifiedBy2, VerifiedBy3, CFOApprover
				from tblChqReq 
				where (Approver1=CFOApprover or Approver2=CFOApprover or Approver3=CFOApprover or VerifiedBy=CFOApprover or VerifiedBy2=CFOApprover or VerifiedBy3=CFOApprover) 
				AND CFOApprover <> '' 
				AND CFOApprover IS NOT NULL 
				AND ID=" . $ID;
                //echo $sql."<br>";
                $appresult = mysqli_query($insightDBLink, $sql);
                $approw = mysqli_fetch_object($appresult);
                $HitCFOApprover = mysqli_num_rows($appresult);

                //echo "<br>[".$HitCFOApprover."]<br>";
                if ($HitCFOApprover == 1) {
                    $tmpDate = "";
                    //echo "<br>[".$approw->Approver1."][".$approw->CFOApprover."]<br>";
                    if (($approw->Approver1 == $approw->CFOApprover) && ($tmpDate < $approw->Date1)) $tmpDate = $approw->Date1;
                    if (($approw->Approver2 == $approw->CFOApprover) && ($tmpDate < $approw->Date2)) $tmpDate = $approw->Date2;
                    if (($approw->Approver3 == $approw->CFOApprover) && ($tmpDate < $approw->Date3)) $tmpDate = $approw->Date3;
                    if (($approw->VerifiedBy == $approw->CFOApprover) && ($tmpDate < $approw->VerifiedDate)) $tmpDate = $approw->VerifiedDate;
                    if (($approw->VerifiedBy2 == $approw->CFOApprover) && ($tmpDate < $approw->VerifiedDate2)) $tmpDate = $approw->VerifiedDate2;
                    if (($approw->VerifiedBy3 == $approw->CFOApprover) && ($tmpDate < $approw->VerifiedDate3)) $tmpDate = $approw->VerifiedDate3;

                    if (trim($CEO_Approver) == '') {
                        $SQL = "UPDATE tblChqReq SET FinAppr_Comments='$FinAppr_Comments', FinApprStatus='A', FinApprDate='$date', CFOAppStatus='AO', CFOApprDate='$tmpDate', FormStatus='A'
					WHERE ID=" . $ID;

                        //echo "<BR>".$SQL;
                        $result = mysqli_query($insightDBLink, $SQL);
                        EmailToProc();
                    } else if (trim($CEO_Approver) != '') {
                        $SQL = "UPDATE tblChqReq SET FinAppr_Comments='$FinAppr_Comments', FinApprStatus='A', FinApprDate='$date', CFOAppStatus='AO', CFOApprDate='$tmpDate', CEOAppStatus='WC', FormStatus='WC'
					WHERE ID=" . $ID;

                        //echo "<BR>".$SQL;
                        $result = mysqli_query($insightDBLink, $SQL);
                        EmailToCEOApprover();
                    }
                } else {
                    $SQL = "UPDATE tblChqReq SET FinAppr_Comments='$FinAppr_Comments', FinApprStatus='A', FinApprDate='$date',CFOAppStatus='WO', FormStatus='WO'
				WHERE ID=" . $ID;

                    //echo "<BR>".$SQL;
                    $result = mysqli_query($insightDBLink, $SQL);
                    EmailToCFOApprover();
                }

            }//IF !=CFO APPROVER
            //=======KIT CHU ADDED 2011-03-23=================

            else if (trim($CEO_Approver) == '') {
                $SQL = "UPDATE tblChqReq SET FinAppr_Comments='$FinAppr_Comments', FinApprStatus='A', FinApprDate='$date', FormStatus='A'
    	 	WHERE ID=" . $ID;

                //echo "<BR>".$SQL;
                $result = mysqli_query($insightDBLink, $SQL);
                EmailToProc();
            } else if (trim($CEO_Approver) != '') {
                $SQL = "UPDATE tblChqReq SET FinAppr_Comments='$FinAppr_Comments', FinApprStatus='A', FinApprDate='$date',CEOAppStatus='WC', FormStatus='WC'
    	 	WHERE ID=" . $ID;

                //echo "<BR>".$SQL;
                $result = mysqli_query($insightDBLink, $SQL);
                EmailToCEOApprover();

            }//IF !=CEO APPROVER
        }//END IF FIN APPR==1
        else {
            //modified by karen 2004-10-18 Comments
            if ($matchrow->Approver1 == $PHP_AUTH_USER) {
                $str = "Appr1_Comments='$Appr1_Comments', Status1='A', Date1='" . $date . "', ";

                if ($matchrow->Approver2 && $matchrow->Status2 == '0') {
                    $str .= "Status2='W', FormStatus='W' ";
                    //=================================
                    //modified by karen 2005-01-21
                    EmailToAppr();
                    //=================================
                } else if ($matchrow->Approver3 && $matchrow->Status3 == '0') {
                    $str .= "Status3='W', FormStatus='W' ";
                    //=================================
                    //modified by karen 2005-01-21
                    EmailToAppr();
                    //=================================
                } else $str .= "FormStatus='W' ";
            } else if ($matchrow->Approver2 == $PHP_AUTH_USER) {
                $str .= "Appr2_Comments='$Appr2_Comments', Status2='A' , Date2='" . $date . "', ";

                if ($matchrow->Approver3 && $matchrow->Status3 == '0') {
                    $str .= "Status3='W', FormStatus='W' ";
                    //=================================
                    //modified by karen 2005-01-21
                    EmailToAppr();
                    //=================================
                } else $str .= "FormStatus='W' ";
            } else if ($matchrow->Approver3 == $PHP_AUTH_USER) {
                $str .= "Appr3_Comments='$Appr3_Comments', Status3='A' , Date3='" . $date . "', ";

                $str .= "FormStatus='W' ";
            }

            //modified by karen 2004-10-18
            $SQL = "UPDATE tblChqReq SET ";
            $SQL .= $str . " WHERE ID=" . $ID;

            //echo "<BR>".$SQL;

            $result = mysqli_query($insightDBLink, $SQL);


            //check if all approver approve the request
            $SQL = "SELECT NoOfApprover, Status1, Status2, Status3
      		  FROM tblChqReq
      		  WHERE ID= '$ID' ";
            $result = mysqli_query($insightDBLink, $SQL);
            $chkrow = mysqli_fetch_object($result);

            $num = $chkrow->NoOfApprover;
            $allappr = 0;


            //=================================
            //modified by karen 2004-11-26
            $SQL = "SELECT FinApprover FROM tblChqReq where ID='$ID'";
            $fa_res = mysqli_query($insightDBLink, $SQL);
            $fa_row = mysqli_fetch_object($fa_res);
            //=================================

            if ($num == 1) {
                if ($chkrow->Status1 == 'A') {
                    $SQL = "UPDATE tblChqReq SET FormStatus='VF' WHERE ID= '$ID' ";

                    $result = mysqli_query($insightDBLink, $SQL);
                    $allappr = 1;
                    if ($offset == 'Y') Create_Receipt_during_ApproveCR($ID);

                    //modified by karen 2004-12-17
                    EmailToVeri();


                }
            } else if ($num == 2) {
                if ($chkrow->Status1 == 'A' && $chkrow->Status2 == 'A') {
                    $SQL = "UPDATE tblChqReq SET FormStatus='VF' WHERE ID= '$ID' ";

                    $result = mysqli_query($insightDBLink, $SQL);
                    $allappr = 1;
                    if ($offset == 'Y') Create_Receipt_during_ApproveCR($ID);

                    //=================================
                    //modified by karen 2004-11-26
                    EmailToVeri();
                    //=================================
                }
            } else if ($num == 3) {
                if ($chkrow->Status1 == 'A' && $chkrow->Status2 == 'A' && $chkrow->Status3 == 'A') {
                    $SQL = "UPDATE tblChqReq SET FormStatus='VF' WHERE ID= '$ID' ";
                    $result = mysqli_query($insightDBLink, $SQL);
                    $allappr = 1;
                    if ($offset == 'Y') Create_Receipt_during_ApproveCR($ID);

                    //=================================
                    //modified by karen 2004-11-26
                    EmailToVeri();
                    //=================================
                }
            }


        }//end if-else
    }
    $error = 0;
} else if (trim($Action) == 'deny') {

    if (EmailFrmAppr('denied')) {

        //========================
        //modified by karen 2004-09-23
        if ($FinAppr == '1') {
            //modified by karen 2004-10-18 - FinAppr_Comments
            $SQL = "UPDATE tblChqReq SET FinAppr_Comments='$FinAppr_Comments', FinApprStatus='D', FinApprDate='$date', FormStatus='D'
    	 		WHERE ID=" . $ID;

            //echo "<BR>".$SQL;
            $result = mysqli_query($insightDBLink, $SQL);
        } else if ($CfoAppr == '1') {
            //modified by karen 2004-10-18 - FinAppr_Comments
            $SQL = "UPDATE tblChqReq SET CFOAppStatus ='D',CFOAppr_Comments='$CfoAppr_Comments',CFOApprDate ='$date', FormStatus='D'
    	 		WHERE ID=" . $ID;

            //echo "<BR>".$SQL;
            $result = mysqli_query($insightDBLink, $SQL);
        } else if ($CeoAppr == '1') {
            //modified by karen 2004-10-18 - FinAppr_Comments
            $SQL = "UPDATE tblChqReq SET CEOAppStatus ='D',CEOAppr_Comments='$CeoAppr_Comments',CEOApprDate ='$date', FormStatus='D'
    	 		WHERE ID=" . $ID;

            //echo "<BR>".$SQL;
            $result = mysqli_query($insightDBLink, $SQL);

        } else {
            //modified by karen 2004-10-18 - Comments

            if ($matchrow->Approver1 == $PHP_AUTH_USER) {
                $str = "Appr1_Comments='$Appr1_Comments', Status1='D', Date1='" . $date . "', FormStatus='D'";
            } else if ($matchrow->Approver2 == $PHP_AUTH_USER) {
                $str .= "Appr2_Comments='$Appr2_Comments', Status2='D' , Date2='" . $date . "', FormStatus='D'";
            } else if ($matchrow->Approver3 == $PHP_AUTH_USER) {
                $str .= "Appr3_Comments='$Appr3_Comments', Status3='D' , Date3='" . $date . "', FormStatus='D'";
            }
            $SQL = "UPDATE tblChqReq SET ";
            $SQL .= $str . " WHERE ID=" . $ID;
            $result = mysqli_query($insightDBLink, $SQL);

        }//end if-else

        $error = 0;
    }
} else if (trim($Action) == 'hold') {

    if (EmailFrmAppr('on hold')) {

        if ($FinAppr == '1') {
            //modified by karen 2004-10-11 remove $comments

            $SQL = "UPDATE tblChqReq SET FinApprStatus='H', HoldReason='$HoldReason', FinApprDate='$date', FormStatus='H'
    	 		WHERE ID=" . $ID;

            //echo "<BR>".$SQL;
            $result = mysqli_query($insightDBLink, $SQL);
        } //modified by karen 2004-10-11 remove $comments
        else if ($CfoAppr == '1') {


            $SQL = "UPDATE tblChqReq SET CFOAppStatus ='H', HoldReason='$HoldReason', CFOApprDate ='$date', FormStatus='H'
    	 		WHERE ID=" . $ID;

            //echo "<BR>".$SQL;
            $result = mysqli_query($insightDBLink, $SQL);

        } else if ($CeoAppr == '1') {


            $SQL = "UPDATE tblChqReq SET CEOAppStatus ='H', HoldReason='$HoldReason', CEOApprDate ='$date', FormStatus='H'
    	 		WHERE ID=" . $ID;

            //echo "<BR>".$SQL;
            $result = mysqli_query($insightDBLink, $SQL);

        } else if ($vChk == '1') {    //  modified by  harsh  2008 - 08 - 27  task - 524

            if ($matchrow->VerifiedBy == $PHP_AUTH_USER) {
                $str = "VerifiedStatus='H', verifieddate='" . $date . "', FormStatus='H', HoldReason='$HoldReason'";
            } else if ($matchrow->VerifiedBy2 == $PHP_AUTH_USER) {
                $str = "VerifiedStatus2='H', verifieddate2='" . $date . "', FormStatus='H', HoldReason='$HoldReason'";
            } else if ($matchrow->VerifiedBy3 == $PHP_AUTH_USER) {
                $str = "VerifiedStatus2='H', verifieddate2='" . $date . "', FormStatus='H', HoldReason='$HoldReason'";
            }

            $SQL = "UPDATE tblChqReq SET ";
            $SQL .= $str . " WHERE ID=" . $ID;
            //echo "<BR>".$SQL;
            $result = mysqli_query($insightDBLink, $SQL);

        } else {
            if ($matchrow->Approver1 == $PHP_AUTH_USER) {
                $str = "Status1='H', Date1='" . $date . "', FormStatus='H', HoldReason='$HoldReason'";
            } else if ($matchrow->Approver2 == $PHP_AUTH_USER) {
                $str .= "Status2='H' , Date2='" . $date . "', FormStatus='H', HoldReason='$HoldReason'";
            } else if ($matchrow->Approver3 == $PHP_AUTH_USER) {
                $str .= "Status3='H' , Date3='" . $date . "', FormStatus='H', HoldReason='$HoldReason'";
            }
            //modified by karen 2004-10-11 remove $comments


            $SQL = "UPDATE tblChqReq SET ";
            $SQL .= $str . " WHERE ID=" . $ID;
            $logger->debug("$SQL");
            //echo "<BR>".$SQL;
            $result = mysqli_query($insightDBLink, $SQL);

        }//end if-else
        $error = 0;
    }
} else {
    echo "error";
    $error = 1;

}

function EmailFrmAppr($type)
{
    global $insightDBLink;

    global $requester;
    global $PHP_AUTH_USER;
    global $ID;
    global $crref;
    global $formtype;
    global $server_path;
    global $insight_root;
    global $HoldReason;

    //modified by karen 2004-10-18
    global $Appr1_Comments;
    global $Appr2_Comments;
    global $Appr3_Comments;
    global $FinAppr_Comments;

    //modified by karen 2004-10-19
    global $FinAppr;
    global $CfoAppr;
    global $CeoAppr;
    //RAVI RAI ADDED 9 AUG 2006


    //---test email duplicate
    //global $i;
    //global $date;
    //$test_rpt[]='karenm@corporate-access.com';
    //$test_sub=$crref."-- test i vlue : ".$i."--".$date;
    //$test_msg="test";
    //$test_hd='karenm@corporate-access.com';
    //$test_Title='karenm@corporate-access.com';
    //smtp_mail($test_rpt, $test_sub, $test_msg, $test_hd, $test_Title);
    //------end test

    //send email to requester

    //get requester email
    $SQL = "SELECT Email 
      FROM tblStaffInfo
      WHERE LoginName='$requester'";
    $result = mysqli_query($insightDBLink, $SQL);
    $reqrow = mysqli_fetch_object($result);


    //get approver name & email
    $SQL = "SELECT Email, StaffNameFirst, StaffNameLast, StaffNickname      
      FROM tblStaffInfo
      WHERE LoginName='$PHP_AUTH_USER'";
    $result = mysqli_query($insightDBLink, $SQL);
    $approw = mysqli_fetch_object($result);
    if ($approw->StaffNickname == '')
        $FromTitle = $approw->StaffNameLast . " " . $approw->StaffNameFirst;
    else
        $FromTitle = $approw->StaffNickname . " " . $approw->StaffNameLast;


    // recipients
    $recipient[] = $reqrow->Email;


    // get logistic offcer email if the payment requisition has
    // no good rec reason
    $SQL = "SELECT NoRecReason FROM tblChqReq WHERE ID='$ID'";
    $rec_res = mysqli_query($insightDBLink, $SQL);
    $rec_row = mysqli_fetch_object($rec_res);
    if ($rec_row->NoRecReason) {
        $SQL = "SELECT tblStaffInfo.Email FROM tblStaffGps
    				LEFT JOIN tblStaffInfo ON tblStaffInfo.LoginName=tblStaffGps.LoginName
   	   			WHERE tblStaffGps.GroupID='LG'";
        //echo $SQL."<br>";
        $lg_res = mysqli_query($insightDBLink, $SQL);

        while ($lg_row = mysqli_fetch_object($lg_res)) {
            $Cc[] = $lg_row->Email;
        }
    }

    //=================================
    //modified by karen 2004-10-19
    if ($type == 'denied' || $type == 'on hold') {
        //need to send alert to verifier, fin. verifier and all approvers
        //modified by karen 2005-05-03 sent to verifier 2 and verifier 3 also
        $SQL = "SELECT 
    		Approver1, Status1,
    		Approver2, Status2,
    		Approver3, Status3,
			Verifiedby, VerifiedStatus,
			Verifiedby2, VerifiedStatus2,
			Verifiedby3, VerifiedStatus3,
    		v1.Email as Veri_Email, 
    		v2.Email as FinVeri_Email,
    		v3.Email as Veri_Email2,
    		v4.Email as Veri_Email3,
    		a1.Email as Appr1_Email,
    		a2.Email as Appr2_Email,
    		a3.Email as Appr3_Email
    		FROM tblChqReq
    		LEFT JOIN tblStaffInfo v1 on v1.LoginName=tblChqReq.VerifiedBy
    		LEFT JOIN tblStaffInfo v2 on v2.LoginName=tblChqReq.FinVerifiedBy
    		LEFT JOIN tblStaffInfo v3 on v3.LoginName=tblChqReq.VerifiedBy2
    		LEFT JOIN tblStaffInfo v4 on v4.LoginName=tblChqReq.VerifiedBy3
    		LEFT JOIN tblStaffInfo a1 on a1.LoginName=tblChqReq.Approver1
    		LEFT JOIN tblStaffInfo a2 on a1.LoginName=tblChqReq.Approver2
    		LEFT JOIN tblStaffInfo a3 on a1.LoginName=tblChqReq.Approver3
    		WHERE tblChqReq.ID='$ID'
    		";
        $prev_res = mysqli_query($insightDBLink, $SQL);
        $prev_row = mysqli_fetch_object($prev_res);
        if ($prev_row->Veri_Email) $Cc[] = $prev_row->Veri_Email;
        if ($prev_row->Veri_Email2) $Cc[] = $prev_row->Veri_Email2;
        if ($prev_row->Veri_Email3) $Cc[] = $prev_row->Veri_Email3;

        if ($prev_row->FinVeri_Email) $Cc[] = $prev_row->FinVeri_Email;
        if ($prev_row->Appr1_Email && $prev_row->Status1 == 'A' && $prev_row->Approver1 != '$PHP_AUTH_USER') $Cc[] = $prev_row->Appr1_Email;
        if ($prev_row->Appr2_Email && $prev_row->Status2 == 'A' && $prev_row->Approver2 != '$PHP_AUTH_USER') $Cc[] = $prev_row->Appr2_Email;
        if ($prev_row->Appr3_Email && $prev_row->Status3 == 'A' && $prev_row->Approver3 != '$PHP_AUTH_USER') $Cc[] = $prev_row->Appr3_Email;

    }//end if
    //=================================

    // subject
    $subject = "Your Payment Requisition : " . $crref . " is " . $type;

    // sender mail
    $headers = $approw->Email;


    // message
    $message = "This is to notify you that your payment requisition application is " . $type . " by ";
    $message .= $FromTitle . "\r\n";
    $message .= "Reference number : ";
    $message .= $crref . "\r\n";
    if ($type == 'on hold') {
        $message .= "Hold Reason : $HoldReason\r\n";
    }

    //=========================================
    //modified by karen 2004-10-18
    if (!$Appr1_Comments) $select_str = ", Appr1_Comments";
    if (!$Appr2_Comments) $select_str .= ", Appr2_Comments";
    if (!$Appr3_Comments) $select_str .= ", Appr3_Comments";
    if (!$FinAppr_Comments) $select_str .= ", FinAppr_Comments";


    //modified by karen 2005-01-21 - add Veri_Comments2, Veri_Comments3
    $SQL = "Select Veri_Comments, Veri_Comments2, Veri_Comments3, FinVeri_Comments $select_str
     		FROM tblChqReq WHERE ID='$ID'";
    $comment_res = mysqli_query($insightDBLink, $SQL);
    $comment_row = mysqli_fetch_object($comment_res);
    $Veri_Comments = $comment_row->Veri_Comments;
    $Veri_Comments2 = $comment_row->Veri_Comments2;
    $Veri_Comments3 = $comment_row->Veri_Comments3;
    $FinVeri_Comments = $comment_row->FinVeri_Comments;
    if (!$Appr1_Comments) $Appr1_Comments = $comment_row->Appr1_Comments;
    if (!$Appr2_Comments) $Appr2_Comments = $comment_row->Appr2_Comments;
    if (!$Appr3_Comments) $Appr3_Comments = $comment_row->Appr3_Comments;
    if (!$FinAppr_Comments) $FinAppr_Comments = $comment_row->FinAppr_Comments;

    if ($Veri_Comments) {
        $message .= "\nComments from verifier 1: ";
        $message .= $Veri_Comments . "\r\n\n";
    }
    if ($Veri_Comments2) {
        $message .= "\nComments from verifier 2: ";
        $message .= $Veri_Comments2 . "\r\n\n";
    }
    if ($Veri_Comments3) {
        $message .= "\nComments from verifier 3: ";
        $message .= $Veri_Comments3 . "\r\n\n";
    }
    if ($FinVeri_Comments) {
        $message .= "\nComments from financial verifier : ";
        $message .= $FinVeri_Comments . "\r\n\n";
    }
    if ($Appr1_Comments) {
        $message .= "\nComments from approver 1 : ";
        $message .= $Appr1_Comments . "\r\n\n";
    }
    if ($Appr2_Comments) {
        $message .= "\nComments from approver 2 : ";
        $message .= $Appr2_Comments . "\r\n\n";
    }
    if ($Appr3_Comments) {
        $message .= "\nComments from approver 3 : ";
        $message .= $Appr3_Comments . "\r\n\n";
    }
    if ($FinAppr_Comments) {
        $message .= "\nComments from financial approver : ";
        $message .= $FinAppr_Comments . "\r\n\n";
    }
    //=========================================

    //============================================================
    //modified by karen 2005-03-03
    $message .= "************************************************************\r\n";
    $message .= "Please Note: If clicking on the URL does not work, \r\n";
    $message .= "please copy and paste the entire URL in your browser window\r\n";
    $message .= "************************************************************\r\n";
    //============================================================

    //modified by karen 2004-12-16 : add show=1
    if ($formtype == 'Cost') {
        $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/Cost_ShowRec.php?show=1&ID=";
    } else {
        $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/ShowRec.php?show=1&ID=";
    }
    $message .= $ID;
    if ($type == 'approved') {
        $message .= "&Action=appr";
    } else if ($type == 'denied') {
        $message .= "&Action=den";
    } else if ($type == 'on hold') {
        $message .= "&Action=hold";
    }

    /*$headers .= "From: <$sender>\n";
    $headers .= "X-Sender: <$sender>\n";
    $headers .= "Return-Path: <$sender>\n"; // Return path for errors
    */

    // here I send the email
    if (smtp_mailcc($recipient, $recipient, $subject, $message, $headers, $FromTitle, $Cc)) {
        $send = 1;
        return true;
    } else {
        $send = 0;
        return false;
    }
}


//modified by karen 2004-09-23
function EmailToFinAppr()
{
    global $insightDBLink;

    global $requester;
    global $Approver;
    global $Approver1;
    global $Approver2;
    global $Approver3;
    global $PHP_AUTH_USER;
    global $ID;
    global $crref;
    global $ReqDate;

    global $server_path;
    global $insight_root;
    global $HoldReason;
    global $formtype;

    global $Ccy;
    global $PurchaseType;
    global $PurchaseID;
    global $ChqAmt;
    global $Description;
    global $Vendor;
    global $Payee;
    global $DueDate;
    global $CircuitInfo;
    global $FinApprover;


    // get requester location currency
    $SQL = "SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
   		LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID 
   		WHERE LoginName='$requester'";
    $ccy_result = mysqli_query($insightDBLink, $SQL);
    $ccy_row = mysqli_fetch_object($ccy_result);

    //get requester email
    $SQL = "SELECT Email, StaffNameFirst, StaffNameLast, StaffNickname 
  	  FROM tblStaffInfo
  	  WHERE LoginName='$requester'";
    $result = mysqli_query($insightDBLink, $SQL);
    $reqrow = mysqli_fetch_object($result);
    if ($reqrow->StaffNickname == '')
        $FromTitle = $reqrow->StaffNameLast . " " . $reqrow->StaffNameFirst;
    else
        $FromTitle = $reqrow->StaffNickname . " " . $reqrow->StaffNameLast;


    //create FIN. approver email
    $SQL = "SELECT Email FROM tblStaffInfo
  	  WHERE LoginName='$FinApprover'";
    //echo "<BR>SQL=".$SQL;
    $result = mysqli_query($insightDBLink, $SQL);
    $row = mysqli_fetch_object($result);
    $recipient[] = $row->Email;


    $SQL = "SELECT * FROM tblChqReq WHERE ID='$ID'";
    //echo "<BR>".$SQL;
    $sql_res = mysqli_query($insightDBLink, $SQL);
    $matchrow = mysqli_fetch_object($sql_res);

    // subject
    //===============================
    //modified by karen 2004-10-21
    if ($matchrow->UrgentReason) $subject = "*** URGENT CASE *** ";
    //===============================

    $subject .= "Payment Requisition Application : " . $crref . " is waiting for your approval (Financial)";

    // sender mail
    $headers = $reqrow->Email;

    $message = '';

    // message
    //========================================
    //modified by karen 2004-10-21
    if ($matchrow->UrgentReason) {
        $message .= "********************\r\n";
        $message .= "Urgent Case !!!!!!!\r\n";
        $message .= "********************\r\n";
    }
    //========================================
    $message .= "This is the email application from ";
    $message .= $headers . " who is waiting for your (Financial) approval\r\n\n";
    $message .= "Reference number : ";
    $message .= $crref . "\r\n";
    $message .= "Request Date : " . $ReqDate . "\r\n";
    $message .= "Requester : " . $FromTitle . "\r\n\n";

    $message .= "Type : $formtype";
    if ($formtype == 'Cost' || $formtype == 'Cost_R' || $formtype == 'General') $message .= " ($PurchaseType)";
    else if ($formtype == 'Capex') {
        $SQL = "SELECT Name FROM tblCapexSer WHERE BudgetNo='$PurchaseID'";
        $c_res = mysqli_query($insightDBLink, $SQL);
        $c_row = mysqli_fetch_object($c_res);
        $message .= " ($c_row->Name)";
    }
    $message .= "\r\n";
    $message .= "Amount : $Ccy $ChqAmt\r\n";
    $message .= "Payment Description : " . $Description . "\r\n";

    if ($CircuitInfo == 'Y') {
        $SQL = "SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSale.CircuitPrefix, Amount 
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSale ON tblChqReqCost.CircuitID=tblSale.CircuitID
  	      WHERE ChqReqID='$ID'";
        /*
  	    $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSWO.CircuitPrefix, Amount
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSWO ON tblChqReqCost.CircuitID=tblSWO.CircuitID
  	      WHERE ChqReqID='$ID'";
           */
        $cir_result = mysqli_query($insightDBLink, $SQL);

        $number = mysqli_num_rows($cir_result);
        if ($number) {
            $message .= "\nDestails: \r\n";
            $message .= "============\r\n";
        }

        while ($row = mysqli_fetch_object($cir_result)) {
            if ($row->Customer == 'CA_USE') {
                // get description
                $SQL = "SELECT Description FROM tblIntUse WHERE ID='$row->CircuitID'";
                $des_res = mysqli_query($insightDBLink, $SQL);
                $des_row = mysqli_fetch_object($des_res);
                $CircuitName = $des_row->Description;
            } else {
                //Chk if it is BTNA Product
                $SQL = "SELECT tblSale.ProductID, tblSale.siteserial, tblSale.serviceid, 
                      		tblSale.serviceserial 
                      		FROM tblSale
            	  		WHERE CircuitID='$row->CircuitID'";

                /*
                      $SQL="SELECT tblSWO.ProductID, tblSWO.siteserial, tblSWO.serviceid,
                      		tblSWO.serviceserial
                      		FROM tblSWO
            	  		WHERE CircuitID='$row->CircuitID'";
            	    */
                $btna_result = mysqli_query($insightDBLink, $SQL);
                $btna_row = mysqli_fetch_object($btna_result);

                //modified by karen 2004-10-05
                if ($btna_row->siteserial && $btna_row->serviceid && $btna_row->serviceserial) $CircuitName = formServiceID($row->Customer, $btna_row->siteserial, $btna_row->serviceid, $btna_row->serviceserial);
                else $CircuitName = $row->Customer . "-" . $row->CircuitID . "-" . $row->CircuitPrefix;


            }

            $message .= "Customer: " . $row->CustomerName . " : " . $CircuitName . "\r\n";
            $message .= "Charge: " . $Ccy . " " . number_format($row->Amount, 2) . "\r\n\n";


        }


    }

    $message .= "Vendor : " . $Vendor . "\r\n";
    if ($Payee) $message .= "Payee : " . $Payee . "\r\n";
    $message .= "Payment Due Date : " . $DueDate . "\r\n";


    //=========================================
    //modified by karen 2004-10-18
    if (!$Appr1_Comments) $select_str = ", Appr1_Comments";
    if (!$Appr2_Comments) $select_str .= ", Appr2_Comments";
    if (!$Appr3_Comments) $select_str .= ", Appr3_Comments";
    if (!$FinAppr_Comments) $select_str .= ", FinAppr_Comments";


    $SQL = "Select Veri_Comments, FinVeri_Comments $select_str
     		FROM tblChqReq WHERE ID='$ID'";
    $comment_res = mysqli_query($insightDBLink, $SQL);
    $comment_row = mysqli_fetch_object($comment_res);
    $Veri_Comments = $comment_row->Veri_Comments;
    $FinVeri_Comments = $comment_row->FinVeri_Comments;
    if (!$Appr1_Comments) $Appr1_Comments = $comment_row->Appr1_Comments;
    if (!$Appr2_Comments) $Appr2_Comments = $comment_row->Appr2_Comments;
    if (!$Appr3_Comments) $Appr3_Comments = $comment_row->Appr3_Comments;
    if (!$FinAppr_Comments) $FinAppr_Comments = $comment_row->FinAppr_Comments;

    if ($Veri_Comments) {
        $message .= "\nComments from verifier : ";
        $message .= $Veri_Comments . "\r\n\n";
    }
    if ($FinVeri_Comments) {
        $message .= "\nComments from financial verifier : ";
        $message .= $FinVeri_Comments . "\r\n\n";
    }
    if ($Appr1_Comments) {
        $message .= "\nComments from approver 1 : ";
        $message .= $Appr1_Comments . "\r\n\n";
    }
    if ($Appr2_Comments) {
        $message .= "\nComments from approver 2 : ";
        $message .= $Appr2_Comments . "\r\n\n";
    }
    if ($Appr3_Comments) {
        $message .= "\nComments from approver 3 : ";
        $message .= $Appr3_Comments . "\r\n\n";
    }
    if ($FinAppr_Comments) {
        $message .= "\nComments from financial approver : ";
        $message .= $FinAppr_Comments . "\r\n\n";
    }
    //=========================================

    //============================================================
    //modified by karen 2005-03-03
    $message .= "************************************************************\r\n";
    $message .= "Please Note: If clicking on the URL does not work, \r\n";
    $message .= "please copy and paste the entire URL in your browser window\r\n";
    $message .= "************************************************************\r\n";
    //============================================================


    if ($formtype == 'Cost') {
        $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/Cost_ShowSubmit.php?&ID=";
    } //modified by karen 20004-07-13
    else if ($formtype == 'Cost_R') {
        $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/CostR_ShowSubmit.php?Act=view&ID=";

    } //end - modified by karen 20004-07-13

    else {
        $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/ShowSubmit.php?&ID=";
    }
    $message .= $ID . "&Action=new&FinAppr=1&Frm=Outlook\r\n\n";


    //==============================================
    //modified by karen 2004-11-15
    $message .= "For BlackBerry / Pocket PC user, please click below :\r\n";
    if ($formtype == 'Cost') {
        $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/PktPC/Cost_ShowSubmit.php?&ID=";
    } //modified by karen 20004-07-13
    else if ($formtype == 'Cost_R') {
        $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/PktPC/CostR_ShowSubmit.php?Act=view&ID=";
    } //end - modified by karen 20004-07-13
    else {
        $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/PktPC/ShowSubmit.php?&ID=";
    }
    $message .= $ID . "&Action=new&FinAppr=1\r\n\n";
    //==============================================


    // here I send the email
    if (smtp_mail($recipient, $subject, $message, $headers, $FromTitle)) {
        $send = 1;

    } else {
        $send = 0;

    }

    return $send;
}

//end modified by karen 2004-09-23

//===========================================
// modified by karen 2004-09-23
// send to processor
function EmailToProc()
{
    global $insightDBLink;


    global $requester;
    global $Fin_Verifier;
    global $ID;
    global $crref;
    global $ReqDate;
    global $PurchaseType;
    global $PurchaseID;
    global $Processor;
    global $Processor_2;
    global $PHP_AUTH_USER;

    global $Ccy;
    global $ChqAmt;
    global $Description;
    global $Vendor;
    global $Payee;
    global $DueDate;

    global $Verifier;
    global $server_path;
    global $insight_root;


    // get requester location currency
    $SQL = "SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
   	LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID 
   	WHERE LoginName='$requester'";
    $ccy_result = mysqli_query($insightDBLink, $SQL);
    $ccy_row = mysqli_fetch_object($ccy_result);

    //get requester email
    $SQL = "SELECT Email, StaffNameFirst, StaffNameLast, StaffNickname 
  	  FROM tblStaffInfo
  	  WHERE LoginName='$requester'";
    $result = mysqli_query($insightDBLink, $SQL);
    $reqrow = mysqli_fetch_object($result);
    if ($reqrow->StaffNickname == '')
        $FromTitle = $reqrow->StaffNameLast . " " . $reqrow->StaffNameFirst;
    else
        $FromTitle = $reqrow->StaffNickname . " " . $reqrow->StaffNameLast;

    //get processor email
    //get requester name & email
    $SQL = "SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email  
   	   FROM tblStaffInfo
   	   WHERE LoginName='$Processor'";

    $proc_result = mysqli_query($insightDBLink, $SQL);
    $proc_row = mysqli_fetch_object($proc_result);
    $proc_email = $proc_row->Email;
    $recipient[] = $proc_email;

    //get payment processor email
    //get requester name & email
    $SQL = "SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email  
   	   FROM tblStaffInfo
   	   WHERE LoginName='$Processor_2'";

    $proc_result = mysqli_query($insightDBLink, $SQL);
    $proc_row = mysqli_fetch_object($proc_result);
    $proc_email = $proc_row->Email;
    $recipient[] = $proc_email;
    //==============================================

    $SQL = "SELECT * FROM tblChqReq WHERE ID='$ID'";
    //echo "<BR>".$SQL;
    $sql_res = mysqli_query($insightDBLink, $SQL);
    $approw = mysqli_fetch_object($sql_res);

    $Type = $approw->Type;

    // subject
    //===============================
    //modified by karen 2004-10-21
    if ($approw->UrgentReason) $subject = "*** URGENT CASE *** ";
    //===============================


    $subject .= "Payment Requisition : " . $crref . " is waiting for your process";

    // sender mail
    $headers = $reqrow->Email;

    // message
    //========================================
    //modified by karen 2004-10-21
    if ($approw->UrgentReason) {
        $message .= "********************\r\n";
        $message .= "Urgent Case !!!!!!!\r\n";
        $message .= "********************\r\n";
    }
    //========================================

    $message .= "This is the email application from ";

    $message .= $headers . " who is waiting for your process\r\n\n";

    $message .= "Reference number : ";
    $message .= $crref . "\r\n";
    $message .= "Request Date : " . $ReqDate . "\r\n";
    $message .= "Requester : " . $FromTitle . "\r\n\n";
    $message .= "Type : $Type";
    if ($Type == 'Cost' || $Type == 'Cost_R' || $Type == 'General') $message .= " ($PurchaseType)";
    else if ($Type == 'Capex') {
        $SQL = "SELECT Name FROM tblCapexSer WHERE BudgetNo='$PurchaseID'";
        $c_res = mysqli_query($insightDBLink, $SQL);
        $c_row = mysqli_fetch_object($c_res);
        $message .= " ($c_row->Name)";
    }
    $message .= "\r\n";
    $message .= "Amount : $Ccy $ChqAmt\r\n";
    $message .= "Payment Description : " . $Description . "\r\n";

    if ($approw->CircuitInfo == 'Y') {
        $SQL = "SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSale.CircuitPrefix, Amount 
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSale ON tblChqReqCost.CircuitID=tblSale.CircuitID
  	      WHERE ChqReqID='$ID'";

        /*
  	    $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSWO.CircuitPrefix, Amount
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSWO ON tblChqReqCost.CircuitID=tblSWO.CircuitID
  	      WHERE ChqReqID='$ID'";
            */

        $cir_result = mysqli_query($insightDBLink, $SQL);

        $number = mysqli_num_rows($cir_result);
        if ($number) {
            $message .= "\nDestails: \r\n";
            $message .= "============\r\n";
        }

        while ($row = mysqli_fetch_object($cir_result)) {
            if ($row->Customer == 'CA_USE') {
                // get description
                $SQL = "SELECT Description FROM tblIntUse WHERE ID='$row->CircuitID'";
                $des_res = mysqli_query($insightDBLink, $SQL);
                $des_row = mysqli_fetch_object($des_res);
                $CircuitName = $des_row->Description;
            } else {
                //Chk if it is BTNA Product
                $SQL = "SELECT tblSale.ProductID, tblSale.siteserial, tblSale.serviceid, 
                      		tblSale.serviceserial 
                      		FROM tblSale
            	  		WHERE CircuitID='$row->CircuitID'";

                /*
                      $SQL="SELECT tblSWO.ProductID, tblSWO.siteserial, tblSWO.serviceid,
                      		tblSWO.serviceserial
                      		FROM tblSWO
            	  		WHERE CircuitID='$row->CircuitID'";
            	      */

                $btna_result = mysqli_query($insightDBLink, $SQL);
                $btna_row = mysqli_fetch_object($btna_result);

                //modified by karen 2004-10-05
                if ($btna_row->siteserial && $btna_row->serviceid && $btna_row->serviceserial) $CircuitName = formServiceID($row->Customer, $btna_row->siteserial, $btna_row->serviceid, $btna_row->serviceserial);
                else $CircuitName = $row->Customer . "-" . $row->CircuitID . "-" . $row->CircuitPrefix;


            }

            $message .= "Customer: " . $row->CustomerName . " : " . $CircuitName . "\r\n";
            $message .= "Charge: " . $Ccy . " " . number_format($row->Amount, 2) . "\r\n\n";


        }


    }

    $message .= "Vendor : " . $Vendor . "\r\n";
    if ($Payee) $message .= "Payee : " . $Payee . "\r\n";
    $message .= "Payment Due Date : " . $DueDate . "\r\n";

    //=========================================
    //modified by karen 2004-10-18
    if (!$Appr1_Comments) $select_str = ", Appr1_Comments";
    if (!$Appr2_Comments) $select_str .= ", Appr2_Comments";
    if (!$Appr3_Comments) $select_str .= ", Appr3_Comments";
    if (!$FinAppr_Comments) $select_str .= ", FinAppr_Comments";


    //=========================================
    //modified by karen 2005-01-21
    $SQL = "Select Veri_Comments, Veri_Comments2, Veri_Comments3, FinVeri_Comments $select_str
     		FROM tblChqReq WHERE ID='$ID'";
    $comment_res = mysqli_query($insightDBLink, $SQL);
    $comment_row = mysqli_fetch_object($comment_res);
    $Veri_Comments = $comment_row->Veri_Comments;
    $Veri_Comments2 = $comment_row->Veri_Comments2;
    $Veri_Comments3 = $comment_row->Veri_Comments3;
    $FinVeri_Comments = $comment_row->FinVeri_Comments;
    if (!$Appr1_Comments) $Appr1_Comments = $comment_row->Appr1_Comments;
    if (!$Appr2_Comments) $Appr2_Comments = $comment_row->Appr2_Comments;
    if (!$Appr3_Comments) $Appr3_Comments = $comment_row->Appr3_Comments;
    if (!$FinAppr_Comments) $FinAppr_Comments = $comment_row->FinAppr_Comments;

    if ($Veri_Comments) {
        $message .= "\nComments from verifier 1: ";
        $message .= $Veri_Comments . "\r\n\n";
    }
    //=========================================
    //modified by karen 2005-01-21
    if ($Veri_Comments2) {
        $message .= "\nComments from verifier 2: ";
        $message .= $Veri_Comments2 . "\r\n\n";
    }
    if ($Veri_Comments3) {
        $message .= "\nComments from verifier 3: ";
        $message .= $Veri_Comments3 . "\r\n\n";
    }
    //=========================================
    if ($FinVeri_Comments) {
        $message .= "\nComments from financial verifier : ";
        $message .= $FinVeri_Comments . "\r\n\n";
    }
    if ($Appr1_Comments) {
        $message .= "\nComments from approver 1 : ";
        $message .= $Appr1_Comments . "\r\n\n";
    }
    if ($Appr2_Comments) {
        $message .= "\nComments from approver 2 : ";
        $message .= $Appr2_Comments . "\r\n\n";
    }
    if ($Appr3_Comments) {
        $message .= "\nComments from approver 3 : ";
        $message .= $Appr3_Comments . "\r\n\n";
    }
    if ($FinAppr_Comments) {
        $message .= "\nComments from financial approver : ";
        $message .= $FinAppr_Comments . "\r\n\n";
    }
    //=========================================

    //============================================================
    //modified by karen 2005-03-03
    $message .= "************************************************************\r\n";
    $message .= "Please Note: If clicking on the URL does not work, \r\n";
    $message .= "please copy and paste the entire URL in your browser window\r\n";
    $message .= "************************************************************\r\n";
    //============================================================

    if ($approw->Type == 'Cost') {
        $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/Cost_ShowApprove.php?ID=";
    } else {
        $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/ShowApprove.php?ID=";
    }
    $message .= $ID . "&Action=new&Frm=Outlook\r\n\n";


    // here I send the email
    if (smtp_mail($recipient, $subject, $message, $headers, $FromTitle)) {
        $send = 1;

    } else {
        $send = 0;

    }

    return $send;

}

//modified by karen 2004-09-23
//===========================================

//KIT CHU ADDED 2011-03-23

// send to processor
function EmailToCFOApprover()
{
    global $insightDBLink;


    global $requester;
    global $Fin_Verifier;
    global $ID;
    global $crref;
    global $ReqDate;
    global $PurchaseType;
    global $PurchaseID;
    global $Processor;
    global $Processor_2;
    global $PHP_AUTH_USER;
    global $CFO_Approver;

    global $Ccy;
    global $ChqAmt;
    global $Description;
    global $Vendor;
    global $Payee;
    global $DueDate;

    global $Verifier;
    global $server_path;
    global $insight_root;


    // get requester location currency
    $SQL = "SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
   	LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID 
   	WHERE LoginName='$requester'";
    $ccy_result = mysqli_query($insightDBLink, $SQL);
    $ccy_row = mysqli_fetch_object($ccy_result);

    //get requester email
    $SQL = "SELECT Email, StaffNameFirst, StaffNameLast, StaffNickname 
  	  FROM tblStaffInfo
  	  WHERE LoginName='$requester'";
    $result = mysqli_query($insightDBLink, $SQL);
    $reqrow = mysqli_fetch_object($result);
    if ($reqrow->StaffNickname == '')
        $FromTitle = $reqrow->StaffNameLast . " " . $reqrow->StaffNameFirst;
    else
        $FromTitle = $reqrow->StaffNickname . " " . $reqrow->StaffNameLast;


    //modified by karen 2008-07-25 check if approver is in exception table
    $SQL = "SELECT * from tblEmailException where GroupID='PRCFO' and LoginName='$CFO_Approver'";
    $cfo_res = mysqli_query($insightDBLink, $SQL);
    if (mysqli_num_rows($cfo_res)) {
        $send = 1;
    } else {
        //get CFO email
        //get requester name & email
        $SQL = "SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email  
   	   FROM tblStaffInfo
   	   WHERE LoginName='$CFO_Approver'";

        $proc_result = mysqli_query($insightDBLink, $SQL);
        $proc_row = mysqli_fetch_object($proc_result);
        $proc_email = $proc_row->Email;
        $recipient[] = $proc_email;

        //get payment processor email
        //get requester name & email
        //$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email FROM tblStaffInfo WHERE LoginName='$Processor_2'";

        //$proc_result=mysqli_query($insightDBLink,$SQL);
        //$proc_row=mysqli_fetch_object($proc_result);
        //$proc_email=$proc_row->Email;
        //$recipient[] = $proc_email;
        //==============================================

        $SQL = "SELECT * FROM tblChqReq WHERE ID='$ID'";
        //echo "<BR>".$SQL;
        $sql_res = mysqli_query($insightDBLink, $SQL);
        $approw = mysqli_fetch_object($sql_res);

        $Type = $approw->Type;

        // subject
        //===============================
        //modified by karen 2004-10-21
        if ($approw->UrgentReason) $subject = "*** URGENT CASE *** ";
        //===============================


        $subject .= "Payment Requisition : " . $crref . " is waiting for your Approval (CFO)";

        // sender mail
        $headers = $reqrow->Email;

        // message
        //========================================
        //modified by karen 2004-10-21
        if ($approw->UrgentReason) {
            $message .= "********************\r\n";
            $message .= "Urgent Case !!!!!!!\r\n";
            $message .= "********************\r\n";
        }
        //========================================

        $message .= "This is the email application from ";

        $message .= $headers . " who is waiting for your Approval(CFO)\r\n\n";

        $message .= "Reference number : ";
        $message .= $crref . "\r\n";
        $message .= "Request Date : " . $ReqDate . "\r\n";
        $message .= "Requester : " . $FromTitle . "\r\n\n";
        $message .= "Type : $Type";
        if ($Type == 'Cost' || $Type == 'Cost_R' || $Type == 'General') $message .= " ($PurchaseType)";
        else if ($Type == 'Capex') {
            $SQL = "SELECT Name FROM tblCapexSer WHERE BudgetNo='$PurchaseID'";
            $c_res = mysqli_query($insightDBLink, $SQL);
            $c_row = mysqli_fetch_object($c_res);
            $message .= " ($c_row->Name)";
        }
        $message .= "\r\n";
        $message .= "Amount : $Ccy $ChqAmt\r\n";
        $message .= "Payment Description : " . $Description . "\r\n";

        if ($approw->CircuitInfo == 'Y') {
            $SQL = "SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSale.CircuitPrefix, Amount 
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSale ON tblChqReqCost.CircuitID=tblSale.CircuitID
  	      WHERE ChqReqID='$ID'";

            /*
  	    $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSWO.CircuitPrefix, Amount
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSWO ON tblChqReqCost.CircuitID=tblSWO.CircuitID
  	      WHERE ChqReqID='$ID'";
            */

            $cir_result = mysqli_query($insightDBLink, $SQL);

            $number = mysqli_num_rows($cir_result);
            if ($number) {
                $message .= "\nDestails: \r\n";
                $message .= "============\r\n";
            }

            while ($row = mysqli_fetch_object($cir_result)) {
                if ($row->Customer == 'CA_USE') {
                    // get description
                    $SQL = "SELECT Description FROM tblIntUse WHERE ID='$row->CircuitID'";
                    $des_res = mysqli_query($insightDBLink, $SQL);
                    $des_row = mysqli_fetch_object($des_res);
                    $CircuitName = $des_row->Description;
                } else {
                    //Chk if it is BTNA Product
                    $SQL = "SELECT tblSale.ProductID, tblSale.siteserial, tblSale.serviceid, 
                      		tblSale.serviceserial 
                      		FROM tblSale
            	  		WHERE CircuitID='$row->CircuitID'";

                    /*
                      $SQL="SELECT tblSWO.ProductID, tblSWO.siteserial, tblSWO.serviceid,
                      		tblSWO.serviceserial
                      		FROM tblSWO
            	  		WHERE CircuitID='$row->CircuitID'";
            	      */

                    $btna_result = mysqli_query($insightDBLink, $SQL);
                    $btna_row = mysqli_fetch_object($btna_result);

                    //modified by karen 2004-10-05
                    if ($btna_row->siteserial && $btna_row->serviceid && $btna_row->serviceserial) $CircuitName = formServiceID($row->Customer, $btna_row->siteserial, $btna_row->serviceid, $btna_row->serviceserial);
                    else $CircuitName = $row->Customer . "-" . $row->CircuitID . "-" . $row->CircuitPrefix;


                }

                $message .= "Customer: " . $row->CustomerName . " : " . $CircuitName . "\r\n";
                $message .= "Charge: " . $Ccy . " " . number_format($row->Amount, 2) . "\r\n\n";


            }


        }

        $message .= "Vendor : " . $Vendor . "\r\n";
        if ($Payee) $message .= "Payee : " . $Payee . "\r\n";
        $message .= "Payment Due Date : " . $DueDate . "\r\n";

        //=========================================
        //modified by karen 2004-10-18
        if (!$Appr1_Comments) $select_str = ", Appr1_Comments";
        if (!$Appr2_Comments) $select_str .= ", Appr2_Comments";
        if (!$Appr3_Comments) $select_str .= ", Appr3_Comments";
        if (!$FinAppr_Comments) $select_str .= ", FinAppr_Comments";


        //=========================================
        //modified by karen 2005-01-21
        $SQL = "Select Veri_Comments, Veri_Comments2, Veri_Comments3, FinVeri_Comments $select_str
     		FROM tblChqReq WHERE ID='$ID'";
        $comment_res = mysqli_query($insightDBLink, $SQL);
        $comment_row = mysqli_fetch_object($comment_res);
        $Veri_Comments = $comment_row->Veri_Comments;
        $Veri_Comments2 = $comment_row->Veri_Comments2;
        $Veri_Comments3 = $comment_row->Veri_Comments3;
        $FinVeri_Comments = $comment_row->FinVeri_Comments;
        if (!$Appr1_Comments) $Appr1_Comments = $comment_row->Appr1_Comments;
        if (!$Appr2_Comments) $Appr2_Comments = $comment_row->Appr2_Comments;
        if (!$Appr3_Comments) $Appr3_Comments = $comment_row->Appr3_Comments;
        if (!$FinAppr_Comments) $FinAppr_Comments = $comment_row->FinAppr_Comments;

        if ($Veri_Comments) {
            $message .= "\nComments from verifier 1: ";
            $message .= $Veri_Comments . "\r\n\n";
        }
        //=========================================
        //modified by karen 2005-01-21
        if ($Veri_Comments2) {
            $message .= "\nComments from verifier 2: ";
            $message .= $Veri_Comments2 . "\r\n\n";
        }
        if ($Veri_Comments3) {
            $message .= "\nComments from verifier 3: ";
            $message .= $Veri_Comments3 . "\r\n\n";
        }
        //=========================================
        if ($FinVeri_Comments) {
            $message .= "\nComments from financial verifier : ";
            $message .= $FinVeri_Comments . "\r\n\n";
        }
        if ($Appr1_Comments) {
            $message .= "\nComments from approver 1 : ";
            $message .= $Appr1_Comments . "\r\n\n";
        }
        if ($Appr2_Comments) {
            $message .= "\nComments from approver 2 : ";
            $message .= $Appr2_Comments . "\r\n\n";
        }
        if ($Appr3_Comments) {
            $message .= "\nComments from approver 3 : ";
            $message .= $Appr3_Comments . "\r\n\n";
        }
        if ($FinAppr_Comments) {
            $message .= "\nComments from financial approver : ";
            $message .= $FinAppr_Comments . "\r\n\n";
        }
        //=========================================

        //============================================================
        //modified by karen 2005-03-03
        $message .= "************************************************************\r\n";
        $message .= "Please Note: If clicking on the URL does not work, \r\n";
        $message .= "please copy and paste the entire URL in your browser window\r\n";
        $message .= "************************************************************\r\n";
        //============================================================

        if ($approw->Type == 'Cost') {
            $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/Cost_ShowSubmit.php?ID=";
        } else {
            $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/ShowSubmit.php?ID=";
        }
        $message .= $ID . "&Action=new&CfoAppr=1&Frm=Outlook\r\n\n";


        // here I send the email
        if (smtp_mail($recipient, $subject, $message, $headers, $FromTitle)) {
            $send = 1;

        } else {
            $send = 0;

        }

    }//end if-else


    return $send;

}


//KIT CHU ADDED 2011-03-23


//RAVI RAI ADDED 7 AUG 2006

// send to processor
function EmailToCEOApprover()
{
    global $insightDBLink;


    global $requester;
    global $Fin_Verifier;
    global $ID;
    global $crref;
    global $ReqDate;
    global $PurchaseType;
    global $PurchaseID;
    global $Processor;
    global $Processor_2;
    global $PHP_AUTH_USER;
    global $CEO_Approver;

    global $Ccy;
    global $ChqAmt;
    global $Description;
    global $Vendor;
    global $Payee;
    global $DueDate;

    global $Verifier;
    global $server_path;
    global $insight_root;


    // get requester location currency
    $SQL = "SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
   	LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID 
   	WHERE LoginName='$requester'";
    $ccy_result = mysqli_query($insightDBLink, $SQL);
    $ccy_row = mysqli_fetch_object($ccy_result);

    //get requester email
    $SQL = "SELECT Email, StaffNameFirst, StaffNameLast, StaffNickname 
  	  FROM tblStaffInfo
  	  WHERE LoginName='$requester'";
    $result = mysqli_query($insightDBLink, $SQL);
    $reqrow = mysqli_fetch_object($result);
    if ($reqrow->StaffNickname == '')
        $FromTitle = $reqrow->StaffNameLast . " " . $reqrow->StaffNameFirst;
    else
        $FromTitle = $reqrow->StaffNickname . " " . $reqrow->StaffNameLast;


    //modified by karen 2008-07-25 check if approver is in exception table
    $SQL = "SELECT * from tblEmailException where GroupID='PRCA' and LoginName='$CEO_Approver'";
    $ceo_res = mysqli_query($insightDBLink, $SQL);
    if (mysqli_num_rows($ceo_res)) {
        $send = 1;
    } else {
        //get CEO email
        //get requester name & email
        $SQL = "SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email  
   	   FROM tblStaffInfo
   	   WHERE LoginName='$CEO_Approver'";

        $proc_result = mysqli_query($insightDBLink, $SQL);
        $proc_row = mysqli_fetch_object($proc_result);
        $proc_email = $proc_row->Email;
        $recipient[] = $proc_email;

        //get payment processor email
        //get requester name & email
        //$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email FROM tblStaffInfo WHERE LoginName='$Processor_2'";

        //$proc_result=mysqli_query($insightDBLink,$SQL);
        //$proc_row=mysqli_fetch_object($proc_result);
        //$proc_email=$proc_row->Email;
        //$recipient[] = $proc_email;
        //==============================================

        $SQL = "SELECT * FROM tblChqReq WHERE ID='$ID'";
        //echo "<BR>".$SQL;
        $sql_res = mysqli_query($insightDBLink, $SQL);
        $approw = mysqli_fetch_object($sql_res);

        $Type = $approw->Type;

        // subject
        //===============================
        //modified by karen 2004-10-21
        if ($approw->UrgentReason) $subject = "*** URGENT CASE *** ";
        //===============================


        $subject .= "Payment Requisition : " . $crref . " is waiting for your Approval (CEO)";

        // sender mail
        $headers = $reqrow->Email;

        // message
        //========================================
        //modified by karen 2004-10-21
        if ($approw->UrgentReason) {
            $message .= "********************\r\n";
            $message .= "Urgent Case !!!!!!!\r\n";
            $message .= "********************\r\n";
        }
        //========================================

        $message .= "This is the email application from ";

        $message .= $headers . " who is waiting for your Approval(CEO)\r\n\n";

        $message .= "Reference number : ";
        $message .= $crref . "\r\n";
        $message .= "Request Date : " . $ReqDate . "\r\n";
        $message .= "Requester : " . $FromTitle . "\r\n\n";
        $message .= "Type : $Type";
        if ($Type == 'Cost' || $Type == 'Cost_R' || $Type == 'General') $message .= " ($PurchaseType)";
        else if ($Type == 'Capex') {
            $SQL = "SELECT Name FROM tblCapexSer WHERE BudgetNo='$PurchaseID'";
            $c_res = mysqli_query($insightDBLink, $SQL);
            $c_row = mysqli_fetch_object($c_res);
            $message .= " ($c_row->Name)";
        }
        $message .= "\r\n";
        $message .= "Amount : $Ccy $ChqAmt\r\n";
        $message .= "Payment Description : " . $Description . "\r\n";

        if ($approw->CircuitInfo == 'Y') {
            $SQL = "SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSale.CircuitPrefix, Amount 
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSale ON tblChqReqCost.CircuitID=tblSale.CircuitID
  	      WHERE ChqReqID='$ID'";

            /*
  	    $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSWO.CircuitPrefix, Amount
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSWO ON tblChqReqCost.CircuitID=tblSWO.CircuitID
  	      WHERE ChqReqID='$ID'";
            */

            $cir_result = mysqli_query($insightDBLink, $SQL);

            $number = mysqli_num_rows($cir_result);
            if ($number) {
                $message .= "\nDestails: \r\n";
                $message .= "============\r\n";
            }

            while ($row = mysqli_fetch_object($cir_result)) {
                if ($row->Customer == 'CA_USE') {
                    // get description
                    $SQL = "SELECT Description FROM tblIntUse WHERE ID='$row->CircuitID'";
                    $des_res = mysqli_query($insightDBLink, $SQL);
                    $des_row = mysqli_fetch_object($des_res);
                    $CircuitName = $des_row->Description;
                } else {
                    //Chk if it is BTNA Product
                    $SQL = "SELECT tblSale.ProductID, tblSale.siteserial, tblSale.serviceid, 
                      		tblSale.serviceserial 
                      		FROM tblSale
            	  		WHERE CircuitID='$row->CircuitID'";

                    /*
                      $SQL="SELECT tblSWO.ProductID, tblSWO.siteserial, tblSWO.serviceid,
                      		tblSWO.serviceserial
                      		FROM tblSWO
            	  		WHERE CircuitID='$row->CircuitID'";
            	      */

                    $btna_result = mysqli_query($insightDBLink, $SQL);
                    $btna_row = mysqli_fetch_object($btna_result);

                    //modified by karen 2004-10-05
                    if ($btna_row->siteserial && $btna_row->serviceid && $btna_row->serviceserial) $CircuitName = formServiceID($row->Customer, $btna_row->siteserial, $btna_row->serviceid, $btna_row->serviceserial);
                    else $CircuitName = $row->Customer . "-" . $row->CircuitID . "-" . $row->CircuitPrefix;


                }

                $message .= "Customer: " . $row->CustomerName . " : " . $CircuitName . "\r\n";
                $message .= "Charge: " . $Ccy . " " . number_format($row->Amount, 2) . "\r\n\n";


            }


        }

        $message .= "Vendor : " . $Vendor . "\r\n";
        if ($Payee) $message .= "Payee : " . $Payee . "\r\n";
        $message .= "Payment Due Date : " . $DueDate . "\r\n";

        //=========================================
        //modified by karen 2004-10-18
        if (!$Appr1_Comments) $select_str = ", Appr1_Comments";
        if (!$Appr2_Comments) $select_str .= ", Appr2_Comments";
        if (!$Appr3_Comments) $select_str .= ", Appr3_Comments";
        if (!$FinAppr_Comments) $select_str .= ", FinAppr_Comments";


        //=========================================
        //modified by karen 2005-01-21
        $SQL = "Select Veri_Comments, Veri_Comments2, Veri_Comments3, FinVeri_Comments $select_str
     		FROM tblChqReq WHERE ID='$ID'";
        $comment_res = mysqli_query($insightDBLink, $SQL);
        $comment_row = mysqli_fetch_object($comment_res);
        $Veri_Comments = $comment_row->Veri_Comments;
        $Veri_Comments2 = $comment_row->Veri_Comments2;
        $Veri_Comments3 = $comment_row->Veri_Comments3;
        $FinVeri_Comments = $comment_row->FinVeri_Comments;
        if (!$Appr1_Comments) $Appr1_Comments = $comment_row->Appr1_Comments;
        if (!$Appr2_Comments) $Appr2_Comments = $comment_row->Appr2_Comments;
        if (!$Appr3_Comments) $Appr3_Comments = $comment_row->Appr3_Comments;
        if (!$FinAppr_Comments) $FinAppr_Comments = $comment_row->FinAppr_Comments;

        if ($Veri_Comments) {
            $message .= "\nComments from verifier 1: ";
            $message .= $Veri_Comments . "\r\n\n";
        }
        //=========================================
        //modified by karen 2005-01-21
        if ($Veri_Comments2) {
            $message .= "\nComments from verifier 2: ";
            $message .= $Veri_Comments2 . "\r\n\n";
        }
        if ($Veri_Comments3) {
            $message .= "\nComments from verifier 3: ";
            $message .= $Veri_Comments3 . "\r\n\n";
        }
        //=========================================
        if ($FinVeri_Comments) {
            $message .= "\nComments from financial verifier : ";
            $message .= $FinVeri_Comments . "\r\n\n";
        }
        if ($Appr1_Comments) {
            $message .= "\nComments from approver 1 : ";
            $message .= $Appr1_Comments . "\r\n\n";
        }
        if ($Appr2_Comments) {
            $message .= "\nComments from approver 2 : ";
            $message .= $Appr2_Comments . "\r\n\n";
        }
        if ($Appr3_Comments) {
            $message .= "\nComments from approver 3 : ";
            $message .= $Appr3_Comments . "\r\n\n";
        }
        if ($FinAppr_Comments) {
            $message .= "\nComments from financial approver : ";
            $message .= $FinAppr_Comments . "\r\n\n";
        }
        //=========================================

        //============================================================
        //modified by karen 2005-03-03
        $message .= "************************************************************\r\n";
        $message .= "Please Note: If clicking on the URL does not work, \r\n";
        $message .= "please copy and paste the entire URL in your browser window\r\n";
        $message .= "************************************************************\r\n";
        //============================================================

        if ($approw->Type == 'Cost') {
            $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/Cost_ShowSubmit.php?ID=";
        } else {
            $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/ShowSubmit.php?ID=";
        }
        $message .= $ID . "&Action=new&CeoAppr=1&Frm=Outlook\r\n\n";


        // here I send the email
        if (smtp_mail($recipient, $subject, $message, $headers, $FromTitle)) {
            $send = 1;

        } else {
            $send = 0;

        }

    }//end if-else


    return $send;

}


//RAVI RAI ADDED 7 AUG 2006

//===========================================
// modified by karen 2004-09-23
// send to fin. verifier
function EmailToVeri()
{
    global $insightDBLink;


    global $requester;
    global $Fin_Verifier;
    global $ID;
    global $crref;
    global $ReqDate;
    global $PurchaseType;
    global $PurchaseID;


    global $Approver;
    global $Approver1;
    global $Approver2;
    global $Approver3;
    global $PHP_AUTH_USER;


    global $Ccy;
    global $ChqAmt;
    global $Description;
    global $Vendor;
    global $Payee;
    global $DueDate;

    global $Verifier;
    global $server_path;
    global $insight_root;

    //modified by karen 2004-10-18


    // get requester location currency
    $SQL = "SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
   	LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID 
   	WHERE LoginName='$requester'";
    $ccy_result = mysqli_query($insightDBLink, $SQL);
    $ccy_row = mysqli_fetch_object($ccy_result);

    //get requester email
    $SQL = "SELECT Email, StaffNameFirst, StaffNameLast, StaffNickname 
  	  FROM tblStaffInfo
  	  WHERE LoginName='$requester'";
    $result = mysqli_query($insightDBLink, $SQL);
    $reqrow = mysqli_fetch_object($result);
    if ($reqrow->StaffNickname == '')
        $FromTitle = $reqrow->StaffNameLast . " " . $reqrow->StaffNameFirst;
    else
        $FromTitle = $reqrow->StaffNickname . " " . $reqrow->StaffNameLast;

    //get financial verifier email
    //get requester name & email
    $SQL = "SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email  
   	   FROM tblStaffInfo
   	   WHERE LoginName='$Fin_Verifier'";

    $veri_result = mysqli_query($insightDBLink, $SQL);
    $veri_row = mysqli_fetch_object($veri_result);
    $veri_email = $veri_row->Email;
    $recipient[] = $veri_email;
    //==============================================

    $SQL = "SELECT * FROM tblChqReq WHERE ID='$ID'";
    //echo "<BR>".$SQL;
    $sql_res = mysqli_query($insightDBLink, $SQL);
    $approw = mysqli_fetch_object($sql_res);

    $Type = $approw->Type;

    // subject
    //===============================
    //modified by karen 2004-10-21
    $SQL = "SELECT UrgentReason FROM tblChqReq WHERE ID='$ID'";
    $urg_res = mysqli_query($insightDBLink, $SQL);
    $urg_row = mysqli_fetch_object($urg_res);
    if ($urg_row->UrgentReason) $subject = "*** URGENT CASE *** ";
    //===============================

    $subject .= "Payment Requisition : " . $crref . " is waiting for your verification (Financial)";

    // sender mail
    $headers = $reqrow->Email;

    // message
    //========================================
    //modified by karen 2004-10-21
    if ($urg_row->UrgentReason) {
        $message .= "********************\r\n";
        $message .= "Urgent Case !!!!!!!\r\n";
        $message .= "********************\r\n";
    }
    //========================================

    $message .= "This is the email application from ";

    $message .= $headers . " who is waiting for your (Financial) verification\r\n\n";

    $message .= "Reference number : ";
    $message .= $crref . "\r\n";
    $message .= "Request Date : " . $ReqDate . "\r\n";
    $message .= "Requester : " . $FromTitle . "\r\n\n";
    $message .= "Type : $Type";
    if ($Type == 'Cost' || $Type == 'Cost_R' || $Type == 'General') $message .= " ($PurchaseType)";
    else if ($Type == 'Capex') {
        $SQL = "SELECT Name FROM tblCapexSer WHERE BudgetNo='$PurchaseID'";
        $c_res = mysqli_query($insightDBLink, $SQL);
        $c_row = mysqli_fetch_object($c_res);
        $message .= " ($c_row->Name)";
    }
    $message .= "\r\n";
    $message .= "Amount : $Ccy $ChqAmt\r\n";
    $message .= "Payment Description : " . $Description . "\r\n";

    if ($approw->CircuitInfo == 'Y') {
        $SQL = "SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSale.CircuitPrefix, Amount 
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSale ON tblChqReqCost.CircuitID=tblSale.CircuitID
  	      WHERE ChqReqID='$ID'";
        /*
  	    $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSWO.CircuitPrefix, Amount
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSWO ON tblChqReqCost.CircuitID=tblSWO.CircuitID
  	      WHERE ChqReqID='$ID'";
            */
        $cir_result = mysqli_query($insightDBLink, $SQL);

        $number = mysqli_num_rows($cir_result);
        if ($number) {
            $message .= "\nDestails: \r\n";
            $message .= "============\r\n";
        }

        while ($row = mysqli_fetch_object($cir_result)) {
            if ($row->Customer == 'CA_USE') {
                // get description
                $SQL = "SELECT Description FROM tblIntUse WHERE ID='$row->CircuitID'";
                $des_res = mysqli_query($insightDBLink, $SQL);
                $des_row = mysqli_fetch_object($des_res);
                $CircuitName = $des_row->Description;
            } else {
                //Chk if it is BTNA Product
                $SQL = "SELECT tblSale.ProductID, tblSale.siteserial, tblSale.serviceid, 
                      		tblSale.serviceserial 
                      		FROM tblSale
            	  		WHERE CircuitID='$row->CircuitID'";

                /*
                      $SQL="SELECT tblSWO.ProductID, tblSWO.siteserial, tblSWO.serviceid,
                      		tblSWO.serviceserial
                      		FROM tblSWO
            	  		WHERE CircuitID='$row->CircuitID'";
            	   */
                $btna_result = mysqli_query($insightDBLink, $SQL);
                $btna_row = mysqli_fetch_object($btna_result);

                if ($btna_row->siteserial && $btna_row->serviceid && $btna_row->serviceserial) $CircuitName = formServiceID($row->Customer, $btna_row->siteserial, $btna_row->serviceid, $btna_row->serviceserial);
                else $CircuitName = $row->Customer . "-" . $row->CircuitID . "-" . $row->CircuitPrefix;

                /*
            		  if(isBtNAProd($btna_row->ProductID)) $CircuitName=formServiceID($row->Customer,$btna_row->siteserial,$btna_row->serviceid,$btna_row->serviceserial);
		  		  else $CircuitName=$row->Customer."-".$row->CircuitID."-".$row->CircuitPrefix;
		  	  */

            }

            $message .= "Customer: " . $row->CustomerName . " : " . $CircuitName . "\r\n";
            $message .= "Charge: " . $Ccy . " " . number_format($row->Amount, 2) . "\r\n\n";


        }


    }

    $message .= "Vendor : " . $Vendor . "\r\n";
    if ($Payee) $message .= "Payee : " . $Payee . "\r\n";
    $message .= "Payment Due Date : " . $DueDate . "\r\n";


    //=========================================
    //modified by karen 2005-01-21
    if (!$Appr1_Comments) $select_str = ", Appr1_Comments";
    if (!$Appr2_Comments) $select_str .= ", Appr2_Comments";
    if (!$Appr3_Comments) $select_str .= ", Appr3_Comments";
    if (!$FinAppr_Comments) $select_str .= ", FinAppr_Comments";

    $SQL = "Select Veri_Comments, Veri_Comments2, Veri_Comments3, FinVeri_Comments $select_str
     		FROM tblChqReq WHERE ID='$ID'";
    $comment_res = mysqli_query($insightDBLink, $SQL);
    $comment_row = mysqli_fetch_object($comment_res);
    $Veri_Comments = $comment_row->Veri_Comments;
    $Veri_Comments2 = $comment_row->Veri_Comments2;
    $Veri_Comments3 = $comment_row->Veri_Comments3;
    $FinVeri_Comments = $comment_row->FinVeri_Comments;
    if (!$Appr1_Comments) $Appr1_Comments = $comment_row->Appr1_Comments;
    if (!$Appr2_Comments) $Appr2_Comments = $comment_row->Appr2_Comments;
    if (!$Appr3_Comments) $Appr3_Comments = $comment_row->Appr3_Comments;
    if (!$FinAppr_Comments) $FinAppr_Comments = $comment_row->FinAppr_Comments;

    if ($Veri_Comments) {
        $message .= "\nComments from verifier 1: ";
        $message .= $Veri_Comments . "\r\n\n";
    }
    if ($Veri_Comments2) {
        $message .= "\nComments from verifier 2: ";
        $message .= $Veri_Comments2 . "\r\n\n";
    }
    if ($Veri_Comments3) {
        $message .= "\nComments from verifier 3: ";
        $message .= $Veri_Comments3 . "\r\n\n";
    }
    if ($FinVeri_Comments) {
        $message .= "\nComments from financial verifier : ";
        $message .= $FinVeri_Comments . "\r\n\n";
    }
    if ($Appr1_Comments) {
        $message .= "\nComments from approver 1 : ";
        $message .= $Appr1_Comments . "\r\n\n";
    }
    if ($Appr2_Comments) {
        $message .= "\nComments from approver 2 : ";
        $message .= $Appr2_Comments . "\r\n\n";
    }
    if ($Appr3_Comments) {
        $message .= "\nComments from approver 3 : ";
        $message .= $Appr3_Comments . "\r\n\n";
    }
    if ($FinAppr_Comments) {
        $message .= "\nComments from financial approver : ";
        $message .= $FinAppr_Comments . "\r\n\n";
    }
    //=========================================

    //============================================================
    //modified by karen 2005-03-03
    $message .= "************************************************************\r\n";
    $message .= "Please Note: If clicking on the URL does not work, \r\n";
    $message .= "please copy and paste the entire URL in your browser window\r\n";
    $message .= "************************************************************\r\n";
    //============================================================


    if ($approw->Type == 'Cost') {
        $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/Cost_ShowSubmit.php?FinVeri=1&ID=";
    } //modified by karen 20004-07-13
    else if ($approw->Type == 'Cost_R') {
        $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/CostR_ShowSubmit.php?FinVeri=1&Act=view&New=1&ID=";
    } //end - modified by karen 20004-07-13
    else {
        $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/ShowSubmit.php?FinVeri=1&ID=";
    }
    $message .= $ID . "&Action=new&Frm=Outlook\r\n\n";


    // here I send the email
    if (smtp_mail($recipient, $subject, $message, $headers, $FromTitle)) {
        $send = 1;

    } else {
        $send = 0;

    }

    return $send;

}

//modified by karen 2004-09-23
//===========================================


//modified by karen 2005-01-21
function EmailToAppr()
{
    global $insightDBLink;

    global $requester;
    global $Approver;
    global $Approver1;
    global $Approver2;
    global $Approver3;
    global $PHP_AUTH_USER;
    global $ID;
    global $crref;
    global $ReqDate;

    global $server_path;
    global $insight_root;
    global $HoldReason;
    global $formtype;

    global $Ccy;
    global $PurchaseType;
    global $PurchaseID;
    global $ChqAmt;
    global $Description;
    global $Vendor;
    global $Payee;
    global $DueDate;
    global $CircuitInfo;

    global $Appr1_Comments;
    global $Appr2_Comments;
    global $Appr3_Comments;


    // get requester location currency
    $SQL = "SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
   		LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID 
   		WHERE LoginName='$requester'";
    $ccy_result = mysqli_query($insightDBLink, $SQL);
    $ccy_row = mysqli_fetch_object($ccy_result);

    //get requester email
    $SQL = "SELECT Email, StaffNameFirst, StaffNameLast, StaffNickname 
  	  FROM tblStaffInfo
  	  WHERE LoginName='$requester'";
    $result = mysqli_query($insightDBLink, $SQL);
    $reqrow = mysqli_fetch_object($result);
    if ($reqrow->StaffNickname == '')
        $FromTitle = $reqrow->StaffNameLast . " " . $reqrow->StaffNameFirst;
    else
        $FromTitle = $reqrow->StaffNickname . " " . $reqrow->StaffNameLast;


    //create approver email array
    $SQL = "SELECT tblStaffGps.LoginName, tblStaffInfo.Email
  		FROM tblStaffGps
  		LEFT JOIN tblStaffInfo on tblStaffGps.LoginName=tblStaffInfo.LoginName
  		WHERE GroupID='CR'
  		ORDER BY StaffNameLast ASC";
    $result = mysqli_query($insightDBLink, $SQL);

    while ($row = mysqli_fetch_object($result)) {
        $LoginName[] = $row->LoginName;
        $Email[] = $row->Email;
        $total++;

    } //end while


    for ($i = 0; $i < $total; $i++) {

        if ($Approver == 1) {
            if ($LoginName[$i] == $Approver1) {
                $appr1 = $LoginName[$i];
                $appr1email = $Email[$i];
            }
        } else if ($Approver == 2) {
            if ($LoginName[$i] == $Approver1) {
                $appr1 = $LoginName[$i];
                $appr1email = $Email[$i];
            }
            if ($LoginName[$i] == $Approver2) {
                $appr2 = $LoginName[$i];
                $appr2email = $Email[$i];
            }
        } else if ($Approver == 3) {
            if ($LoginName[$i] == $Approver1) {
                $appr1 = $LoginName[$i];
                $appr1email = $Email[$i];
            }
            if ($LoginName[$i] == $Approver2) {
                $appr2 = $LoginName[$i];
                $appr2email = $Email[$i];
            }
            if ($LoginName[$i] == $Approver3) {
                $appr3 = $LoginName[$i];
                $appr3email = $Email[$i];
            }
        }
    }


    //==============================================
    //modified by karen 2005-01-21
    if ($Approver1 == $PHP_AUTH_USER) {
        if ($Approver2) {
            //modified by karen 2008-07-25 check if approver is in exception table
            $SQL = "SELECT * from tblEmailException where GroupID='CR' and LoginName='$Approver2'";
            $ap2_res = mysqli_query($insightDBLink, $SQL);
            if (!mysqli_num_rows($ap2_res)) $recipient[] = $appr2email;

        } else if ($Approver3) {
            //modified by karen 2008-07-25 check if approver is in exception table
            $SQL = "SELECT * from tblEmailException where GroupID='CR' and LoginName='$Approver3'";
            $ap3_res = mysqli_query($insightDBLink, $SQL);
            if (!mysqli_num_rows($ap3_res)) $recipient[] = $appr3email;

        }
    } else if ($Approver2 == $PHP_AUTH_USER) {
        if ($Approver3) {
            //modified by karen 2008-07-25 check if approver is in exception table
            $SQL = "SELECT * from tblEmailException where GroupID='CR' and LoginName='$Approver3'";
            $ap3_res = mysqli_query($insightDBLink, $SQL);
            if (!mysqli_num_rows($ap3_res)) $recipient[] = $appr3email;

        }
    }
    //==============================================

    if (!sizeof($recipient)) {
        $send = 1;
    } else {
        $SQL = "SELECT * FROM tblChqReq WHERE ID='$ID'";
        //echo "<BR>".$SQL;
        $sql_res = mysqli_query($insightDBLink, $SQL);
        $matchrow = mysqli_fetch_object($sql_res);

        //===============================
        //modified by karen 2004-10-21
        $SQL = "SELECT UrgentReason FROM tblChqReq WHERE ID='$ID'";
        $urg_res = mysqli_query($insightDBLink, $SQL);
        $urg_row = mysqli_fetch_object($urg_res);
        if ($urg_row->UrgentReason) $subject = "*** URGENT CASE *** ";
        //===============================

        // subject
        $subject .= "Payment Requisition Application : " . $crref . " is waiting for your approval";

        // sender mail
        $headers = $reqrow->Email;


        // message
        //========================================
        //modified by karen 2004-10-21
        if ($urg_row->UrgentReason) {
            $message .= "********************\r\n";
            $message .= "Urgent Case !!!!!!!\r\n";
            $message .= "********************\r\n";
        }
        //========================================

        $message .= "This is the email application from ";
        $message .= $headers . " who is waiting for your approval\r\n\n";
        $message .= "Reference number : ";
        $message .= $crref . "\r\n";
        $message .= "Request Date : " . $ReqDate . "\r\n";
        $message .= "Requester : " . $FromTitle . "\r\n\n";

        $message .= "Type : $formtype";
        if ($formtype == 'Cost' || $formtype == 'Cost_R' || $formtype == 'General') $message .= " ($PurchaseType)";
        else if ($formtype == 'Capex') {
            $SQL = "SELECT Name FROM tblCapexSer WHERE BudgetNo='$PurchaseID'";
            $c_res = mysqli_query($insightDBLink, $SQL);
            $c_row = mysqli_fetch_object($c_res);
            $message .= " ($c_row->Name)";
        }
        $message .= "\r\n";
        $message .= "Amount : $Ccy $ChqAmt\r\n";
        $message .= "Payment Description : " . $Description . "\r\n";

        if ($CircuitInfo == 'Y') {
            $SQL = "SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      			tblChqReqCost.CircuitID, tblSale.CircuitPrefix, Amount 
  	      			FROM tblChqReqCost
  	      			LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      			LEFT JOIN tblSale ON tblChqReqCost.CircuitID=tblSale.CircuitID
  	      			WHERE ChqReqID='$ID'";
            /*
  	    		$SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      		tblChqReqCost.CircuitID, tblSWO.CircuitPrefix, Amount
  	      		FROM tblChqReqCost
  	      		LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      		LEFT JOIN tblSWO ON tblChqReqCost.CircuitID=tblSWO.CircuitID
  	      		WHERE ChqReqID='$ID'";
            		*/

            $cir_result = mysqli_query($insightDBLink, $SQL);

            $number = mysqli_num_rows($cir_result);
            if ($number) {
                $message .= "\nDestails: \r\n";
                $message .= "============\r\n";
            }

            while ($row = mysqli_fetch_object($cir_result)) {
                if ($row->Customer == 'CA_USE') {
                    // get description
                    $SQL = "SELECT Description FROM tblIntUse WHERE ID='$row->CircuitID'";
                    $des_res = mysqli_query($insightDBLink, $SQL);
                    $des_row = mysqli_fetch_object($des_res);
                    $CircuitName = $des_row->Description;
                } else {
                    //Chk if it is BTNA Product
                    $SQL = "SELECT tblSale.ProductID, tblSale.siteserial, tblSale.serviceid, 
                      				tblSale.serviceserial 
                      				FROM tblSale
            	  				WHERE CircuitID='$row->CircuitID'";
                    /*
                      			$SQL="SELECT tblSWO.ProductID, tblSWO.siteserial, tblSWO.serviceid,
                      				tblSWO.serviceserial
                      				FROM tblSWO
            	  				WHERE CircuitID='$row->CircuitID'";
            	      			*/
                    $btna_result = mysqli_query($insightDBLink, $SQL);
                    $btna_row = mysqli_fetch_object($btna_result);
                    //modified by karen 2005-02-03
                    if ($btna_row->siteserial && $btna_row->serviceid && $btna_row->serviceserial) $CircuitName = formServiceID($row->Customer, $btna_row->siteserial, $btna_row->serviceid, $btna_row->serviceserial);

                    //if(isBtNAProd($btna_row->ProductID)) $CircuitName=formServiceID($row->Customer,$btna_row->siteserial,$btna_row->serviceid,$btna_row->serviceserial);
                    else $CircuitName = $row->Customer . "-" . $row->CircuitID . "-" . $row->CircuitPrefix;
                }

                $message .= "Customer: " . $row->CustomerName . " : " . $CircuitName . "\r\n";
                $message .= "Charge: " . $Ccy . " " . number_format($row->Amount, 2) . "\r\n\n";


            }


        }

        $message .= "Vendor : " . $Vendor . "\r\n";
        if ($Payee) $message .= "Payee : " . $Payee . "\r\n";
        $message .= "Payment Due Date : " . $DueDate . "\r\n";

        //=========================================
        //modified by karen 2005-01-21
        if (!$Appr1_Comments) $select_str = ", Appr1_Comments";
        if (!$Appr2_Comments) $select_str .= ", Appr2_Comments";
        if (!$Appr3_Comments) $select_str .= ", Appr3_Comments";
        if (!$FinAppr_Comments) $select_str .= ", FinAppr_Comments";

        $SQL = "Select Veri_Comments, Veri_Comments2, Veri_Comments3, FinVeri_Comments $select_str
     			FROM tblChqReq WHERE ID='$ID'";
        $comment_res = mysqli_query($insightDBLink, $SQL);
        $comment_row = mysqli_fetch_object($comment_res);
        $Veri_Comments = $comment_row->Veri_Comments;
        $Veri_Comments2 = $comment_row->Veri_Comments2;
        $Veri_Comments3 = $comment_row->Veri_Comments3;
        $FinVeri_Comments = $comment_row->FinVeri_Comments;
        if (!$Appr1_Comments) $Appr1_Comments = $comment_row->Appr1_Comments;
        if (!$Appr2_Comments) $Appr2_Comments = $comment_row->Appr2_Comments;
        if (!$Appr3_Comments) $Appr3_Comments = $comment_row->Appr3_Comments;
        if (!$FinAppr_Comments) $FinAppr_Comments = $comment_row->FinAppr_Comments;

        if ($Veri_Comments) {
            $message .= "\nComments from verifier 1: ";
            $message .= $Veri_Comments . "\r\n\n";
        }
        if ($Veri_Comments2) {
            $message .= "\nComments from verifier 2: ";
            $message .= $Veri_Comments2 . "\r\n\n";
        }
        if ($Veri_Comments3) {
            $message .= "\nComments from verifier 3: ";
            $message .= $Veri_Comments3 . "\r\n\n";
        }
        if ($FinVeri_Comments) {
            $message .= "\nComments from financial verifier : ";
            $message .= $FinVeri_Comments . "\r\n\n";
        }
        if ($Appr1_Comments) {
            $message .= "\nComments from approver 1 : ";
            $message .= $Appr1_Comments . "\r\n\n";
        }
        if ($Appr2_Comments) {
            $message .= "\nComments from approver 2 : ";
            $message .= $Appr2_Comments . "\r\n\n";
        }
        if ($Appr3_Comments) {
            $message .= "\nComments from approver 3 : ";
            $message .= $Appr3_Comments . "\r\n\n";
        }
        if ($FinAppr_Comments) {
            $message .= "\nComments from financial approver : ";
            $message .= $FinAppr_Comments . "\r\n\n";
        }
        //=========================================

        //============================================================
        //modified by karen 2005-03-03
        $message .= "************************************************************\r\n";
        $message .= "Please Note: If clicking on the URL does not work, \r\n";
        $message .= "please copy and paste the entire URL in your browser window\r\n";
        $message .= "************************************************************\r\n";
        //============================================================


        if ($formtype == 'Cost') {
            $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/Cost_ShowSubmit.php?&ID=";
        } //modified by karen 20004-07-13
        else if ($formtype == 'Cost_R') {
            $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/CostR_ShowSubmit.php?Act=view&ID=";
        } //end - modified by karen 20004-07-13

        else {
            $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/ShowSubmit.php?&ID=";
        }
        $message .= $ID . "&Action=new&Frm=Outlook\r\n\n";

        //===================================================
        //modified by karen 2004-11-15
        $message .= "For BlackBerry / Pocket PC user, please click below :\r\n";
        if ($formtype == 'Cost') {
            $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/PktPC/Cost_ShowSubmit.php?&ID=";
        } else if ($formtype == 'Cost_R') {
            $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/PktPC/CostR_ShowSubmit.php?Act=view&ID=";
        } else {
            $message .= "$server_path" . "$insight_root" . "/payment-requisition/eForm/Finance/CR/PktPC/ShowSubmit.php?&ID=";
        }
        $message .= $ID . "&Action=new\r\n\n";
        //===================================================


        // here I send the email
        if (smtp_mail($recipient, $subject, $message, $headers, $FromTitle)) {
            $send = 1;
        } else {
            $send = 0;

        }
    }//end if-else


    return $send;
}

//end modified by karen 2005-01-20

?>


<HTML>
<HEAD>
    <META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
    <LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root ?>/mainStyle.css">

    <script>

        function exitbtn() {
            <?php  if ($Frm != 'Outlook') {?>
            if (opener) {
                opener.history.go(0);
            }
            <?php  } ?>
            window.close();
        }

        function submit() {

            this.FrmCR.submit();
        }
    </script>

    <title>Payment Requisition Application</title>
</head>

<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333"
      alink="#336699">

<?php

//modified by karen 2004-10-05

echo "<center>";
echo "<p>&nbsp</p><p>&nbsp</p>";
if (trim($Action) == 'approve') {
    echo "<img src='" . $insight_root . "/okay-icon.gif'><font>The payment Requisition Application with reference number <font color='red'>" . $crref . "</font> has been approved.</font><p>";
} else if (trim($Action) == 'deny') {
    echo "<img src='" . $insight_root . "/okay-icon.gif'><font>The Payment Requisition Application with reference number <font color='red'>" . $crref . "</font> has been denied.</font><p>";
} else if (trim($Action) == 'hold') {
    echo "<img src='" . $insight_root . "/okay-icon.gif'><font>The Payment Requisition Application with reference number <font color='red'>" . $crref . "</font> has been held.</font><p>";
}
//button(exitbtn); ?>
<input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>
<?php
echo "</center>";
?>


</BODY>
</HTML>
