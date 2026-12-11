<?php

namespace Glhd\Linearavel\Data;

use Glhd\Linearavel\Data\Enums\DocumentShareRole;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/objects/DocumentSharedUser */
class DocumentSharedUser extends Data
{
	public function __construct(public Optional|User $user, public Optional|DocumentShareRole $role)
	{
	}
}
