<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        //Fix old values before changing enum
        DB::table('incidents')->where('status', 'in progress')->update(['status' => 'in_progress']);

        //Change enum in progress into in_progress
        Schema::table('incidents', function (Blueprint $table) {
            $table->enum('status', ['open', 'in_progress', 'closed'])->default('open')->change();
        });
    }

    public function down()
    {
        // Rollback changes value
        DB::table('incidents')->where('status', 'in_progress')->update(['status' => 'in progress']);

        Schema::table('incidents', function (Blueprint $table) {
            $table->enum('status', ['open', 'in progress', 'closed'])->default('open')->change();
        });
    }
};
