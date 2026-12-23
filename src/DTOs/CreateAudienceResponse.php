<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class CreateAudienceResponse extends DTO
{
    public string $adAccountId;

    public string $description;

    public string $id;

    public string $name;

    public string $pageId;
}
