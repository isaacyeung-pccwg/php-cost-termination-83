<?php
function unreceive_validation($mode, $CostItem_ID, $actual_term_date_old_costitem, $Term_ID) {
	
	// RR
	if ($mode == 'R') {
		$SQL_co = "SELECT ID FROM tblPCCostItem where id = (SELECT PrevID FROM tblPCCostItem WHERE ID = '$CostItem_ID')";
		$DBT1_id = mysql_query ( $SQL_co );
		$DBTrow_id = mysql_fetch_row ( $DBT1_id );
		$previous_id = $DBTrow_id [0];
		
		// bb
		if ($previous_id != '') {
			$StartDate = $actual_term_date_old_costitem;
			$new_term_date = date ( 'Y-m-d', strtotime ( '-1 day', strtotime ( $StartDate ) ) );
			// echo $new_term_date;
			// logic 8045 - 1
			$sql_spceial = "select count(ReceiptID) from tblISMatchReceipt where MatchQty > 0 and ReceiptID in (select ID from tblPCReceipts where CostItemID = $previous_id and DateFrom > '$new_term_date') ";
			// echo $sql;
			$DBT1_last = mysql_query ( $sql_spceial );
			$DBTrow_last = mysql_fetch_row ( $DBT1_last );
			$valid_8045_1 = $DBTrow_last [0];
			if ($valid_8045_1 > 0) {
				echo "<center>Error! Old Cost Item already paid beyond termination date! No Receiving!<br><br><br><input type='button' value='Exit' onClick='javascript:window.close();' class='W100'></centre> ";
				exit ();
			}
			// logic 8045 - 2
			
			$SQL_co = "select ID from tblPCReceipts where CostItemID = '$previous_id' and DateFrom <= '$new_term_date' and DateTo >= '$new_term_date' ";
			
			$DBT1_VV = mysql_query ( $SQL_co );
			$DBTrow_VV = mysql_fetch_row ( $DBT1_VV );
			$exceed_billing_ID_within = $DBTrow_VV [0];
			
			// NEW RECEIVING LOGIC 3
			// aa
			if ($exceed_billing_ID_within != '') {
				
				$SQL_co = "SELECT StartDate FROM tblPCCostItem WHERE ID = '$previous_id'";
				$DBT1_StartDate_prev = mysql_query ( $SQL_co );
				$DBTrow_StartDate_prev = mysql_fetch_row ( $DBT1_StartDate_prev );
				$Previous_ID_StartDate = $DBTrow_StartDate_prev [0];
				
				// echo $SQL_co;
				$Previous_ID_StartDate_day = str_replace ( '�', '', date ( j, strtotime ( $Previous_ID_StartDate ) ) );
				$Previous_ID_StartDate_month = str_replace ( '�', '', date ( m, strtotime ( $Previous_ID_StartDate ) ) );
				$Previous_ID_StartDate_year = str_replace ( '�', '', date ( Y, strtotime ( $Previous_ID_StartDate ) ) );
				
				$StartDate_day = str_replace ( '�', '', date ( j, strtotime ( $StartDate ) ) );
				$StartDate_month = str_replace ( '�', '', date ( m, strtotime ( $StartDate ) ) );
				$StartDate_year = str_replace ( '�', '', date ( Y, strtotime ( $StartDate ) ) );
				
				$date1 = mktime ( 0, 0, 0, $Previous_ID_StartDate_month, $Previous_ID_StartDate_day, $Previous_ID_StartDate_year );
				$date2 = mktime ( 0, 0, 0, $StartDate_month, $StartDate_day, $StartDate_year );
				
				$total_month = floor ( ($date2 - $date1) / 2628000 );
				
				$calculate_month = $Previous_ID_StartDate_month + $total_month;
				
				if ($calculate_month > 12) {
					$calculate_month = $calculate_month - 12;
					$Previous_ID_StartDate_year = $Previous_ID_StartDate_year + 1;
				}
				
				$date1 = mktime ( 0, 0, 0, $calculate_month, $Previous_ID_StartDate_day, $Previous_ID_StartDate_year );
				$date2 = mktime ( 0, 0, 0, $StartDate_month, $StartDate_day, $StartDate_year );
				$dateDiff = $date2 - $date1;
				$fullDays = floor ( $dateDiff / (60 * 60 * 24) );
				
				if ($calculate_month == '2') {
					$factor = '28';
				} 

				else if ($calculate_month == '4' || $calculate_month == '6' || $calculate_month == '9' || $calculate_month == '11') {
					$factor = '30';
				} else {
					$factor = '31';
				}
				
				$SQL_co = "select sum(ReceiveQty) as actual_receive_qty from tblPCReceipts where CostItemID = '$previous_id' and  ID < '$exceed_billing_ID_within' ";
				$DBT1_last = mysql_query ( $SQL_co );
				$DBTrow_last = mysql_fetch_row ( $DBT1_last );
				$actual_receive_qty = $DBTrow_last [0];
				
				$Last_term_qty = ($total_month + (($fullDays) / $factor)) - $actual_receive_qty;
				
				// echo $total_month." ".$fullDays." ".$factor." ".$actual_receive_qty;
				
				// $StartDate = date('Y-m-d', strtotime('-1 day', strtotime($StartDate)));
				
				// $SQL_co = "update tblPCReceipts set ReceiveQty = '$Last_term_qty', DateTo = '$StartDate' where ID = '$exceed_billing_ID_within'";
				// mysql_query($SQL_co);
				
				$sql_spceial = "select sum(MatchQty) from tblISMatchReceipt where ReceiptID = '$exceed_billing_ID_within' ";
				$DBT1_last = mysql_query ( $sql_spceial );
				$DBTrow_last = mysql_fetch_row ( $DBT1_last );
				$valid_8045_2 = $DBTrow_last [0];
				
				// echo $sql;
				
				// echo $Last_term_qty." ".$valid_8045_2;
				
				if ($valid_8045_2 > $Last_term_qty) {
					echo "<center>Error! Old Cost Item already paid beyond termination date! No Receiving yet!<br><br><br><input type='button' value='Exit' onClick='javascript:window.close();' class='W100'></centre> ";
					exit ();
				}
			} // aa
		} // bb
	} // RR
	  
	// TT
	if ($mode == 'T') {
		
		$SaveTarTermDate = $actual_term_date_old_costitem;
		
		$sql_spceial = "select count(ReceiptID) from tblISMatchReceipt where MatchQty > 0 and 
       ReceiptID in (select ID from tblPCReceipts where CostItemID = '$CostItem_ID' and DateFrom > '$SaveTarTermDate') ";
		//echo $sql;
		
		$DBT1_last = mysql_query ( $sql_spceial );
		$DBTrow_last = mysql_fetch_row ( $DBT1_last );
		$valid_8045_1 = $DBTrow_last [0];
		
		if ($valid_8045_1 > 0) {
			
			$sql = "update tblPCCostItem set OccupyFlag = 0 where ID = '$CostItem_ID'";
			mysql_query ( $sql );
			// echo $sql."<br>";
			
			$sql = "UPDATE tblPCTermReq SET CurrentStep = 1  WHERE ID = '$Term_ID'";
			mysql_query ( $sql );
			// echo $sql."<br>";
			
			echo "<center>Error! Cost Item already paid beyond termination date! No Receiving!<br><br><br><input type='button' value='Exit' onClick='javascript:window.close();' class='W100'></centre> ";
			exit ();
		}
		
		// logic 8045 - 2
		
		$SQL_co = "select ID from tblPCReceipts where CostItemID = '$CostItem_ID' and DateFrom <= '$SaveTarTermDate' and DateTo >= '$SaveTarTermDate' ";
		$result = getQueryResult($SQL_co);		
		$exceed_billing_ID_within = $result [0]["ID"];
		
		//echo $SQL_co . "<br>FOO<br>" . $exceed_billing_ID_within;
		// exit();
		
		// NEW RECEIVING LOGIC 3
		// aa
		if ($exceed_billing_ID_within != '') {
			
			$SQL_co = "SELECT StartDate FROM tblPCCostItem WHERE ID = '$CostItem_ID'";
			$DBT1_StartDate_prev = mysql_query ( $SQL_co );
			$DBTrow_StartDate_prev = mysql_fetch_row ( $DBT1_StartDate_prev );
			$Previous_ID_StartDate = $DBTrow_StartDate_prev [0];
			
			echo "<Br> exceed_billing_ID_within is not empty " . $SQL_co;
			$Previous_ID_StartDate_day = str_replace ( '�', '', date ( j, strtotime ( $Previous_ID_StartDate ) ) );
			$Previous_ID_StartDate_month = str_replace ( '�', '', date ( m, strtotime ( $Previous_ID_StartDate ) ) );
			$Previous_ID_StartDate_year = str_replace ( '�', '', date ( Y, strtotime ( $Previous_ID_StartDate ) ) );
			
			$StartDate_day = str_replace ( '�', '', date ( j, strtotime ( $SaveTarTermDate ) ) );
			$StartDate_month = str_replace ( '�', '', date ( m, strtotime ( $SaveTarTermDate ) ) );
			$StartDate_year = str_replace ( '�', '', date ( Y, strtotime ( $SaveTarTermDate ) ) );
			
			$date1 = mktime ( 0, 0, 0, $Previous_ID_StartDate_month, $Previous_ID_StartDate_day, $Previous_ID_StartDate_year );
			$date2 = mktime ( 0, 0, 0, $StartDate_month, $StartDate_day, $StartDate_year );
			
			$total_month = floor ( ($date2 - $date1) / 2628000 );
			
			$calculate_month = $Previous_ID_StartDate_month + $total_month;
			
			if ($calculate_month > 12) {
				$calculate_month = $calculate_month - 12;
				$Previous_ID_StartDate_year = $Previous_ID_StartDate_year + 1;
			}
			
			$date1 = mktime ( 0, 0, 0, $calculate_month, $Previous_ID_StartDate_day, $Previous_ID_StartDate_year );
			$date2 = mktime ( 0, 0, 0, $StartDate_month, $StartDate_day, $StartDate_year );
			$dateDiff = $date2 - $date1;
			$fullDays = floor ( $dateDiff / (60 * 60 * 24) );
			
			if ($calculate_month == '2') {
				$factor = '28';
			} 

			else if ($calculate_month == '4' || $calculate_month == '6' || $calculate_month == '9' || $calculate_month == '11') {
				$factor = '30';
			} else {
				$factor = '31';
			}
			
			$SQL_co = "select sum(ReceiveQty) as actual_receive_qty from tblPCReceipts where CostItemID = '$CostItem_ID' and  ID < '$exceed_billing_ID_within' ";
			$DBT1_last = mysql_query ( $SQL_co );
			$DBTrow_last = mysql_fetch_row ( $DBT1_last );
			$actual_receive_qty = $DBTrow_last [0];
			
			$Last_term_qty = ($total_month + (($fullDays) / $factor)) - $actual_receive_qty;
			
			//echo "<br>" . $total_month . " " . $fullDays . " " . $factor . " " . $actual_receive_qty;
			
			// $StartDate = date('Y-m-d', strtotime('-1 day', strtotime($StartDate)));
			
			// $SQL_co = "update tblPCReceipts set ReceiveQty = '$Last_term_qty', DateTo = '$StartDate' where ID = '$exceed_billing_ID_within'";
			// mysql_query($SQL_co);
			
			$sql_spceial = "select sum(MatchQty) from tblISMatchReceipt where ReceiptID = '$exceed_billing_ID_within' ";
			$DBT1_last = mysql_query ( $sql_spceial );
			$DBTrow_last = mysql_fetch_row ( $DBT1_last );
			$valid_8045_2 = $DBTrow_last [0];
			
			//echo "<br>" . $sql;
			
			//echo "<br>" . $valid_8045_2 . " " . $Last_term_qty;
			
			if ($valid_8045_2 > $Last_term_qty) {
				
				$sql = "update tblPCCostItem set OccupyFlag = 0 where ID = '$CostItem_ID'";
				mysql_query ( $sql );
				//echo $sql."<br>";
				
				$sql = "UPDATE tblPCTermReq SET CurrentStep = 1  WHERE ID = '$Term_ID'";
				mysql_query ( $sql );
				
				echo "<center>Error! Old Cost Item already paid beyond termination date! No Receiving yet!<br><br><br><input type='button' value='Exit' onClick='javascript:window.close();' class='W100'></centre> ";
				exit ();
			}
		} // aa
	} // TT
} // function

