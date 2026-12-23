<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class MarkupResponse extends DTO
{
    public Callback $callback;

    #[Format('int32')]
    public int $connectTimeout;

    public CallEndpoint $endpoint;

    public string $externalId;

    public string $from;

    #[Format('int32')]
    public int $maxDuration;
}
