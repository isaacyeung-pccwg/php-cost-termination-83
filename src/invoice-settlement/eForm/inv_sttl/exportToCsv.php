<?php 
include_once(getenv("INSIGHT_CONFIG"));
include_once($insight_phpInc_path . "/encrypt.inc.php");
//include_once($_SERVER["DOCUMENT_ROOT"] . '/Lib/common.inc.php');
// include_once($insight_phpInc_path . '/Lib/common.inc.php');
include_once($insight_phpInc_path . "/auth.inc.php");
include_once("IS_Common.php");

$ID = explode(",", $_REQUEST['id']);
for($z=0 ;$z<count($ID);$z++){
	if(intval($ID[$z])>0){
		$IDArray[]=$ID[$z];
	}
}

if(count($IDArray)>0){
	exportToCsv($IDArray);
}

function exportToCsv($ID,$filename = 'export.csv')
{
global $insightDBLink;
    $ID = implode(", ", $ID);
	
	$csv_terminated = "\n";
    $csv_separator = ",";
    $csv_enclosed = '"';
    $csv_escaped = "\\";
    $sql_query = "SELECT
IF( NOT ISNULL(RC.Branch), CONCAT( CONCAT(RC.CoName, ' - '), RC.Branch ), RC.CoName ) AS 'Charge To Company',
i.InvoiceStatus AS 'Invoice Status',
PAF.StatusName AS 'Invoice Line Status',
i.ID AS 'IS ID',
l.InvoiceLine AS 'Line',
V.CoName AS 'Vendor Name',
i.InvoiceNum AS 'Invoice Number',
l.VendorRef AS 'Vendor Reference',
l.Description AS 'Invoice Line Description',
l.PeriodFrom AS 'Charge Date From',
l.PeriodTo AS 'Charge Date To',
i.Currency,
l.InvAmount AS 'Invoice Line Amount',
i.InvoiceAmount AS 'Invoice Amount (Orginal Currency)',
CN.Amount AS 'Credit note offset amount',
CN.CNList AS 'Link to which credit note',
IF(PCI.VendorCircuitID != '', GROUP_CONCAT(Convert(PCI.VendorCircuitID, char(500)) SEPARATOR ', '),'') AS 'Vendor Circuit ID',
IF(PCI.VendorDocNum != '', GROUP_CONCAT(Convert(PCI.VendorDocNum, char(500)) SEPARATOR ', '),'') AS 'Vendor Order Reference',
l.PONum AS 'PO Num',
IF(PCI.ID > 0, GROUP_CONCAT(Convert(PCI.ID, char(500)) SEPARATOR ', '),'') AS 'Cost Item ID',
IF(PCI.SRNum > 0, GROUP_CONCAT(Convert(PCI.SRNum, char(500)) SEPARATOR ', '),'') AS 'SR Number',
PCI.UniversalServiceNumber AS 'Service ID',
PCLog.DocDesc AS 'Event Log Type',
PCLog.Description AS 'Event Log Description'


FROM 
tblISInvoice i

LEFT JOIN tblISInvLine l ON l.InvoiceID = i.ID
LEFT JOIN tblPCActFlow PAF on PAF.ReferenceID = i.ID

LEFT JOIN 
(
	SELECT 
	MCI.InvLineID,
	MCI.CostItemID AS 'CostItemID',
	MCI.Amount,
	MCI.OriginalInvLineID

	FROM 
	tblISInvLine l
	INNER JOIN tblISMatchCI MCI ON MCI.InvLineID = l.ID

	WHERE (MCI.Quantity > 0 OR MCI.Quantity IS NULL)

) MCI ON MCI.InvLineID = l.ID
LEFT JOIN
(
	SELECT o.ID, c.InvoiceID, c.InvoiceLine, SUM(m.Amount) AS 'Amount',
	GROUP_CONCAT( Concat('IS', Convert(c.InvoiceID, char(50)), '-', Convert(c.InvoiceLine, char(50))) ) AS 'CNList'

	FROM 
	tblISInvLine o, 
	tblISMatchCI m, 
	tblISInvLine c

	WHERE 
	c.ID = m.InvLineID
	AND m.OriginalInvLineID = o.ID
	AND m.Amount <> 0
	GROUP BY o.ID

) CN ON CN.ID = l.ID
LEFT JOIN tblPCCostItem PCI ON PCI.ID = MCI.CostItemID
LEFT JOIN tblVendor AS V ON V.EpicorCode = i.VendorCode
LEFT JOIN 
(
	SELECT 
	PCLog.ReferenceID,
	PCLog.Description,
	PCLog.Action,
	PCLog.DocType,
	DocDesc.Description AS DocDesc,
	PCLog.ID,
	PCLog.LogDate

	FROM 
	tblISInvLine l
/*
	INNER JOIN (SELECT * FROM tblPCEventLog ORDER BY ID DESC) PCLog ON PCLog.ReferenceID = l.ID 
	AND PCLog.Description <> '' 
	AND PCLog.Description IS NOT NULL
*/
Inner join tblPCEventLog PCLog on PCLog.ReferenceID = l.ID and  PCLog.LevelInd = 'ISInvLine' and (upper(PCLog.DocType) <> 'STATUS' or upper(PCLog.DocType) = 'DENY') AND PCLog.Description <> '' AND PCLog.Description IS NOT NULL
	LEFT JOIN
	(
		SELECT 
		DISTINCT CodeValue, Description 
		FROM `tblGenericCode` 
		WHERE CodeCat LIKE ('EventISLin%') AND codetype = 'DocType'
	) AS DocDesc ON DocDesc.CodeValue = PCLog.DocType
/*
	WHERE
	PCLog.LevelInd = 'ISInvLine' 
	AND 
	(
		(PCLog.DocType <> 'STATUS' AND PCLog.DocType <> 'Status')
		OR 
		(PCLog.DocType = 'DENY' AND l.LineStatus = 'Deny')
	)
*/
	GROUP BY PCLog.ReferenceID
	ORDER BY PCLog.ReferenceID, PCLog.LogDate DESC

) PCLog ON PCLog.ReferenceID = l.ID

LEFT JOIN tblISVoucher Vo ON Vo.InvoiceID = i.ID
LEFT JOIN tblRegisteredCo AS RC ON RC.ID = i.SignedCo

WHERE
l.InvoiceID = i.ID 
AND PAF.Sequence = l.CurrentStep
AND PAF.LevelInd = 'IS'
AND i.ID IN ($ID)
GROUP BY
i.ID, 
l.InvoiceLine,
l.ID

ORDER BY
i.ID,
l.InvoiceLine,
l.ID,
PCI.ID";
 
    // Gets the data from the database
    $result = mysqli_query($insightDBLink,$sql_query);
    $fields_cnt = mysqli_num_fields($result);
 
    $schema_insert = '';
 
    for ($i = 0; $i < $fields_cnt; $i++)
    {
        $l = $csv_enclosed . str_replace($csv_enclosed, $csv_escaped . $csv_enclosed,
            stripslashes(mysql_field_name($result, $i))) . $csv_enclosed;
        $schema_insert .= $l;
        $schema_insert .= $csv_separator;
    } // end for
 
    $out = trim(substr($schema_insert, 0, -1));
    $out .= $csv_terminated;
 
    // Format the data
    while ($row = mysqli_fetch_array($result))
    {
        $schema_insert = '';
        for ($j = 0; $j < $fields_cnt; $j++)
        {
            if ($row[$j] == '0' || $row[$j] != '')
            {
 
                if ($csv_enclosed == '')
                {
                    $schema_insert .= $row[$j];
                } else
                {
                    $schema_insert .= $csv_enclosed .
                    str_replace($csv_enclosed, $csv_escaped . $csv_enclosed, $row[$j]) . $csv_enclosed;
                }
            } else
            {
                $schema_insert .= '';
            }
 
            if ($j < $fields_cnt - 1)
            {
                $schema_insert .= $csv_separator;
            }
        } // end for
 
        $out .= $schema_insert;
        $out .= $csv_terminated;
    } // end while
 
    header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
    header("Content-Length: " . strlen($out));
    // Output to browser with appropriate mime type, you choose <img src="http://thetechnofreak.com/wp-includes/images/smilies/icon_wink.gif" alt=";)" class="wp-smiley"> 
    header("Content-type: text/x-csv");
    //header("Content-type: text/csv");
    //header("Content-type: application/csv");
    header("Content-Disposition: attachment; filename=$filename");
    echo $out;
    exit;
 
} 


