<?php

namespace Glhd\Linearavel\Responses\Queries;

use Glhd\Linearavel\Data\TeamPinnedResource;
use Glhd\Linearavel\Responses\LinearResponse;
use Illuminate\Support\Collection;

class TeamPinnedResourcesQueryResponse extends LinearResponse
{
	/** @returns Collection<int, TeamPinnedResource> */
	public function resolve(): Collection
	{
		return TeamPinnedResource::collect($this->json('data.teamPinnedResources'), Collection::class);
	}
}
