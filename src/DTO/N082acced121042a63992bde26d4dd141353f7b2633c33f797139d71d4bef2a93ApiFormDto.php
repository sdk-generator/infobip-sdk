<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93ApiFormDtoElements;
use \InfobipSDK\Enums\{
    N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93FormStatus,
    N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93FormType
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93ApiFormDto extends DTO
{
    public N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93ActionAfterSubmission $actionAfterSubmission;

    public string $createdAt;

    #[Required]
    public N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93ApiFormDtoElements $elements;

    #[Required]
    public N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93FormStatus $formStatus;

    #[Required]
    public N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93FormType $formType;

    #[Required]
    public string $id;

    #[Required]
    public string $name;

    #[Required]
    public bool $resubmitEnabled;

    public string $updatedAt;
}
