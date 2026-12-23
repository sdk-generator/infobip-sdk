<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResponseFields;
use \SDKRuntime\Models\DTO;

final class N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResponse extends DTO
{
    public string $createdAt;

    public N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResponseFields $fields;

    public string $id;

    public bool $isDefault;

    public bool $isEnabled;

    public string $title;

    public string $updatedAt;
}
