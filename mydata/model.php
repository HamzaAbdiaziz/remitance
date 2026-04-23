<!-- All MDL Reports -->

<div class="modal  fade" id="mdl_All_reports" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLabel"> Report</h4>
                <button type="button" class="btn-close" style="background-color: white; cursor: pointer; position: absolute;" data-bs-dismiss="modal" aria-label="Close"></button>
                <!-- <button type="button" class="btn btn-success btn-sm" id="btn_prt_dt_rpt">PRINT</button> -->
                <button type="button" class="btn btn-primary btn-md" id="btn_prt_dt_rpt">PRINT</button>
            </div>

            <div class="modal-body">
                <div class="row">

                    <div class="col-md-12">
                        <form id="rpt_show_PRINT">
                            <div class="col-md-12">
                                <center>
                                    <img src="assets/img/travel2.webp" class="img img-fluid " style="width: 100%; height: 130px; margin-top: -2%;">
                                </center>
                            </div>
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <div id="rpt_show"></div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- All MDL Reports -->


<!-- -----------MDL DELETE------------ -->
<div style="position: absolute">
    <div class="modal fade" id="mdl_delete_all" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content" style="top: 150px;">
                <div class="model-header bg-primary p-15">
                    <h4 class="modal-title text-center" style="font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif; color: #fff;">
                        Delete Record</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h6 style="font-size: 12px; text-align: center;color: primary;"><strong>Are you sure you
                                    want to delete this record?</strong></h6><br>
                            <h1 style="font-family: impact; font-size: 20px; text-align: center; color: blue; "></h1>
                        </div>
                    </div>
                    <div class="col-md-12 text-center ">
                        <button type="submit" class="btn btn-danger btn-sm btn-circle " id="yes_d_btn"><span>YES</span></button>
                        <button type="button" class="btn btn-primary btn-sm m-l-80" data-dismiss="modal"><span id="spm_deld_Faculty">NO</span></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END MDL DELETE -->




<!--  accounts modal -->

<!-- Modal -->
<div class="modal fade" id="mdl_accounts" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel1">Modal accounts</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div id="accounts_alert"></div>

            <div class="modal-body">
                <form id="frm_accounts" class="">
                    <div class="row">
                        
                        <div class="col-md-12">
                            <input type="hidden" name="accounts_pro" value="accounts_pro">
                            <input type="hidden" name="accounts_no" id="accounts_no">
                        </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">accounts Name</label>
                            <input type="text" name="accounts_name" class="form-control" id="accounts_name" placeholder="Enter accounts Name">
                        </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">instituion</label>
                            <input type="text" name="instituion_s" class="form-control" id="instituion_s" placeholder="Enter instituion ">
                        </div>

                          <div class="col-md-6 mt-2">
                            <label for="form-label">balance</label>
                            <input type="number" name="balance_b" class="form-control" id="balance_b" placeholder="Enter balance ">
                        </div>
   
                        
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="btn_save_accounts">Save </button>
                <button type="button" class="btn btn-primary" id="btn_update_accounts">Update</button>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Close
                </button>

            </div>
        </div>
    </div>
</div>

<!--end  accounts modal -->


<!-- countries modal -->

<!-- Modal -->
<div class="modal fade" id="mdl_countries" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel1">Modal countries</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div id="countries_alert"></div>

            <div class="modal-body">
                <form id="frm_countries" class="">
                    <div class="row">
                        <div class="col-md-12">
                            <input type="hidden" name="countries_pro" value="countries_pro">
                            <input type="hidden" name="country_no" id="country_no">
                        </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">Country Name</label>
                            <input type="text" name="country_name" class="form-control" id="country_name" placeholder="Enter Country Name">
                        </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">Zip code</label>
                            <input type="number" name="zip_code" class="form-control" id="zip_code">
                        </div>

                        
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="btn_save_countries">Save </button>
                <button type="button" class="btn btn-primary" id="btn_update_countries">Update</button>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Close
                </button>

            </div>
        </div>
    </div>
</div>

<!--end countries modal -->


<!--  locations modal -->

