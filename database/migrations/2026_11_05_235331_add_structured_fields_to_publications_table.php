<?php

use App\Support\Citation;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('publications', function (Blueprint $table) {
            $table->text('authors')->nullable()->after('year');
            $table->text('title')->nullable()->after('authors');
            $table->string('venue')->nullable()->after('title');
            $table->string('volume', 50)->nullable()->after('venue');
            $table->string('pages', 50)->nullable()->after('volume');
            $table->string('location')->nullable()->after('pages');
            $table->text('citation')->nullable()->change();
        });

        // Split the references already on the site into their parts. Ones that do not follow the
        // "Authors (Year). Title. Venue, volume, pages." pattern keep showing the full citation.
        DB::table('publications')
            ->whereNull('title')
            ->whereNotNull('citation')
            ->select(['id', 'citation'])
            ->chunkById(100, function (Collection $publications): void {
                foreach ($publications as $publication) {
                    if ($parts = Citation::parse($publication->citation)) {
                        DB::table('publications')->where('id', $publication->id)->update($parts);
                    }
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('publications', function (Blueprint $table) {
            $table->dropColumn(['authors', 'title', 'venue', 'volume', 'pages', 'location']);
        });
    }
};
