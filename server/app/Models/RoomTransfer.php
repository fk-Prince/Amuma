<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomTransfer extends Model
{
    //

    protected $primaryKey = 'room_transfer_id';
    protected $fillable = [
        'from_room_id',
        'to_room_id',
        'from_bed_id',
        'to_bed_id',
        'reason',
    ];

    public function fromBed()
    {
        return $this->belongsTo(Bed::class, 'from_bed_id', 'bed_id');
    }

    public function toBed()
    {
        return $this->belongsTo(Bed::class, 'to_bed_id', 'bed_id');
    }

    public function fromRoom()
    {
        return $this->belongsTo(Room::class, 'from_room_id', 'room_id');
    }

    public function toRoom()
    {
        return $this->belongsTo(Room::class, 'to_room_id', 'room_id');
    }
}
