<?php 


  $GpsAuth = 'BM';
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once($insight_phpInc_path . "/email.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
  include_once("CR_Common.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
  
$ChqReqID = _request_function('ChqReqID');

$filepath = "/Attachment/";

?>
<html>
<head>
<title>Invoice to csv</title>
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<?php 


// get action date
$date=date("Y-m-d H:i:s");


  $SQL="SELECT * from tblChqReq_Details where ChqReqID=$ChqReqID";  
	//echo "<BR>".$SQL."<BR>";
  $inv_result=mysqli_query($insightDBLink,$SQL);

  $FileName=$filepath."CR".sprintf("%06d",$ChqReqID)."_Verifier.csv";
  $DownloadName = "CR".sprintf ("%06d", $ChqReqID)."_Verifier.csv";
  $fp=fopen($FileName,"w");
  fputs($fp,"\"ChargeID\",\"SRNumber\",\"Region_Code\",\"ChargeDescription\",\"Amount(Ref)\",\"DetailsID(Ref)\"\n");

  while($row=mysqli_fetch_object($inv_result)){  	
  	
    	$ChargeID=$row->ChargeID; 
    	$SaleID=$row->SalesID; 
    	$RegionCode=$row->RegionCode; 
    	$Amount=$row->Amount; 
     	$ChargeDesc=str_replace('"', '""', $row->ChargeDesc);
     	$ChargeDesc='"'.str_replace("\r\n","\n",$ChargeDesc).'"';
    	$ID=$row->ID; 
    
	    fputs($fp,$ChargeID.",");
     	fputs($fp,$SaleID.",");
     	fputs($fp,$RegionCode.",");
     	fputs($fp,$ChargeDesc.",");    
     	fputs($fp,$Amount.",");    
	    fputs($fp,$ID.",");
     	
     	fputs($fp," \n");		
  }  //end while
  fclose($fp); 
  
 
 
?>

<script>
function init(){
	
		location.replace("<?php  echo getFileLoc($DownloadName); ?>");
	
}
//-->
</script>
</HEAD>


<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333"
ALINK="#336699" onLoad="init();">
</body>
</html>
