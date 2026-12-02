<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ArmazenamentoImagem
{
    public function guardar(UploadedFile $imagem, string $diretorio): string
    {
        $cloudinary = config('services.cloudinary');

        if (filled($cloudinary['cloud_name']) && filled($cloudinary['api_key']) && filled($cloudinary['api_secret'])) {
            return $this->guardarNoCloudinary(
                $imagem,
                $diretorio,
                $cloudinary['cloud_name'],
                $cloudinary['api_key'],
                $cloudinary['api_secret'],
            );
        }

        if (app()->environment('production')) {
            throw new RuntimeException('Configura as credenciais do Cloudinary antes de aceitar uploads em produção.');
        }

        $caminho = $imagem->store($diretorio, 'public');

        if (! is_string($caminho) || $caminho === '') {
            throw new RuntimeException('Não foi possível guardar a imagem.');
        }

        return $caminho;
    }

    private function guardarNoCloudinary(
        UploadedFile $imagem,
        string $diretorio,
        string $cloudName,
        string $apiKey,
        string $apiSecret,
    ): string
    {
        $parametros = [
            'asset_folder' => 'grao-folha/'.$diretorio,
            'timestamp' => time(),
        ];
        ksort($parametros);

        $assinatura = hash(
            'sha1',
            implode('&', array_map(
                fn (string $chave, string|int $valor): string => $chave.'='.$valor,
                array_keys($parametros),
                $parametros
            )).$apiSecret
        );

        $resposta = Http::timeout(30)
            ->attach('file', $imagem->get(), $imagem->getClientOriginalName())
            ->post(
                'https://api.cloudinary.com/v1_1/'.rawurlencode($cloudName).'/image/upload',
                $parametros + [
                    'api_key' => $apiKey,
                    'signature' => $assinatura,
                ]
            );
        $resposta->throw();

        $url = $resposta->json('secure_url');

        if (! is_string($url) || filter_var($url, FILTER_VALIDATE_URL) === false) {
            throw new RuntimeException('O Cloudinary não devolveu um URL de imagem válido.');
        }

        return $url;
    }
}
