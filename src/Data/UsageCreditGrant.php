<?php

namespace Glhd\Linearavel\Data;

use Carbon\CarbonImmutable;
use Glhd\Linearavel\Data\Casts\LinearDate;
use Glhd\Linearavel\Data\Enums\UsageFeature;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\EnumerableCast;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/objects/UsageCreditGrant */
class UsageCreditGrant extends Data
{
	public function __construct(
		public Optional|string $id,
		/** @var Collection<int, UsageFeature> */
		#[WithCast(EnumerableCast::class)]
		public Optional|Collection $features,
		public Optional|float $initialAmountUsd,
		public Optional|float $remainingAmountUsd,
		#[LinearDate]
		public Optional|CarbonImmutable $startsAt,
		#[LinearDate]
		public Optional|CarbonImmutable $expiresAt
	) {
	}
}
