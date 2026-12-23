<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abUpdateFormConditionalFieldApiRequest extends DTO
{
    #[Required]
    public string $fieldId;

    #[Required]
    public bool $isRequired;
}
