<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Resources\Resource1\Requests\Get\AlphaResourceOrderApiDoc;

use \InfobipSDK\DTOs\{
    DocumentRequirementSpec, EmailRequirementSpec, GsmRequirementSpec, IntegerRequirementSpec, TextRequirementSpec,
    UrlRequirementSpec
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class AdditionalRequirements extends TypedCollection
{
    #[Discriminator('type', ['DOCUMENT' => DocumentRequirementSpec::class, 'EMAIL' => EmailRequirementSpec::class, 'GSM' => GsmRequirementSpec::class, 'INTEGER' => IntegerRequirementSpec::class, 'TEXT' => TextRequirementSpec::class, 'URL' => UrlRequirementSpec::class])]
    protected DocumentRequirementSpec|EmailRequirementSpec|GsmRequirementSpec|IntegerRequirementSpec|TextRequirementSpec|UrlRequirementSpec $type;
}
