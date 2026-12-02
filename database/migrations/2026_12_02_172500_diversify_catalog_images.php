<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const PRODUCT_IMAGES = [
        'Brasil Cerrado Natural' => ['images/grao-folha/cafe-brasil.jpg', 'images/grao-folha/cafe-graos-claros-pexels.jpg'],
        'Aurora Espresso' => ['images/grao-folha/blend-espresso.jpg', 'images/grao-folha/cafe-cappuccino-pexels.jpg'],
        'Noite de Inverno' => ['images/grao-folha/acessorios.jpg', 'images/grao-folha/blend-casa.jpg'],
        'Brisa Atlântica' => ['images/grao-folha/cafe-brasil.jpg', 'images/grao-folha/cafe-graos-pexels.jpg'],
        'Chá verde Sencha' => ['images/grao-folha/infusao.jpg', 'images/grao-folha/cha-sencha.jpg'],
        'Infusão de camomila' => ['images/grao-folha/cha-sencha.jpg', 'images/grao-folha/infusao.jpg'],
        'Colômbia descafeinado' => ['images/grao-folha/cafe-colombia.jpg', 'images/grao-folha/cafe-brasil.jpg'],
        'Blend Noite Serena' => ['images/grao-folha/cafe-etiopia.jpg', 'images/grao-folha/blend-espresso.jpg'],
        'Descafeinado de origem' => ['images/grao-folha/cafe-brasil.jpg', 'images/grao-folha/acessorios.jpg'],
        'Dripper cerâmico V60' => ['images/grao-folha/cafe-colombia.jpg', 'images/grao-folha/dripper-v60-pexels.jpg'],
        'Bule de vidro com infusor' => ['images/grao-folha/bule-infusor.svg', 'images/grao-folha/conjunto-cha-pexels.jpg'],
    ];

    private const CATEGORY_IMAGES = [
        'Chás e infusões' => ['images/grao-folha/infusao.jpg', 'images/grao-folha/cha-ritual-pexels.jpg'],
        'Café descafeinado' => ['images/grao-folha/cafe-colombia.jpg', 'images/grao-folha/cafe-graos-pexels.jpg'],
        'Acessórios de preparação' => ['images/grao-folha/cafe-colombia.jpg', 'images/grao-folha/bules-ceramica-pexels.jpg'],
    ];

    public function up(): void
    {
        $this->updateImages('produtos', self::PRODUCT_IMAGES);
        $this->updateImages('categorias', self::CATEGORY_IMAGES);
    }

    public function down(): void
    {
        $this->updateImages('produtos', self::PRODUCT_IMAGES, true);
        $this->updateImages('categorias', self::CATEGORY_IMAGES, true);
    }

    private function updateImages(string $table, array $images, bool $reverse = false): void
    {
        foreach ($images as $name => [$oldImage, $newImage]) {
            DB::table($table)
                ->where('nome', $name)
                ->where('imagem_url', $reverse ? $newImage : $oldImage)
                ->update(['imagem_url' => $reverse ? $oldImage : $newImage]);
        }
    }
};
