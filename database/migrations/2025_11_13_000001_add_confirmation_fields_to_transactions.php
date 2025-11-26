<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Add confirmation tracking fields
            $table->timestamp('confirmed_at')->nullable()->after('status');
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->after('confirmed_at');

            // Add cancellation tracking fields
            $table->timestamp('cancelled_at')->nullable()->after('confirmed_by');
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->after('cancelled_at');
            $table->text('cancellation_reason')->nullable()->after('cancelled_by');
        });
    }

    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['confirmed_by']);
            $table->dropForeign(['cancelled_by']);
            $table->dropColumn([
                'confirmed_at',
                'confirmed_by',
                'cancelled_at',
                'cancelled_by',
                'cancellation_reason'
            ]);
        });
    }
};
