<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N04790a6ae08cb63186016b6e4b8eb1c003a31d6a3227220686470a5721dc2d02CreateOrUpdateScenarioRequestFlow;
use \SDKRuntime\Models\DTO;

final class N04790a6ae08cb63186016b6e4b8eb1c003a31d6a3227220686470a5721dc2d02CreateOrUpdateScenarioRequest extends DTO
{
    public bool $default;

    public N04790a6ae08cb63186016b6e4b8eb1c003a31d6a3227220686470a5721dc2d02CreateOrUpdateScenarioRequestFlow $flow;

    public string $name;
}
