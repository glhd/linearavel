<?php

namespace Glhd\Linearavel\Requests\Inputs;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/inputs/UsageUserFilter */
class UsageUserFilterInput
{
	public function __construct(public ?IDComparatorInput $id = null, public ?bool $null = null, public ?BooleanComparatorInput $isMe = null)
	{
	}
}
