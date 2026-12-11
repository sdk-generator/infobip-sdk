<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Peopleevents\Resource2\Persons\ByPersonId\Definitions\ByDefinitionId;

final class Events extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'definitionId',
        'personId',
    ];

    public string $definitionId;
    public string $personId;

    public function __construct(string $definitionId, string $personId)
    {
        $this->definitionId = $definitionId;
        $this->personId = $personId;
        $this->validateLevel('request');
    }
}
