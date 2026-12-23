<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aMemoryTopicUpdatedPayloadTopics;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aMemoryTopicUpdatedPayload extends DTO
{
    #[Required]
    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aMemoryInteractionContext $interaction;

    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aJourney $journey;

    public string $outcome;

    public string $outcomeReason;

    #[Required]
    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aPerson $person;

    #[Required]
    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aMemoryTopicUpdatedPayloadTopics $topics;

    public string $updatedAt;
}
