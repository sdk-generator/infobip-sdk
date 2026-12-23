<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cInteractionMemoryApiResponseFacts;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cInteractionMemoryApiResponse extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cInteractionMemoryApiResponseFacts $facts;

    #[Required]
    public string $interactionId;

    public ?N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cMemoryTopicApiResponse $memoryTopic;

    public ?string $sentiment;

    public ?string $summary;

    #[Required]
    public string $updatedAt;
}
