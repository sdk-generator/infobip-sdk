<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Zalo\Resource1\Sender\BySender\Templates\Get;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class Attachment extends DTO
{
    #[Required, Length(min: 1, max: 100)]
    public string $mediaId;

    #[Wire('type')]
    public const string TYPE = 'IMAGE';
}
