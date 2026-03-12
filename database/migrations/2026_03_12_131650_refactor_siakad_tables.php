<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('id');
            $table->string('fakultas')->nullable()->after('jurusan');
            $table->integer('semester')->nullable()->after('fakultas');
            $table->string('foto_profil')->nullable()->after('semester');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::table('matkuls', function (Blueprint $table) {
            $table->integer('sks')->default(3)->after('nama');
            $table->integer('semester')->default(1)->after('sks');
        });

        Schema::create('krs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mahasiswa_id');
            $table->unsignedBigInteger('matkul_id');
            $table->integer('semester');
            $table->string('tahun_akademik');
            $table->integer('nilai')->nullable();
            $table->string('grade', 2)->nullable();
            $table->timestamps();

            $table->foreign('mahasiswa_id')->references('id')->on('mahasiswas')->onDelete('cascade');
            $table->foreign('matkul_id')->references('id')->on('matkuls')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('krs');
        Schema::table('matkuls', function (Blueprint $table) {
            $table->dropColumn(['sks', 'semester']);
        });
        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'fakultas', 'semester', 'foto_profil']);
        });
    }
};
