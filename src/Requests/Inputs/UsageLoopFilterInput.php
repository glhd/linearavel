<?php

namespace Glhd\Linearavel\Requests\Inputs;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/inputs/UsageLoopFilter */
class UsageLoopFilterInput
{
	public function __construct(public ?IDComparatorInput $id = null, public ?bool $null = null)
	{
	}
}
