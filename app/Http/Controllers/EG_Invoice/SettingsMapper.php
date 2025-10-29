<?php

namespace App\Http\Controllers\EG_Invoice;

use App\Http\Controllers\Controller;


class SettingsMapper extends Controller
{

    public function __invoke($input)
    {
        switch ($input) {
            case in_array($input,['tax_register','commercial_register','postalCode']):
                  return 'number';
                break;

            default:
                 return 'text';
        }

    }

}
