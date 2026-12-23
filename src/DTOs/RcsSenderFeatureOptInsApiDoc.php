<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class RcsSenderFeatureOptInsApiDoc extends DTO
{
    public bool $senderInfoUpdates;

    public bool $structuredFeedback;
}
