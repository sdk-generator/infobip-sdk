<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{ContentScope, ContentSource, ContentVisibility, InternalType};
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"tags":{"uniqueItems":true}}}')]
final class CatalogRecordListItemResponse extends DTO
{
    public ContentSource $contentSource;

    public ?string $contentType;

    public ?string $description;

    #[Required]
    public string $id;

    #[Required]
    public string $name;

    #[Required]
    public ContentScope $scope;

    public ?int $sizeInBytes;

    #[Required]
    public Strings $tags;

    #[Required]
    public InternalType $type;

    public ?string $url;

    public ContentVisibility $visibility;
}
