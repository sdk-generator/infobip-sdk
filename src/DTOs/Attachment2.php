<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Attachment2 extends DTO
{
    #[Required, Length(min: 1, max: 100)]
    public string $mediaId;

    #[Wire('type')]
    public const string TYPE = 'IMAGE';
}
