<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N4171c7b532e904c90fa2d755f583a0120bed3adbb383ab2309fddb57ee41f476SingleTtsApiRequest extends DTO
{
    public string $audioFileUrl;

    #[Required]
    public string $from;

    public string $language;

    public string $text;

    #[Required]
    public string $to;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Voice $voice;
}
