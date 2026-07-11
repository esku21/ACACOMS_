<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{

    protected $fillable = [

        'user_id',
        'complaint_id',
        'services',
        'title',
        'message',
        'rating',
        'feedback_type'

    ];


    /*
    |--------------------------------------------------------------------------
    | Feedback belongs to User
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }



    /*
    |--------------------------------------------------------------------------
    | Feedback belongs to Complaint
    |--------------------------------------------------------------------------
    */

    public function complaint()
    {
        return $this->belongsTo(Complaint::class);
    }

}