<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbValidityPeriodTimeUnit;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaValidityPeriodApiData extends DTO
{
    #[Required, Format('int32')]
    public int $amount;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbValidityPeriodTimeUnit $timeUnit;
}
