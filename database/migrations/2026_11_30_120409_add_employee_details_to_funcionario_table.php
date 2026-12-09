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
        Schema::table('funcionario', function (Blueprint $table) {
            $table->string('cpf', 14)->nullable()->unique();
            $table->string('foto')->nullable();
            $table->string('departamento', 100)->nullable();
            $table->decimal('salario', 10, 2)->nullable();
            $table->date('data_admissao')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('funcionario', function (Blueprint $table) {
            $table->dropUnique('funcionario_cpf_unique');
            $table->dropColumn(['cpf', 'foto', 'departamento', 'salario', 'data_admissao']);
        });
    }
};
