var $ = jQuery;
var ajaxurl = ajax_object.ajaxurl
jQuery(document).ready(function(){
    $('.employee-details').on('click', function (e) {
        e.preventDefault();
        // Collect data
        const email = $('#uemail').val();
        const emp_nonce_field = $('#emp_nonce_field').val();
        const proSku = $('#proSku').val();

        $.ajax({
            url:ajaxurl, 
            type: 'POST',

            dataType: 'json', 
            data: {
                action: 'get_emp_details',
                email : email,
                emp_nonce_field :emp_nonce_field,
                proSku :proSku
            },
            success: function (response) {
                //console.log(response[0]['FirstName']);
                var eligibleToUpgrade ='';
                var ContractExpirationDate = new Date(response[0]['ContractExpirationDate']);
                let diff = new Date().getTime() - ContractExpirationDate.getTime();
                if (diff > 0) {
                    
                    var eligibleToUpgrade = "Yes";
                }
                if (diff < 0) {
                    
                    var eligibleToUpgrade = "No";
                }

                if (response[0]['ContractExpirationDate']=="") {
                    
                    var eligibleToUpgrade = "No";
                }

                if (eligibleToUpgrade == "Yes" && proSku== "caadmin-product-oobo-new" ){

                    $('.showUpgradeRequest').show();
                }

                if (response[0]['PhoneNumber']=="" && proSku== "caadmin-product-oobo-existing" ){

                    $('.show-caadmin-product-oobo-existing').show();
                }

                if (eligibleToUpgrade == "Yes" && proSku== "manger-product-oobo-new" ){

                    
                    $('.show-manger-product-oobo-new').show();
                }
                if (response[0]['PhoneNumber']=="" && proSku== "manger-product-oobo-new" ){

                    $('.show-manger-product-oobo-new').hide();
                    
                }

                if (response[0]['PhoneNumber']=="" && proSku== "manager-product-oobo-existing" ){

                    //$('.show-manager-product-oobo-existing').hide();
                    $('.show-manager-product-oobo-existing').show();
                    
                }

                if (response[0]['PhoneNumber']!="" && proSku== "manager-product-oobo-existing" ){

                    //alert("show");
                    $('.show-manager-product-oobo-existing').hide();
                    
                    
                }

                if (eligibleToUpgrade == "Yes" && proSku== "lost-device-request" ){

                    $('.showLostDeviceYes').show();
                    $('.showLostDeviceNo').hide();
                    $('.showLostDeviceYesonload').hide();
                    $('.showLostDeviceNoonload').hide();
                }
                if (eligibleToUpgrade == "No" && proSku== "lost-device-request" ){

                    $('.showLostDeviceNo').show();
                    $('.showLostDeviceYes').hide();
                    $('.showLostDeviceYesonload').hide();
                    $('.showLostDeviceNoonload').hide();
                }

                var subscription_number = response[0]['PhoneNumber'];

                    var option_html_subs = '';
                    if (subscription_number != ' ') {
                            //var subscription_number = '111-111-1111,222-222-222';
                            var strarray = subscription_number.split(',');
                            
                            for (var i = 0; i < strarray.length; i++) {

                               

                                option_html_subs += '<option value="' + strarray[i] + '">' + strarray[i] + '</option>';

                                //alert(option_html_subs);

                            }
                            $("select[name='mobileNo']").html(option_html_subs);
                    }
                $("input[name='eligibleToUpgrade']").val(eligibleToUpgrade);
                
                $("input[name='wirelessCarrier']").val(response[0]['Operator']);

                $("input[name='fname']").val(response[0]['FirstName']);
                $("input[name='lname']").val(response[0]['LastName']);
                $("input[name='employeeID']").val(response[0]['EmployeeId']);
                $("input[name='managerFname']").val(response[0]['ManagerFirstName']);
                $("input[name='managerLname']").val(response[0]['ManagerLastName']);

                $("input[name='managerEmail']").val(response[0]['ManagerEmailId']);
                $("input[name='costCenter']").val(response[0]['CostCenter']); 
                updateEligible(); 
            },
            error: function (xhr, status, error) {
                console.error('AJAX Error:', error);
            }
        });
    });


    $('.lookup').on('click', function (e) {
        e.preventDefault();
        // Collect data
        const email = $('#uemail').val();
        const empid = $('#empid').val();
        const empMob = $('#empMob').val();
        

        $.ajax({
            url:ajaxurl, 
            type: 'POST',

            dataType: 'json', 
            data: {
                action: 'get_manager_emp_details',
                email : email,
                empid : empid,
                empMob :empMob
            },
            success: function (response) {

                //alert ("last");
                //console.log(response);
                //$('.showResponse').text(JSON.stringify(response));
                //alert ("print");
                $("input[name='fname']").val(response[0]['firstName']);
                $("input[name='lname']").val(response[0]['lastName']);

                $("input[name='mobilno']").val(response[0]['mobileNo'][0]['key']);

                var dateAr = response[0]['mobileNo'][0]['value']['contractExpiration'];
                //var newDate = dateAr[0] + '-' + dateAr[1] + '-' + dateAr[2];
               
                if(dateAr!=""){
                
                var Expiredate = new Date(dateAr);

                var formattedDate = Expiredate.getDate().toString().padStart(2, '0') + "-" + 
                                    (Expiredate.getMonth() + 1).toString().padStart(2, '0') + "-" + 
                                    Expiredate.getFullYear();

                $("input[name='endDate']").val(formattedDate);
                }

                $("input[name='email']").val(response[0]['mobileNo'][0]['value']['emailAddress']);
                $("input[name='device_model']").val(response[0]['mobileNo'][0]['value']['deviceModel']);
                $("input[name='wireless_car']").val(response[0]['mobileNo'][0]['value']['wirelessCarrier']);


                if (response[0]['mobileNo'][0]['value']['subscriptionStatus'] == "Active"){
                    $("input[name='upgradeStat']").val('Yes');
                }else {
                    $("input[name='upgradeStat']").val('No');
                }

             
             
            }
        });
    });

    //toggle the component with class accordion_body
    $(".accordion_head").click(function () {
    if ($('.accordion_body').is(':visible')) {
        $(".accordion_body").slideUp(300);
        $(".plusminus").text('+');
    }
    if ($(this).next(".accordion_body").is(':visible')) {
        $(this).next(".accordion_body").slideUp(300);
        $(this).children(".plusminus").text('+');
    } else {
        $(this).next(".accordion_body").slideDown(300);
        $(this).children(".plusminus").text('-');
    }
    });
    /*
    *
    */
   setTimeout(() => {
    updateEligible();
   }, 100);
    function updateEligible(){
        var eligibleToUpgrade = $("#eligibleToUpgrade").val();
        eligibleToUpgrade = $.trim(eligibleToUpgrade);

        if (eligibleToUpgrade != null && eligibleToUpgrade != '') {  
            
            $('.elegible_to_upgrade_lost_device select').val(eligibleToUpgrade)[0].dispatchEvent(new Event('change', { bubbles: true }));
        } 

        

       
    }
   /*
   *Added to cart Message
   */  
   $(document.body).on('added_to_cart', function () {
    console.log('Added to cart');
        toastr.success('Product has been added to cart');
    });

// Toastr options (optional, customize as needed)
toastr.options = {
    "closeButton": true,
    "debug": false,
    "newestOnTop": true,
    "progressBar": true,
    "positionClass": "toast-bottom-right",
    "preventDuplicates": false,
    "onclick": null,
    "showDuration": "300",
    "hideDuration": "1000",
    "timeOut": "5000",
    "extendedTimeOut": "1000",
    "showEasing": "swing",
    "hideEasing": "linear",
    "showMethod": "fadeIn",
    "hideMethod": "fadeOut"
};
/*
*Added to cart Message End
*/ 
setTimeout(() => {
    if ($('.wc-block-checkout__no-payment-methods-notice').length > 0) {
    $('.wc-block-checkout__no-payment-methods-notice').closest('fieldset').hide();
    } 
}, 1000);

$(".new-device-popup").hide();
$(".upgrade-device-popup").hide();

$(".new-device").click(function() {
    $(".new-device-popup").show();
    $(".new-device-popup").addClass('modal-open');
});

$(".upgrade-device").click(function() {
    $(".upgrade-device-popup").show();
    $(".upgrade-device-popup").addClass('modal-open');
}); 
$(".close-btn, .bg-overlay").click(function(){
    $(".new-device-popup").hide();
    $(".new-device-popup").removeClass('modal-open');

    $(".upgrade-device-popup").hide();
    $(".upgrade-device-popup").removeClass('modal-open');
});



});

