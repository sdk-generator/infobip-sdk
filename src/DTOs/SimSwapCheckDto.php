<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SimSwapCheckDtoProceedOn;
use \SDKRuntime\Attributes\{Format, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"proceedOn":{"uniqueItems":true}}}')]
final class SimSwapCheckDto extends DTO
{
    #[Required, Format('int32'), Range(min: 0)]
    public int $period;

    public SimSwapCheckDtoProceedOn $proceedOn;
}
