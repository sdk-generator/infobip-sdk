<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeDcqlCredentialPerCarrierDtoResponseClaims;
use \SDKRuntime\Models\DTO;

final class C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeDcqlCredentialPerCarrierDtoResponse extends DTO
{
    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeDcqlCredentialPerCarrierDtoResponseClaims $claims;

    public string $format;

    public string $id;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMeta $meta;
}
