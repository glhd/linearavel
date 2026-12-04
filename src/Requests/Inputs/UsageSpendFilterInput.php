<?php

namespace Glhd\Linearavel\Requests\Inputs;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/inputs/UsageSpendFilter */
class UsageSpendFilterInput
{
	public function __construct(public ?UsageFeatureComparatorInput $feature = null, public ?UsageTeamFilterInput $team = null, public ?UsageUserFilterInput $user = null, public ?UsageLoopFilterInput $loop = null)
	{
	}
}
