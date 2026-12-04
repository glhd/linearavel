<?php

namespace Glhd\Linearavel\Responses\Queries;

use Glhd\Linearavel\Data\WorkspaceResourceSection;
use Glhd\Linearavel\Responses\LinearResponse;
use Illuminate\Support\Collection;

class WorkspaceResourceSectionsQueryResponse extends LinearResponse
{
	/** @returns Collection<int, WorkspaceResourceSection> */
	public function resolve(): Collection
	{
		return WorkspaceResourceSection::collect($this->json('data.workspaceResourceSections'), Collection::class);
	}
}
