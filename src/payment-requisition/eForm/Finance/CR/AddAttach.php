<?php 
  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
  
$ID = _request_function('ID');
$AddType = _request_function('AddType');
$Act = _request_function('Act');
if (array_key_exists ('userfile', $_FILES))
	$userfile_name = basename ((string) $_FILES ['userfile']['name']);
else
	$userfile_name = "";

 $file_dir="/Attachment/";

 //echo "<BR>userfile - ".$userfile_name;
 
 if($Act=='Add'){
 	 //copy file
	$filecheck=0;
	if($userfile_name){
		$userfile_name=trim($userfile_name);    
		//create directory if not exist
		if(!is_dir($file_dir)) mkdir($file_dir, 0777);
		
		// check if filename already exist.
		$test_file=$file_dir."/".$userfile_name;
		if(is_file($test_file)) {
			$err = 1;
			$msg = "<div align='center'><font color='red'>Attachment can not be saved.</font><br>Duplicate filename or file already exist. <br>Please rename your file and upload again.</div>";
		}
		else{
    			if(!copy($_FILES['userfile']['tmp_name'],"$file_dir/$userfile_name")) echo "Copy file error";	
    			else{
    				if($AddType=='Veri') $add_str="FunVeri_Attachment";
 				else if ($AddType=='FinVeri') $add_str="FinVeri_Attachment";
    			
    				$SQL="UPDATE tblChqReq SET $add_str='$userfile_name'
    					WHERE ID='$ID'";
    				//echo "<BR>".$SQL;
    				if(!mysqli_query($insightDBLink,$SQL)) echo "Update tbhChqReq error!";
    				else $msg="<div align='center'>Attachment is uploaded successfully.</div>";
    			}//end if-else
    		}
	}//end if userfile_name
	
  
 }//end if Act=='Add'
 
?>

<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">




<script>
function printbtn(){
	window.print();
}

function exitbtn(){ 
  opener.history.go(0);
  window.close();
}

function reset(){
  this.InputForm.reset();
}

function save(){
  if(this.InputForm.userfile.value.length==""){
  	alert("Please upload the supporting doc.!");
  }else{
  	this.InputForm.Act.value='Add';
  	this.InputForm.submit();
  }
}
</script>

<title>Payment Requisition</title>	
</head>
	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" alink="#336699" >
<form Enctype="multipart/form-data" name="InputForm" action="AddAttach.php" method="post">
<CENTER>
<?php  if($Act!='Add'){ ?>
<input type='hidden' name='ID' value='<?php echo $ID?>'>
<input type='hidden' name='AddType' value='<?php echo $AddType?>'>
<input type='hidden' name='Act'>


<table>
 <TR> 
       <TD colspan="2"><b>Reference Number: <?php  if($ID) echo "CR".sprintf("%06d",$ID); ?></b></TD>
 </TR>
 <TR class=THeader> 
       <TD colspan="2">Please upload document <?php if($AddType=='Veri') echo "for verifier"; else if($AddType=='FinVeri') echo "for fin. verifier"; ?></TD>
 </TR>
 <TR class=TContent> 
       <TD>Supporting Doc. * :</TD>
       <td><input type="file" name="userfile"></TD>
 </TR>
 
 <TR> 
 	<td colspan="2">
 	<?php // button(save); ?>
        <?php // button(reset); ?>
        <?php // button(exitbtn); ?>
			<input type='button' value='Save' onClick='javascript:save();' class='W100'>
			<input type='button' value='Reset' onClick='javascript:reset();' class='W100'>
			<input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>
        </td>
 </tr>
</table>
<?php  }else{?>
 <?php  
 echo $msg."<br><br>";
// button(exitbtn); 
 ?>
			<input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>
<?php  } ?>
</CENTER>
</form>
</BODY>
</HTML>