<!-- Modal -->
<div class="modal fade" id="mdl_locations" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel1">Modal locations</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div id="locations_alert"></div>

            <div class="modal-body">
                <form id="frm_locations" class="">
                    <div class="row">
                        <div class="col-md-12">
                            <input type="hidden" name="locations_pro" value="locations_pro">
                            <input type="hidden" name="locations_no" id="locations_no">
                        </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">countries</label>
                            <?php $coder->fillCombo("SELECT countries_no, countries_name as country FROM countries ORDER by countries_no", "cbm_countries_print", "Select country"); ?>
                        </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">town</label>
                            <input type="text" name="town_name" class="form-control" id="town_name" placeholder="Enter town Name">
                        </div>


                          <div class="col-md-6 mt-2">
                            <label for="form-label">area</label>
                            <input type="text" name="area" class="form-control" id="area" placeholder="Enter area ">
                        </div>
                        
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="btn_save_locations">Save </button>
                <button type="button" class="btn btn-primary" id="btn_update_locations">Update</button>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Close
                </button>

            </div>
        </div>
    </div>
</div>

<!--end  locations modal -->



<!--  people modal -->

<!-- Modal -->
<div class="modal fade" id="mdl_people" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel1">Modal people</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div id="people_alert"></div>

            <div class="modal-body">
                <form id="frm_people" class="">
                    <div class="row">
                        <div class="col-md-12">
                            <input type="hidden" name="people_pro" value="people_pro">
                            <input type="hidden" name="people_no" id="people_no">
                        </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">Name</label>
                            <input type="text" name="people_name" class="form-control" id="people_name" placeholder="Enter people Name">
                        </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">tell</label>
                            <input type="number" name="people_tell" class="form-control" id="people_tell" placeholder="Enter tell " required>
                            </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">sex</label>
                            <?php $coder->fillCombo("SELECT sex_no, sex_name FROM sex  ORDER by sex_no", "cbm_sex_print", "Select sex"); ?>
                        </div>


                        <div class="col-md-6 mt-2">
                            <label for="form-label">locations</label>
                            <?php $coder->fillCombo("SELECT locations_no, town FROM locations  ORDER by locations_no", "cbm_locationes_print", "Select locations"); ?>
                        </div>


                          <div class="col-md-6 mt-2">
                            <label for="form-label">Email</label>
                            <input type="Email" name="people_Email" class="form-control" id="people_Email" placeholder="Enter Email ">
                        </div>


                        
                        
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="btn_save_people">Save </button>
                <button type="button" class="btn btn-primary" id="btn_update_people">Update</button>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Close
                </button>

            </div>
        </div>
    </div>
</div>

<!--end  people modal -->


<!--  transfer modal -->

<!-- Modal -->
<div class="modal fade" id="mdl_transfer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel1">Modal transfer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div id="transfer_alert"></div>

            <div class="modal-body">
                <form id="frm_transfer" class="">
                    <div class="row">
                        <div class="col-md-12">
                            <input type="hidden" name="transfer_pro" value="transfer_pro">
                            <input type="hidden" name="transfer_no" id="transfer_no">
                        </div>

                          
                        <div class="col-md-6 mt-2">
                            <label for="form-label">sender</label>
                            <?php $coder->fillCombo("SELECT people_no, people_name FROM people ORDER by people_no", "cbm_peoples_print", "Select sender"); ?>
                        </div>

                         
                        <div class="col-md-6 mt-2">
                            <label for="form-label">receiver</label>
                            <?php $coder->fillCombo("SELECT people_no, people_name FROM people ORDER by people_no", "cbm_people_print", "Select receiver"); ?>
                        </div>


                        <div class="col-md-6 mt-2">
                            <label for="form-label">amount</label>
                            <input type="number" name="transfer_amounts" class="form-control" id="transfer_amounts" placeholder="Enter amount ">
                        </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">transfer_date</label>
                            <input type="date" name="transfer_dates" class="form-control" id="transfer_dates" placeholder="Enter transfer_date">
                        </div>


                        <div class="col-md-6 mt-2">
                            <label for="form-label">description</label>
                            <input type="text" name="transfer_description" class="form-control" id="transfer_description" placeholder="Enter description">
                        </div>


                        <div class="col-md-6 mt-2">
                            <label for="form-label">location</label>
                            <?php $coder->fillCombo("SELECT locations_no, town FROM locations ORDER by locations_no", "cbm_locations_print", "Select locations"); ?>
                        </div>


                        <div class="col-md-6 mt-2">
                            <label for="form-label">account</label>
                            <?php $coder->fillCombo("SELECT accounts_no, accounts_name FROM accounts ORDER by accounts_no", "cbm_Accounts_print", "Select accounts"); ?>
                        </div>

                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="btn_save_transfer">Save </button>
                <button type="button" class="btn btn-primary" id="btn_update_transfer">Update</button>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Close
                </button>

            </div>
        </div>
    </div>
