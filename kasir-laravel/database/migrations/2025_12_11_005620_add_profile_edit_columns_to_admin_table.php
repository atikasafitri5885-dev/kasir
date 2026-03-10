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
        Schema::table('admin', function (Blueprint $table) {
            // Cek apakah kolom sudah ada sebelum menambahkan
            if (!Schema::hasColumn('admin', 'pending_username')) {
                $table->string('pending_username')->nullable()->after('username');
            }

            if (!Schema::hasColumn('admin', 'pending_email')) {
                $table->string('pending_email')->nullable()->after('email');
            }

            if (!Schema::hasColumn('admin', 'edit_request_status')) {
                $table->enum('edit_request_status', ['pending', 'approved', 'rejected'])
                    ->nullable()
                    ->after('status');
            }

            if (!Schema::hasColumn('admin', 'last_edit_request')) {
                $table->timestamp('last_edit_request')->nullable()->after('edit_request_status');
            }

            // Untuk fitur reset password kasir
            if (!Schema::hasColumn('admin', 'pending_password')) {
                $table->string('pending_password')->nullable()->after('password');
            }

            if (!Schema::hasColumn('admin', 'password_request_status')) {
                $table->enum('password_request_status', ['pending', 'approved', 'rejected'])
                    ->nullable()
                    ->after('pending_password');
            }

            // Untuk fitur login attempts & block
            if (!Schema::hasColumn('admin', 'login_attempts')) {
                $table->integer('login_attempts')->default(0)->after('status');
            }

            if (!Schema::hasColumn('admin', 'locked_until')) {
                $table->timestamp('locked_until')->nullable()->after('login_attempts');
            }

            if (!Schema::hasColumn('admin', 'last_failed_login')) {
                $table->timestamp('last_failed_login')->nullable()->after('locked_until');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admin', function (Blueprint $table) {
            $table->dropColumn([
                'pending_username',
                'pending_email',
                'edit_request_status',
                'last_edit_request',
                'pending_password',
                'password_request_status',
                'login_attempts',
                'locked_until',
                'last_failed_login',
            ]);
        });
    }
};
