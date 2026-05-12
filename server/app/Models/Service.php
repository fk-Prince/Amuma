<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    //

    use HasUuids;
    protected $primaryKey = 'service_id';

    protected $fillable = [
        'service_uuid',
        'branch_id',
        'category_id',
        'price_id',
        'service_name',
        'is_available',
        'maximum_duration',
        'type',

    ];

    public function uniqueIds()
    {
        return ['service_uuid'];
    }

    public $timestamps = false;

    public function branches()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'branch_id');
    }
    public function categories()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }
    public function prices()
    {
        return $this->belongsTo(Price::class, 'price_id', 'price_id');
    }
}
