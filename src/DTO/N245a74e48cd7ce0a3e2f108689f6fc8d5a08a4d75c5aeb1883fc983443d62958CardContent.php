<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958CardContentCardActions;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958CardContent extends DTO
{
    #[Items(min: 0, max: 4)]
    public N245a74e48cd7ce0a3e2f108689f6fc8d5a08a4d75c5aeb1883fc983443d62958CardContentCardActions $cardActions;

    #[Required, Length(min: 1, max: 2000)]
    public string $description;

    public string $imageUrl;

    #[Length(min: 1, max: 200)]
    public string $title;
}
