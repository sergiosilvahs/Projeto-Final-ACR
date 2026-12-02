<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $dados = [
            'Cafés de origem' => [
                'imagem' => 'images/grao-folha/cafe-etiopia.jpg',
                'produtos' => [
                    ['Etiópia Yirgacheffe', 'Monte Verde Roasters', 14.90, 'images/grao-folha/cafe-etiopia.jpg'],
                    ['Colômbia Huila', 'Serra Alta Coffee', 13.50, 'images/grao-folha/cafe-colombia.jpg'],
                    ['Brasil Cerrado Natural', 'Casa do Grão', 12.90, 'images/grao-folha/cafe-brasil.jpg'],
                ],
            ],
            'Blends da casa' => [
                'imagem' => 'images/grao-folha/blend-espresso.jpg',
                'produtos' => [
                    ['Aurora Espresso', 'Grão & Folha', 10.90, 'images/grao-folha/blend-espresso.jpg'],
                    ['Noite de Inverno', 'Grão & Folha', 11.50, 'images/grao-folha/acessorios.jpg'],
                    ['Brisa Atlântica', 'Grão & Folha', 10.50, 'images/grao-folha/cafe-brasil.jpg'],
                ],
            ],
            'Chás e infusões' => [
                'imagem' => 'images/grao-folha/infusao.jpg',
                'produtos' => [
                    ['Chá verde Sencha', 'Jardim de Chá', 8.90, 'images/grao-folha/infusao.jpg'],
                    ['Earl Grey de bergamota', 'Jardim de Chá', 9.50, 'images/grao-folha/cha-bergamota.jpg'],
                    ['Infusão de camomila', 'Folha Serena', 7.90, 'images/grao-folha/cha-sencha.jpg'],
                ],
            ],
            'Café descafeinado' => [
                'imagem' => 'images/grao-folha/cafe-colombia.jpg',
                'produtos' => [
                    ['Colômbia descafeinado', 'Monte Verde Roasters', 13.90, 'images/grao-folha/cafe-colombia.jpg'],
                    ['Blend Noite Serena', 'Grão & Folha', 11.90, 'images/grao-folha/blend-casa.jpg'],
                    ['Descafeinado de origem', 'Casa do Grão', 12.50, 'images/grao-folha/cafe-etiopia.jpg'],
                ],
            ],
            'Acessórios de preparação' => [
                'imagem' => 'images/grao-folha/cafe-colombia.jpg',
                'produtos' => [
                    ['Dripper cerâmico V60', 'Barista Atelier', 24.90, 'images/grao-folha/cafe-colombia.jpg'],
                    ['Prensa francesa 600 ml', 'Barista Atelier', 29.90, 'images/grao-folha/prensa-francesa.svg'],
                    ['Bule de vidro com infusor', 'Jardim de Chá', 22.50, 'images/grao-folha/bule-infusor.svg'],
                ],
            ],
        ];

        foreach ($dados as $nome => $dadosCategoria) {
            $categoria = Categoria::updateOrCreate(
                ['nome' => $nome],
                [
                    'descricao' => 'Seleção artesanal de '.$nome.' para momentos com mais sabor.',
                    'imagem_url' => $dadosCategoria['imagem'],
                ]
            );
            foreach ($dadosCategoria['produtos'] as [$nomeProduto, $marca, $preco, $imagem]) {
                Produto::updateOrCreate(
                    ['nome' => $nomeProduto],
                    [
                        'categoria_id' => $categoria->id,
                        'marca' => $marca,
                        'preco' => $preco,
                        'descricao' => 'Selecionado em pequenos lotes, com notas aromáticas equilibradas e uma origem cuidadosamente escolhida. Ideal para preparar em casa e saborear sem pressa.',
                        'imagem_url' => $imagem,
                        'stock' => 12,
                        'aprovado' => true,
                    ]
                );
            }
        }

        if (! app()->environment('production')) {
            $admin = User::firstOrCreate(
                ['email' => 'admin@teste.pt'],
                ['name' => 'Administrador', 'password' => '12345678']
            );
            $admin->forceFill(['is_admin' => true])->save();
            User::firstOrCreate(
                ['email' => 'user@teste.pt'],
                ['name' => 'Utilizador', 'password' => '12345678']
            );
        }
    }
}
