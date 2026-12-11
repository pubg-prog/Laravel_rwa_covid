<?php

namespace App;

use Carbon\Carbon;
use App\Traits\CacheTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Facial extends Model
{
    use SoftDeletes, CacheTrait;

    public $table = 'facility_supply_city';

   protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];



    protected $fillable = [
        'city_id',
        'supply_id',
        'facility_id',



    ];

    public function citys()
    {
        return $this->belongsTo(City::class, 'city_id');
    }
     public function supplys()
    {
        return $this->belongsTo(Supply::class, 'supply_id');
    }

   public function facilitys()
    {

        return $this->belongsTo(Facility::class, 'facility_id');
        
    }
   
}
