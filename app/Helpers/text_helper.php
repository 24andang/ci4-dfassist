<?php

if (! function_exists('title_case')) {
    function title_case($value)
    {
        return $value
            ? mb_convert_case($value, MB_CASE_TITLE, 'UTF-8')
            : null;
    }
}
