<?php

namespace App\Utils;

class DoDoUtils
{

    public static function document_to_array($__doc__): array
    {
        return json_decode(json_encode($__doc__), true);
    }
}