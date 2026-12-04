<?php

namespace Glhd\Linearavel\Responses\Mutations;

use Glhd\Linearavel\Data\TeamPinnedResourcePayload;
use Glhd\Linearavel\Responses\LinearResponse;

class TeamPinnedResourceUpdateMutationResponse extends LinearResponse
{
	public function resolve(): TeamPinnedResourcePayload
	{
		return TeamPinnedResourcePayload::from($this->json('data.teamPinnedResourceUpdate'));
	}
}
