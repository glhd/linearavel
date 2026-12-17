<?php

namespace Glhd\Linearavel\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/objects/DocumentHeading */
class DocumentHeading extends Data
{
	public function __construct(public Optional|string $title, public Optional|int $level, public Optional|string $url)
	{
	}
}
