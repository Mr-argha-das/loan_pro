<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use App\Models\DocumentType;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('document_types')) {
            DocumentType::query()->updateOrCreate(
                ['code' => 'property_photos'],
                ['name' => 'Property Photos', 'applies_to' => 'loan', 'is_required_default' => false, 'has_expiry' => false, 'allowed_extensions' => 'jpg,jpeg,png', 'max_size_kb' => 5120, 'is_active' => true, 'sort_order' => 90]
            );
        }
    }
    public function down(): void { DocumentType::query()->where('code', 'property_photos')->delete(); }
};
