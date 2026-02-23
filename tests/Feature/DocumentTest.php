<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class DocumentTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_create_document_creates_version_one()
{
    $response = $this->postJson('/api/documents',[
        'title'=>'Doc1',
        'slug'=>'doc-1',
        'content'=>'hello'
    ]);

    $response->assertStatus(200);

    $this->assertDatabaseHas('document_versions',[
        'version_number'=>1
    ]);
}

public function test_update_creates_new_version()
{
    $doc = \App\Models\Document::create([
        'title'=>'Doc',
        'slug'=>'doc'
    ]);

    \App\Models\DocumentVersion::create([
        'document_id'=>$doc->id,
        'version_number'=>1,
        'content'=>'old'
    ]);

    $this->putJson("/api/documents/$doc->id",[
        'content'=>'new'
    ]);

    $this->assertDatabaseHas('document_versions',[
        'version_number'=>2
    ]);
}
}
