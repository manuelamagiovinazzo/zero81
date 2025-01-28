<?php

// database/migrations/xxxx_xx_xx_xxxxxx_add_category_id_to_menus_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCategoryIdToMenusTable extends Migration
{
    public function up()
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->nullable(); // Aggiungi category_id
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null'); // Relazione con categories
        });
    }

    public function down()
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
    }
}
