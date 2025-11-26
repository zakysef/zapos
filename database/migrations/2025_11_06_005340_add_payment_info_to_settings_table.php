<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('bank_name_1')->nullable()->after('receipt_note');
            $table->string('bank_account_1')->nullable()->after('bank_name_1');
            $table->string('bank_holder_1')->nullable()->after('bank_account_1');
            $table->string('bank_name_2')->nullable()->after('bank_holder_1');
            $table->string('bank_account_2')->nullable()->after('bank_name_2');
            $table->string('bank_holder_2')->nullable()->after('bank_account_2');
            $table->string('ewallet_name')->nullable()->after('bank_holder_2');
            $table->string('ewallet_number')->nullable()->after('ewallet_name');
            $table->string('ewallet_holder')->nullable()->after('ewallet_number');
            $table->string('qr_code_image')->nullable()->after('ewallet_holder');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'bank_name_1',
                'bank_account_1',
                'bank_holder_1',
                'bank_name_2',
                'bank_account_2',
                'bank_holder_2',
                'ewallet_name',
                'ewallet_number',
                'ewallet_holder',
                'qr_code_image'
            ]);
        });
    }
};
