<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\ApplicationType2;
use \SDKRuntime\Attributes\{Format, Length, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"timeout":{"exclusiveMinimum":0}}}')]
final class CallsApplication extends DTO
{
    public StringMap $customData;

    #[Required]
    public ApplicationType2 $type;

    #[Length(min: 1)]
    public string $applicationId;

    #[Format('int32'), Range(min: 0)]
    public int $timeout;
}
