<?php

namespace Glhd\Linearavel\Requests\Inputs;

use Illuminate\Support\Collection;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/inputs/JiraMigrationStatusMappingInput */
class JiraMigrationStatusMappingInput
{
	public function __construct(
		public ?bool $useGenerated = null,
		/** @var iterable<JiraMigrationFromJiraInput>|Collection<int, JiraMigrationFromJiraInput> */
		public ?iterable $jiraToLinear = null,
		/** @var iterable<JiraMigrationToJiraInput>|Collection<int, JiraMigrationToJiraInput> */
		public ?iterable $linearToJira = null
	) {
	}
}
