<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class BodyApiData extends DTO
{
    #[RequestOnly]
    public Strings $examples;

    #[Required, Length(min: 1)]
    public string $text;
}
