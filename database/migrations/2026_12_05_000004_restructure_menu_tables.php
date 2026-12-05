<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * - menus: `is_menu` + `is_pdf` collapse into a single `type` column, the
 *   unused `template` column goes away, icons become readable codes and
 *   notes become TEXT.
 * - sections: drop the never-used `is_active` flag.
 * - products: clearer column names and exact (DECIMAL) prices.
 * - every ownership foreign key now cascades on delete.
 */
return new class extends Migration
{
    private const ICONS = [1 => 'food', 2 => 'wine', 3 => 'dessert'];

    public function up(): void
    {
        $this->dropOwnershipForeignKeys();

        Schema::table('menus', function (Blueprint $table) {
            $table->string('type', 16)->default('card')->after('name');
        });
        DB::table('menus')->where('is_menu', true)->update(['type' => 'set_menu']);
        DB::table('menus')->where('is_pdf', true)->update(['type' => 'pdf']);

        Schema::table('menus', function (Blueprint $table) {
            $table->string('icon', 16)->default('food')->change();
        });
        foreach (self::ICONS as $legacy => $code) {
            DB::table('menus')->where('icon', (string) $legacy)->update(['icon' => $code]);
        }

        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn(['is_menu', 'is_pdf', 'template']);
            $table->renameColumn('menu_price', 'price');
            $table->renameColumn('pdf_url', 'pdf_path');
            $table->renameColumn('top_notes', 'header_note');
            $table->renameColumn('bottom_notes', 'footer_note');
            $table->renameColumn('is_active', 'is_published');
        });
        Schema::table('menus', function (Blueprint $table) {
            $table->decimal('price', 8, 2)->nullable()->change();
            $table->text('header_note')->nullable()->change();
            $table->text('footer_note')->nullable()->change();
        });

        Schema::table('sections', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('title', 'name');
            $table->renameColumn('image', 'image_path');
            $table->renameColumn('is_active', 'is_visible');
        });
        Schema::table('products', function (Blueprint $table) {
            $table->text('description')->nullable()->change();
            $table->decimal('price', 8, 2)->nullable()->change();
        });

        Schema::table('establishments', function (Blueprint $table) {
            $table->index(['province_id', 'municipality_id']);
        });

        $this->addOwnershipForeignKeys(cascade: true);
    }

    public function down(): void
    {
        $this->dropOwnershipForeignKeys();

        Schema::table('establishments', function (Blueprint $table) {
            $table->dropIndex(['province_id', 'municipality_id']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('description')->nullable()->change();
            $table->double('price')->nullable()->change();
        });
        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('name', 'title');
            $table->renameColumn('image_path', 'image');
            $table->renameColumn('is_visible', 'is_active');
        });

        Schema::table('sections', function (Blueprint $table) {
            $table->boolean('is_active')->default(true);
        });

        Schema::table('menus', function (Blueprint $table) {
            $table->double('price')->nullable()->change();
            $table->string('header_note')->nullable()->change();
            $table->string('footer_note')->nullable()->change();
        });
        Schema::table('menus', function (Blueprint $table) {
            $table->renameColumn('price', 'menu_price');
            $table->renameColumn('pdf_path', 'pdf_url');
            $table->renameColumn('header_note', 'top_notes');
            $table->renameColumn('footer_note', 'bottom_notes');
            $table->renameColumn('is_published', 'is_active');
            $table->boolean('is_menu')->default(false);
            $table->boolean('is_pdf')->default(false);
            $table->string('template')->default('default');
        });
        DB::table('menus')->where('type', 'set_menu')->update(['is_menu' => true]);
        DB::table('menus')->where('type', 'pdf')->update(['is_pdf' => true]);

        foreach (self::ICONS as $legacy => $code) {
            DB::table('menus')->where('icon', $code)->update(['icon' => (string) $legacy]);
        }
        Schema::table('menus', function (Blueprint $table) {
            $table->integer('icon')->change();
            $table->dropColumn('type');
        });

        $this->addOwnershipForeignKeys(cascade: false);
    }

    private function dropOwnershipForeignKeys(): void
    {
        Schema::table('establishments', fn (Blueprint $table) => $table->dropForeign(['user_id']));
        Schema::table('menus', fn (Blueprint $table) => $table->dropForeign(['establishment_id']));
        Schema::table('sections', fn (Blueprint $table) => $table->dropForeign(['menu_id']));
        Schema::table('products', fn (Blueprint $table) => $table->dropForeign(['section_id']));
    }

    private function addOwnershipForeignKeys(bool $cascade): void
    {
        $foreignKeys = [
            'establishments' => ['user_id', 'users'],
            'menus' => ['establishment_id', 'establishments'],
            'sections' => ['menu_id', 'menus'],
            'products' => ['section_id', 'sections'],
        ];

        foreach ($foreignKeys as $tableName => [$column, $parent]) {
            Schema::table($tableName, function (Blueprint $table) use ($column, $parent, $cascade) {
                $foreign = $table->foreign($column)->references('id')->on($parent);

                if ($cascade) {
                    $foreign->cascadeOnDelete();
                }
            });
        }
    }
};
