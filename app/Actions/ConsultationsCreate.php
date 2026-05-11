<?php

namespace App\Actions;

use App\Models\Consultation;
use Exception;

class ConsultationsCreate
{
    /**
     * Create a new class instance.
     */
    public static function execute(array $data)
    {
        try {
            $consultation = new Consultation;
            $consultation->status = 1;
            $consultation->fill($data);
            $consultation->save();
            return $consultation;
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
}
