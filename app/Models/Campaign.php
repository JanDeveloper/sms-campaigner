<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'name',
        'message_text',
        'scheduled_at',
        'status',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'campaign_group');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}
