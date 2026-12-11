<?php

namespace App;

use App\Traits\MultiTenantModelTrait;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;



class Rwa extends Model
{


use SoftDeletes, MultiTenantModelTrait;

    public $table = 'rwa';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
    	
        'name',
       'block',         
'area',          
'city',          
'state',         
'pincode',       
'country',       
'registration',  
'contact',       
'bank_ac',       
'bank_ac_name',  
'bank_name',     
'bank_branch',   
'bank_ifsc',     
'created_by_id',
        
        
        
    ];

   

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }
       public function users()
{
    return $this->belongsTo(User::class, 'rwa_id');
}

    //
}
