
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {

            if (!Schema::hasColumn('reports', 'category')) {
                $table->string('category', 100)->nullable();
            }

            if (!Schema::hasColumn('reports', 'description')) {
                $table->text('description')->nullable();
            }

            if (!Schema::hasColumn('reports', 'location')) {
                $table->string('location')->nullable();
            }

            if (!Schema::hasColumn('reports', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable();
            }

            if (!Schema::hasColumn('reports', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable();
            }

            if (!Schema::hasColumn('reports', 'priority')) {
                $table->string('priority')->default('Medium');
            }

            if (!Schema::hasColumn('reports', 'reference_no')) {
                $table->string('reference_no', 100)->nullable();
            }

            if (!Schema::hasColumn('reports', 'status')) {
                $table->string('status')->default('Pending');
            }

            if (!Schema::hasColumn('reports', 'reported_at')) {
                $table->timestamp('reported_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Keep existing report data and columns when rolling back.
    }
};
