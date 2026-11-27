ajaxProcessorPath = "./purchase_details_add_process.php";

function createNewRow(ID,RegionCode,Description,Amount) {

	var nextRowNum = currRowNum+1;

	$("#row0").clone(false).insertAfter("#row"+currRowNum).attr("id","row"+nextRowNum).removeAttr("style");

	//Change the select ID
	$("#row"+nextRowNum).find(".segment0").attr("id", "segment"+nextRowNum).attr("name", "segment"+nextRowNum).attr("value", Description);
	$("#row"+nextRowNum).find(".productid0").attr("id", "productid"+nextRowNum).attr("name", "productid"+nextRowNum).attr("value", ID);
	$("#row"+nextRowNum).find(".region0").attr("id", "region"+nextRowNum).attr("name", "region"+nextRowNum).attr("value", RegionCode);
	$("#row"+nextRowNum).find(".role0").attr("id", "role"+nextRowNum).attr("name", "role"+nextRowNum).attr("value", Amount);
	$("#row"+nextRowNum).find(".deleteBtn0").attr("id", "deleteBtn"+nextRowNum).attr("name", "deleteBtn"+nextRowNum);	

	$("#totalRecords").attr("value",currRowNum);
	
	currRowNum++;
	totalRowNum++;
	
	$("#displayCounter").text(totalRowNum);

} 

function deleteThisRow(id) {
	var tempID = id.replace(/[A-Za-z$-]/g, '');
	if ($("#row"+tempID)) {
		temp=$("#delRecords").val()+','+$("#productid"+tempID).val();
		alert(temp);
		if ($("#productid"+tempID).val() !="") {
			if ($("#delRecords").val() =="")
				$("#delRecords").attr("value",$("#productid"+tempID).val());
			else		
				$("#delRecords").attr("value",$("#delRecords").val()+','+$("#productid"+tempID).val());
		}
		$("#row"+tempID).empty();
		totalRowNum--;
		$("#displayCounter").text(totalRowNum);		
	}
}

function preChkForm() {
	//Only continue when user confirm
	//if (totalRowNum < 1) { //0 is the template
	//	alert('There is nothing to confirm! Please add at least one row!');
	//	return false;
	//}

	var checkListName = new Array();
	checkListName[1] = "region";
	checkListName[2] = "segment";
	checkListName[3] = "role";

	for (var i=1;i<=currRowNum;i++) {
		var stopNow = false;
		// if (i==1) { //no check on temp1
			// continue;
		// }
		if (!$("#deleteBtn"+i).text()) {
			continue; //this is a deleted row
		}

		//Mand. fields checking
		if (!$("#"+checkListName[1]+i).val() || !$("#"+checkListName[2]+i).val() || !$("#"+checkListName[3]+i).val() ) {
			alert('One of more mandatory field(s) is not completed, please check and try again!');
			return false;
		}

	}
	
	$("#totalRecords").attr("value",currRowNum);

						$.ajax({
							type: "POST",
							data : $("#ChangeMA").serialize() + "&postMethod=" + "serverSideSaving",
							cache: false,
							url: ajaxProcessorPath,
							success: function(data){
								if (data) {
									$("#returnResult").html(data); 
									opener.history.go(0)
									window.close();
									return false;
								}
								alert('Record saved successfully!!');
								location.reload();
							}
						});
					// alert(finalRes);
				
			
		

}

function bigSizeList(id) {
	$("#"+id).css("width","auto");
	$("#"+id).css("position","fixed");
	
}
function smallerSizeList(id) {
	$("#"+id).css("width","100px");
}

function resetAllRow() {
	if (confirm("Are you sure to reset the form?")) {
		for (i=1;i<=currRowNum;i++) {
			deleteThisRow("string"+i);
		}
		totalRowNum = 0;
		$("#displayCounter").text(0);
		createNewRow();
	}
}


