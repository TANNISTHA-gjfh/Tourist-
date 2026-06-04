<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, PUT, PATCH, DELETE');
header("Content-Type: application/json");
header("Accept: application/json");
header('Access-Control-Allow-Headers: Access-Control-Allow-Origin, Access-Control-Allow-Methods, Content-Type');

if (isset($_POST['action']) && $_POST['action'] == 'payOrder') {

    $razorpay_mode = 'test';

    // Test Credentials
    $razorpay_test_key = 'rzp_test_Y97mA8V6DGftxh';
    $razorpay_test_secret_key = 'kw5JJuJAIMrBpyY6fmwW9D4P';

    // Live Credentials (you can change this later)
    $razorpay_live_key = 'rzp_live_XXXXXXXXXXXXXX';
    $razorpay_live_secret_key = 'live_secret_key_here';

    // Choose credentials based on mode
    if ($razorpay_mode == 'test') {
        $razorpay_key = $razorpay_test_key;
        $authAPIkey = "Basic " . base64_encode($razorpay_test_key . ":" . $razorpay_test_secret_key);
    } else {
        $razorpay_key = $razorpay_live_key;
        $authAPIkey = "Basic " . base64_encode($razorpay_live_key . ":" . $razorpay_live_secret_key);
    }

    // Get values from request
    $billing_name = $_POST['billing_name'] ?? '';
    $billing_mobile = $_POST['billing_mobile'] ?? '';
    $billing_email = $_POST['billing_email'] ?? '';
    $shipping_name = $_POST['shipping_name'] ?? '';
    $shipping_mobile = $_POST['shipping_mobile'] ?? '';
    $shipping_email = $_POST['shipping_email'] ?? '';
    $paymentOption = $_POST['paymentOption'] ?? '';
    $payAmount = $_POST['payAmount'] ?? 0;

    $note = "Payment of amount Rs. " . $payAmount;

    // Prepare order creation payload
    $postdata = array(
        "amount" => $payAmount * 100, // Convert to paise
        "currency" => "INR",
        "receipt" => uniqid("order_rcptid_"),
        "notes" => array(
            "notes_key_1" => $note,
            "notes_key_2" => ""
        )
    );

    // Call Razorpay API using cURL
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://api.razorpay.com/v1/orders',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($postdata),
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'Authorization: ' . $authAPIkey
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    $orderRes = json_decode($response);

    // Debug print if needed
    // print_r($orderRes); die;

    if (isset($orderRes->id)) {
        // Success
        $rpay_order_id = $orderRes->id;
        $dataArr = array(
            'amount' => $payAmount,
            'description' => "Pay bill of Rs. " . $payAmount,
            'rpay_order_id' => $rpay_order_id,
            'name' => $billing_name,
            'email' => $billing_email,
            'mobile' => $billing_mobile
        );

        echo json_encode([
            'res' => 'success',
            'order_number' => $postdata['receipt'],
            'userData' => $dataArr,
            'razorpay_key' => $razorpay_key
        ]);
        exit;
    } else {
        // Failure
        echo json_encode([
            'res' => 'error',
            'info' => 'Error with Razorpay order creation',
            'raw_response' => $response
        ]);
        exit;
    }
} else {
    echo json_encode(['res' => 'error', 'info' => 'Invalid action']);
    exit;
}
?>
