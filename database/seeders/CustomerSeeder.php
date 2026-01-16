<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::create([
            'first_name' => 'Nicole',
            'last_name'  => 'Naquila',
            'email'      => 'nicolechatenaquila04@gmail.com',
            'phone'      => '09944714154'
        ]);

        Customer::create([
            'first_name' => 'Justine',
            'last_name'  => 'Martinez',
            'email'      => 'kyle0232005@gmail.com',
            'phone'      => '09346579867'
        ]);

         Customer::create([
            'first_name' => 'Janziel',
            'last_name'  => 'Colasito',
            'email'      => 'colasitojanziel881@gmail.com',
            'phone'      => '09317035505'
        ]);


    }
}
