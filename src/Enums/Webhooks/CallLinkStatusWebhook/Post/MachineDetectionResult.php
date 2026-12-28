<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Webhooks\CallLinkStatusWebhook\Post;

enum MachineDetectionResult: string
{
    case HUMAN = 'HUMAN';
    case MACHINE = 'MACHINE';
    case NULLModel = 'NULL';
}
