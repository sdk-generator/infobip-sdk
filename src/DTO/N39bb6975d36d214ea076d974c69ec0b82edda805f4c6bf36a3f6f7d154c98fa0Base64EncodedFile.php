<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N39bb6975d36d214ea076d974c69ec0b82edda805f4c6bf36a3f6f7d154c98fa0Base64EncodedFile extends DTO
{
    #[Required, Length(min: 1)]
    public string $contentType;

    #[Required, Length(min: 1)]
    public string $data;

    #[Required, Length(min: 1)]
    public string $fileName;
}
