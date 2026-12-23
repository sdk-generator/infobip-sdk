<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cMemoryTopicApiResponseTopics;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cMemoryTopicApiResponse extends DTO
{
    #[Required]
    public string $outcome;

    #[Required]
    public string $outcomeReason;

    #[Required]
    public N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cMemoryTopicApiResponseTopics $topics;
}
