<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Payments (Laravel Cashier / Stripe) and the beta access gate are disabled.
 * Databases created before this change still have their tables and columns;
 * fresh installs never create them, hence the existence checks.
 */
return new class extends Migration
{
    private const USER_COLUMNS = ['beta_active', 'stripe_id', 'pm_type', 'pm_last_four', 'trial_ends_at'];

    public function up(): void
    {
        Schema::dropIfExists('subscription_items');
        Schema::dropIfExists('subscriptions');

        if (Schema::hasIndex('users', ['stripe_id'])) {
            Schema::table('users', fn (Blueprint $table) => $table->dropIndex(['stripe_id']));
        }

        $columns = array_values(array_filter(
            self::USER_COLUMNS,
            fn (string $column) => Schema::hasColumn('users', $column),
        ));

        if ($columns !== []) {
            Schema::table('users', fn (Blueprint $table) => $table->dropColumn($columns));
        }
    }

    public function down(): void
    {
        // Payments and beta access are not coming back: nothing to restore.
    }
};
