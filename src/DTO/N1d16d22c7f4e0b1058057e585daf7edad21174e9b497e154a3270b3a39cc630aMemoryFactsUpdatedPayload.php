<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aMemoryFactsUpdatedPayloadFacts;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aMemoryFactsUpdatedPayload extends DTO
{
    #[Required]
    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aMemoryFactsUpdatedPayloadFacts $facts;

    #[Required]
    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aMemoryInteractionContext $interaction;

    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aJourney $journey;

    #[Required]
    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aPerson $person;

    public string $updatedAt;
}
