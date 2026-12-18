<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            if (!Schema::hasColumn('reports', 'incident_type'))     $table->string('incident_type')->nullable();
            if (!Schema::hasColumn('reports', 'specific_incident')) $table->string('specific_incident')->nullable();
            if (!Schema::hasColumn('reports', 'description'))       $table->text('description')->nullable();
            if (!Schema::hasColumn('reports', 'location'))          $table->string('location')->nullable();
            if (!Schema::hasColumn('reports', 'latitude'))          $table->decimal('latitude', 10, 7)->nullable();
            if (!Schema::hasColumn('reports', 'longitude'))         $table->decimal('longitude', 10, 7)->nullable();
            if (!Schema::hasColumn('reports', 'evidence'))          $table->string('evidence')->nullable();
            if (!Schema::hasColumn('reports', 'anonymous'))         $table->boolean('anonymous')->default(false);
            if (!Schema::hasColumn('reports', 'remarks'))           $table->text('remarks')->nullable();
            if (!Schema::hasColumn('reports', 'status'))            $table->string('status')->default('pending');
        });

        // your older migration added a "title" column; make it optional so saving doesn't fail
        if (Schema::hasColumn('reports', 'title')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->string('title')->nullable()->change();
            });
        }

        Schema::table('alerts', function (Blueprint $table) {
            if (!Schema::hasColumn('alerts', 'type'))       $table->string('type')->nullable();
            if (!Schema::hasColumn('alerts', 'area'))       $table->string('area')->nullable();
            if (!Schema::hasColumn('alerts', 'title'))      $table->string('title')->nullable();
            if (!Schema::hasColumn('alerts', 'severity'))   $table->string('severity')->default('low');
            if (!Schema::hasColumn('alerts', 'message'))    $table->text('message')->nullable();
            if (!Schema::hasColumn('alerts', 'recipients')) $table->string('recipients')->nullable();
        });
    }

    public function down(): void
    {
        //
    }
};