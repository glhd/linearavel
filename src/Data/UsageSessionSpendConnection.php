<?php

namespace Glhd\Linearavel\Data;

use Glhd\Linearavel\Data\Wrappers\Connection;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Optional;

/**
 * @extends Connection<UsageSessionSpend>
 * @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/objects/UsageSessionSpendConnection
 */
class UsageSessionSpendConnection extends Connection
{
	public function __construct(
		/** @var Collection<int, UsageSessionSpendEdge> */
		public Optional|Collection $edges,
		/** @var Collection<int, UsageSessionSpend> */
		public Optional|Collection $nodes,
		public Optional|PageInfo $pageInfo
	) {
	}
}
