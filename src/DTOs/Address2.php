<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Address2 extends DTO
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
