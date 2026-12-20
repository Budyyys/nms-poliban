<?php

namespace App\Helpers;

class EmailHelper
{
    public static function isAllowedDomain(string $email): bool
    {
        $email = strtolower($email);

        return str_ends_with($email, '@poliban.ac.id')
            || str_ends_with($email, '@mahasiswa.poliban.ac.id');
    }
}