<?php

namespace App\Traits;

trait AddressFormatterTrait
{
    public function getFullAddressAttribute()
    {
        return "{$this->address_line}, {$this->city}, {$this->state} {$this->zip_code}";
    }
}
