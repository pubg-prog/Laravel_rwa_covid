<?php

namespace App;

use Carbon\Carbon;
use App\Traits\CacheTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Covidlink extends Model
{
    use SoftDeletes, CacheTrait;

    public $table = 'covidlink';

   protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];



    protected $fillable = [
        'city_id',
        'supply_id',
        'facility_id',
        'coviddata_id',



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
       public function coviddatas()
    {

        return $this->belongsTo(Coviddata::class, 'coviddata_id');
        
    }
   
}
