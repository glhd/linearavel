<?php

namespace Glhd\Linearavel\Requests\Inputs;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/inputs/DocumentSubscriptionFilter */
class DocumentSubscriptionFilterInput
{
	public function __construct(public ?IDComparatorInput $id = null)
	{
	}
}
