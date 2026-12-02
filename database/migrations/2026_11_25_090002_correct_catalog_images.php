<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const PRODUCT_IMAGES = [
        'Etiópia Yirgacheffe' => 'images/grao-folha/cafe-etiopia.jpg',
        'Colômbia Huila' => 'images/grao-folha/cafe-colombia.jpg',
        'Brasil Cerrado Natural' => 'images/grao-folha/cafe-brasil.jpg',
        'Aurora Espresso' => 'images/grao-folha/blend-espresso.jpg',
        'Noite de Inverno' => 'images/grao-folha/acessorios.jpg',
        'Brisa Atlântica' => 'images/grao-folha/cafe-brasil.jpg',
        'Chá verde Sencha' => 'images/grao-folha/infusao.jpg',
        'Earl Grey de bergamota' => 'images/grao-folha/cha-bergamota.jpg',
        'Infusão de camomila' => 'images/grao-folha/cha-sencha.jpg',
        'Colômbia descafeinado' => 'images/grao-folha/cafe-colombia.jpg',
        'Blend Noite Serena' => 'images/grao-folha/cafe-etiopia.jpg',
        'Descafeinado de origem' => 'images/grao-folha/cafe-brasil.jpg',
        'Dripper cerâmico V60' => 'images/grao-folha/cafe-colombia.jpg',
        'Prensa francesa 600 ml' => 'images/grao-folha/prensa-francesa.svg',
        'Bule de vidro com infusor' => 'images/grao-folha/bule-infusor.svg',
    ];

    private const CATEGORY_IMAGES = [
        'Cafés de origem' => 'images/grao-folha/cafe-etiopia.jpg',
        'Blends da casa' => 'images/grao-folha/blend-espresso.jpg',
        'Chás e infusões' => 'images/grao-folha/infusao.jpg',
        'Café descafeinado' => 'images/grao-folha/cafe-colombia.jpg',
        'Acessórios de preparação' => 'images/grao-folha/cafe-colombia.jpg',
    ];

    public function up(): void
    {
        $this->updateImages('produtos', self::PRODUCT_IMAGES);
        $this->updateImages('categorias', self::CATEGORY_IMAGES);
    }

    public function down(): void
    {
        $this->updateImages('produtos', [
            'Etiópia Yirgacheffe' => 'images/grao-folha/cafe-etiopia.jpg',
            'Colômbia Huila' => 'images/grao-folha/cafe-colombia.jpg',
            'Brasil Cerrado Natural' => 'images/grao-folha/cafe-brasil.jpg',
            'Aurora Espresso' => 'images/grao-folha/blend-espresso.jpg',
            'Noite de Inverno' => 'images/grao-folha/blend-casa.jpg',
            'Brisa Atlântica' => 'images/grao-folha/cafe-brasil.jpg',
            'Chá verde Sencha' => 'images/grao-folha/cha-sencha.jpg',
            'Earl Grey de bergamota' => 'images/grao-folha/cha-bergamota.jpg',
            'Infusão de camomila' => 'images/grao-folha/infusao.jpg',
            'Colômbia descafeinado' => 'images/grao-folha/cafe-colombia.jpg',
            'Blend Noite Serena' => 'images/grao-folha/blend-casa.jpg',
            'Descafeinado de origem' => 'images/grao-folha/cafe-etiopia.jpg',
            'Dripper cerâmico V60' => 'images/grao-folha/acessorios.jpg',
            'Prensa francesa 600 ml' => 'images/grao-folha/blend-espresso.jpg',
            'Bule de vidro com infusor' => 'images/grao-folha/cha-bergamota.jpg',
        ]);
        $this->updateImages('categorias', [
            'Cafés de origem' => 'images/grao-folha/cafe-etiopia.jpg',
            'Blends da casa' => 'images/grao-folha/blend-espresso.jpg',
            'Chás e infusões' => 'images/grao-folha/cha-sencha.jpg',
            'Café descafeinado' => 'images/grao-folha/cafe-colombia.jpg',
            'Acessórios de preparação' => 'images/grao-folha/acessorios.jpg',
        ]);
    }

    private function updateImages(string $table, array $images): void
    {
        foreach ($images as $name => $image) {
            DB::table($table)->where('nome', $name)->update(['imagem_url' => $image]);
        }
    }
};
