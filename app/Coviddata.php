<?php

namespace App;

use Carbon\Carbon;
use App\Traits\CacheTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coviddata extends Model
{
    use SoftDeletes, CacheTrait;

    public $table = 'coviddatas';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'covid_name',
        'covid_logo',
        'covid_email',
        'covid_data',
        'covid_mno',
        'covid_area',
        'covid_cpname',
        'covid_location',

    ];

  

    public function getEntryDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setEntryDateAttribute($value)
    {
        $this->attributes['entry_date'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }
}
