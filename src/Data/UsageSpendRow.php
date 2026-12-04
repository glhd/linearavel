<?php

namespace Glhd\Linearavel\Data;

use Carbon\CarbonImmutable;
use Glhd\Linearavel\Data\Casts\LinearDate;
use Glhd\Linearavel\Data\Enums\UsageFeature;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/objects/UsageSpendRow */
class UsageSpendRow extends Data
{
	public function __construct(
		#[LinearDate]
		public Optional|CarbonImmutable $startsAt,
		#[LinearDate]
		public Optional|CarbonImmutable $endsAt,
		public Optional|float $amountUsd,
		public Optional|int $sessionCount,
		public Optional|UsageFeature|null $feature,
		public Optional|string|null $teamId,
		public Optional|Team|null $team,
		public Optional|string|null $userId,
		public Optional|User|null $user,
		public Optional|string|null $loopId,
		public Optional|WorkflowDefinition|null $loop
	) {
	}
}
