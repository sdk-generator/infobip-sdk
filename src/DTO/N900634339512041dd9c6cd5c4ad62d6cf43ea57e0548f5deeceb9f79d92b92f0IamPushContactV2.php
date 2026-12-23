<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPushContactV2AdditionalData,
    N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPushContactV2SystemData
};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPushContactV2 extends DTO
{
    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPushContactV2AdditionalData $additionalData;

    #[ResponseOnly]
    public string $applicationId;

    #[ResponseOnly]
    public bool $isPrimary;

    #[ResponseOnly]
    public string $registrationId;

    #[ResponseOnly]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0IamPushContactV2SystemData $systemData;
}
