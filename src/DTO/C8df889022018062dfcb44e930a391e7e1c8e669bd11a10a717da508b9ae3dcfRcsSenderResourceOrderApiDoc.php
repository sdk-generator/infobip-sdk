<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderApiDocFeedback,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderApiDocRequirements,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderApiDocRequirementsFeedback,
    Strings
};
use \InfobipSDK\Enums\{
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberOfferClientType,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfResourceOrderStatus, Type13
};
use \SDKRuntime\Models\DTO;

final class C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderApiDoc extends DTO
{
    public Strings $additionalContactEmails;

    public string $countryCode;

    public Strings $excludedCarriers;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderApiDocFeedback $feedback;

    public string $id;

    public string $note;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfPlatform $platform;

    public string $requestedByEmailAddress;

    public string $requestedDate;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderApiDocRequirements $requirements;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderApiDocRequirementsFeedback $requirementsFeedback;

    public string $senderName;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfResourceOrderStatus $status;

    public C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberOfferClientType $trafficOrigin;

    public Type13 $type;
}
