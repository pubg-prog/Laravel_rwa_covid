<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{

 public $table = 'feedbacks';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $guarded = ['id'];

  


    //
}
