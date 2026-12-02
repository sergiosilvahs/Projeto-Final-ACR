<?php

namespace Tests\Feature;

use App\Services\ArmazenamentoImagem;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArmazenamentoImagemTest extends TestCase
{
    public function test_upload_uses_cloudinary_when_credentials_are_configured(): void
    {
        config([
            'services.cloudinary.cloud_name' => 'loja-demo',
            'services.cloudinary.api_key' => 'demo-key',
            'services.cloudinary.api_secret' => 'demo-secret',
        ]);
        Http::fake([
            'api.cloudinary.com/*' => Http::response([
                'secure_url' => 'https://res.cloudinary.com/loja-demo/image/upload/cafe.jpg',
            ]),
        ]);

        $url = app(ArmazenamentoImagem::class)->guardar(
            UploadedFile::fake()->image('cafe.jpg'),
            'produtos'
        );

        $this->assertSame('https://res.cloudinary.com/loja-demo/image/upload/cafe.jpg', $url);
        Http::assertSent(fn (Request $request) => str_contains($request->url(), '/v1_1/loja-demo/image/upload'));
    }

    public function test_upload_uses_public_storage_outside_production_without_cloudinary_credentials(): void
    {
        config([
            'services.cloudinary.cloud_name' => null,
            'services.cloudinary.api_key' => null,
            'services.cloudinary.api_secret' => null,
        ]);
        Storage::fake('public');

        $path = app(ArmazenamentoImagem::class)->guardar(
            UploadedFile::fake()->image('cafe.jpg'),
            'produtos'
        );

        Storage::disk('public')->assertExists($path);
    }
}
