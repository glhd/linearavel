<?php

namespace Glhd\Linearavel\Data;

use Glhd\Linearavel\Data\Wrappers\Connection;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Optional;

/**
 * @extends Connection<UsageSpendRow>
 * @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/objects/UsageSpendConnection
 */
class UsageSpendConnection extends Connection
{
	public function __construct(
		/** @var Collection<int, UsageSpendRowEdge> */
		public Optional|Collection $edges,
		/** @var Collection<int, UsageSpendRow> */
		public Optional|Collection $nodes,
		public Optional|PageInfo $pageInfo,
		public Optional|float $totalAmountUsd,
		public Optional|int $totalSessionCount
	) {
	}
}
