<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProfileFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->after('name')->nullable();
            $table->string('last_name')->after('first_name')->nullable();
            $table->string('department')->after('email')->nullable();
            $table->string('position')->after('department')->nullable();
            $table->text('bio')->after('position')->nullable();
            $table->string('avatar')->after('bio')->nullable();
            $table->date('hire_date')->after('avatar')->nullable();
            $table->enum('status', ['active', 'inactive', 'on_leave'])->default('active')->after('hire_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name', 
                'department',
                'position',
                'bio',
                'avatar',
                'hire_date',
                'status'
            ]);
        });
    }
}
