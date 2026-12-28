<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SearchResult extends DTO
{
    public ?string $action;

    public ?string $description;

    public ?string $id;

    public ?string $ipAddress;

    public ?string $item;

    public string $timestamp;

    public ?string $username;
}
