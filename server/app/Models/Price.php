<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Price extends Model
{
    //
    use HasFactory, Notifiable;

    protected $primaryKey = 'price_id';
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    public $timestamps = false;
    protected $fillable = [
        'price',
        'valid_from',
        'valid_to',
    ];
}
