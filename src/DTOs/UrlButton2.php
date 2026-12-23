<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ButtonType3;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class UrlButton2 extends DTO
{
    public ButtonType3 $type;

    #[Length(min: 1)]
    public string $title;

    #[Length(min: 1)]
    public string $url;
}
