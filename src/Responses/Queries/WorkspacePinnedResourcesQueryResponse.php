<?php

namespace Glhd\Linearavel\Responses\Queries;

use Glhd\Linearavel\Data\WorkspacePinnedResource;
use Glhd\Linearavel\Responses\LinearResponse;
use Illuminate\Support\Collection;

class WorkspacePinnedResourcesQueryResponse extends LinearResponse
{
	/** @returns Collection<int, WorkspacePinnedResource> */
	public function resolve(): Collection
	{
		return WorkspacePinnedResource::collect($this->json('data.workspacePinnedResources'), Collection::class);
	}
}
