<?php

namespace AbolfazlAhmadi\LaravelZarinpal\Facades;

use AbolfazlAhmadi\LaravelZarinpal\Services\ZarinpalService;
use Illuminate\Support\Facades\Facade;

/**
 * @method static array request(int $amount, string $description, string $callback, ?string $mobile = null, ?string $email = null)
 * @method static array verify(string $authority, int $amount)
 *
 * @see ZarinpalService
 */
class Zarinpal extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ZarinpalService::class;
    }
}