<?php
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/auth.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/config.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
include_once "DBFunction.php";

$ID = _get_function("ID");
?>


    <HTML>
    <HEAD>
        <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
        <LINK REL="STYLESHEET" TYPE="text/css" HREF="mainStyle.css">

        <style type="text/css">
            <!--
            body {
                margin-left: 0px;
                margin-top: 0px;
            }
            -->
        </style>
    </head>
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">


<form enctype="multipart/form-data" name="myForm" method="post" action="">
    <TABLE width="1000" border=0 cellpadding="0" cellspacing="1" class=table>

        <TR class='THeader'>
            <TD width="45" height="23" align=left valing="top">
                <div align="center"><strong><b>PR/CT ID</b></strong> <br>
                </div>
            </TD>


            <TD>
                <div align="center"><strong>PR/CT Status </strong></div>
            </TD>
            <TD>
                <div align="center"><strong>Requester</strong></div>
            </TD>
            <TD>
                <div align="center"><strong>PONum</strong></div>
            </TD>
            <TD>
                <div align="center"><strong>Cost Type</strong></div>
            </TD>
            <TD>
                <div align="center"><strong>Vendor<br>Name</strong></div>
            </TD>
            <TD>
                <div align="center"><strong>Vendor<br>Code</strong></div>
            </TD>
            <TD>
                <div align="center"><strong>Description</strong></div>
            </TD>
            <TD>
                <div align="center"><strong>Total Capex USD Amount</strong></div>
            </TD>
            <TD>
                <div align="center"><strong>Total Opex USD Amount</strong></div>
            </TD>


        </TR>


        <?php
        $query = " select ID, CurrentStep, PONum, CostType, VendorCode, Description, Capex_USD, Opex_USD from tblPCReqHeader where BudgetID = ? ";
        $result = mysqli_prepared_query($query, ["i", $ID]);

        for ($t = 1; $t <= mysqli_num_rows($result); $t++) {
            $DBTrow = mysqli_fetch_row($result);


            $PR_ID = $DBTrow[0];
            $CurrentStep = $DBTrow[1];
            $PONum = $DBTrow[2];
            $CostType = $DBTrow[3];
            $VendorCode = $DBTrow[4];
            $Description = $DBTrow[5];
            $Capex_USD = $DBTrow[6];
            $Opex_USD = $DBTrow[7];


            if (($t % 2) == 0) {
                $format = 'TEven';
            } else {
                $format = 'TOdd';
            }
            //check whether the voucher has been downloaded
            $Prev = "";
            if (strlen($ID) == 1) {
                $Prev = "PR0000000";
            }
            if (strlen($ID) == 2) {
                $Prev = "PR000000";
            }
            if (strlen($ID) == 3) {
                $Prev = "PR00000";
            }
            if (strlen($ID) == 4) {
                $Prev = "PR0000";
            }
            if (strlen($ID) == 5) {
                $Prev = "PR000";
            }
            if (strlen($ID) == 6) {
                $Prev = "PR00";
            }
            if (strlen($ID) == 7) {
                $Prev = "PR0";
            }
            if (strlen($ID) == 8) {
                $Prev = "PR";
            }


            $sql_status = "SELECT Description FROM tblGenericCode WHERE CodeType = 'Status' AND CodeCat = 'PR' AND CodeValue = ?";
            $DBT1_status = mysqli_prepared_query($sql_status, ["s", $CurrentStep]);
            $DBTrow_status = mysqli_fetch_row($DBT1_status);
            $CurrentStep = $DBTrow_status[0];


            $SQL_co = "select CoName  FROM tblVendor where EpicorCode  = ? ";
            //echo $SQL_co. " ".$co_name;
            $DBT1_coname = mysqli_prepared_query($SQL_co, ["s", $VendorCode]);
            $DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
            $co_name = $DBTrow_max_bpmt[0];

            //CostType Description
            $SQL_co = "select description from tblGenericCode where CodeValue = ? and CodeType = 'CostType'";
            $DBT1 = mysqli_prepared_query($SQL_co, ["s", $CostType]);
            $DBTrow = mysqli_fetch_row($DBT1);
            $description = $DBTrow[0];
            $CostType = $description;

            $sql_requester = "select ActionUser from tblPCActFlow where Sequence = 1 and ReferenceID = ? and LevelInd='PRReq'";
            //echo $sql."<br>";
            $DBT1_V = mysqli_prepared_query($sql_requester, ["s", $PR_ID]);
            $DBTrow_V = mysqli_fetch_row($DBT1_V);
            $Requester = $DBTrow_V[0];

            $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = ?";
            //echo $SQL_co;
            $DBT1_signedco = mysqli_prepared_query($SQL_co, ["s", $Requester]);
            $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
            $first_name = $DBTrow_signedco[0];
            $second_name = $DBTrow_signedco[1];
            $nick_name = $DBTrow_signedco[2];

            $Requester = $second_name . " " . $first_name . " " . $nick_name;

            if ($Capex_USD == '0.00') {
                $Capex_USD = '';
            }
            if ($Opex_USD == '0.00') {
                $Opex_USD = '';
            }
            ?>
            <tr class=<?php echo $format ?>>
                <td width=45><?php echo $Prev . $PR_ID ?></td>
                <td width=200>&nbsp;<?php echo $CurrentStep ?></td>
                <td width=200>&nbsp;<?php echo $Requester ?></td>
                <td><?php echo $PONum ?></td>
                <td><?php echo $CostType ?></td>
                <td>&nbsp;<?php echo $co_name ?></td>
                <td>&nbsp;<?php echo $VendorCode ?></td>
                <td>&nbsp;<?php echo substr($Description, 0, 40) ?></td>
                <td align=right>&nbsp;<?php echo number_format(floatval($Capex_USD), 2) ?></td>
                <td align=right>&nbsp;<?php echo number_format(floatval($Opex_USD), 2) ?></td>
            </tr>
            <?php
        }

        // added by alvin, 20140918

        $query = "SELECT t.id, t.CurrentStep, t.PONum, c.CostType, c.VendorCode, t.Description, t.Capex_USD, t.Opex_USD  FROM tblPCCostItem as c INNER JOIN tblPCTermReq as t ON c.id = t.PrevCostItemID WHERE t.BudgetID = ? ";

        $result = mysqli_prepared_query($query, ["i", $ID]);

        for ($t = 1; $t <= mysqli_num_rows($result); $t++) {
            $DBTrow = mysqli_fetch_row($result);

            $CT_ID = $DBTrow[0];
            $CurrentStep = $DBTrow[1];
            $PONum = $DBTrow[2];
            $CostType = $DBTrow[3];
            $VendorCode = $DBTrow[4];
            $Description = $DBTrow[5];
            $Capex_USD = $DBTrow[6];
            $Opex_USD = $DBTrow[7];

            $sql_status = "SELECT Description FROM tblGenericCode WHERE CodeType = 'Status' AND CodeCat = 'CT' AND CodeValue = ?";
            $DBT1_status = mysqli_prepared_query($sql_status, ["s", $CurrentStep]);
            $DBTrow_status = mysqli_fetch_row($DBT1_status);
            $CurrentStep = $DBTrow_status[0];

            $SQL_co = "select CoName  FROM tblVendor where EpicorCode  = ? ";
            $DBT1_coname = mysqli_prepared_query($SQL_co, ["s", $VendorCode]);
            $DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
            $co_name = $DBTrow_max_bpmt[0];

            $sql_requester = "select ActionUser from tblPCActFlow where Sequence = 1 and ReferenceID = ? and LevelInd='TRReq'";
            $DBT1_V = mysqli_prepared_query($sql_requester, ["i", $CT_ID]);
            $DBTrow_V = mysqli_fetch_row($DBT1_V);
            $Requester = $DBTrow_V[0];
            $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = ?";
            //echo $SQL_co;
            $DBT1_signedco = mysqli_prepared_query($SQL_co, ["s", $Requester]);
            $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
            $first_name = $DBTrow_signedco[0];
            $second_name = $DBTrow_signedco[1];
            $nick_name = $DBTrow_signedco[2];

            $Requester = $second_name . " " . $first_name . " " . $nick_name;

            //CostType Description
            $SQL_co = "select description from tblGenericCode where CodeValue = ? and CodeType = 'CostType'";
            $DBT1 = mysqli_prepared_query($SQL_co, ["s", $CostType]);
            $DBTrow = mysqli_fetch_row($DBT1);
            $description = $DBTrow[0];
            $CostType = $description;

            if (($t % 2) == 0) {
                $format = 'TEven';
            } else {
                $format = 'TOdd';
            }
            $mCT_ID = "CT" . sprintf('%08s', $CT_ID);
            ?>
            <tr class=<?php echo $format ?>>
                <td width=45><?php echo $mCT_ID; ?></td>
                <td width=200>&nbsp;<?php echo $CurrentStep ?></td>
                <td width=200>&nbsp;<?php echo $Requester ?></td>
                <td><?php echo $PONum ?></td>
                <td><?php echo $CostType ?></td>
                <td>&nbsp;<?php echo $co_name ?></td>
                <td>&nbsp;<?php echo $VendorCode ?></td>
                <td>&nbsp;<?php echo substr($Description, 0, 40) ?></td>
                <td align=right>&nbsp;<?php echo number_format(floatval($Capex_USD), 2) ?></td>
                <td align=right>&nbsp;<?php echo number_format(floatval($Opex_USD), 2) ?></td>
            </tr>
            <?php
        }
        ?>

    </TABLE>
