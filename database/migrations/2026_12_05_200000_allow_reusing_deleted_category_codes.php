<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     *
     * Codes only have to be unique among categories that are not deleted. The
     * generated column is NULL for deleted rows, which a unique index ignores.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['kode']);
            $table->string('kode_aktif', 50)->nullable()->virtualAs('case when deleted_at is null then kode end')->unique();
        });
    }

    /**
     * Reverse the migrations. Fails if a deleted code has since been reused.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['kode_aktif']);
            $table->dropColumn('kode_aktif');
            $table->unique('kode');
        });
    }
};
