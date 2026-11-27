<?php
include_once($insight_helper_path . '/db_helpers.php');

global $insightDBLink;
if(!function_exists('handshakeVendorFilename')) {
    function handshakeVendorFilename($entityid, $value)
    {
        $file_date = date('Ymd');
        return $entityid . '_Vendor_' . $file_date . '_' . str_pad($value, 8, "0", STR_PAD_LEFT) . '.xml';
    }
}
if(!function_exists('handshakePOFilename')) {
    function handshakePOFilename($entityid, $value)
    {
        $file_date = date('Ymd');
        return $entityid . '_PO_' . $file_date . '_' . str_pad($value, 8, "0", STR_PAD_LEFT) . '.xml';
    }
}
if(!function_exists('SAP_response_filename')) {
    function SAP_response_filename($value)
    {
        return "RESPONSE_" . str_pad($value, 8, "0", STR_PAD_LEFT) . ".xml";
    }
}
if(!function_exists('ECID')) {
    function ECID($value)
    {
        return "EC" . str_pad($value, 6, "0", STR_PAD_LEFT);
    }
}
if(!function_exists('SOID')) {
    function SOID($value)
    {
        return "SE" . str_pad($value, 6, "0", STR_PAD_LEFT);
    }
}
if(!function_exists('CNID')) {
    function CNID($value) {
        return "CN".str_pad($value, 6, "0", STR_PAD_LEFT);
    }
}
if(!function_exists('PRID')) {
    function PRID($value)
    {
        return "PR" . str_pad($value, 8, "0", STR_PAD_LEFT);
    }
}
if(!function_exists('RFQID')) {
    function RFQID($value)
    {
        return "SP" . str_pad($value, 6, "0", STR_PAD_LEFT);
    }
}
if(!function_exists('CIID')) {
    function CIID($value)
    {
        return "CI" . str_pad($value, 8, "0", STR_PAD_LEFT);
    }
}
if(!function_exists('SRID')) {
    function SRID($value)
    {
        return "SR" . str_pad($value, 6, "0", STR_PAD_LEFT);
    }
}
if(!function_exists('TRID')) {
    function TRID($value)
    {
        return "CT" . str_pad($value, 8, "0", STR_PAD_LEFT);
    }
}
if(!function_exists('PJID')) {
    function PJID($value)
    {
        return "PJ" . str_pad($value, 8, "0", STR_PAD_LEFT);
    }
}
if(!function_exists('sortByNumber_Asc')) {
    function sortByNumber_Asc($left, $right)
    {
        //global $ORDERField;
        if ($left == $right) return 0;
        return ($left < $right) ? -1 : 1;
    }
}
if(!function_exists('Concat_SR')) {
    function Concat_SR($SRID)
    {
        $Ary_SRID = explode(",", $SRID);
        //sort Ary_SRID
        usort($Ary_SRID, "sortByNumber_Asc");

        //for($i=0;$i<sizeof($Ary_SRID);$i++) echo "<BR>".$Ary_SRID[$i];

        $current = 0;
        $next = 0;
        $sr_str = '';
        $cont_found = 0;
        for ($i = 0; $i < sizeof($Ary_SRID); $i++) {
            if (!$i) {
                $sr_str = SRID($Ary_SRID[$i]);
            } else {
                if ($Ary_SRID[$i] == $next) {
                    $cont_found = 1;
                    if ($i == sizeof($Ary_SRID) - 1) $sr_str .= " to " . SRID($Ary_SRID[$i]);
                } else {
                    if ($cont_found == '1') {
                        $sr_str .= " to " . SRID($current);
                        $cont_found = 0;
                    }
                    $sr_str .= ", " . SRID($Ary_SRID[$i]);
                }
            }
            $current = $Ary_SRID[$i];
            $next = $current + 1;
        }
        //echo "<BR>sr_str=".$sr_str;
        return $sr_str;
    }
}
if(!function_exists('MakeDirectory')) {
    function MakeDirectory($dir, $mode = 0755)
    {
        if (is_dir($dir) || @mkdir($dir, $mode)) return TRUE;
        if (!MakeDirectory(dirname($dir), $mode)) return FALSE;
        return @mkdir($dir, $mode);
    }
}
if(!function_exists('mynl2br')) {
    function mynl2br($text)
    {
        return strtr($text, ["\n" => '<br />', "\r\n" => '<br />']);
    }
}
if(!function_exists('MakeDirectoryRecursive')) {
    function MakeDirectoryRecursive($dir, $mode)
    {
        if (is_dir($dir) || @mkdir($dir, $mode, true)) return TRUE;
        if (!MakeDirectoryRecursive(dirname($dir), $mode)) return FALSE;
        return @mkdir($dir, $mode);
    }
}

if(!function_exists('str_ireplace')){
  function str_ireplace($search,$replace,$subject){
    $token = chr(1);
    $haystack = strtolower($subject);
    $needle = strtolower($search);
    while (($pos=strpos($haystack,$needle))!==FALSE){
      $subject = substr_replace($subject,$token,$pos,strlen($search));
      $haystack = substr_replace($haystack,$token,$pos,strlen($search));
    }
    $subject = str_replace($token,$replace,$subject);
    return $subject;
  }
}

$BDM_FullName = [];
$User_FullName = [];
$query = "SELECT CASE WHEN Staffnickname = ''
THEN concat( StaffNameLast, ', ', StaffNameFirst ) 
ELSE concat( StaffNameLast, ', ', StaffNameFirst, ', ', Staffnickname ) 
END AS FullStaffName, LoginName
FROM tblStaffInfo WHERE DateQuit is NULL";
foreach (dbSelect($insightDBLink, $query) as $value) {
    $User_FullName[$value['LoginName']]=$value['FullStaffName'];
}
$BDM_FullName = $User_FullName;

$query = "SELECT CASE WHEN Staffnickname = ''
THEN concat( StaffNameLast, ', ', StaffNameFirst ) 
ELSE concat( StaffNameLast, ', ', StaffNameFirst, ', ', Staffnickname ) 
END AS FullStaffName, LoginName
FROM tblStaffInfo";
foreach (dbSelect($insightDBLink, $query) as $value) {
    $User_FullName_FullList[$value['LoginName']]=$value['FullStaffName'];
}