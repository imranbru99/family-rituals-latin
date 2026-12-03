<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Posadas'],
            [
                'title' => 'Posadas',
                'happened_on' => '16–24 December',
                'place' => 'Mexico',
                'summary' => 'Nine nights of the journey to Bethlehem, with a song at the door.',
                'practice' => 'The song is the point. Learn the year\'s verses from the parish.',
                'source' => 'Parish custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A temazcal is a rite'],
            [
                'title' => 'A temazcal is a rite',
                'happened_on' => 'Not a spa voucher',
                'place' => 'Mesoamerican practice',
                'summary' => 'A sweat lodge has a guide and a community. A hotel steam room is not the same.',
                'practice' => 'This desk does not book a ceremony or give a treatment.',
                'source' => 'Cultural note, not medical advice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Día de Muertos'],
            [
                'title' => 'Día de Muertos',
                'happened_on' => '1–2 November',
                'place' => 'Mexico',
                'summary' => 'Ofrendas at home and in the cemetery. 1 November is often for children, 2 November for adults. The mix is the family\'s.',
                'practice' => 'Marigold, water, salt, and the food the dead person liked. It is not Halloween.',
                'source' => 'Mexican public custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Inti Raymi'],
            [
                'title' => 'Inti Raymi',
                'happened_on' => '24 June',
                'place' => 'Cusco',
                'summary' => 'The sun festival reconstructed for the public at Sacsayhuamán. Andean communities keep their own solstice rites as well.',
                'practice' => 'The stage show is not every community\'s rite.',
                'source' => 'City of Cusco observance',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Carnival'],
            [
                'title' => 'Carnival',
                'happened_on' => 'The days before Lent',
                'place' => 'Rio, Oruro, Port of Spain',
                'summary' => 'Samba school parades, the Diablada in Oruro, and steelband in Trinidad are three Carnivals.',
                'practice' => 'Buy the year\'s calendar from that city.',
                'source' => 'City carnival boards',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Festa Junina'],
            [
                'title' => 'Festa Junina',
                'happened_on' => 'June',
                'place' => 'Brazil',
                'summary' => 'Bonfires and square dances for the June saints. São João is strong in the Northeast.',
                'practice' => 'Name the state. A São Paulo street party is not a Campina Grande night.',
                'source' => 'Brazilian June festivals',
            ]
        );
    }
}
