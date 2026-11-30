<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 25)->nullable()->after('email');
            $table->string('nik', 25)->nullable()->after('phone');
            $table->text('address')->nullable()->after('nik');
            $table->string('role', 20)->default('penyewa')->after('password');
            $table->string('account_status', 20)->default('pending')->after('role');
            $table->text('rejection_reason')->nullable()->after('account_status');
            $table->foreignId('verified_by')->nullable()->after('rejection_reason')->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable()->after('verified_by');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('verified_by');
            $table->dropColumn([
                'phone',
                'nik',
                'address',
                'role',
                'account_status',
                'rejection_reason',
                'verified_at',
            ]);
        });
    }
};
