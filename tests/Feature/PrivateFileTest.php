<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class PrivateFileTest extends TestCase
{
    public function test_private_upload_is_available_immediately_without_a_worker(): void
    {
        $this->assertSame('sync', config('queue.default'));
        $this->assertFalse(config('filesystems.disks.local.serve'));
        $disk = Storage::fake('local');
        $file = UploadedFile::fake()->createWithContent('notes.txt', 'Private study notes');
        $rules = ['file' => ['required', 'file', 'max:64']];
        $this->assertTrue(Validator::make(['file' => $file], $rules)->passes());
        $path = $file->store('imports', 'local');
        $this->assertSame('Private study notes', $disk->get($path));
        $this->get('/storage/'.$path)->assertNotFound();
        $large = UploadedFile::fake()->create('large.txt', 65);
        $this->assertTrue(Validator::make(['file' => $large], $rules)->fails());
    }
}
