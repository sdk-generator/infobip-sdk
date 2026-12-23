<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Eaaf11bb9830fc826a8597df01bea6f2a14ef6d1ed129a4f6623981d52827778MarkupLanguageConfigRequest extends DTO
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