jQuery(document).ready(function(){

    
 
     var loader =  jQuery(".edgtf-smooth-transition-loader");
     jQuery('div.reporting  a').attr("href", "javascript:void(0)");
     jQuery('div.reporting  a').attr("target", "");
 
     
     
 
     jQuery('div.reporting a').click(function(){
         //loader.show();
         jQuery.ajax({
             type: "post",
             url: ajaxurl,
             data:{
                 action: 'create_secure_channel'
             },
             success: function(response){
                 var result = jQuery.parseJSON(response);
                 if(result.BackendApiKey.length > 0 && result.FrontendApiKey.length > 0)
                 {
                     // console.log(result.BackendApiKey);
                     // console.log(result.FrontendApiKey);
                     // console.log(result.old_hash_key);
                     // console.log(result.session_id);
                     // console.log(result.oldhashcreated);
                     var ezwimWindow = window.open('', '_blank');
                     jQuery.ajax({
                         type: "post",
                         url: ajaxurl,
                         data:{
                             action: 'get_reporting_pass_through_url'
                         },
                         //async: false,
                         success: function(response){
                             var result = jQuery.parseJSON(response);
                             console.log(result);
                             if(result[0] && result[0] != ''){
                                 //let newTab = window.open();
                                 //newTab.location.href = result[0];
                                 //window . open(result[0], '_blank');
                                 //window.location.href = result[0];
                                 ezwimWindow.location.href = result[0];
                                 // var win = window.open(result[0], '_blank');
                                 
                             }
                             loader.hide();
             
                         },
                         error: function(err){
                             console.log(err);
                             loader.hide();
             
                         }
                     });
 
 
                 }
                 //loader.hide();
 
 
             },
             error: function(err){
                 console.log(err);
                 loader.hide();
 
             }
         });
     });
 
 
 });