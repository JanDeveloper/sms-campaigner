<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumberFormat;

class Client extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'country_code',
        'active',
    ];

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'group_client');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function setPhoneAttribute($value): void
    {
        $value = trim((string) $value);
        if ($value === '') { $this->attributes['phone'] = $value; return; }

        try {
            $util = PhoneNumberUtil::getInstance();
            // If number starts with +, region is null; else try country_code as hint
            $region = null;
            if (! str_starts_with($value, '+') && ! empty($this->country_code)) {
                $region = strtoupper($this->country_code);
            }
            $proto = $util->parse($value, $region);
            if (! $util->isValidNumber($proto)) {
                $this->attributes['phone'] = $value; // keep raw if invalid
                return;
            }
            $this->attributes['phone'] = $util->format($proto, PhoneNumberFormat::E164);
        } catch (NumberParseException $e) {
            $this->attributes['phone'] = $value; // keep raw on parse error
        }
    }
}
