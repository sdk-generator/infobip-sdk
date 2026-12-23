<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abUpsertDispositionFieldApiRequest extends DTO
{
    #[Required, Length(min: 1)]
    public string $fieldId;

    #[Required, Length(min: 0, max: 5000)]
    public string $value;
}
