<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasPublicId;
use Database\Factories\WalletFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property-read int $id
 * @property string $public_id
 */
final class Wallet extends Model
{
    /** @use HasFactory<WalletFactory> */
    use HasFactory;

    use HasPublicId;

    protected $guarded = [];
}
