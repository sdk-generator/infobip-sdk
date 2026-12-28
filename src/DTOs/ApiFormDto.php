<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FormElementDtoArray;
use \InfobipSDK\Enums\{FormStatus, FormType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiFormDto extends DTO
{
    public ActionAfterSubmission $actionAfterSubmission;

    public string $createdAt;

    #[Required]
    public FormElementDtoArray $elements;

    #[Required]
    public FormStatus $formStatus;

    #[Required]
    public FormType $formType;

    #[Required]
    public string $id;

    #[Required]
    public string $name;

    #[Required]
    public bool $resubmitEnabled;

    public string $updatedAt;
}
