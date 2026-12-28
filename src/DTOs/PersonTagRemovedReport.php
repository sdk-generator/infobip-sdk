<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PersonTagRemovedReport extends DTO
{
    #[Required]
    public string $timestamp;

    #[Required]
    public string $type;

    #[Required]
    public PersonTagRemovedPayload $payload;
}
