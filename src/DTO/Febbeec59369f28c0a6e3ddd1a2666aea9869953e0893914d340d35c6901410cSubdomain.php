<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class Febbeec59369f28c0a6e3ddd1a2666aea9869953e0893914d340d35c6901410cSubdomain extends DTO
{
    public string $id;

    #[Pattern('^[A-Za-z0-9](?:[A-Za-z0-9\\-]{0,61}[A-Za-z0-9])?$')]
    public string $name;
}
