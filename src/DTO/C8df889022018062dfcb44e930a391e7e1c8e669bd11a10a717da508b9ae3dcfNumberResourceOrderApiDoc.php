<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberResourceOrderApiDocCapabilities,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberResourceOrderApiDocNumbers,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberResourceOrderApiDocRequirements,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberResourceOrderApiDocRequirementsFeedback,
    Strings
};
use \InfobipSDK\Enums\{
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfResourceNumberType, Status5, Type12
};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberResourceOrderApiDoc extends DTO
{
    public Strings $additionalContactEmailAddresses;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberResourceOrderApiDocCapabilities $capabilities;

    public string $countryCode;

    public string $id;

    public string $note;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfResourceNumberType $numberType;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberResourceOrderApiDocNumbers $numbers;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfPlatform $platform;

    #[Format('int32')]
    public int $quantity;

    public string $requestedByEmailAddress;

    public string $requestedDate;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberResourceOrderApiDocRequirements $requirements;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberResourceOrderApiDocRequirementsFeedback $requirementsFeedback;

    public Status5 $status;

    public Type12 $type;
}
