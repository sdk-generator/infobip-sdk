<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ButtonType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class UrlButton extends DTO
{
    public ButtonType $type;

    #[Length(min: 0, max: 28)]
    public string $name;

    #[Length(min: 0, max: 3)]
    public string $target;

    #[Length(min: 0, max: 500)]
    public string $urlMobile;

    #[Length(min: 1, max: 500)]
    public string $urlPc;
}
