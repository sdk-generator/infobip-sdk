<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SingleTtsApiRequest extends DTO
{
    public string $audioFileUrl;

    #[Required]
    public string $from;

    public string $language;

    public string $text;

    #[Required]
    public string $to;

    public Voice $voice;
}
