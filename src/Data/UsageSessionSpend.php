<?php

namespace Glhd\Linearavel\Data;

use Carbon\CarbonImmutable;
use Glhd\Linearavel\Data\Casts\LinearDate;
use Glhd\Linearavel\Data\Enums\UsageFeature;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/objects/UsageSessionSpend */
class UsageSessionSpend extends Data
{
	public function __construct(
		public Optional|string $id,
		#[LinearDate]
		public Optional|CarbonImmutable $startedAt,
		#[LinearDate]
		public Optional|CarbonImmutable $lastActivityAt,
		public Optional|UsageFeature $feature,
		public Optional|float $amountUsd,
		public Optional|float $totalAmountUsd,
		public Optional|string|null $teamId,
		public Optional|Team|null $team,
		public Optional|string|null $userId,
		public Optional|User|null $user,
		public Optional|string|null $loopId,
		public Optional|WorkflowDefinition|null $loop,
		public Optional|string|null $issueId,
		public Optional|Issue|null $issue,
		public Optional|string|null $agentSessionId,
		public Optional|AgentSession|null $agentSession
	) {
	}
}
