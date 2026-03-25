<?php

namespace App\Helpers;

class WaterHelper
{
    public static function extractLitersFromItemName($name)
    {
        preg_match('/(\d+(\.\d+)?)/', $name, $matches);
        return isset($matches[0]) ? (float)$matches[0] : 0;
    }
}
