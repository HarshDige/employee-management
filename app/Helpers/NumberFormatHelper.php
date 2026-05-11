<?php

namespace App\Helpers;

class NumberFormatHelper
{
    public static function formatSalary($amount)
    {
        return '₹' . number_format($amount, 2);
    }
}
