<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length, Range, Required, Schema, Wire};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"cacheDuration":{"exclusiveMinimum":0}}}')]
final class UrlPlayContent extends DTO
{
    #[Format('int32'), Range(min: 0, max: 86400)]
    public int $cacheDuration;

    #[Required, Length(min: 1)]
    public string $fileUrl;

    #[Wire('type')]
    public const string TYPE = 'URL';
}
