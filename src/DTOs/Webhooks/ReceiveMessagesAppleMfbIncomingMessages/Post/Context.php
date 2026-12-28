<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveMessagesAppleMfbIncomingMessages\Post;

use \InfobipSDK\Collections\Webhooks\ReceiveMessagesAppleMfbIncomingMessages\Post\Context\CapabilityList;
use \SDKRuntime\Models\DTO;

final class Context extends DTO
{
    public CapabilityList $capabilityList;

    public string $group;

    public string $intent;

    public string $locale;

    public string $referenceId;

    public string $userPhoneNumber;
}
