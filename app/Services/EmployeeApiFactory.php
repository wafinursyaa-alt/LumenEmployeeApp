<?php

namespace App\Services;

/** Memilih sumber data berdasarkan API_DRIVER di file .env. */
class EmployeeApiFactory
{
    public static function driver()
    {
        return env('API_DRIVER', 'restapiexample') === 'local' ? 'local' : 'restapiexample';
    }

    public static function make()
    {
        if (self::driver() === 'local') {
            return new LocalEmployeeStore(storage_path('app/employees.json'));
        }

        return new RestApiExampleClient(
            env('API_BASE', 'http://dummy.restapiexample.com/api/v1'),
            filter_var(env('API_SSL_VERIFY', true), FILTER_VALIDATE_BOOLEAN)
        );
    }
}
