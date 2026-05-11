<?php

namespace App\Services;

use App\Models\Consultation;

class OptionsSelectedServices
{
    public string $_html;

    public function __construct(Consultation $consultation)
    {
        $_html = '';
        $tipos = [
            'padrao' => 'Padrão', 
            'retorno' => 'Retorno', 
            'cancelado' => 'Cancelado'
        ];
        $selected = null;
        foreach($tipos as $key => $tipo) {
            $selected = ($consultation->tipos == $key) ? 'selected' : null;
            $_html .= '<option '.$selected.' value=\''. $key .'\'>' . $tipo . '</option>';
        }
        $this->_html = $_html;
    }
}
