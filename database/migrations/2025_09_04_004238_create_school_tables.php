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
        Schema::create('school_tables', function (Blueprint $table) {
            $table->id();
            $table->string('school');
            $table->string('address');
            $table->integer('students');
            $table->text('sejarah');
            $table->string('language');
            $table->string('logo')->nullable();
            $table->string('color');
            $table->string('font')->default('Poppins');
            $table->boolean('user_register')->default(false);
            $table->enum('default_role', ['admin', 'guru', 'kepala sekolah', 'wakil kepala sekolah'])->default('admin');
            $table->timestamps();
        });

        DB::table('school_tables')->insert([
            'school'        => 'Sekolah Siapah',
            'address'       => 'Jl. Pendidikan No. 123',
            'students'       => '670',
            'sejarah'       => 'N/A',
            'language'      => 'indonesia',
            'logo'          => null,
            'color'         => 'blue',
            'font'          => 'Poppins',
            'user_register' => false,
            'default_role'  => 'admin',
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_tables');
    }
};
