<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'program_studi')) {
                $table->string('program_studi')->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'angkatan')) {
                $table->string('angkatan', 10)->nullable()->after('program_studi');
            }
            if (!Schema::hasColumn('users', 'bio')) {
                $table->text('bio')->nullable()->after('angkatan');
            }
            if (!Schema::hasColumn('users', 'keterampilan')) {
                $table->json('keterampilan')->nullable()->after('bio');
            }
            if (!Schema::hasColumn('users', 'minat_kompetisi')) {
                $table->json('minat_kompetisi')->nullable()->after('keterampilan');
            }
            if (!Schema::hasColumn('users', 'portofolio_url')) {
                $table->string('portofolio_url')->nullable()->after('minat_kompetisi');
            }
            if (!Schema::hasColumn('users', 'github_url')) {
                $table->string('github_url')->nullable()->after('portofolio_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'program_studi',
                'angkatan',
                'bio',
                'keterampilan',
                'minat_kompetisi',
                'portofolio_url',
                'github_url',
            ]);
        });
    }
};