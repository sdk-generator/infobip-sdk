<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8ApplicationType;
use \SDKRuntime\Attributes\{Format, Length, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"timeout":{"exclusiveMinimum":0}}}')]
final class N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallsApplication extends DTO
{
    public StringMap $customData;

    #[Required]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8ApplicationType $type;

    #[Length(min: 1)]
    public string $applicationId;

    #[Format('int32'), Range(min: 0)]
    public int $timeout;
}
