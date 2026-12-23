<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Fetch extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'fetch';

    public string $method;

    #[Required, Length(min: 1)]
    public string $url;
}
