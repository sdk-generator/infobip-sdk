<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BrandAppealRequestDocuments;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class BrandAppealRequest extends DTO
{
    #[Required, Items(min: 1, max: 10)]
    public BrandAppealRequestDocuments $documents;

    #[Length(min: 0, max: 1024)]
    public string $explanation;
}
