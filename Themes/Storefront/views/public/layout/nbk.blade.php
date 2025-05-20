<?php
$order = \Modules\Order\Entities\Order::withTrashed()->where('print', $order)->first();
$total = $order['total']->amount();
?>
<html>
    <head>
        <title>Secure Acceptance - Payment Form Example</title>
        <link rel="stylesheet" type="text/css" href="payment.css"/>
        <script type="text/javascript" src="/jquery-1.7.min.js"></script>
    </head>
    <body>
        <form id="payment_form" action="/payment_confirmation.php" method="post" style="display: none;">
            <input type="hidden" name="access_key" value="fa54712b87283f958253bc51a8a4fa7e">
            <input type="hidden" name="profile_id" value="BCEF63DD-B207-472C-914B-C294FB587E8B">
            <input type="hidden" name="merchant_id" value="nbk_lilledotcom">
            <input type="hidden" name="customer_ip_address" value="127.0.0.1">
            <input type="hidden" name="merchant_defined_data1" value="WC">
            <input type="hidden" name="merchant_defined_data2" value="LilleDotCom">
            <input type="hidden" name="merchant_defined_data3" value="Technology">
            <input type="hidden" name="merchant_defined_data4" value="Mobile">
            <input type="hidden" name="merchant_defined_data5" value="NO">
            <input type="hidden" name="merchant_defined_data6" value="Standard">
            <input type="hidden" name="merchant_defined_data7" value="1">
            <input type="hidden" name="merchant_defined_data8" value="Kuwait">
            <input type="hidden" name="merchant_defined_data20" value="YES">

            <input type="hidden" name="transaction_uuid" value="{{$order['print']}}">
            <input type="hidden" name="signed_field_names"
                   value="access_key,profile_id,transaction_uuid,signed_field_names,unsigned_field_names,signed_date_time,locale,transaction_type,reference_number,amount,currency,customer_ip_address,merchant_defined_data1,merchant_defined_data2,merchant_defined_data3,merchant_defined_data4,merchant_defined_data5,merchant_defined_data6,merchant_defined_data7,merchant_defined_data8,merchant_defined_data20">
            <input type="hidden" name="unsigned_field_names">
            <input type="hidden" name="signed_date_time" value="<?php echo gmdate("Y-m-d\TH:i:s\Z"); ?>">
            <input type="hidden" name="locale" value="en">
            <fieldset>
                <legend>Payment Details</legend>
                <div id="paymentDetailsSection" class="section">
                    <span>transaction_type:</span><input type="text" name="transaction_type" size="25"><br/>
                    <span>reference_number:</span><input type="text" name="reference_number" size="25"><br/>
                    <span>amount:</span><input type="text" name="amount" size="25" value="{{floatval($total)}}"><br/>
                    <span>currency:</span><input type="text" name="currency" size="25"><br/>
                </div>
            </fieldset>
            <input type="submit" id="submit" name="submit" value="Submit" class="btn btn-black" style="display:none"/>
            <script type="text/javascript" src="/payment_form.js"></script>
        </form>
    </body>
</html>


<script>
// A $( document ).ready() block.
$(document).ready(function () {
    setDefaultsForPaymentDetailsSection();
    document.getElementById('submit').click()
});
</script>