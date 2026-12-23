<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderApiDocAdditionalRequirements,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderApiDocFeedback,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderApiDocRequirements,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderApiDocRequirementsFeedback,
    Strings
};
use \InfobipSDK\Enums\{
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberOfferClientType,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfResourceOrderStatus,
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiTrafficType, Type11
};
use \SDKRuntime\Models\DTO;

final class C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderApiDoc extends DTO
{
    public Strings $additionalContactEmailAddresses;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderApiDocAdditionalRequirements $additionalRequirements;

    public string $countryCode;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderApiDocFeedback $feedback;

    public string $id;

    public string $note;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfPlatform $platform;

    public string $requestedByEmailAddress;

    public string $requestedDate;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderApiDocRequirements $requirements;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderApiDocRequirementsFeedback $requirementsFeedback;

    public string $senderName;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfResourceOrderStatus $status;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberOfferClientType $trafficOrigin;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiTrafficType $trafficType;

    public Type11 $type;
}
