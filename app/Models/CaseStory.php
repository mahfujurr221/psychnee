<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseStory extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'chief_complaint',
        'history_present_illness',
        'history_past_illness',
        'family_history',
        'personal_history',
        'drug_history',
        'premorbid_temperament',
        'mental_state_examination',
        'general_examination',
    ];

}
