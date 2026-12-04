<?php

namespace Glhd\Linearavel\Requests\Inputs;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/inputs/UsageTeamFilter */
class UsageTeamFilterInput
{
	public function __construct(public ?IDComparatorInput $id = null, public ?bool $null = null, public ?bool $includeSubTeams = null)
	{
	}
}
