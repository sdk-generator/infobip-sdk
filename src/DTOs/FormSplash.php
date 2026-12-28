<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class FormSplash extends DTO
{
    #[Length(min: 0, max: 200)]
    public string $buttonTitle;

    #[Length(min: 0, max: 200)]
    public string $header;

    public string $imageIdentifier;

    #[Length(min: 0, max: 200)]
    public string $splashText;
}
