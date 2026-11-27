<?php 
//$page_nature='read-only';
// 使用 UTF-8 编码
header("Content-type:TEXT/HTML;charset=UTF-8");
// 导入配置文件和登录验证
include_once(getenv("INSIGHT_CONFIG"));
//include_once($insight_phpInc_path . "/encrypt.inc.php");
include_once($insight_phpInc_path . "/auth.inc.php");
// 导入公共函数
include_once 'functions.php';
// 导入逻辑处理文件
include_once 'inc_search.php';

$kCounter = $_GET["kCounter"] ?? $_POST["kCounter"] ?? "";
// $ListData = $_GET["ListData"] ?? $_POST["ListData"] ?? null;

?>
<html>
  <head>
    <meta http-equiv="content-type" content="TEXT/HTML; charset=UTF-8">
    <link REL="STYLESHEET" TYPE="text/css" href="<?php echo $insight_root?>/mainStyle.css" >    
    <script type="text/javascript" src="date_input.js" ></script>
    <script type="text/javascript" src="jquery.js" ></script> 
	<style type="text/css">
      body {margin-left: 0px; margin-top: 0px;}
      .style1 {color: #ff0000;font-weight: bold;}
      .style2 {color: #ff0000}
      th { height:30px;}
      th div{ border: solid 0px #ff0000; }
      td { padding-top:5px; padding-bottom:5px; padding-left:2px; padding-right:2px; }
      #SearchResultData td{ height: 32px; }
      #SearchResultData th { padding-top:5px; padding-bottom:5px; }
      .urgent_row td{ color:#ff0000; }
	  .VIPOverDue {
		font-weight: bold;
		color: red;
	  }
    </style>
    <!--[if !IE]><!-->
    <style type="text/css">
     td { font-family:Arial,Geneva,sans-serif; }
     th { font-family:Arial,Geneva,sans-serif; }
     div { font-family:Arial,Geneva,sans-serif; }
     body { font-family:Arial,Geneva,sans-serif;  }
    </style>
    <!--<![endif]-->
    <script type="text/javascript">
		function openWindow(file, width, height, scroll) {
			temp = "toolbar=no,location=no,directories=no,status=yes,scrollbars="+scroll+",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
			window.open(file,'',temp);
		}
		
		function toggleChecked(status) {
			$('#SearchResultData').find("input[name=ISID]").each( function() {
				$(this).attr("checked",status);
			})
		}
		
		function confirmSelect(type) {
			var val = [];
			var NotChecked = true;
			$('#SearchResultData').find("input[name=ISID]:checked").each(function(i) { 
				val[i] = $(this).val();
				NotChecked = false;
			});
			
			if(NotChecked){
				alert("Please select record(s).");
				return;
			}
			
			//window.open('GenPDF.php?id='+val);
			if(type=="Export"){
				var filename = "exportToCsv.php";
			} else {
				var filename = "GenPDF.php";
			}
			openWindow(filename+'?id='+val,'800','600','yes');
        }		
    </script>
  </head>
  <body style="overflow:scroll;">
	<?php 	
    echo '<table border=0 cellpadding="0" cellspacing="1"  id="SearchResultData" >'."\n";
    echo '<tr class="THeader" >'."\n";
	
	$rowcount = 1;
    foreach($dataHeader as $k=>$v) {
	
	  // Added by Jacky CH Wong - 31-Jul-2013
	  // - Start
	  if($rowcount == 1){	  
		echo '<th><div ></div></th>';
		$rowcount = 2;
	  }
	  // - End	
	
      $colsWidth = '';
      if(($listLength[$k] ?? "")!='') {
        $colsWidth = 'style="width:'.$listLength[$k].'px;"';
      }
	  
      echo '<th><div '.$colsWidth.' >'.$v.'</div></th>';
    }
    echo '</tr>'."\n";
$j = 0;
    if($ListData) {
      $Counter = 0;
      foreach($ListData as $j=>$row) {
        if( (++$Counter)%2==1 ) {
          $trClass='TEven';
        } else {
          $trClass='TOdd';
        }
		if($ListData[$j]["VIPVendorTag"] && $ListData[$j]["DueDate"] <= date("Y-m-d") && $ListData[$j]["DueDate"]!="" && $ListData[$j]["InvCurrentStep"] >0 && $ListData[$j]["InvCurrentStep"] <=10){
			$trClass .=' VIPOverDue';
		}
        echo '<tr class="'.$trClass.'" >'."\n";
        foreach($dataHeader as $k=>$v) {
          if($k=='DisplayID') {
            $EditData = '';
            // 如果访问用户是创建者， 或者是指定的组， 或者用户属于 PCB 组者可以编辑
            echo '<td>';
            echo '<a href="';
			//echo ($Role=="View Only")?"print":"payment";
			echo 'payment';
			echo '.php?id='.$row['ID'];
			echo ($Role=="View Only")?'&ViewOnly=1':'';
			echo '" target="_blank" >';
            echo $row['DisplayID'];			
            echo '</a></td>';
			
          } else if(in_array($k, $currencyFieldArr)  ) {
              $length = 2;
              if($k=='USDAmount') { $length=4; }
              echo '<td align="right" >'.number_format($row[$k], $length, '.', ',').'&nbsp;</td>';
         } else if(in_array($k, $dateFieldArr)  ) {
           $dateStr = '';
           if(($row[$k] ?? "")!='') {
              $dateStr = date('d-M-Y', strtotime($row[$k]));
            }
            echo '<td align="right" >'.$dateStr.'&nbsp;</td>';
         } else if($k=='Currency'){
            echo '<td>' . ($CurrencyArr[$row[$k] ?? ''] ?? '') . '&nbsp;</td>';
		 } elseif ($k=="Copy") { 
			if($row['CR_filtered']=="0"){
				echo "<td>&nbsp;</td>";
			} else {
				echo "<td>
				<input type=\"button\" value=\"Copy\" onclick=\"openWindow('copyIS.php?ID=".$row["ID"]."&action=ConfirmCopy', 400, 300, 0, 1)\" /></td>";
			}
		 } elseif ($k=="PrintIS") {
		 
			// Added by Jacky CH Wong - 31-Jul-2013
			// - Start
			if($ListData[$j]["InvCurrentStep"] > 0 && $ListData[$j]["InvCurrentStep"] <= 10){
				// Joan
				if ($Role == 'Creator') { //task 44572 by Linus
					echo "<td><input type=\"button\" value=\"Import\" onclick=\"javascript:if(confirm('All existing IS item(s) will be DELETED after import, would you like to proceed?')) {openWindow('".$pct_common_url."/ImportEngine/import_engine_ui.php?header_id=".$row["ID"]."&module=IS', 900, 300, 1, 1);} else {return -1;}\" /></td>";
				} else {
					echo '<td><div ></div></td>';
				}
				// Joan
			}
			else
			{
				echo '<td><div ></div></td>';
			}
			// - End
			
			//echo "<td><input type=\"checkbox\" name=\"ISID\" value=\"".$row['ID']."\" /><input type=\"button\" value=\"Print IS\" onclick=\"window.open('print.php?id=".$row["ID"]."')\" /></td>";
			echo "<td><input type=\"checkbox\" name=\"ISID\" value=\"".$row['ID']."\" /></td>";
			//} elseif ($k=="InvoiceStatus") {
			//   echo '<td>'.checkInvoiceStatus($row['ID']).'&nbsp;</td>';
			
         } else if($k=='InvoiceImage'){
			echo "<td><a href=\"javascript:openWindow('Invoice_popup.php?id=".$row["ID"]."', 800, 300, 0, 1)\" /><img src=\"".$insight_root."/images/dhtmlx/text_document.gif\" title=\"Scanned Invoice Image\" style=\"border: none;\"></a></td>";
		 } else {
			
            echo '<td>'.$row[$k].'&nbsp;</td>';
         }
        $kCounter++;
        }
        echo '</tr>'."\n";
      }
    }
    echo '</table>';
	if ($pageLimit == ($j+1) && $pageLimit>0){
		echo "<center><b>The search result have maximum limit of $pageLimit. Please narrow the result by putting search criteria.</b></center>";
	}
	?>
  </body>
</html>