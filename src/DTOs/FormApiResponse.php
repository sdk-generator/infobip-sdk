<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FormApiResponseFields;
use \SDKRuntime\Models\DTO;

final class FormApiResponse extends DTO
{
    public string $createdAt;

    public FormApiResponseFields $fields;

    public string $id;

    public bool $isDefault;

    public bool $isEnabled;

    public string $title;

    public string $updatedAt;
}
