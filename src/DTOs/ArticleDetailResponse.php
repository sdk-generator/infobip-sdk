<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{ArticleLinkDetailResponseArray, Strings, TagSimpleResponseArray};
use \InfobipSDK\Enums\{ContentScope, ContentSource, ContentVisibility, WorkflowStatus};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ArticleDetailResponse extends DTO
{
    #[Required]
    public Strings $breadcrumb;

    #[Required]
    public CategoryResponse $category;

    public int $commentsCount;

    #[Required]
    public string $content;

    #[Required]
    public string $createdAt;

    public UserData $createdBy;

    public FolderResponse $folder;

    #[Required]
    public string $id;

    public string $lastPublishedAt;

    public UserData $lastPublishedBy;

    #[Required]
    public string $lastUpdatedAt;

    public UserData $lastUpdatedBy;

    #[Required, Format('int32')]
    public int $likeCount;

    public bool $likedByUser;

    #[Required]
    public ArticleLinkDetailResponseArray $links;

    #[Required]
    public string $name;

    public ?string $publicContentUrl;

    #[Required]
    public ContentScope $scope;

    public ContentSource $source;

    #[Required]
    public WorkflowStatus $status;

    public bool $subscribedByUser;

    #[Required]
    public TagSimpleResponseArray $tags;

    #[Required, Format('int32')]
    public int $viewCount;

    #[Required]
    public ContentVisibility $visibility;
}
