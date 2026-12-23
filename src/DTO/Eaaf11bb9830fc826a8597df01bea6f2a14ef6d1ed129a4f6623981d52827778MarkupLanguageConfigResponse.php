<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Eaaf11bb9830fc826a8597df01bea6f2a14ef6d1ed129a4f6623981d52827778MarkupLanguageConfigResponse extends DTO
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
