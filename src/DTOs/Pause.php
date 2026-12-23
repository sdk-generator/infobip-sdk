<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"pause":{"exclusiveMinimum":0}}}')]
final class Pause extends DTO
{
    #[Format('int32')]
    public int $actionId;

    #[Required, Range(min: 0, max: 5)]
    public float $pause;
}
