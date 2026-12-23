<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Length, Range, Required, Schema, Wire};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"cacheDuration":{"exclusiveMinimum":0}}}')]
final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8UrlPlayContent extends DTO
{
    #[Format('int32'), Range(min: 0, max: 86400)]
    public int $cacheDuration;

    #[Required, Length(min: 1)]
    public string $fileUrl;

    #[Wire('type')]
    public const string TYPE = 'URL';
}
