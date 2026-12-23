<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{FieldApiResponseOperators, Strings};
use \InfobipSDK\Enums\FieldTypeApiModel;
use \SDKRuntime\Models\DTO;

final class FieldApiResponse extends DTO
{
    public string $createdAt;

    public string $id;

    public bool $isDefault;

    public bool $isEnabled;

    public FieldApiResponseOperators $operators;

    public Strings $options;

    public string $regex;

    public string $title;

    public FieldTypeApiModel $type;

    public string $updatedAt;
}
