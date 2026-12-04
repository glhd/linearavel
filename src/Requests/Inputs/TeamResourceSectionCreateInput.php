<?php

namespace Glhd\Linearavel\Requests\Inputs;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/inputs/TeamResourceSectionCreateInput */
class TeamResourceSectionCreateInput
{
	public function __construct(public string $teamId, public string $title, public ?string $id = null, public ?float $sortOrder = null)
	{
	}
}
