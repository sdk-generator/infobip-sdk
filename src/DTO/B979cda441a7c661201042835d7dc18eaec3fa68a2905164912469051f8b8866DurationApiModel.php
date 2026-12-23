<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbValidityPeriodTimeUnit;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866DurationApiModel extends DTO
{
    #[Required]
    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbValidityPeriodTimeUnit $unit;

    #[Required, Format('int32'), Range(min: 1)]
    public int $value;
}
