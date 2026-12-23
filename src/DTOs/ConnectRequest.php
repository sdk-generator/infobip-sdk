<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"callIds":{"uniqueItems":true}}}')]
final class ConnectRequest extends DTO
{
    #[Required]
    public Strings $callIds;

    public ActionConferenceRequest $conferenceRequest;
}
