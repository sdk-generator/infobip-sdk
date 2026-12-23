<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8MultiTtsApiMessage extends DTO
{
    public string $audioFileUrl;

    public string $from;

    public string $language;

    public string $text;

    #[Required, Items(min: 1)]
    public Strings $to;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Voice $voice;
}
