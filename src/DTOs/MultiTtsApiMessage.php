<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class MultiTtsApiMessage extends DTO
{
    public string $audioFileUrl;

    public string $from;

    public string $language;

    public string $text;

    #[Required, Items(min: 1)]
    public Strings $to;

    public Voice $voice;
}
