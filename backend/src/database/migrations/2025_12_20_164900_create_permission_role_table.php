<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePermissionRoleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('permission_role', function (Blueprint $table) {
            $table->id('permission_role_id');
            $table->integer('permission_id');
            $table->integer('role_id');
            $table->boolean('method_create')->default(false);
            $table->boolean('method_read')->default(false);
            $table->boolean('method_update')->default(false);
            $table->boolean('method_delete')->default(false);
            $table->boolean('method_upload')->default(false);
            $table->boolean('method_custom1')->default(false);
            $table->boolean('method_custom2')->default(false);
            $table->boolean('method_custom3')->default(false);
            $table->boolean('method_custom4')->default(false);
            $table->boolean('method_custom5')->default(false);
            $table->integer('create_by')->nullable();
            $table->integer('update_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('permission_role');
    }
}
