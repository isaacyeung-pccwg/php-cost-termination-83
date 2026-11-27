<?php 
  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include($_SERVER["DOCUMENT_ROOT"]."/pctCommon/pct_common.inc.php");
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
global $insightDBLink;
  
$RoleUser = _request_function('RoleUser');
$ChqReqID = _request_function('ChqReqID');
$AddType = _request_function('AddType');
$Act = _request_function('Act');
$filenameinput = _request_function('filenameinput');
$CoEntity = _request_function('CoEntity');
if (array_key_exists ('userfile', $_FILES))
	$userfile_name = basename ((string) $_FILES ['userfile']['name']);
else
	$userfile_name = "";
$err = _request_function('err');
$msg = _request_function('msg');

 $file_dir="/Attachment/";
 $filenameinput="CR".sprintf("%06d",$ChqReqID)."_$RoleUser.csv";
 $datetime=date("_YmdHis");
 //echo $datetime;
 //echo "<BR>userfile - ".$userfile_name;
 
 if($Act=='Add'){
 	 //copy file
	$filecheck=0;
	if($userfile_name){
		$userfile_name=trim($userfile_name);    
		//create directory if not exist
		if(!is_dir($file_dir)) mkdir($file_dir, 0777);

		// check if filename already exist.
		$test_file=$file_dir."/"."CR".sprintf("%06d",$ChqReqID)."_$RoleUser".$datetime.".csv";
		//echo $test_file;
		if(is_file($test_file)) {
			$err = 1;
			$msg = "<div align='center'><font color='red'>Attachment can not be saved.</font><br>Duplicate filename or file already exist. <br>Please rename your file and upload again.</div>";
		}
		else{
    			if(!copy($_FILES['userfile']['tmp_name'],"$test_file")) echo "Copy file error";	
    			else{
					$handle = fopen ($test_file,"r") or die("Open File Error");   
					$i=0;
					while ( ($data = fgetcsv ($handle, 1000, ",")) !== FALSE ) 
					{ 
						$i=$i+1;
						//echo "hi";
						if ($RoleUser=="Verifier")
						{
							//echo "<br>Hello";
							if ($data[0] != "ChargeID")
							{
								$SQL="select * from tblChqReq_Details where ID=".$data[5];
								 $result=mysqli_query($insightDBLink,$SQL);
								 $row=mysqli_fetch_object($result);
								 //echo $row->ChqReqID;
								 if ($row->ChqReqID != $ChqReqID)
								 {
									$err = 1;
									echo "<div align='center'><font color='red'>Please check file uploaded, CR ID on row $i not match or contact System Admin for help</div>";	
									exit;
								 } else {

									$SQL="SELECT ID FROM tblChqReq_ChargeMapping
											where Company like '%$CoEntity%' and Active='1' and ID='$data[0]'";
									//echo "<br>".$SQL;
									$result=mysqli_query($insightDBLink,$SQL);
									//$row=mysqli_fetch_object($result);
									$num_rec=mysqli_num_rows($result);
									if (mysqli_num_rows($result)>=1)
									{

									$SQL="SELECT RegionCode FROM tblRegionCode WHERE Active='1' and RegionCode='$data[2]'";
									//echo "<br>".$SQL;
									$result=mysqli_query($insightDBLink,$SQL);
									//$row=mysqli_fetch_object($result);
									$num_rec=mysqli_num_rows($result);
									if (mysqli_num_rows($result)>=1)
									{
										 $subsql="update tblChqReq_Details set ChargeID= ".$data[0];
										if ($data[0] == 12 or $data[0] == 85) 
										{
											if ($data[1]=="" or $data[1]==0)
											{
												echo "<div align='center'><font color='red'>Please input SR on row $i, or contract System Admin for help</div>";	
												exit;
												
											} else {
												$SQL="select ID from tblSale where SaleStatusID not in ('LD','PP','HP','CA','DR')  and  ID= ".$data[1];
												 $result=mysqli_query($insightDBLink,$SQL);
												 $row=mysqli_fetch_object($result);
												 if ($row->ID=="") 
												 {
													echo "<div align='center'><font color='red'>SR Error on row $i (SR".$data[1]." cannot find or Sales Status not in Lead, Prospect, Hot Prospect, Cancel, Drop )</div>";	
													exit;
												 
												 } 
											}
											$subsql.=" , SalesID = ".$data[1];
										} else {
											if ($data[1]>0)
											{
													echo "<div align='center'><font color='red'>SR Error on row $i (SR".$data[1].")</div>";	
													exit;
											}
										}
										$subsql.=" ,RegionCode=".$data[2];
										$ChargeDesc=str_replace('"','\"',$data[3]);
										//$ChargeDesc=str_replace("'","\'",$data[4]);
										$subsql.=" ,ChargeDesc=\"$ChargeDesc\" where ID=".$data[5];			
										//echo "<br>".$subsql."<br>";
										if(!mysqli_query($insightDBLink,$subsql)) 
										{
											echo "<BR>Update tblChqReq_Details error. SQL : ".$subsql."<BR>Please contact System Admin for help";
											exit();
										}
									}	else {
										echo "<div align='center'><font color='red'>RegionCode Error on row $i (cannot find ".$data[2].")</div>";	
										exit;
									
									}
									}	else {
										echo "<div align='center'><font color='red'>ChargeID Error on row $i (cannot find ".$data[0].")</div>";	
										exit;
									
									}								}
							}
						} 
						if ($RoleUser=="Purchase")
						{
							//echo "RegionCode[".$row->RegionCode."][".$num_rec."]";
							if ($i==1)
							{
								$SQL="Delete from tblChqReq_Details where ChqReqID=$ChqReqID";
								//echo "<br>".$SQL."<br>";
								if(!mysqli_query($insightDBLink,$SQL)) echo "<BR>delete tblChqReq_Details error on row $row. SQL : ".$SQL."<br>";
							}
							if ($data[0] != "RegionCode")
							{

								$SQL="SELECT RegionCode FROM tblRegionCode WHERE Active='1' and RegionCode='$data[0]'";
								//echo "<br>".$SQL;
								$result=mysqli_query($insightDBLink,$SQL);
								//$row=mysqli_fetch_object($result);
								$num_rec=mysqli_num_rows($result);
								if (mysqli_num_rows($result)>=1)
								{
									$ChargeDesc=str_replace('"','\"',$data[1]);
									$SQL="INSERT INTO tblChqReq_Details 
										SET ChqReqID='$ChqReqID',
										ChargeDesc=\"$ChargeDesc\",
										Amount='$data[2]',
										RegionCode='$data[0]'";	
									//echo "<br>".$SQL."<br>";
									if(!mysqli_query($insightDBLink,$SQL)) echo "<BR>Insert tblChqReq_Details error on row $row. SQL : ".$SQL."<br>";
								} else echo "<br>no need to update";
							}
						}
						$row++;  
						//echo $i.$RoleUser;
					}
					//echo "Hello";
					fclose ($handle);
					echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'><tr><td align='center'>
					<input type='button' name='Button' class='W50' value='Exit' onclick='javascript:opener.history.go(0);window.close();'>
					</td></tr></table>";
					exit();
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
 // opener.history.go(0);
  window.close();
}


function reset(){
  this.InputForm.reset();
}

function save(){
  if(this.InputForm.userfile.value.length==""){
  	alert("Please upload document!");
  }else{
	if (this.InputForm.filenameinput.value !=this.InputForm.userfile.value.substr(this.InputForm.userfile.value.length-21,21))
	{
		alert("Only accept filename "+this.InputForm.filenameinput.value);
		return;
	}
  	this.InputForm.Act.value='Add';
	this.InputForm.submit();
  }
}
</script>

<title>Payment Requisition</title>	
</head>
	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" alink="#336699" >
<form Enctype="multipart/form-data" name="InputForm" action="purchase_details_upload.php" method="post">
<CENTER>
<?php  if($Act!='Add'){ ?>
<input type='hidden' name='ChqReqID' value='<?php echo $ChqReqID?>'>
<input type='hidden' name='AddType' value='<?php echo $AddType?>'>
<input type='hidden' name='Act'>
<input type='hidden' name='filenameinput' value='<?php echo $filenameinput?>'>
<input type='hidden' name='RoleUser' value='<?php echo $RoleUser?>'>
<input type='hidden' name='RoleUser' value='<?php echo $RoleUser?>'>
<input type='hidden' name='CoEntity' value='<?php echo $CoEntity?>'>


<table>
 <TR> 
       <TD colspan="2"><b>Only accept FileName <font color="red"><?php  echo $filenameinput;?></font></b></TD>
 </TR>
 <TR class=THeader> 
       <TD colspan="2">Please upload document</TD>
 </TR>
 <TR class=TContent> 
       <td><input type="file" name="userfile"></TD>
 </TR>

 
 <TR> 
 	<td colspan="2">
			<input type='button' value='Save' onClick="javascript:save();" class='W100'>
			<input type='button' value='Reset' onClick='javascript:reset();' class='W100'>
			<input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>
        </td>
 </tr>
</table>
<?php  }else{?>
 <?php  
 echo $msg."<br><br>";
 echo "<input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>";
 ?>
<?php  } ?>
</CENTER>
</form>
</BODY>
</HTML>
