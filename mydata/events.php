
<script type="text/javascript">

SYD_ALL("mdl_accounts", "SELECT * FROM accounts WHERE accounts_no=", "");
SYD_ALL("mdl_countries", "SELECT * FROM countries WHERE countries_no=", "");
SYD_ALL("mdl_locations", "SELECT * FROM locations WHERE locations_no=", "");
SYD_ALL("mdl_people", "SELECT * FROM people WHERE people_no=", "");
SYD_ALL("mdl_transfer", "SELECT * FROM transfer WHERE transfer_no=", "");
SYD_ALL("mdl_payment", "SELECT * FROM payment WHERE payment_no=", "");
SYD_ALL("mdl_employe", "SELECT * FROM employe WHERE employe_no=", "");
SYD_ALL("mdl_salarypayment", "SELECT * FROM salarypayment WHERE salarypayment_no=", "");


$(".btn_transfer_report_All").click(function() {
		$("#mdl_All_reports").modal("show");
		var qry = "call transfer_report_All()";
		$.post("config/SYD_Table.php", "qry=" + qry, function(data) {
			// alert(qry);
			$("#rpt_show").html(data);
		});
	});

    $(".transfer_report_Single").click(function() {
		//alert();
		$("#mdl_All_reports").modal("show");
		var qry = "call transfer_report_Single('" + $("#cbm_transfer_print").val() + "')";
		//alert(qry);
		$.post("config/SYD_Table.php", "qry=" + qry, function(data) {
			//alert(qry);
			$("#rpt_show").html(data);
		});
	});


    $(".transfer_report_2dates").click(function() {
		//  alert();
		$("#mdl_All_reports").modal("show");
		var qry = "call transfer_report_2dates('" + $("#transfer_date1").val() + "','" + $("#transfer_date2").val() + "');";
		$.post("config/SYD_Table.php", "qry=" + qry, function(data) {
			// alert(qry);
			$("#rpt_show").html(data);
		});
	});


    $(".payment_report_All").click(function() {
		$("#mdl_All_reports").modal("show");
		var qry = "call payment_report_All()";
		$.post("config/SYD_Table.php", "qry=" + qry, function(data) {
			// alert(qry);
			$("#rpt_show").html(data);
		});
	});


    $(".payment_report_Single").click(function() {
		//alert();
		$("#mdl_All_reports").modal("show");
		var qry = "call payment_report_Single('" + $("#cbm_paymentes_print").val() + "')";
		//alert(qry);
		$.post("config/SYD_Table.php", "qry=" + qry, function(data) {
			//alert(qry);
			$("#rpt_show").html(data);
		});
	});

    $(".payment_report_btw_2dates").click(function() {
		//  alert();
		$("#mdl_All_reports").modal("show");
		var qry = "call payment_report_btw_2dates('" + $("#Payment_report_date1").val() + "','" + $("#Payment_report_date2").val() + "');";
		$.post("config/SYD_Table.php", "qry=" + qry, function(data) {
			// alert(qry);
			$("#rpt_show").html(data);
		});
	});


    $(".locations_report_All").click(function() {
		$("#mdl_All_reports").modal("show");
		var qry = "call locations_report_All()";
		$.post("config/SYD_Table.php", "qry=" + qry, function(data) {
			// alert(qry);
			$("#rpt_show").html(data);
		});
	});


    $(".locations_report_single").click(function() {
		//alert();
		$("#mdl_All_reports").modal("show");
		var qry = "call locations_report_single('" + $("#cbm_locations_print").val() + "')";
		//alert(qry);
		$.post("config/SYD_Table.php", "qry=" + qry, function(data) {
			//alert(qry);
			$("#rpt_show").html(data);
		});
	});


    $(".Mystatement").click(function() {
		$("#mdl_All_reports").modal("show");
		var qry = "call Mystatement()";
		$.post("config/SYD_Table.php", "qry=" + qry, function(data) {
			// alert(qry);
			$("#rpt_show").html(data);
		});
	});

</script>