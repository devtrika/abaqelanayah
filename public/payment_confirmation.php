<?php include 'security.php' ?>

<html>
<head>
    <title>Secure Acceptance - Payment Form Example</title>
    <link rel="stylesheet" type="text/css" href="payment.css"/>
</head>
    <script type="text/javascript" src="/jquery-1.7.min.js"></script>

<body>
    <form id="payment_confirmation" style="display: none;" action="https://testsecureacceptance.cybersource.com/pay" method="post">;
<?php
    foreach($_REQUEST as $name => $value) {
        $params[$name] = $value;
    }

?>
    <?php
        foreach($params as $name => $value) {
            echo "<input type=\"hidden\" id=\"" . $name . "\" name=\"" . $name . "\" value=\"" . $value . "\"/>\n";
        }
        echo "<input type=\"hidden\" id=\"signature\" name=\"signature\" value=\"" . sign($params) . "\"/>\n";
    ?>
    <h3 style="margin:12px 0;font-family: sans-serif;">Review Payment Details</h3>
    <table class="table">
        <tbody>
            <?php
                foreach($params as $name => $value) {
                    echo "<tr>";
                    echo "<th class=\"fieldName\">" . $name . "</th> <td class=\"fieldValue\">" . $value . "</td>";
                    echo "</tr>";
                }
            ?>
        </tbody>
    </table>
    <input type="submit" id="submitbtn" value="Confirm" class="btn btn-black"/>
</form>
</body>
</html>

<script>
// A $( document ).ready() block.
$( document ).ready(function() {
    document.getElementById('submitbtn').click()
});
</script>
