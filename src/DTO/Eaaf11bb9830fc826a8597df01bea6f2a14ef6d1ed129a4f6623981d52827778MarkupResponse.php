<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Eaaf11bb9830fc826a8597df01bea6f2a14ef6d1ed129a4f6623981d52827778MarkupResponse extends DTO
{
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Callback $callback;

    #[Format('int32')]
    public int $connectTimeout;

    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8CallEndpoint $endpoint;

    public string $externalId;

    public string $from;

    #[Format('int32')]
    public int $maxDuration;
}
