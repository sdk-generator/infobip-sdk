<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MarkupLanguageConfigRequest extends DTO
{
    public string $errorUrl;

    #[Required, Length(min: 0, max: 10)]
    public string $httpMethod;

    #[Required, Length(min: 1)]
    public string $markupUrl;

    #[Required, Length(min: 1)]
    public string $name;

    public string $notifyUrl;
}
