<?php 

include_once(getenv("INSIGHT_CONFIG"));
include_once($insight_phpInc_path . "/auth.inc.php");

$Act = $_GET["Act"] ?? $_POST["Act"] ?? "";

//echo $Act;
if ($Act =='review') { 


$Log_file = basename( $_FILES['userfile']['name']);

$Log_file = str_replace('#', '_', $Log_file);

$Log_file = str_replace('%', '_', $Log_file);

$target = "/inv_sttl_file/"; 



$target = $target . $Log_file ; 
 
$ok=1; 

$file_ext =  substr($Log_file, strpos($Log_file, '.'));

if ($file_ext != '.csv') {

echo "Incorrect import file format. It should be csv file extension.";
exit;

}

//echo $Log_file;
 if(move_uploaded_file($_FILES['userfile']['tmp_name'], $target)) 
 {
 $redirect_url = "Location: IPR_SAP.php?file_name=$Log_file";


 header($redirect_url);

} 
 else {
 echo "Sorry, there was a problem uploading your file.";
 exit;
}



	
}




?>



<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Untitled Document</title>
<script>

function download(path) {
    document.getElementById('frame1').src = "./downloadFile.php?path="+path;
}


//-->
</script>
</head>

<body>
<form name='Input' action='' method='post' enctype="multipart/form-data">
<input type="hidden" name="Act" value="review">
<table width="1000" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td  colspan='4'><table width="800" border="1" cellspacing="0" cellpadding="2" class="TContent">
        <tr>
          <td height='19' colspan='2' class='THeader'><strong>Import Payment Reference File (SAP)</strong></td>
        </tr><tr>
          <td width="74"  bgcolor='999999' class='Title'><font size=1 color='#FFFFFF'>File Upload</font></td>
          <td class='Title' width='712' bgcolor='999999'><input type='file' name='userfile' value=''></td>
    </table></td>
  </tr>
</table>
<table width="1000" height="36" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="268" height="36">&nbsp;</td>
    <td width="732" >  <input type="submit" name="Submit" value="Submit">  <input type="reset" name="Reset" value="Reset"> 
	      <input type='button' value='Exit' onClick='javascript:window.close();' class='W100'></td>
   
  </tR>
</table>


<br><br>
<!--
<?php  if(str_contains($_SERVER['HTTP_USER_AGENT'], 'MSIE')) { ?>    
        Download Import Template: <a href="javascript:downloadFile('./Template_IPR_SAP.csv');"><u>Template_IPR_SAP.csv</u></a>
<?php  } else { ?>    
        Download Import Template: <a href="Template_IPR_SAP.csv" download="Template_IPR_SAP.csv" border="0" target="_blank"><u>Template_IPR_SAP.csv</u></a>
<?php  } ?>        
-->        


Download Import Template: <a href="javascript:download('Template_IPR_SAP.csv')" target="_self"><u>Template_IPR_SAP.csv</u></a>

<iframe id="frame1" name="frame1" style="display:none"></iframe>

</form>
</body>
</html>
