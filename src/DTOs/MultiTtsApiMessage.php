<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MultiTtsApiMessage extends DTO
{
    public string $audioFileUrl;

    public string $from;

    public string $language;

    public string $text;

    #[Required, Length(min: 1)]
    public Strings $to;

    public Voice $voice;
}
