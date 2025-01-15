<?php 
function api_callback($email){
        $result = array();

        $endpoint = 'http://20.40.217.59:8090/ApprRequest.svc/FetchOWMDemoEmployeeDetails';

        $data_array = [
            "EmailAddress" =>$email
        ];
        $data_json = json_encode($data_array);

        try {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $endpoint);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            $response = curl_exec($ch);
            if ($response && !empty($response)) {
                $result[0] = json_decode($response);
                $result[1] = 'target="_blank"';

            }

        } catch (Exception $e) {
            //'Message: ' . $e->getMessage();
            $result[0] = "";
            $result[1] = '';

        }

    return json_encode($result);
 
}

function eligibility_lookup_callback($email, $empid,$empMob){
    $result = array();

    $endpoint = 'http://20.40.217.59:8090/ApprRequest.svc/OWMDEMOGetEligibilityDetails';

    $data_array = [
        "EmailAddress" =>$email
        //"EmployeeId" =>$empid,
        //"PhoneNumber"=>$empMob
    ];
    $data_json = json_encode($data_array);

    try {
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        $response = curl_exec($ch);
        if ($response && !empty($response)) {
            $result[0] = json_decode($response);
            //$result[1] = 'target="_blank"';

        }

    } catch (Exception $e) {
        //'Message: ' . $e->getMessage();
        $result[0] = "";
        $result[1] = '';

    }

return json_encode($result);

}

add_action( 'wp_ajax_get_emp_details', 'get_emp_details_callback' );
function get_emp_details_callback() {

    if (isset($_POST['emp_nonce_field']) && wp_verify_nonce($_POST['emp_nonce_field'], 'emp_nonce')) {
        $email = $_POST['email'];
        $response = api_callback($email);
        echo $response;
    } else{

        echo "failed";
    }
 die;
}


add_action( 'wp_ajax_get_manager_emp_details', 'get_manager_emp_details_callback' );
function get_manager_emp_details_callback() {

    // if (isset($_POST['emp_nonce_field']) && wp_verify_nonce($_POST['emp_nonce_field'], 'emp_nonce')) {
    //     $email = $_POST['email'];
    //     $response = eligibility_lookup_callback($email);
    //     echo $response;
    // } else{

    //     echo "failed";
    // }
    $email = $_POST['email'];
    $empid = $_POST['empid'];
    $empMob = $_POST['empMob'];
    $response = eligibility_lookup_callback($email, $empid,$empMob);
    echo $response;

 die;
}

function get_manager_employeelist($email){


    $result = array();

        $endpoint = 'http://20.40.217.59:8090/ApprRequest.svc/OWMDEMOGetEmployeeDetailsForDropdown';

        $data_array = [
            "EmailAddress" =>$email
        ];
        $data_json = json_encode($data_array);

        try {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $endpoint);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            $response = curl_exec($ch);
            if ($response && !empty($response)) {
                $result[0] = json_decode($response);
                

            }

        } catch (Exception $e) {
            //'Message: ' . $e->getMessage();
            $result[0] = "";
            $result[1] = '';

        }

    return json_encode($result);

}

//pass through url for login start


function generate_string($input, $strength = 16) 
    {
        $input_length = strlen($input);
        $random_string = '';
        for($i = 0; $i < $strength; $i++) {
            $random_character = $input[mt_rand(0, $input_length - 1)];
            $random_string .= $random_character;
        }
        return $random_string;
    }
function get_pass_through_key_from_email($email){


    $result = array();

        $endpoint = 'http://20.40.217.59:8090/ApprRequest.svc/FetchOWMDEMOAPIKey';

        $permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $old_hash_key = generate_string($permitted_chars, 30);

        $data_array = [
            "frontendkey" =>"EHEm2GeiMKsJzV6APSPcQkQxeFV8jO1",
            "emailid"=>$email
        ];
        $data_json = json_encode($data_array);

        try {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $endpoint);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            $response = curl_exec($ch);
            if ($response && !empty($response)) {
                $result[0] = json_decode($response);
                

            }

        } catch (Exception $e) {
            //'Message: ' . $e->getMessage();
            $result[0] = "";
            $result[1] = '';

        }

    return json_encode($result);

}


function get_login_direct_url($email,$frontednapikey,$backendapikey){


    $result = array();

        $endpoint = 'http://ezwim-passthru.ovationwireless.com:8089/Passthrough.svc/GetRedirectURL';

        $data_array = [
            "strEmployeeEmailID"=>base64_encode($email),
            "strClientName"=>"owmdemo",
            "frontednapikey" =>$frontednapikey,
            "backendapikey"=>$backendapikey
        ];
        $data_json = json_encode($data_array);

        try {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $endpoint);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            $response = curl_exec($ch);
            if ($response && !empty($response)) {
                $result = $response;
                

            }

        } catch (Exception $e) {
            //'Message: ' . $e->getMessage();
            $result[0] = "";
            $result[1] = '';

        }

    return $result;

}



//pass through url for login end
?>