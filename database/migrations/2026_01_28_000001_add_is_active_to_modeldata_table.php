<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('modeldata', function (Blueprint $table) {
            if (!Schema::hasColumn('modeldata', 'is_active')) {
                $table->boolean('is_active')->default(false)->after('level');
            }
        });
    }

    public function down()
    {
        Schema::table('modeldata', function (Blueprint $table) {
            if (Schema::hasColumn('modeldata', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }
};
