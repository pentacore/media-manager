<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Sign-in lowercases the typed address, so an account stored with
     * capitals was unreachable. Addresses that would collide with another
     * account once lowercased are left for an admin to sort out.
     */
    public function up(): void
    {
        DB::statement(<<<'SQL'
            UPDATE users
            SET email = lower(trim(email))
            WHERE email <> lower(trim(email))
              AND NOT EXISTS (
                  SELECT 1 FROM users AS other
                  WHERE other.id <> users.id
                    AND lower(trim(other.email)) = lower(trim(users.email))
              )
            SQL);
    }

    /**
     * The original spelling is not kept, and the lowercase one stays valid.
     */
    public function down(): void {}
};
