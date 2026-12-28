<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FormFieldApiResponseArray;
use \SDKRuntime\Models\DTO;

final class FormApiResponse extends DTO
{
    public string $createdAt;

    public FormFieldApiResponseArray $fields;

    public string $id;

    public bool $isDefault;

    public bool $isEnabled;

    public string $title;

    public string $updatedAt;
}