function unreceive_update($mode, $CostItem_ID, $actual_term_date_old_costitem) {
	
	// RR
	if ($mode == 'R') {
		$StartDate = $actual_term_date_old_costitem;
		$new_term_date = date ( 'Y-m-d', strtotime ( '-1 day', strtotime ( $StartDate ) ) );
		
		$SQL_co = "SELECT ID FROM tblPCCostItem where id = (SELECT PrevID FROM tblPCCostItem WHERE ID = '$CostItem_ID')";
		$DBT1_id = mysql_query ( $SQL_co );
		$DBTrow_id = mysql_fetch_row ( $DBT1_id );
		$previous_id = $DBTrow_id [0];
		
		$SQL_co = "select ID from tblPCReceipts where CostItemID = '$previous_id' and DateFrom <= '$new_term_date' and DateTo >= '$new_term_date' ";
		
		$DBT1_VV = mysql_query ( $SQL_co );
		$DBTrow_VV = mysql_fetch_row ( $DBT1_VV );
		$exceed_billing_ID_within = $DBTrow_VV [0];
		
		// NEW RECEIVING LOGIC 2
		if ($exceed_billing_ID_within != '') {
			
			$sql_8045 = "delete  from tblISMatchReceipt where  ReceiptID in 
(select ID from tblPCReceipts where CostItemID = '$previous_id' and  ID > '$exceed_billing_ID_within')";
			// mysql_query($sql_8045);
			
			// $SQL_co = "delete from tblPCReceipts where CostItemID = '$previous_id' and ID > '$exceed_billing_ID_within' and ConfirmFlag <> '1'";
			// $SQL_co = "delete from tblPCReceipts where CostItemID = '$previous_id' and ID > '$exceed_billing_ID_within' ";
			$SQL_co = "update tblPCReceipts set ReceiveQty  = '0' where CostItemID = '$previous_id' and  DateFrom > '$new_term_date' ";
			
			mysql_query ( $SQL_co );
			// echo $SQL_co." "."<br>";
		}
		
		// NEW RECEIVING LOGIC 3
		
		// aa
		if ($exceed_billing_ID_within != '') {
			
			$SQL_co = "SELECT StartDate FROM tblPCCostItem WHERE ID = '$previous_id'";
			$DBT1_StartDate_prev = mysql_query ( $SQL_co );
			$DBTrow_StartDate_prev = mysql_fetch_row ( $DBT1_StartDate_prev );
			$Previous_ID_StartDate = $DBTrow_StartDate_prev [0];
			
			// echo $SQL_co;
			$Previous_ID_StartDate_day = str_replace ( '�', '', date ( j, strtotime ( $Previous_ID_StartDate ) ) );
			$Previous_ID_StartDate_month = str_replace ( '�', '', date ( m, strtotime ( $Previous_ID_StartDate ) ) );
			$Previous_ID_StartDate_year = str_replace ( '�', '', date ( Y, strtotime ( $Previous_ID_StartDate ) ) );
			
			$StartDate_day = str_replace ( '�', '', date ( j, strtotime ( $StartDate ) ) );
			$StartDate_month = str_replace ( '�', '', date ( m, strtotime ( $StartDate ) ) );
			$StartDate_year = str_replace ( '�', '', date ( Y, strtotime ( $StartDate ) ) );
			
			$date1 = mktime ( 0, 0, 0, $Previous_ID_StartDate_month, $Previous_ID_StartDate_day, $Previous_ID_StartDate_year );
			$date2 = mktime ( 0, 0, 0, $StartDate_month, $StartDate_day, $StartDate_year );
			
			$total_month = floor ( ($date2 - $date1) / 2628000 );
			
			$calculate_month = $Previous_ID_StartDate_month + $total_month;
			
			// if ($calculate_month > 12) {
			// $calculate_month = $calculate_month - 12;
			// $Previous_ID_StartDate_year = $Previous_ID_StartDate_year + 1;
			// }//
			
			do {
				
				if ($calculate_month > 12) {
					$calculate_month = $calculate_month - 12;
					$Previous_ID_StartDate_year = $Previous_ID_StartDate_year + 1;
				}
			} while ( $calculate_month > 12 );
			
			$date1 = mktime ( 0, 0, 0, $calculate_month, $Previous_ID_StartDate_day, $Previous_ID_StartDate_year );
			$date2 = mktime ( 0, 0, 0, $StartDate_month, $StartDate_day, $StartDate_year );
			$dateDiff = $date2 - $date1;
			$fullDays = floor ( $dateDiff / (60 * 60 * 24) );
			
			// if ($calculate_month == '2')
			// {$factor = '28';}
			
			// else if ($calculate_month == '4' || $calculate_month == '6' || $calculate_month == '9' || $calculate_month == '11')
			// {$factor = '30';}
			// else
			// {$factor = '31';}
			
			$start_year = trim ( $StartDate_year );
			$div = gmp_div_r ( $start_year, 4 );
			
			if ($calculate_month == '2' && gmp_strval ( $div ) != 0) {
				$factor = '28';
			} 

			else if ($calculate_month == '2' && gmp_strval ( $div ) == 0) {
				$factor = '29';
			} 

			else if ($calculate_month == '4' || $calculate_month == '6' || $calculate_month == '9' || $calculate_month == '11') {
				$factor = '30';
			} else {
				$factor = '31';
			}
			
			$SQL_co = "select sum(ReceiveQty) as actual_receive_qty from tblPCReceipts where CostItemID = '$previous_id' and  ID < '$exceed_billing_ID_within' ";
			$DBT1_last = mysql_query ( $SQL_co );
			$DBTrow_last = mysql_fetch_row ( $DBT1_last );
			$actual_receive_qty = $DBTrow_last [0];
			
			// $Last_term_qty = ($total_month + (($fullDays) / $factor)) - $actual_receive_qty ;
			$Last_term_qty = ($total_month + (($fullDays + 1) / $factor)) - $actual_receive_qty;
			
			// echo $total_month." ".$fullDays." ".$factor." ".$actual_receive_qty;
			
			$StartDate = date ( 'Y-m-d', strtotime ( '-1 day', strtotime ( $StartDate ) ) );
			
			$SQL_co = "update tblPCReceipts set ReceiveQty = '$Last_term_qty', DateTo = '$actual_term_date_old_costitem' where ID = '$exceed_billing_ID_within'";
			mysql_query ( $SQL_co );
		} // aa
	} // RR
	  
	// TT
	if ($mode == 'T') {
		
		// $TermDate = $TermYear.'-'.$TermMon.'-'.$TermDay;
		$TermDate = $actual_term_date_old_costitem;
		
		$SQL_co = "select ID from tblPCReceipts where CostItemID = '$CostItem_ID' and DateFrom <= '$TermDate' and DateTo >= '$TermDate' ";
		// echo $SQL_co."<br>";
		
		$DBT1_VV = mysql_query ( $SQL_co );
		$DBTrow_VV = mysql_fetch_row ( $DBT1_VV );
		$exceed_billing_ID_within = $DBTrow_VV [0];
		
		$SQL_co = "select ID from tblPCReceipts where CostItemID = '$CostItem_ID' and DateFrom <= '$TermDate' and DateTo >= '$TermDate' ";
		
		$DBT1_GG = mysql_query ( $SQL_co );
		$DBTrow_GG = mysql_fetch_row ( $DBT1_GG );
		$exceed_billing_ID_general = $DBTrow_GG [0];
		
		if ($exceed_billing_ID_general != '') {
			
			//$sql_8045 = "delete  from tblISMatchReceipt where  ReceiptID in 
			//(select ID from tblPCReceipts where CostItemID = '$CostItem_ID' and  ID > '$exceed_billing_ID_within')";
			// mysql_query($sql_8045);
			
			// $SQL_co = "delete from tblPCReceipts where CostItemID = '$CostItem' and ID > '$exceed_billing_ID_within' and ConfirmFlag <> '1'";
			// $SQL_co = "delete from tblPCReceipts where CostItemID = '$CostItem_ID' and ID > '$exceed_billing_ID_within' ";
			// $SQL_co = "update tblPCReceipts set ReceiveQty = '0' where CostItemID = '$CostItem_ID' and DateFrom > '$new_term_date' ";
			$SQL_co = "update tblPCReceipts set ReceiveQty  = '0' where CostItemID = '$CostItem_ID' and  DateFrom > '$TermDate' ";
			
			mysql_query ( $SQL_co );
			// echo $SQL_co." "."<br>";
		}
		
		// NEW RECEIVING LOGIC 3
		// dd
		if ($exceed_billing_ID_within != '') {
			
			$SQL_co = "SELECT StartDate FROM tblPCCostItem WHERE ID = '$CostItem_ID'";
			$DBT1_StartDate_prev = mysql_query ( $SQL_co );
			$DBTrow_StartDate_prev = mysql_fetch_row ( $DBT1_StartDate_prev );
			$Previous_ID_StartDate = $DBTrow_StartDate_prev [0];
			
			// echo $SQL_co;
			$Previous_ID_StartDate_day = str_replace ( '�', '', date ( j, strtotime ( $Previous_ID_StartDate ) ) );
			$Previous_ID_StartDate_month = str_replace ( '�', '', date ( m, strtotime ( $Previous_ID_StartDate ) ) );
			$Previous_ID_StartDate_year = str_replace ( '�', '', date ( Y, strtotime ( $Previous_ID_StartDate ) ) );
			
			$StartDate_day = str_replace ( '�', '', date ( j, strtotime ( $TermDate ) ) );
			$StartDate_month = str_replace ( '�', '', date ( m, strtotime ( $TermDate ) ) );
			$StartDate_year = str_replace ( '�', '', date ( Y, strtotime ( $TermDate ) ) );
			
			$date1 = mktime ( 0, 0, 0, $Previous_ID_StartDate_month, $Previous_ID_StartDate_day, $Previous_ID_StartDate_year );
			$date2 = mktime ( 0, 0, 0, $StartDate_month, $StartDate_day, $StartDate_year );
			
			$total_month = floor ( ($date2 - $date1) / 2628000 );
			
			$calculate_month = $Previous_ID_StartDate_month + $total_month;
			
			// if ($calculate_month > 12) {
			// $calculate_month = $calculate_month - 12;
			// $Previous_ID_StartDate_year = $Previous_ID_StartDate_year + 1;
			// }//
			
			do {
				
				if ($calculate_month > 12) {
					$calculate_month = $calculate_month - 12;
					$Previous_ID_StartDate_year = $Previous_ID_StartDate_year + 1;
				}
			} while ( $calculate_month > 12 );
			
			$date1 = mktime ( 0, 0, 0, $calculate_month, $Previous_ID_StartDate_day, $Previous_ID_StartDate_year );
			$date2 = mktime ( 0, 0, 0, $StartDate_month, $StartDate_day, $StartDate_year );
			$dateDiff = $date2 - $date1;
			$fullDays = floor ( $dateDiff / (60 * 60 * 24) );
			
			$start_year = trim ( $StartDate_year );
			$div = gmp_div_r ( $start_year, 4 );
			
			if ($calculate_month == '2' && gmp_strval ( $div ) != 0) {
				$factor = '28';
			} 

			else if ($calculate_month == '2' && gmp_strval ( $div ) == 0) {
				$factor = '29';
			} 

			else if ($calculate_month == '4' || $calculate_month == '6' || $calculate_month == '9' || $calculate_month == '11') {
				$factor = '30';
			} else {
				$factor = '31';
			}
			
			$SQL_co = "select sum(ReceiveQty) as actual_receive_qty from tblPCReceipts where CostItemID = '$CostItem_ID' and  ID < '$exceed_billing_ID_within' ";
			$DBT1_last = mysql_query ( $SQL_co );
			$DBTrow_last = mysql_fetch_row ( $DBT1_last );
			$actual_receive_qty = $DBTrow_last [0];
			
			// $Last_term_qty = ($total_month + (($fullDays) / $factor)) - $actual_receive_qty ;
			$Last_term_qty = ($total_month + (($fullDays + 1) / $factor)) - $actual_receive_qty;
			
			// echo $total_month." ".$fullDays." ".$factor." ".$actual_receive_qty;
			
			$StartDate = date ( 'Y-m-d', strtotime ( '-1 day', strtotime ( $StartDate ) ) );
			
			$SQL_co = "update tblPCReceipts set ReceiveQty = '$Last_term_qty', DateTo = '$actual_term_date_old_costitem' where ID = '$exceed_billing_ID_within'";
			mysql_query ( $SQL_co );
			
			//echo "UPDATE :".$SQL_co;
		} // dd
	} // TT
} // function


