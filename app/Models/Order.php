<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    public $table = 'orders';
    
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'id',
        'user_id',
        "status_id",
        'patch_type',
        'unit',
        'width',
        'height',
        'delivery',
        'coverage',
        "quantity",
        'backing',
        'border_type',
        'thread_type',
        'design_name',
        "attachment",
        'details',
        'name',
        'phone',
        'email',
        "company",
        'non_refundable',
        't_c',
        'privacy',
    ];
    
    public function files()
    {
        return $this->hasMany(File::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id','id' );
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class,'status_id', 'id');
    }
}
