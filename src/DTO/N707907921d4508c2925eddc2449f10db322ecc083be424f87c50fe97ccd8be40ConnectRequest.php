<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"callIds":{"uniqueItems":true}}}')]
final class N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40ConnectRequest extends DTO
{
    #[Required]
    public Strings $callIds;

    public N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40ActionConferenceRequest $conferenceRequest;
}
