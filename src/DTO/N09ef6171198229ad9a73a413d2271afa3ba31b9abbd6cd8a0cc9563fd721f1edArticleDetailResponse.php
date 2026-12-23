<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleDetailResponseLinks,
    N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleDetailResponseTags, Strings
};
use \InfobipSDK\Enums\{
    N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edContentScope,
    N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edContentSource,
    N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edContentVisibility,
    N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edWorkflowStatus
};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleDetailResponse extends DTO
{
    #[Required]
    public Strings $breadcrumb;

    #[Required]
    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edCategoryResponse $category;

    public int $commentsCount;

    #[Required]
    public string $content;

    #[Required]
    public string $createdAt;

    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edUserData $createdBy;

    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edFolderResponse $folder;

    #[Required]
    public string $id;

    public string $lastPublishedAt;

    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edUserData $lastPublishedBy;

    #[Required]
    public string $lastUpdatedAt;

    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edUserData $lastUpdatedBy;

    #[Required, Format('int32')]
    public int $likeCount;

    public bool $likedByUser;

    #[Required]
    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleDetailResponseLinks $links;

    #[Required]
    public string $name;

    public ?string $publicContentUrl;

    #[Required]
    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edContentScope $scope;

    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edContentSource $source;

    #[Required]
    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edWorkflowStatus $status;

    public bool $subscribedByUser;

    #[Required]
    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleDetailResponseTags $tags;

    #[Required, Format('int32')]
    public int $viewCount;

    #[Required]
    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edContentVisibility $visibility;
}
