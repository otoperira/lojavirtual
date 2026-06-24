<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Type;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $fantasia = Type::where('name', 'Fantasia')->first();
        $comedia = Type::where('name', 'Comédia')->first();
        $ficcao = Type::where('name', 'Ficção Científica')->first();

        Product::create(['name' => 'Star Wars: Episódio I – A Ameaça Fantasma', 'description' => 'O jovem Anakin Skywalker é descoberto no planeta Tatooine pelo Jedi Qui-Gon Jinn, que acredita ser ele o escolhido da profecia.', 'price' => 39.99, 'quantity' => 50, 'image' => null, 'type_id' => $fantasia->id, 'year' => 1999]);
        Product::create(['name' => 'Star Wars: Episódio II – Ataque dos Clones', 'description' => 'Dez anos após os eventos de A Ameaça Fantasma, Anakin Skywalker se reencontra com Padmé Amidala enquanto uma conspiração ameaça a galáxia.', 'price' => 39.99, 'quantity' => 50, 'image' => null, 'type_id' => $fantasia->id, 'year' => 2002]);
        Product::create(['name' => 'Star Wars: Episódio III – A Vingança dos Sith', 'description' => 'Anakin Skywalker é seduzido pelo lado sombrio da Força e se torna o temível Darth Vader.', 'price' => 39.99, 'quantity' => 50, 'image' => null, 'type_id' => $fantasia->id, 'year' => 2005]);
        Product::create(['name' => 'Todo Mundo Odeia o Chris – 1ª Temporada', 'description' => 'Baseada na infância do comediante Chris Rock, a série acompanha as aventuras de Chris no Brooklyn dos anos 80.', 'price' => 49.99, 'quantity' => 30, 'image' => null, 'type_id' => $comedia->id, 'year' => 2005]);
        Product::create(['name' => 'Todo Mundo Odeia o Chris – 2ª Temporada', 'description' => 'Chris continua enfrentando os desafios da adolescência no Brooklyn, com ainda mais situações hilárias.', 'price' => 49.99, 'quantity' => 30, 'image' => null, 'type_id' => $comedia->id, 'year' => 2006]);
        Product::create(['name' => 'Viagem à Lua', 'description' => 'Um grupo de astrônomos viaja à Lua em uma cápsula disparada por um canhão gigante. Um dos primeiros filmes de ficção científica da história do cinema.', 'price' => 29.99, 'quantity' => 20, 'image' => null, 'type_id' => $ficcao->id, 'year' => 1902]);
    }
}