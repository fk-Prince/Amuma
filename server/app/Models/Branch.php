<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    //
    use HasUlids;
    protected $primaryKey = 'branch_id';
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'owner_user_id',
        'organization_id',
        'branch_name',
        'branch_address',
        'primary_image',
    ];
    public function uniqueIds()
    {
        return ['branch_uuid'];
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_user_id', 'user_id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'organization_id', 'organization_id');
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class, 'branch_id', 'branch_id');
    }

    public function hasFacilitySubscription(): bool
    {
        return $this->subscriptions()
            ->where('status', 'active')
            ->whereDate('end_date', '>=', now())
            ->whereHas('plans', function ($q) {
                $q->whereIn('plan_code', ['B', 'C']);
            })
            ->exists();
    }
}
