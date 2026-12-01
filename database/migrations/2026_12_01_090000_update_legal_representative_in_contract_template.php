<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Cambio de representante legal (certificado SII folio 17809350): el nuevo
// representante es hombre, así que la plantilla del contrato pasa a "don".
return new class extends Migration
{
    public function up(): void
    {
        DB::table('document_templates')
            ->where('content', 'like', '%representada por doña {{representante_nombre}}%')
            ->update([
                'content' => DB::raw("REPLACE(content, 'representada por doña {{representante_nombre}}', 'representada por don {{representante_nombre}}')"),
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        DB::table('document_templates')
            ->where('content', 'like', '%representada por don {{representante_nombre}}%')
            ->update([
                'content' => DB::raw("REPLACE(content, 'representada por don {{representante_nombre}}', 'representada por doña {{representante_nombre}}')"),
            ]);
    }
};
