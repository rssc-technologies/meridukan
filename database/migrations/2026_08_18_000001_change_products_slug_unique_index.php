use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique('products_slug_unique');

            $table->unique(
                ['shopkeeper_id', 'slug'],
                'products_shopkeeper_slug_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique('products_shopkeeper_slug_unique');

            $table->unique('slug', 'products_slug_unique');
        });
    }
};