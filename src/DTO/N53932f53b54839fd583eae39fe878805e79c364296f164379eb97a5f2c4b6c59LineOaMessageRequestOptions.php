<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1ClientPriority;
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineOaMessageRequestOptions extends DTO
{
    public N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1ClientPriority $priority;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59RequestSchedulingSettings $schedule;
}
