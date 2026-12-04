<?php

namespace Glhd\Linearavel\Responses\Mutations;

use Glhd\Linearavel\Data\TeamResourceSectionPayload;
use Glhd\Linearavel\Responses\LinearResponse;

class TeamResourceSectionUpdateMutationResponse extends LinearResponse
{
	public function resolve(): TeamResourceSectionPayload
	{
		return TeamResourceSectionPayload::from($this->json('data.teamResourceSectionUpdate'));
	}
}
