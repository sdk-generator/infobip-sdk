<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\TreeNodeResponseChildList;
use \InfobipSDK\Enums\{ContentScope, ContentSource, ContentVisibility, TreeNodeType};
use \SDKRuntime\Attributes\{Format, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class CreateContentTreeNodeResponse201 extends DTO
{
    #[Required, Format('int32')]
    public int $articleCount;

    public ?TreeNodeResponseChildList $childList;

    public bool $hasChildren;

    #[Required]
    public string $id;

    #[Required]
    public string $name;

    #[Required, NullableField]
    public ?string $parentId;

    #[Required, Format('int32')]
    public int $position;

    #[Required]
    public bool $root;

    #[Required]
    public ContentScope $scope;

    public ContentSource $source;

    #[Required]
    public TreeNodeType $type;

    public ContentVisibility $visibility;
}
