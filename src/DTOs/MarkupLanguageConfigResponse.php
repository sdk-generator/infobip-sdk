<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MarkupLanguageConfigResponse extends DTO
{
    public string $createTime;

    public string $errorUrl;

    #[Required]
    public string $httpMethod;

    public int $id;

    #[Required]
    public string $markupUrl;

    #[Required]
    public string $name;

    public string $notifyUrl;

    public string $updateTime;
}
