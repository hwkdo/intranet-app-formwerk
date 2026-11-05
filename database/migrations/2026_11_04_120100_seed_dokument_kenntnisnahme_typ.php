<?php

declare(strict_types=1);

use Hwkdo\IntranetAppDokumente\Jobs\ProcessDocumentFormwerkAcknowledgment;
use Hwkdo\IntranetAppFormwerk\Models\Typ;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Typ::query()->firstOrCreate(
            ['form_identifier' => 'dokument-kenntnisnahme'],
            [
                'name' => 'Dokument-Kenntnisnahme',
                'identifier' => 'kenntnisnahme_ref',
                'identifier_xml_field' => 'StandardWert',
                'subject' => '##dokument-kenntnisnahme##',
                'jobClass' => ProcessDocumentFormwerkAcknowledgment::class,
                'filepath' => storage_path('app/non-public/files/formwerk/dokument-kenntnisnahme/'),
                'token' => str()->random(20),
                'config' => [],
                'is_active' => true,
            ],
        );
    }

    public function down(): void
    {
        Typ::query()->where('form_identifier', 'dokument-kenntnisnahme')->delete();
    }
};
