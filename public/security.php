<?php

define ('HMAC_SHA256', 'sha256');
define ('SECRET_KEY', '52ef88a4769f4ee889d21334a40e9823162ae97d42a7490899e98f1c266c64e3b360b5ace04846c4ae720113fb4bd4f6681cae5203c845f5aefe9e3403d871f35754cda9328645b99fde08b632eb8ec9c01b20c55d954a3d8f51fbbafc2d2ce2936d0187c7164b519206b79c5754bde6c17b781399be47b1ba4a4c2e63343722');

function sign ($params) {
  return signData(buildDataToSign($params), SECRET_KEY);
}

function signData($data, $secretKey) {
    return base64_encode(hash_hmac('sha256', $data, $secretKey, true));
}

function buildDataToSign($params) {
        $signedFieldNames = explode(",",$params["signed_field_names"]);
        foreach ($signedFieldNames as $field) {
           $dataToSign[] = $field . "=" . $params[$field];
        }
        return commaSeparate($dataToSign);
}

function commaSeparate ($dataToSign) {
    return implode(",",$dataToSign);
}

?>
