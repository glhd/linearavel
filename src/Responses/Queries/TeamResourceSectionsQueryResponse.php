<?php

namespace Glhd\Linearavel\Responses\Queries;

use Glhd\Linearavel\Data\TeamResourceSection;
use Glhd\Linearavel\Responses\LinearResponse;
use Illuminate\Support\Collection;

class TeamResourceSectionsQueryResponse extends LinearResponse
{
	/** @returns Collection<int, TeamResourceSection> */
	public function resolve(): Collection
	{
		return TeamResourceSection::collect($this->json('data.teamResourceSections'), Collection::class);
	}
}
