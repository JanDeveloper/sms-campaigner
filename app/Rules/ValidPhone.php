<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\PhoneNumberFormat;

class ValidPhone implements ValidationRule
{
    public function __construct(private ?string $countryCode = null)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $value = is_string($value) ? trim($value) : $value;
        if (empty($value)) {
            $fail('Phone number is required.');
            return;
        }

        $util = PhoneNumberUtil::getInstance();
        $region = $this->countryCode ?: null;

        try {
            // If number starts with '+', region can be null
            if (is_string($value) && str_starts_with($value, '+')) {
                $region = null;
            }

            $numberProto = $util->parse($value, $region);
            if (!$util->isValidNumber($numberProto)) {
                $fail('The provided phone number is not valid.');
                return;
            }

            // Optionally enforce that it can be formatted to E.164
            $e164 = $util->format($numberProto, PhoneNumberFormat::E164);
            if (!is_string($e164) || !str_starts_with($e164, '+')) {
                $fail('The phone number must be a valid international number.');
            }
        } catch (NumberParseException $e) {
            $fail('Unable to parse phone number. Specify country code or use international format starting with +.');
        }
    }
}
