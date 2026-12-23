<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aAddress extends DTO
{
    #[Length(min: 1, max: 50)]
    public string $city;

    #[Length(min: 1, max: 20)]
    public string $state;

    #[Length(min: 1, max: 100)]
    public string $street;

    #[Length(min: 1, max: 10)]
    public string $zipCode;
}
