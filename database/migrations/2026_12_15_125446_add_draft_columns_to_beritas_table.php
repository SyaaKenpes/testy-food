<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beritas', function (Blueprint $table) {
            if (!Schema::hasColumn('beritas', 'status')) {
                $table->string('status', 20)->default('published')->after('is_featured');
            }
            $table->string('judul')->nullable()->change();
            $table->text('deskripsi')->nullable()->change();
            $table->string('img')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('beritas', function (Blueprint $table) {
            if (Schema::hasColumn('beritas', 'status')) {
                $table->dropColumn('status');
            }
            $table->string('judul')->nullable(false)->change();
            $table->text('deskripsi')->nullable(false)->change();
            $table->string('img')->nullable(false)->change();
        });
    }
};