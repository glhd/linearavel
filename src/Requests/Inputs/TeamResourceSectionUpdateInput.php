<?php

namespace Glhd\Linearavel\Requests\Inputs;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/inputs/TeamResourceSectionUpdateInput */
class TeamResourceSectionUpdateInput
{
	public function __construct(public ?string $title = null, public ?float $sortOrder = null)
	{
	}
}
