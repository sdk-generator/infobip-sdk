<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbValidityPeriodTimeUnit;
use \SDKRuntime\Attributes\{Format, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"amount":{"exclusiveMinimum":0}}}')]
final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0ValidityPeriod extends DTO
{
    #[Required, Format('int32'), Range(min: 0)]
    public int $amount;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbValidityPeriodTimeUnit $timeUnit;
}
