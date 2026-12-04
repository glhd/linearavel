<?php

namespace Glhd\Linearavel\Requests\Inputs;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/inputs/WorkspaceResourceSectionUpdateInput */
class WorkspaceResourceSectionUpdateInput
{
	public function __construct(public ?string $title = null, public ?float $sortOrder = null)
	{
	}
}
