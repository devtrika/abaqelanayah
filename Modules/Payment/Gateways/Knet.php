<?php

namespace Modules\Payment\Gateways;

use Modules\Payment\NullResponse;

class Knet
{
    public $label;
    public $description;

    public function __construct()
    {
        $this->label = setting('check_payment_label');
        $this->description = setting('check_payment_description');
        $this->instructions = setting('check_payment_instructions');
        
     
    }

    public function purchase()
    {
        return new NullResponse;
    }
}