</form>

<br/>
<br/>

<TABLE width="800" border=0 cellpadding="0" cellspacing="1" class=table>

    <TR class='THeader'>
        <TD width="50" height="23" align=left valing="top">
            <div align="center"><strong><b>EC ID</b></strong> <br>
            </div>
        </TD>
        <TD width=150>
            <div align="center"><strong>EC Status </strong></div>
        </TD>
        <TD width=280>
            <div align="center"><strong>Requester</strong></div>
        </TD>
        <TD>
            <div align="center"><strong>Request Date</strong></div>
        </TD>
        <TD>
            <div align="center"><strong>USD Amount</strong></div>
        </TD>
    </TR>

    <?php
    $query = "SELECT e.ECRefNo, a.StatusName, s.StaffNameFirst, s.StaffNameLast, s.StaffNickname, 
			e.ReqDate, e.TotalAmt_USD
		 FROM tblExpClaim e
		INNER JOIN tblOvTrvl o ON o.OTRefNo = e.OTRefNo
		INNER JOIN tblBRBudget b ON b.OTNo = o.ID
		INNER JOIN tblAppStatus a ON e.FormStatus = a.ID
		INNER JOIN tblStaffInfo s ON e.Requester = s.LoginName
		WHERE b.ID = ?
		UNION ALL
		SELECT ex.ECRefNo, ap.StatusName, st.StaffNameFirst, st.StaffNameLast, st.StaffNickname, 
			ex.ReqDate, ex.TotalAmt_USD
		FROM tblExpClaim ex
		INNER JOIN tblStaffInfo st ON ex.Requester = st.LoginName
		INNER JOIN tblAppStatus ap ON ex.FormStatus = ap.ID
 		WHERE BRID = ? ";

    $result = mysqli_prepared_query($query, ["ii", $ID, $ID]);

    for ($t = 1;
    $t <= mysqli_num_rows($result);
    $t++) :
    $DBTrow = mysqli_fetch_object($result);
    $ECRefNo = $DBTrow->ECRefNo;
    $ECStatus = $DBTrow->StatusName;
    $Requester = getUserFullName($DBTrow->StaffNameFirst, $DBTrow->StaffNameLast, $DBTrow->StaffNickname);
    $ReqDate = $DBTrow->ReqDate;
    $Opex_USD = $DBTrow->TotalAmt_USD;

    if (($t % 2) == 0) {
        $format = 'TEven';
    } else {
        $format = 'TOdd';
    }
    ?>
    <tr class=<?php echo $format ?>>
        <td><?php echo $ECRefNo ?></td>
        <td>&nbsp;<?php echo $ECStatus ?></td>
        <td>&nbsp;<?php echo $Requester ?></td>
        <td align=center><?php echo $ReqDate ?></td>
        <td align=right>&nbsp;<?php echo number_format($Opex_USD, 2) ?></td>
        <?php
        endfor;
        ?>
    </tr>
</TABLE>
<?php
function getUserFullName($StaffNameFirst, $StaffNameLast, $StaffNickname)
{
    $fullName = '';
    if ($StaffNameLast != '') {
        $fullName = $StaffNameLast . ", " . $StaffNameFirst;
    }
    if ($StaffNickname != '') {
        $fullName .= ", " . $StaffNickname;
    }
    return $fullName;
// end added by alvin, 20140918
}

?>
