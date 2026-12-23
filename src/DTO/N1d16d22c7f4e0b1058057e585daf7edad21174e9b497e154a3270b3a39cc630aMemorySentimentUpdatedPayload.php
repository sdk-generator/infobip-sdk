<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aMemorySentimentUpdatedPayload extends DTO
{
    #[Required]
    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aMemoryInteractionContext $interaction;

    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aJourney $journey;

    #[Required]
    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aPerson $person;

    public string $sentiment;

    public string $updatedAt;
}
