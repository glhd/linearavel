<?php

namespace Glhd\Linearavel\Requests\Inputs;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/inputs/TeamPinnedResourceUpdateInput */
class TeamPinnedResourceUpdateInput
{
	public function __construct(public ?string $sectionId = null, public ?float $sortOrder = null, public ?bool $showAsCard = null, public ?float $cardSortOrder = null)
	{
	}
}