</div>

<!--end  transfer modal -->




<!--  payment modal -->

<!-- Modal -->
<div class="modal fade" id="mdl_payment" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel1">Modal payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div id="payment_alert"></div>

            <div class="modal-body">
                <form id="frm_payment" class="">
                    <div class="row">
                        <div class="col-md-12">
                            <input type="hidden" name="payment_pro" value="payment_pro">
                            <input type="hidden" name="payment_no" id="payment_no">
                        </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">payment_date</label>
                            <input type="date" name="payments_dates" class="form-control" id="payments_dates" placeholder="Enter payment_date">
                        </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">transfer</label>
                            <?php $coder->fillCombo("SELECT transfer_no, p.people_name FROM transfer t, people p WHERE t.receiver-p.people_no ORDER by transfer_no", "cbm_transfers_print", "Select transfer"); ?>
                        </div>


                        <div class="col-md-6 mt-2">
                            <label for="form-label">amount</label>
                            <input type="number" name="payment_amounts" class="form-control" id="payment_amounts" placeholder="Enter amount ">
                        </div>


                        <div class="col-md-6 mt-2">
                            <label for="form-label">description</label>
                            <input type="text" name="description_py" class="form-control" id="description_py" placeholder="Enter description">
                        </div>


                        <div class="col-md-6 mt-2">
                            <label for="form-label">account</label>
                            <?php $coder->fillCombo("SELECT accounts_no, accounts_name FROM accounts ORDER by accounts_no", "cbm_account_print", "Select accounts"); ?>
                        </div>

                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="btn_save_payment">Save </button>
                <button type="button" class="btn btn-primary" id="btn_update_payment">Update</button>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Close
                </button>

            </div>
        </div>
    </div>
</div>

<!--end  payment modal -->


<!--  employe modal -->

<!-- Modal -->
<div class="modal fade" id="mdl_employe" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel1">Modal employe</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div id="employe_alert"></div>

            <div class="modal-body">
                <form id="frm_employe" class="">
                    <div class="row">
                        <div class="col-md-12">
                            <input type="hidden" name="employe_pro" value="employe_pro">
                            <input type="hidden" name="employe_no" id="employe_no">
                        </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">Name</label>
                            <input type="text" name="employe_name" class="form-control" id="employe_name" placeholder="Enter employe Name">
                        </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">tell</label>
                            <input type="number" name="employe_tell" class="form-control" id="employe_tell" placeholder="Enter tell " required>
                            </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">sex</label>
                            <?php $coder->fillCombo("SELECT sex_no, sex_name FROM sex  ORDER by sex_no", "cbm_sexes_print", "Select sex"); ?>
                        </div>


                          <div class="col-md-6 mt-2">
                            <label for="form-label">salary</label>
                            <input type="number" name="employe_salary" class="form-control" id="employe_salary" placeholder="Enter salary">
                        </div>


                        
                        
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="btn_save_employe">Save </button>
                <button type="button" class="btn btn-primary" id="btn_update_employe">Update</button>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Close
                </button>

            </div>
        </div>
    </div>
</div>

<!--end  employe modal -->


<!--  salarypayment modal -->

<!-- Modal -->
<div class="modal fade" id="mdl_salarypayment" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel1">Modal salarypayment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div id="salarypayment_alert"></div>

            <div class="modal-body">
                <form id="frm_salarypayment" class="">
                    <div class="row">
                        <div class="col-md-12">
                            <input type="hidden" name="salarypayment_pro" value="salarypayment_pro">
                            <input type="hidden" name="salarypayment_no" id="salarypayment_no">
                        </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">employe</label>
                            <?php $coder->fillCombo("SELECT employe_no, name  FROM employe ORDER by employe_no", "cbm_employes_print", "Select employe"); ?>
                        </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">amount</label>
                            <input type="number" name="salarypayment_amount" class="form-control" id="salarypayment_amount">
                        </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">salarypayment_date</label>
                            <input type="date" name="salarypayment_date" class="form-control" id="salarypayment_date">
                        </div>

                        <div class="col-md-6 mt-2">
                            <label for="form-label">description</label>
                            <input type="text" name="salarypayment_description" class="form-control" id="salarypayment_description" placeholder="Enter description">
                        </div>

                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="btn_save_salarypayment">Save </button>
                <button type="button" class="btn btn-primary" id="btn_update_salarypayment">Update</button>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Close
                </button>

            </div>
        </div>
    </div>
</div>

<!--end  salarypayment modal -->