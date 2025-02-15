<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run()
    {
        DB::table('menus')->insert([
            // Pizze Semplici
            ['name' => 'Margherita', 'description' => 'Pomodoro San Marzano, Fior di Latte di Agerola, Basilico, Olio EVO', 'price' => 5.00, 'category_id' => 1],
            ['name' => 'Marinara', 'description' => 'Pomodoro San Marzano, Origano di Pantelleria, Aglio, Basilico, Olio EVO', 'price' => 5.00, 'category_id' => 1],
            ['name' => 'Capricciosa', 'description' => 'Pomodoro San Marzano, Fior di Latte di Agerola, Prosciutto Cotto, Funghi freschi, Olive nere, Carciofini, Basilico, Olio EVO', 'price' => 8.00, 'category_id' => 1],
            ['name' => 'Diavola', 'description' => 'Pomodoro San Marzano, Fior di Latte di Agerola, Salame Piccante, Basilico, Olio EVO', 'price' => 8.00, 'category_id' => 1],
            ['name' => 'Prosciutto Crudo', 'description' => 'Pomodoro San Marzano, Fior di Latte di Agerola, Prosciutto Crudo, Basilico, Olio EVO', 'price' => 8.00, 'category_id' => 1],
            ['name' => 'Prosciutto Cotto', 'description' => 'Pomodoro San Marzano, Fior di Latte di Agerola, Prosciutto Cotto, Basilico, Olio EVO', 'price' => 6.50, 'category_id' => 1],
            ['name' => 'Napoli', 'description' => 'Pomodoro San Marzano, Fior di Latte di Agerola, Acciughe, Origano di Pantelleria, Basilico, Olio EVO', 'price' => 7.50, 'category_id' => 1],
            ['name' => 'Romana', 'description' => 'Pomodoro San Marzano, Fior di Latte di Agerola, Acciughe, Capperi, Origano di Pantelleria, Basilico, Olio EVO', 'price' => 7.50, 'category_id' => 1],

            // Pizze Speciali
            ['name' => 'Domenica Partenopea', 'description' => 'Salsiccia di Maiale Casertano, Provola di Agerola, Friarielli, Stracciatella di Bufala, Basilico, Olio EVO', 'price' => 12.00, 'category_id' => 2],
            ['name' => 'Nerano', 'description' => 'Crema di Zucchine, Mozzarella di Bufala DOP, Guanciale, Scaglie del Provolone del Monaco, Basilico, Olio EVO', 'price' => 12.00, 'category_id' => 2],
            ['name' => 'Piennolo', 'description' => 'Base Bianca, Mozzarella di Bufala DOP, Pomodorini del Piennolo, Grana, Basilico, Olio EVO', 'price' => 12.00, 'category_id' => 2],
            ['name' => 'Zero81 - Metà Ripieno Metà Pizza', 'description' => 'Ripieno di Ricotta di Bufala, Salame Napoli, guarnita all’uscita con Pomodorini Pachino, Rucola, Grana a Scaglie, Basilico, Olio EVO', 'price' => 13.00, 'category_id' => 2],
            ['name' => 'Via Toledo', 'description' => 'Crema di Patate Viola, Provola Affumicata di Agerola, Porcini, Pancetta, Grana, Basilico, Olio EVO', 'price' => 12.00, 'category_id' => 2],
            ['name' => 'Brontese', 'description' => 'Base bianca di Fior di Latte di Agerola, Mortadella IGP di Bologna, Pesto di Pistacchio, Burrata di Bufala, Basilico, Olio EVO', 'price' => 12.00, 'category_id' => 2],
            ['name' => 'La Calabrese', 'description' => 'Pomodoro San Marzano, Mozzarella di Bufala DOP, ‘Nduja Calabrese, Stracciatella di Bufala, Basilico, Olio EVO', 'price' => 13.00, 'category_id' => 2],
            ['name' => 'Parmigiana', 'description' => 'Base bianca di Fior di Latte di Agerola, Parmigiana Artigianale, Grana', 'price' => 9.00, 'category_id' => 2],
            ['name' => 'Vomero', 'description' => 'Base crema di Rucola, Bufala, Pomodorini del Piennolo rossi, Guanciale di Norcia, Grana', 'price' => 12.00, 'category_id' => 2],
            ['name' => 'Pistacchio&Mortadella', 'description' => 'Pizza fritta, Ricotta di Bufala, Straccetti di Mortadella, Pistacchio e altro Pistacchio', 'price' => 12.00, 'category_id' => 2],
            ['name' => 'Fritta Completa', 'description' => 'Cicoli Napoletani, Ricotta, Pepe Macinato, Provola di Agerola', 'price' => 10.00, 'category_id' => 2],
            ['name' => 'Nonno Gianni', 'description' => 'Ripieno bianco con Cicoli Napoletani, Ricotta di Bufala, Pepe Macinato, Provola di Agerola', 'price' => 10.00, 'category_id' => 2],
            ['name' => 'Fritta al Forno', 'description' => 'Montanara ripassata al Forno, Pomodoro San Marzano, Grana, Fior di Latte di Agerola, Polpette Fritte, Basilico', 'price' => 10.00, 'category_id' => 2],
            ['name' => 'Mast Antonio', 'description' => 'Pizza fritta al Forno, Salsiccia Macelleria Ceresi, Patate al Forno, Provola di Agerola', 'price' => 10.00, 'category_id' => 2],
            ['name' => 'Staje Senza Pensier', 'description' => 'Pizza fritta, Parmigiana Artigianale, Provola di Agerola', 'price' => 10.00, 'category_id' => 2],

            // Panuozzi
            ['name' => 'Panuozzo Totò', 'description' => 'Salsiccia Macelleria Ceresi, Provola di Agerola, Friarielli, Basilico', 'price' => 9.00, 'category_id' => 3],
            ['name' => 'Panuozzo Massimo Troisi', 'description' => 'Parmigiana Artigianale, Provola di Agerola, Basilico', 'price' => 9.00, 'category_id' => 3],
            ['name' => 'Panuozzo Sophie Loren', 'description' => 'Prosciutto Crudo, Fior di Latte di Agerola, Rucola, Burrata, Basilico', 'price' => 10.00, 'category_id' => 3],
            ['name' => 'Panuozzo Pino Daniele', 'description' => 'Porchetta, Patate al Forno, Provola di Agerola', 'price' => 9.00, 'category_id' => 3],
            ['name' => 'Panuozzo Tu Vuò Fà L’Americano', 'description' => 'Base di Cheddar, Patatine Fritte, Provola di Agerola, Wurstel', 'price' => 9.00, 'category_id' => 3],

            // Antipasti
            ['name' => 'Fritto Partenopeo', 'description' => '8pz composti da 2 frittatine, 2 crocchè, 2 mozzarelle in carrozza, 2 polente fritte con cicoli', 'price' => 12.00, 'category_id' => 4],
            ['name' => 'Tris di Montanarine', 'description' => '3pz con pomodoro e mozzarella', 'price' => 10.00, 'category_id' => 4],
            ['name' => 'Frittatina - 1pz', 'description' => 'Macinato, Bucatini, Besciamella, Piselli', 'price' => 2.50, 'category_id' => 4],
            ['name' => 'Frittatina Speciale - 1pz', 'description' => 'Specialità', 'price' => 3.00, 'category_id' => 4],
            ['name' => 'Crocchè', 'description' => 'Patata Schiacciata, Provola Affumicata, Pepe, Prezzemolo', 'price' => 2.50, 'category_id' => 4],
            ['name' => 'Crocchè Speciale - 1pz', 'description' => 'Specialità', 'price' => 3.00, 'category_id' => 4],

            //Bevande
            ['name' => 'Acqua - Naturale', 'description' => '1L', 'price' => 2.00, 'category_id' => 5],
            ['name' => 'Acqua - Frizzante', 'description' => '1L', 'price' => 2.00, 'category_id' => 5],
            ['name' => 'Pepsi', 'description' => '0,33CL', 'price' => 2.50, 'category_id' => 5],
            ['name' => 'Pepsi MAX', 'description' => '0,33CL', 'price' => 2.50, 'category_id' => 5],
            ['name' => 'Mirinda', 'description' => '0,33CL', 'price' => 2.50, 'category_id' => 5],
            ['name' => 'Slem', 'description' => '0,33CL', 'price' => 2.50, 'category_id' => 5],
            ['name' => 'Seven Up', 'description' => '0,33CL', 'price' => 2.50, 'category_id' => 5],
            ['name' => 'Birra alla Spina', 'description' => 'Piccola', 'price' => 3.50, 'category_id' => 5],
            ['name' => 'Birra alla Spina', 'description' => 'Media', 'price' => 5.50, 'category_id' => 5],
            ['name' => 'Ichnusa - Non filtrata', 'description' => '0,50CL', 'price' => 4.50, 'category_id' => 5],
            ['name' => 'Moretti', 'description' => '0,66CL', 'price' => 3.50, 'category_id' => 5],
        ]);
    }
}
