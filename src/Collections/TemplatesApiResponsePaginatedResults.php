<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{
    AuthenticationTemplateApiResponse, DefaultMarketingTemplateApiResponse, DefaultTemplateApiResponse
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class TemplatesApiResponsePaginatedResults extends TypedCollection
{
    #[Discriminator('category', ['AUTHENTICATION' => AuthenticationTemplateApiResponse::class, 'MARKETING' => DefaultMarketingTemplateApiResponse::class, 'UTILITY' => DefaultTemplateApiResponse::class])]
    protected AuthenticationTemplateApiResponse|DefaultMarketingTemplateApiResponse|DefaultTemplateApiResponse $type;
}
