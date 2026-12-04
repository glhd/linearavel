<?php

namespace Glhd\Linearavel\Requests\Inputs;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/inputs/WorkspaceResourceSectionCreateInput */
class WorkspaceResourceSectionCreateInput
{
	public function __construct(public string $title, public ?string $id = null, public ?float $sortOrder = null)
	{
	}
}
