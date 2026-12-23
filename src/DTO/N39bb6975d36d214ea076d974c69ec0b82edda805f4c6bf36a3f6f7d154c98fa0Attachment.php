<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class N39bb6975d36d214ea076d974c69ec0b82edda805f4c6bf36a3f6f7d154c98fa0Attachment extends DTO
{
    public string $contentType;

    public string $fileName;

    #[Required]
    public string $id;

    #[ResponseOnly]
    public int $size;

    public string $url;
}
