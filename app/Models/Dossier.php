<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dossier extends Model
{
    protected $fillable = [
    'reference',
    'patient_name',
    'date_of_birth',
    'status',
    'service_id'
];

public function service()
{
    return $this->belongsTo(Service::class);
}

}
