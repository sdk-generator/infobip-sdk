<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbValidityPeriodTimeUnit;
use \SDKRuntime\Attributes\{Format, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"amount":{"exclusiveMinimum":0}}}')]
final class N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454ValidityPeriod extends DTO
{
    #[Required, Format('int32'), Range(min: 0)]
    public int $amount;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbValidityPeriodTimeUnit $timeUnit;
}
