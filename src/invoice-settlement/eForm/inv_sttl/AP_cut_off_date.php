<?php  




$ModKey="ISVP";

	$GpsAuth = 'ISVP';
	include_once(getenv("INSIGHT_CONFIG"));
	include($insight_phpInc_path . "/encrypt.inc.php");
	
	include($insight_phpInc_path . "/function.inc.php");
?>

<HTML>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" charset=big5;>
<link rel="stylesheet" href="<?php echo $insight_root?>/mainStyle.css" type="text/css">
<title>Vendor Code Maintance</title>
<style type="text/css">
<!--
body {
	margin-left: 0px;
	margin-top: 0px;
}
-->
</style></head>
<script>
<!--
function openWindow(file, width, height, status, scroll){
	       
  temp = "toolbar=no,location=no,directories=no,status="+status+",scrollbars="+scroll+",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
  window.open(file,'',temp);
}
//-->
</script>
<body bgcolor="#FFFFFF">
<DIV>
   
<form action='' method='post' name='ACCode'>
<input type='hidden' name='Submit'>
<input type='hidden' name='Changed'>
       
    <table width="527" border="0" cellspacing="1" cellpadding="2" align='center'>
      <tr> 
        <td colspan='17' class='Title' height='25'> <table width="521" border="0">
            
          </table></td>
      </tr>
      <tr bgcolor="#FFFFFF">
        <td colspan="2" bgcolor="#336699" ><font color="#FFFFFF" size='2'><b>Invoice Settlement - A/P Cut-off Date Settings</b></font></td>
      </tr>
      <tr bgcolor="#FFFFFF">
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr> 
       
       <td bgcolor="#336699" width="226"><font color="#FFFFFF" size='1'><b>Month</b></font></td>
        <td bgcolor="#336699" width="779"><font color="#FFFFFF" size='1'><b>Cut-off Date </b></font></td>
		   
    
      </tr>
      <?php  
	
	  
	 $SQL="SELECT CodeValue AS Cutoff_month , Description AS Cutoff_day FROM `tblGenericCode` WHERE CodeType = 'APCUTOFF' AND CodeCat = 'Voucher'
           ORDER BY CodeValue LIMIT 0 , 30   ";
	 
		   
	  
	//  echo $SQL;
	$result1=mysqli_query($insightDBLink,$SQL);
	$tol_num=mysqli_num_rows($result1);
$i = 0;
	while($row=mysqli_fetch_object($result1)){
	
	$Cutoff_month = $row->Cutoff_month;
	if ($Cutoff_month == '01') {
    $Cutoff_month = 'JAN';
    }
	if ($Cutoff_month == '02') {
    $Cutoff_month = 'FEB';
    }
	if ($Cutoff_month == '03') {
    $Cutoff_month = 'MAR';
    }
	if ($Cutoff_month == '04') {
    $Cutoff_month = 'APR';
    }
	if ($Cutoff_month == '05') {
    $Cutoff_month = 'MAY';
    }
	if ($Cutoff_month == '06') {
    $Cutoff_month = 'JUN';
    }
	if ($Cutoff_month == '07') {
    $Cutoff_month = 'JUL';
    }
	if ($Cutoff_month == '08') {
    $Cutoff_month = 'AUG';
    }
	if ($Cutoff_month == '09') {
    $Cutoff_month = 'SEP';
    }
	if ($Cutoff_month == '10') {
    $Cutoff_month = 'OCT';
    }
	if ($Cutoff_month == '11') {
    $Cutoff_month = 'NOV';
    }
	if ($Cutoff_month == '12') {
    $Cutoff_month = 'DEC';
    }
	
	
		if(($i%2)==0)
	  	  echo "<tr Class='TOdd' valign='top'>";
		else
		  echo "<tr Class='TEven' valign='top'>";
        ?>
	 <td><?php  echo $Cutoff_month;?></td>
	<td> 
          <?php   echo $row->Cutoff_day;?>
        </td>
       
	    
            
      
        <?php  		
	echo "</tr>";
	$i++;
	}
        ?>
      <tr>
        <td colspan='17' height='25'>&nbsp;</td>
      </tr>
      <tr> 
        <td colspan='17' height='25'>Apply date of A/P vouchers &amp; debit memos will be changed to next month if the corresponding IS request is fin. verified on or after the cut-off date of the current month</td>
      </tr>   
    </table>
</form>
</DIV>
</body>
</HTML>
