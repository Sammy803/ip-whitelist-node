<?php
add_shortcode('elg_lookup','eligibility_lookup');
function eligibility_lookup()
{

?>

<style>

.topfield {
    display: flex;
    justify-content: space-between;
}
.innerdiv {
    width: 30%;
}
.innerdiv input {
    margin-top: 8px !important;
}
.toptext {
    text-align: center;
    font-size: 18px;
    font-weight: 500;
    color: #000;
    padding: 0 0 19px;
}
.innerdiv {
    color: #000;
}
.lookup {
    background: #DD9933 !important;
    color: #333 !important;
    margin-left: 10px !important;
}
.botbottom {
    text-align: center;
}

.customselectDrop {
    padding: 11px;
    background: #fff;
    border: 1px solid #ccc;
    font-weight: 300;
    color: #7e7e7e;
    margin: 10px 8px 15px 0;
    width: 100%;
}

.infodivs {
    float: right;
    width: 75%;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
}
.infoinnerdiv input {
    margin: 0 !important;
    border: none !important;
    font-weight: 500 !important;
}
.infoinnerdiv {
    width: 100%;
    display: flex;
    align-items: center;
    margin-bottom: 17px;
}

.infoinnerdiv span {
    width: 230px;
}
</style>


<?php

    
    $current_user = wp_get_current_user();
   
    $uemail = $current_user->user_email;
    

    $getEmployeeByManager= get_manager_employeelist($uemail);
    $getEmployeeByManager = json_decode($getEmployeeByManager,true);

?>


<form>
<div class="topfield">
    <div class="innerdiv">Employee ID:
                <?php if(current_user_can( 'manager' )){ ?>
                        <?php //echo "<pre>".print_r($getEmployeeByManager->EmailAddressList);?>
                        
                            
                            <select name="empid" id="empid" class="customselectDrop">
                            <option value="" selected>
                            -- Select --
                            </option>
                                <?php foreach($getEmployeeByManager[0]['EmployeeIdList'] as $employee_email) { ?>
                                <option value="<?php echo $employee_email['EmployeeId'] ;?>">
                                <?php echo $employee_email['EmployeeId'] ;?>
                                </option>
                                <?php } ?>
                            </select>
                    
                <?php } else {?>

                    <input type="text" name="empid" id="empid" value="" />

                <?php } ?>



    </div>
    <div class="innerdiv">Employee Email: 

    <?php if(current_user_can( 'manager' )){ ?>
            <?php //echo "<pre>".print_r($getEmployeeByManager->EmailAddressList);?>
            
                
                <select name="uemail" id="uemail" class="customselectDrop">
                    <option value="" selected>
                    -- Select --
                    </option>
                    <?php foreach($getEmployeeByManager[0]['EmailAddressList'] as $employee_email) { ?>
                    <option value="<?php echo $employee_email['EmailAddress'] ;?>">
                    <?php echo $employee_email['EmailAddress'] ;?>
                    </option>
                    <?php } ?>
                </select>
           
    <?php } else {?>

        <input type="email" name="uemail" id="uemail" value="<?php //echo $uemail; ?>" />

    <?php } ?>
    </div>
    <div class="innerdiv">Employee Mobile Number:
            <?php if(current_user_can( 'manager' )){ ?>
                        <?php //echo "<pre>".print_r($getEmployeeByManager->EmailAddressList);?>
                        
                            
                            <select name="empMob" id="empMob" class="customselectDrop">
                            <option value="" selected>
                            -- Select --
                            </option>
                                <?php foreach($getEmployeeByManager[0]['PhoneNumberList'] as $employee_email) { ?>
                                <option value="<?php echo $employee_email['PhoneNumber'] ;?>">
                                <?php echo $employee_email['PhoneNumber'] ;?>
                                </option>
                                <?php } ?>
                            </select>
                    
            <?php } else {?>

                    <input type="text"  name="empMob" id="empMob" value="" />

            <?php } ?>

    </div>
</div>
<div class="botbottom"><input type="submit" class="button lookup" value="Submit Lookup Request"></div>
</form>

            <div class="inFo" >
                <h4>Subscription Information</h4>
                <div class="inFoContent">
                    <img src="https://owmservicesdemo.wirelesshelp.com//wp-content/uploads/2024/12/Picture1-1-1.png" />
                    <div class="infodivs">

                        <div class="infoinnerdiv">
                            <span>Mobile Number:</span><input type="text" name="mobilno" value= ""/>
                        </div>
                        <div class="infoinnerdiv">
                            <span>First Name: </span><input type="text" name="fname" value=""/>
                        </div>
                        <div class="infoinnerdiv">
                            <span>Last Name:</span><input type="text" name="lname" value= ""/>
                        </div>
                        <div class="infoinnerdiv">

                            <span>Email Address:</span><input type="text" name="email" value= ""/>
                        </div>
                        <div class="infoinnerdiv">
                            <span>Device Model:</span><input type="text" name="device_model" value= ""/>
                        </div>
                        <div class="infoinnerdiv">
                            <span>Wireless Carrier:</span><input type="text" name="wireless_car" value= ""/>
                        </div>
                        <div class="infoinnerdiv">
                            <span>Contract End Date:</span><input type="text" name="endDate" value= ""/>
                        </div>
                        <div class="infoinnerdiv">
                            <span>Eligible to Upgrade:</span><input type="text" name="upgradeStat" value= ""/>
                        </div>
                    


                        
                    </div>
                    <div class="clearfix"></div>

                    <div class="showResponse"></div>
                </div>
            </div>







<?php
 }
?>