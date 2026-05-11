<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;
    protected $primaryKey = 'plan_id';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'plan_code',
        'price_id',
    ];

    public function price()
    {
        return $this->belongsTo(Price::class, 'price_id', 'price_id');
    }
}
