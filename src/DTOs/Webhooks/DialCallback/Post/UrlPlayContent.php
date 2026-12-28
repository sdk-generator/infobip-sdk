<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\DialCallback\Post;

use \SDKRuntime\Attributes\{Format, Length, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class UrlPlayContent extends DTO
{
    #[Format('int32'), Range(min: 1, max: 86400)]
    public int $cacheDuration;

    #[Required, Length(min: 1)]
    public string $fileUrl;

    #[Wire('type')]
    public const string TYPE = 'URL';
}
