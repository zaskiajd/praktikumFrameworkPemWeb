<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Rename mahasiswas to students and update columns
        Schema::rename('mahasiswas', 'students');
        Schema::table('students', function (Blueprint $table) {
            $table->renameColumn('nama', 'name');
            $table->renameColumn('jurusan', 'department');
            $table->renameColumn('fakultas', 'faculty');
            $table->renameColumn('foto_profil', 'photo');
        });

        // Rename matkuls to courses and update columns
        Schema::rename('matkuls', 'courses');
        Schema::table('courses', function (Blueprint $table) {
            $table->renameColumn('nama', 'name');
            $table->renameColumn('jurusan', 'department');
        });

        // Rename jadwals to schedules
        Schema::rename('jadwals', 'schedules');

        // Modify krs (remove nilai and grade as they belong to khs)
        Schema::table('krs', function (Blueprint $table) {
            $table->dropColumn(['nilai', 'grade']);
        });

        // Create khs table
        Schema::create('khs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('course_id');
            $table->integer('semester');
            $table->string('academic_year');
            $table->integer('score')->nullable();
            $table->string('grade', 2)->nullable();
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('khs');
        Schema::table('krs', function (Blueprint $table) {
            $table->integer('nilai')->nullable();
            $table->string('grade', 2)->nullable();
        });
        Schema::rename('schedules', 'jadwals');
        Schema::table('courses', function (Blueprint $table) {
            $table->renameColumn('name', 'nama');
            $table->renameColumn('department', 'jurusan');
        });
        Schema::rename('courses', 'matkuls');
        Schema::table('students', function (Blueprint $table) {
            $table->renameColumn('name', 'nama');
            $table->renameColumn('department', 'jurusan');
            $table->renameColumn('faculty', 'fakultas');
            $table->renameColumn('photo', 'foto_profil');
        });
        Schema::rename('students', 'mahasiswas');
    }
};
