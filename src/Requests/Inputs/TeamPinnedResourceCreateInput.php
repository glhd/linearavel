<?php

namespace Glhd\Linearavel\Requests\Inputs;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/inputs/TeamPinnedResourceCreateInput */
class TeamPinnedResourceCreateInput
{
	public function __construct(public string $teamId, public ?string $id = null, public ?string $documentId = null, public ?string $entityExternalLinkId = null, public ?string $sectionId = null, public ?float $sortOrder = null, public ?bool $showAsCard = null, public ?float $cardSortOrder = null)
	{
	}
}
