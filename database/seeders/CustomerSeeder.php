<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['name' => 'Jean Baptiste Habimana', 'phone' => '+250788100001', 'address' => 'KG 1 Ave, Kigali', 'email' => 'jean.habimana@email.com', 'national_id' => '1198012345678901'],
            ['name' => 'Alice Mukamana', 'phone' => '+250788100002', 'address' => 'KG 2 Ave, Kicukiro, Kigali', 'email' => 'alice.mukamana@email.com', 'national_id' => '1198212345678902'],
            ['name' => 'Patrick Niyonzima', 'phone' => '+250788100003', 'address' => 'KN 3 Rd, Nyarugenge, Kigali', 'email' => 'patrick.niyonzima@email.com', 'national_id' => '1198512345678903'],
            ['name' => 'Diane Uwimana', 'phone' => '+250788100004', 'address' => 'KG 5 Ave, Remera, Kigali', 'email' => 'diane.uwimana@email.com', 'national_id' => '1198012345678904'],
            ['name' => 'Emmanuel Rukundo', 'phone' => '+250788100005', 'address' => 'KN 14 Rd, Kimironko, Kigali', 'email' => 'emmanuel.rukundo@email.com', 'national_id' => '1197712345678905'],
            ['name' => 'Grace Imanizabayo', 'phone' => '+250788100006', 'address' => 'KG 9 Ave, Gatenga, Kigali', 'email' => 'grace.imanizabayo@email.com', 'national_id' => '1198312345678906'],
            ['name' => 'Theogene Mugisha', 'phone' => '+250788100007', 'address' => 'KN 67 St, Nyarutarama, Kigali', 'email' => 'theogene.mugisha@email.com', 'national_id' => '1198612345678907'],
            ['name' => 'Chantal Nyiraneza', 'phone' => '+250788100008', 'address' => 'KG 15 Ave, Kanombe, Kigali', 'email' => 'chantal.nyiraneza@email.com', 'national_id' => '1198212345678908'],
            ['name' => 'Olivier Hakizimana', 'phone' => '+250788100009', 'address' => 'KN 23 Rd, Nyamirambo, Kigali', 'email' => 'olivier.hakizimana@email.com', 'national_id' => '1198412345678909'],
            ['name' => 'Beatrice Uwase', 'phone' => '+250788100010', 'address' => 'KG 19 Ave, Gikondo, Kigali', 'email' => 'beatrice.uwase@email.com', 'national_id' => '1198012345678910'],
            ['name' => 'David Nshimiyimana', 'phone' => '+250788100011', 'address' => 'KN 78 St, Kacyiru, Kigali', 'email' => 'david.nshimiyimana@email.com', 'national_id' => '1198712345678911'],
            ['name' => 'Joselyne Umubyeyi', 'phone' => '+250788100012', 'address' => 'KG 24 Ave, Kimisagara, Kigali', 'email' => 'joselyne.umubyeyi@email.com', 'national_id' => '1198312345678912'],
            ['name' => 'Pierre Claver Munyaneza', 'phone' => '+250788100013', 'address' => 'KN 34 Rd, Kabeza, Kigali', 'email' => 'pierre.munyaneza@email.com', 'national_id' => '1197812345678913'],
            ['name' => 'Angelique Mukeshimana', 'phone' => '+250788100014', 'address' => 'KG 28 Ave, Gisozi, Kigali', 'email' => 'angelique.mukeshimana@email.com', 'national_id' => '1198412345678914'],
            ['name' => 'Fabrice Twahirwa', 'phone' => '+250788100015', 'address' => 'KN 45 Rd, Kibagabaga, Kigali', 'email' => 'fabrice.twahirwa@email.com', 'national_id' => '1198612345678915'],
            ['name' => 'Jeannette Mukandayisenga', 'phone' => '+250788100016', 'address' => 'KG 33 Ave, Rugando, Kigali', 'email' => 'jeannette.mukandayisenga@email.com', 'national_id' => '1198212345678916'],
            ['name' => 'Innocent Gahamanyi', 'phone' => '+250788100017', 'address' => 'KN 56 St, Kimihurura, Kigali', 'email' => 'innocent.gahamanyi@email.com', 'national_id' => '1197912345678917'],
            ['name' => 'Marie Goretti Nyirahabimana', 'phone' => '+250788100018', 'address' => 'KG 38 Ave, Nyakabanda, Kigali', 'email' => 'goretti.nyirahabimana@email.com', 'national_id' => '1198512345678918'],
            ['name' => 'Celestin Bimenyimana', 'phone' => '+250788100019', 'address' => 'KN 89 St, Muhima, Kigali', 'email' => 'celestin.bimenyimana@email.com', 'national_id' => '1198712345678919'],
            ['name' => 'Sandrine Ishimwe', 'phone' => '+250788100020', 'address' => 'KG 44 Ave, Kagarama, Kigali', 'email' => 'sandrine.ishimwe@email.com', 'national_id' => '1198312345678920'],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}
