<?php

namespace App\Events;

use App\Models\Setting;
use Illuminate\Queue\SerializesModels;

class SettingSaved
{
    use SerializesModels;

    /**
     * The setting model.
     *
     * @var \App\Models\Setting
     */
    public $setting;

    /**
     * Create a new event instance.
     *
     * @param \App\Models\Setting $order
     * @return void
     */
    public function __construct(Setting $setting)
    {
        $this->setting = $setting;
    }
}
