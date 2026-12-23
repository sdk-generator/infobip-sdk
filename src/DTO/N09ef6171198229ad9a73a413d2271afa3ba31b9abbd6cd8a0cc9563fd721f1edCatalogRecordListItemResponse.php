<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\{
    N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edContentScope,
    N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edContentSource,
    N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edContentVisibility,
    N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edInternalType
};
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"tags":{"uniqueItems":true}}}')]
final class N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edCatalogRecordListItemResponse extends DTO
{
    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edContentSource $contentSource;

    public ?string $contentType;

    public ?string $description;

    #[Required]
    public string $id;

    #[Required]
    public string $name;

    #[Required]
    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edContentScope $scope;

    public ?int $sizeInBytes;

    #[Required]
    public Strings $tags;

    #[Required]
    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edInternalType $type;

    public ?string $url;

    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edContentVisibility $visibility;
}
