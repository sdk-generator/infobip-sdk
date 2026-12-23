<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateAudienceResponse extends DTO
{
    public string $adAccountId;

    public string $description;

    public string $id;

    public string $name;

    public string $pageId;
}
