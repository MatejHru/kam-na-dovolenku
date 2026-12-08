<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\DestinationType;
use App\Models\MonthlyTemperature;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        // Typy dovolenky
        $types = [
            ['name' => 'More a pláž',          'slug' => 'beach'],
            ['name' => 'Hory a príroda',        'slug' => 'mountains'],
            ['name' => 'Historické mestá',       'slug' => 'historical'],
            ['name' => 'Mestský výlet',          'slug' => 'city'],
            ['name' => 'Aktivity a dobrodružstvo','slug' => 'adventure'],
        ];
        foreach ($types as $t) {
            DestinationType::firstOrCreate(['slug' => $t['slug']], $t);
        }

        $beach     = DestinationType::where('slug','beach')->first();
        $mountains = DestinationType::where('slug','mountains')->first();
        $historical= DestinationType::where('slug','historical')->first();
        $city      = DestinationType::where('slug','city')->first();
        $adventure = DestinationType::where('slug','adventure')->first();

        // Destinácie [name, country, code, capital, currency, lat, lon, flight_h, desc, [types], [month=>avg,min,max]]
        $destinations = [
            [
                'name' => 'Barcelona', 'country' => 'Španielsko', 'country_code' => 'ES',
                'capital' => 'Madrid', 'currency_code' => 'EUR',
                'latitude' => 41.3851, 'longitude' => 2.1734, 'flight_hours' => 2.5,
                'description' => 'Pulzujúce kozmopolitné mesto na pobreží Stredozemného mora.',
                'types' => [$beach, $city, $historical],
                'temps' => [
                    1=>[13,8,17],2=>[14,9,18],3=>[16,11,20],4=>[18,13,23],5=>[22,17,26],
                    6=>[26,21,30],7=>[29,24,33],8=>[29,24,33],9=>[26,21,30],
                    10=>[22,17,26],11=>[17,12,21],12=>[14,9,18],
                ],
            ],
            [
                'name' => 'Rím', 'country' => 'Taliansko', 'country_code' => 'IT',
                'capital' => 'Rím', 'currency_code' => 'EUR',
                'latitude' => 41.9028, 'longitude' => 12.4964, 'flight_hours' => 1.5,
                'description' => 'Večné mesto s neuveriteľnou historickou atmosférou.',
                'types' => [$historical, $city],
                'temps' => [
                    1=>[7,3,12],2=>[9,4,14],3=>[12,6,17],4=>[16,10,21],5=>[21,14,26],
                    6=>[26,18,31],7=>[29,21,34],8=>[29,21,34],9=>[25,17,30],
                    10=>[19,13,25],11=>[13,8,18],12=>[8,4,13],
                ],
            ],
            [
                'name' => 'Dubaj', 'country' => 'Spojené arabské emiráty', 'country_code' => 'AE',
                'capital' => 'Abú Zabí', 'currency_code' => 'AED',
                'latitude' => 25.2048, 'longitude' => 55.2708, 'flight_hours' => 5.5,
                'description' => 'Luxusná metropola púšte s nákupnými centrami a plážami.',
                'types' => [$beach, $city, $adventure],
                'temps' => [
                    1=>[19,14,24],2=>[21,16,26],3=>[25,19,30],4=>[29,23,34],5=>[34,27,39],
                    6=>[36,29,41],7=>[38,31,42],8=>[38,31,42],9=>[34,28,39],
                    10=>[30,23,35],11=>[25,18,30],12=>[20,15,25],
                ],
            ],
            [
                'name' => 'Paríž', 'country' => 'Francúzsko', 'country_code' => 'FR',
                'capital' => 'Paríž', 'currency_code' => 'EUR',
                'latitude' => 48.8566, 'longitude' => 2.3522, 'flight_hours' => 2.0,
                'description' => 'Mesto svetla, lásky a kultúry. Eiffelova veža, Louvre, gastronómia.',
                'types' => [$city, $historical],
                'temps' => [
                    1=>[5,2,8],2=>[6,2,9],3=>[10,5,14],4=>[14,8,18],5=>[18,12,22],
                    6=>[22,15,26],7=>[25,17,29],8=>[25,17,29],9=>[21,14,25],
                    10=>[15,10,19],11=>[9,5,13],12=>[5,2,8],
                ],
            ],
            [
                'name' => 'Bangkok', 'country' => 'Thajsko', 'country_code' => 'TH',
                'capital' => 'Bangkok', 'currency_code' => 'THB',
                'latitude' => 13.7563, 'longitude' => 100.5018, 'flight_hours' => 10.5,
                'description' => 'Exotická metropola plná chrámov, street foodu a nočného života.',
                'types' => [$city, $historical, $adventure],
                'temps' => [
                    1=>[26,22,33],2=>[28,24,35],3=>[30,26,36],4=>[31,27,37],5=>[30,26,34],
                    6=>[29,25,33],7=>[28,25,32],8=>[28,25,32],9=>[28,25,32],
                    10=>[27,24,31],11=>[27,23,32],12=>[26,22,32],
                ],
            ],
            [
                'name' => 'Reykjavík', 'country' => 'Island', 'country_code' => 'IS',
                'capital' => 'Reykjavík', 'currency_code' => 'ISK',
                'latitude' => 64.1466, 'longitude' => -21.9426, 'flight_hours' => 3.5,
                'description' => 'Krajina polárnej žiary, gejzírov a úchvatnej divokej prírody.',
                'types' => [$mountains, $adventure],
                'temps' => [
                    1=>[0,-3,3],2=>[1,-3,4],3=>[2,-1,5],4=>[5,1,9],5=>[9,5,13],
                    6=>[12,8,16],7=>[14,10,18],8=>[13,9,17],9=>[10,6,14],
                    10=>[5,2,9],11=>[2,-1,5],12=>[1,-2,4],
                ],
            ],
            [
                'name' => 'Santorini', 'country' => 'Grécko', 'country_code' => 'GR',
                'capital' => 'Atény', 'currency_code' => 'EUR',
                'latitude' => 36.3932, 'longitude' => 25.4615, 'flight_hours' => 2.5,
                'description' => 'Ikonický grécky ostrov s bielymi domčekmi a modrými kupolami.',
                'types' => [$beach, $historical],
                'temps' => [
                    1=>[12,9,16],2=>[12,9,16],3=>[14,10,18],4=>[17,13,22],5=>[22,17,27],
                    6=>[27,22,32],7=>[29,24,34],8=>[29,24,34],9=>[26,21,31],
                    10=>[21,17,26],11=>[17,13,21],12=>[13,10,17],
                ],
            ],
            [
                'name' => 'Tokio', 'country' => 'Japonsko', 'country_code' => 'JP',
                'capital' => 'Tokio', 'currency_code' => 'JPY',
                'latitude' => 35.6762, 'longitude' => 139.6503, 'flight_hours' => 12.0,
                'description' => 'Ultramoderné veľkomesto kde sa stretáva tradícia s budúcnosťou.',
                'types' => [$city, $historical, $adventure],
                'temps' => [
                    1=>[5,1,10],2=>[6,2,11],3=>[10,4,15],4=>[15,9,20],5=>[20,14,25],
                    6=>[23,18,28],7=>[27,22,32],8=>[29,24,34],9=>[25,19,30],
                    10=>[18,13,24],11=>[13,8,18],12=>[7,3,12],
                ],
            ],
            [
                'name' => 'Zakynthos', 'country' => 'Grécko', 'country_code' => 'GR',
                'capital' => 'Atény', 'currency_code' => 'EUR',
                'latitude' => 37.7902, 'longitude' => 20.9030, 'flight_hours' => 2.0,
                'description' => 'Grécky ostrov s tyrkysovými zátokami a úchvatnou prírodou.',
                'types' => [$beach, $adventure],
                'temps' => [
                    1=>[13,9,17],2=>[13,9,17],3=>[15,11,20],4=>[19,14,24],5=>[23,18,28],
                    6=>[28,22,34],7=>[31,25,37],8=>[31,25,37],9=>[27,21,33],
                    10=>[22,16,27],11=>[18,13,22],12=>[15,10,19],
                ],
            ],
            [
                'name' => 'Praha', 'country' => 'Česko', 'country_code' => 'CZ',
                'capital' => 'Praha', 'currency_code' => 'CZK',
                'latitude' => 50.0755, 'longitude' => 14.4378, 'flight_hours' => 1.0,
                'description' => 'Stovežatá Praha s rozprávkovým historickým centrom a bohatou kultúrou.',
                'types' => [$historical, $city],
                'temps' => [
                    1=>[0,-3,3],2=>[2,-2,6],3=>[7,2,12],4=>[13,7,18],5=>[18,11,23],
                    6=>[21,14,27],7=>[23,16,29],8=>[23,16,29],9=>[18,11,24],
                    10=>[12,7,17],11=>[5,1,9],12=>[1,-2,4],
                ],
            ],
            [
                'name' => 'Machu Picchu', 'country' => 'Peru', 'country_code' => 'PE',
                'capital' => 'Lima', 'currency_code' => 'PEN',
                'latitude' => -13.1631, 'longitude' => -72.5450, 'flight_hours' => 14.0,
                'description' => 'Záhadné inžinierske dielo Inkov ukryté v Andách.',
                'types' => [$historical, $mountains, $adventure],
                'temps' => [
                    1=>[14,9,18],2=>[14,9,17],3=>[13,9,17],4=>[13,8,17],5=>[12,7,17],
                    6=>[11,5,16],7=>[11,4,16],8=>[12,5,17],9=>[13,7,18],
                    10=>[14,8,19],11=>[14,9,19],12=>[14,9,18],
                ],
            ],
            [
                'name' => 'Innsbruck', 'country' => 'Rakúsko', 'country_code' => 'AT',
                'capital' => 'Viedeň', 'currency_code' => 'EUR',
                'latitude' => 47.2692, 'longitude' => 11.4041, 'flight_hours' => 0.5,
                'description' => 'Alpské mesto obklopené horami — raj pre lyžiarov aj turistov.',
                'types' => [$mountains, $adventure],
                'temps' => [
                    1=>[0,-4,5],2=>[2,-3,7],3=>[7,1,13],4=>[12,5,18],5=>[17,10,23],
                    6=>[21,14,27],7=>[23,16,30],8=>[22,15,29],9=>[18,11,24],
                    10=>[12,5,18],11=>[5,0,10],12=>[1,-3,6],
                ],
            ],
            [
                'name' => 'Lisabon', 'country' => 'Portugalsko', 'country_code' => 'PT',
                'capital' => 'Lisabon', 'currency_code' => 'EUR',
                'latitude' => 38.7223, 'longitude' => -9.1393, 'flight_hours' => 3.0,
                'description' => 'Malebné hlavné mesto na kopcoch pri Atlantiku, preslávené fadom a pasteis de nata.',
                'types' => [$city, $historical, $beach],
                'temps' => [
                    1=>[13,8,17],2=>[14,9,18],3=>[16,11,20],4=>[18,12,22],5=>[21,15,25],
                    6=>[25,18,29],7=>[28,21,32],8=>[28,21,32],9=>[26,19,30],
                    10=>[21,15,26],11=>[16,11,21],12=>[13,9,18],
                ],
            ],
            [
                'name' => 'Amsterdam', 'country' => 'Holandsko', 'country_code' => 'NL',
                'capital' => 'Amsterdam', 'currency_code' => 'EUR',
                'latitude' => 52.3676, 'longitude' => 4.9041, 'flight_hours' => 2.5,
                'description' => 'Kanálové mesto bicyklov, múzeí a liberálnej kultúry.',
                'types' => [$city, $historical],
                'temps' => [
                    1=>[4,1,7],2=>[5,1,8],3=>[8,3,12],4=>[12,6,16],5=>[17,10,21],
                    6=>[20,13,24],7=>[22,15,26],8=>[22,15,26],9=>[18,12,23],
                    10=>[13,8,17],11=>[8,4,12],12=>[5,2,8],
                ],
            ],
            [
                'name' => 'New York', 'country' => 'USA', 'country_code' => 'US',
                'capital' => 'Washington D.C.', 'currency_code' => 'USD',
                'latitude' => 40.7128, 'longitude' => -74.0060, 'flight_hours' => 9.5,
                'description' => 'Mesto, ktoré nikdy nespí — Manhattan, Central Park, Socha slobody.',
                'types' => [$city, $historical],
                'temps' => [
                    1=>[0,-5,5],2=>[2,-4,7],3=>[7,1,13],4=>[13,7,19],5=>[19,13,24],
                    6=>[24,18,29],7=>[27,21,32],8=>[26,21,31],9=>[22,16,27],
                    10=>[16,10,21],11=>[9,4,14],12=>[3,-1,7],
                ],
            ],
            [
                'name' => 'Bali', 'country' => 'Indonézia', 'country_code' => 'ID',
                'capital' => 'Jakarta', 'currency_code' => 'IDR',
                'latitude' => -8.3405, 'longitude' => 115.0920, 'flight_hours' => 14.0,
                'description' => 'Rajský ostrov s ryžovými terasami, hinduistickými chrámami a úchvatnými plážami.',
                'types' => [$beach, $adventure, $historical],
                'temps' => [
                    1=>[27,24,31],2=>[27,24,31],3=>[28,25,32],4=>[29,25,33],5=>[29,25,33],
                    6=>[28,24,32],7=>[27,23,31],8=>[27,23,31],9=>[28,24,32],
                    10=>[28,24,32],11=>[28,24,32],12=>[27,24,31],
                ],
            ],
            [
                'name' => 'Dubrovník', 'country' => 'Chorvátsko', 'country_code' => 'HR',
                'capital' => 'Záhreb', 'currency_code' => 'EUR',
                'latitude' => 42.6507, 'longitude' => 18.0944, 'flight_hours' => 1.5,
                'description' => 'Perla Jadranského mora s opevneným historickým centrom a azúrovým morom.',
                'types' => [$beach, $historical],
                'temps' => [
                    1=>[10,6,14],2=>[11,7,15],3=>[13,9,18],4=>[17,12,22],5=>[22,16,27],
                    6=>[26,21,31],7=>[29,24,34],8=>[29,24,34],9=>[25,20,30],
                    10=>[19,15,24],11=>[15,11,19],12=>[11,7,15],
                ],
            ],
            [
                'name' => 'Istanbul', 'country' => 'Turecko', 'country_code' => 'TR',
                'capital' => 'Ankara', 'currency_code' => 'TRY',
                'latitude' => 41.0082, 'longitude' => 28.9784, 'flight_hours' => 3.0,
                'description' => 'Mesto na dvoch kontinentoch — Hagia Sofia, Veľký bazar a nádherný Bospor.',
                'types' => [$historical, $city],
                'temps' => [
                    1=>[6,3,9],2=>[7,3,11],3=>[10,5,15],4=>[15,10,20],5=>[20,15,25],
                    6=>[25,19,30],7=>[27,22,32],8=>[28,23,33],9=>[23,18,28],
                    10=>[18,13,23],11=>[13,9,17],12=>[8,5,12],
                ],
            ],
            [
                'name' => 'Marrakech', 'country' => 'Maroko', 'country_code' => 'MA',
                'capital' => 'Rabat', 'currency_code' => 'MAD',
                'latitude' => 31.6295, 'longitude' => -7.9811, 'flight_hours' => 3.5,
                'description' => 'Živé trhové mesto u podnožia Atlasu — medina, paláce a vône korení.',
                'types' => [$historical, $city, $adventure],
                'temps' => [
                    1=>[12,5,19],2=>[14,7,21],3=>[18,10,26],4=>[22,13,30],5=>[26,17,34],
                    6=>[31,21,40],7=>[35,24,44],8=>[35,24,44],9=>[29,20,38],
                    10=>[23,15,31],11=>[17,10,24],12=>[13,6,20],
                ],
            ],
            [
                'name' => 'Viedeň', 'country' => 'Rakúsko', 'country_code' => 'AT',
                'capital' => 'Viedeň', 'currency_code' => 'EUR',
                'latitude' => 48.2082, 'longitude' => 16.3738, 'flight_hours' => 1.0,
                'description' => 'Cisárske hlavné mesto s nádhernou architektúrou, operou a káviarňami.',
                'types' => [$historical, $city],
                'temps' => [
                    1=>[0,-4,4],2=>[2,-3,7],3=>[7,1,13],4=>[13,6,19],5=>[18,11,24],
                    6=>[22,15,28],7=>[24,17,30],8=>[24,17,30],9=>[19,12,25],
                    10=>[13,7,18],11=>[6,2,10],12=>[1,-3,5],
                ],
            ],
            [
                'name' => 'Sydney', 'country' => 'Austrália', 'country_code' => 'AU',
                'capital' => 'Canberra', 'currency_code' => 'AUD',
                'latitude' => -33.8688, 'longitude' => 151.2093, 'flight_hours' => 22.0,
                'description' => 'Kozmopolitné mesto s ikonickou operou, mostom a prostredníctvom Bondi Beach.',
                'types' => [$beach, $city, $adventure],
                'temps' => [
                    1=>[26,20,31],2=>[26,20,31],3=>[24,18,29],4=>[21,15,26],5=>[17,12,22],
                    6=>[14,9,18],7=>[13,8,17],8=>[15,9,19],9=>[18,12,23],
                    10=>[21,15,26],11=>[23,17,29],12=>[25,19,30],
                ],
            ],
            [
                'name' => 'Singapur', 'country' => 'Singapur', 'country_code' => 'SG',
                'capital' => 'Singapur', 'currency_code' => 'SGD',
                'latitude' => 1.3521, 'longitude' => 103.8198, 'flight_hours' => 12.5,
                'description' => 'Ultramoderné mestský štát — Gardens by the Bay, Marina Bay Sands a street food.',
                'types' => [$city, $adventure],
                'temps' => [
                    1=>[27,23,31],2=>[28,24,32],3=>[28,25,32],4=>[29,25,33],5=>[29,25,33],
                    6=>[29,25,33],7=>[28,25,32],8=>[28,25,32],9=>[28,25,32],
                    10=>[28,24,32],11=>[27,24,31],12=>[27,23,31],
                ],
            ],
            [
                'name' => 'Kapské Mesto', 'country' => 'Južná Afrika', 'country_code' => 'ZA',
                'capital' => 'Pretória', 'currency_code' => 'ZAR',
                'latitude' => -33.9249, 'longitude' => 18.4241, 'flight_hours' => 11.0,
                'description' => 'Dramatické mesto pod Table Mountain s krásnymi plážami a divočinou.',
                'types' => [$beach, $mountains, $adventure],
                'temps' => [
                    1=>[22,16,27],2=>[22,16,27],3=>[20,15,26],4=>[17,12,23],5=>[14,10,19],
                    6=>[12,8,16],7=>[11,7,16],8=>[12,8,17],9=>[14,9,19],
                    10=>[16,11,22],11=>[19,13,24],12=>[21,15,27],
                ],
            ],
            [
                'name' => 'Atény', 'country' => 'Grécko', 'country_code' => 'GR',
                'capital' => 'Atény', 'currency_code' => 'EUR',
                'latitude' => 37.9838, 'longitude' => 23.7275, 'flight_hours' => 2.5,
                'description' => 'Kolíska západnej civilizácie — Akropola, Parthenon a živé štvrte Plaka.',
                'types' => [$historical, $city],
                'temps' => [
                    1=>[10,6,14],2=>[11,6,16],3=>[14,8,19],4=>[18,12,24],5=>[23,17,29],
                    6=>[28,22,34],7=>[32,25,38],8=>[32,25,38],9=>[27,21,33],
                    10=>[21,15,27],11=>[16,11,21],12=>[11,7,16],
                ],
            ],
            [
                'name' => 'Cancún', 'country' => 'Mexiko', 'country_code' => 'MX',
                'capital' => 'México City', 'currency_code' => 'MXN',
                'latitude' => 21.1619, 'longitude' => -86.8515, 'flight_hours' => 12.0,
                'description' => 'Tropický raj na polostrove Yucatán s bielymi plážami a mayskými ruinami.',
                'types' => [$beach, $adventure, $historical],
                'temps' => [
                    1=>[25,20,29],2=>[26,21,30],3=>[27,22,31],4=>[29,24,33],5=>[30,25,34],
                    6=>[30,25,34],7=>[30,25,34],8=>[30,25,34],9=>[29,25,33],
                    10=>[28,24,32],11=>[27,22,31],12=>[25,21,30],
                ],
            ],
            // --- Lokálne / blízke destinácie ---
            [
                'name' => 'Bratislava', 'country' => 'Slovensko', 'country_code' => 'SK',
                'capital' => 'Bratislava', 'currency_code' => 'EUR',
                'latitude' => 48.1486, 'longitude' => 17.1077, 'flight_hours' => 0.0,
                'description' => 'Malebné hlavné mesto Slovenska na brehu Dunaja s romantickým hradom a živou starou časťou mesta.',
                'types' => [$city, $historical],
                'temps' => [
                    1=>[-1,-5,3],2=>[1,-4,6],3=>[7,1,13],4=>[13,6,19],5=>[19,12,25],
                    6=>[22,15,29],7=>[25,17,32],8=>[24,17,31],9=>[19,12,26],
                    10=>[13,7,19],11=>[6,2,11],12=>[1,-3,5],
                ],
            ],
            [
                'name' => 'Budapešť', 'country' => 'Maďarsko', 'country_code' => 'HU',
                'capital' => 'Budapešť', 'currency_code' => 'HUF',
                'latitude' => 47.4979, 'longitude' => 19.0402, 'flight_hours' => 0.5,
                'description' => 'Kráľovná Dunaja — nádherné termálne kúpele, gotický parlament a živé ruinové bary.',
                'types' => [$city, $historical],
                'temps' => [
                    1=>[-1,-5,3],2=>[2,-3,7],3=>[8,2,15],4=>[15,7,22],5=>[20,12,27],
                    6=>[24,16,31],7=>[26,18,33],8=>[26,18,33],9=>[21,13,28],
                    10=>[14,8,20],11=>[7,3,12],12=>[2,-2,6],
                ],
            ],
            [
                'name' => 'Krakov', 'country' => 'Poľsko', 'country_code' => 'PL',
                'capital' => 'Varšava', 'currency_code' => 'PLN',
                'latitude' => 50.0647, 'longitude' => 19.9450, 'flight_hours' => 1.0,
                'description' => 'Historické kráľovské mesto s nádherným Wawelom, klenotom poľskej kultúry a remeselného trhu.',
                'types' => [$historical, $city],
                'temps' => [
                    1=>[-2,-6,2],2=>[-1,-5,4],3=>[4,-1,10],4=>[10,4,17],5=>[16,9,22],
                    6=>[19,13,26],7=>[21,14,28],8=>[21,14,28],9=>[16,10,23],
                    10=>[10,5,16],11=>[4,0,8],12=>[0,-4,4],
                ],
            ],
            [
                'name' => 'Bled', 'country' => 'Slovinsko', 'country_code' => 'SI',
                'capital' => 'Ľubľana', 'currency_code' => 'EUR',
                'latitude' => 46.3683, 'longitude' => 14.1146, 'flight_hours' => 1.0,
                'description' => 'Rozprávkové jazero s ostrovným kostolíkom uprostred a hradom nad brehom — jedno z najkrajších miest Európy.',
                'types' => [$mountains, $adventure],
                'temps' => [
                    1=>[1,-3,5],2=>[3,-2,8],3=>[8,2,14],4=>[13,6,19],5=>[18,10,24],
                    6=>[22,14,29],7=>[25,16,32],8=>[24,16,31],9=>[19,12,27],
                    10=>[13,7,19],11=>[6,2,11],12=>[2,-2,6],
                ],
            ],
            [
                'name' => 'Vysoké Tatry', 'country' => 'Slovensko', 'country_code' => 'SK',
                'capital' => 'Bratislava', 'currency_code' => 'EUR',
                'latitude' => 49.1589, 'longitude' => 20.1319, 'flight_hours' => 0.0,
                'description' => 'Najvyššie pohorie Karpát s horskými štítmi, jazerami a skvelými podmienkami na lyžovanie aj turistiku.',
                'types' => [$mountains, $adventure],
                'temps' => [
                    1=>[-6,-10,-2],2=>[-5,-9,-1],3=>[-1,-5,3],4=>[4,0,9],5=>[9,4,14],
                    6=>[13,8,18],7=>[15,10,20],8=>[15,10,20],9=>[10,6,15],
                    10=>[5,1,9],11=>[-1,-5,3],12=>[-5,-9,-1],
                ],
            ],
            [
                'name' => 'Salzburg', 'country' => 'Rakúsko', 'country_code' => 'AT',
                'capital' => 'Viedeň', 'currency_code' => 'EUR',
                'latitude' => 47.8095, 'longitude' => 13.0550, 'flight_hours' => 0.5,
                'description' => 'Rodisko Mozarta obklopené Alpami — barokové centrum, hrad Hohensalzburg a slávny festival.',
                'types' => [$historical, $city, $mountains],
                'temps' => [
                    1=>[0,-4,5],2=>[2,-3,8],3=>[7,1,13],4=>[12,5,18],5=>[17,10,23],
                    6=>[21,13,28],7=>[23,15,30],8=>[22,14,29],9=>[18,11,25],
                    10=>[12,6,18],11=>[5,1,10],12=>[1,-3,6],
                ],
            ],
            [
                'name' => 'Kotor', 'country' => 'Čierna Hora', 'country_code' => 'ME',
                'capital' => 'Podgorica', 'currency_code' => 'EUR',
                'latitude' => 42.4247, 'longitude' => 18.7712, 'flight_hours' => 1.5,
                'description' => 'Stredoveké opevnené mesto vnorené do fjordu s dramatickými horami — perla Čiernej Hory.',
                'types' => [$beach, $historical, $mountains],
                'temps' => [
                    1=>[8,4,12],2=>[9,5,13],3=>[12,7,17],4=>[16,11,21],5=>[21,15,26],
                    6=>[26,20,31],7=>[29,23,35],8=>[29,23,35],9=>[25,19,31],
                    10=>[19,14,25],11=>[14,9,19],12=>[10,5,14],
                ],
            ],
        ];

        foreach ($destinations as $d) {
            $dest = Destination::updateOrCreate(
                ['name' => $d['name']],
                [
                    'country'       => $d['country'],
                    'country_code'  => $d['country_code'],
                    'capital'       => $d['capital'],
                    'currency_code' => $d['currency_code'],
                    'latitude'      => $d['latitude'],
                    'longitude'     => $d['longitude'],
                    'flight_hours'  => $d['flight_hours'],
                    'description'   => $d['description'],
                ]
            );

            $dest->types()->sync(collect($d['types'])->pluck('id'));

            foreach ($d['temps'] as $month => [$avg, $min, $max]) {
                MonthlyTemperature::updateOrCreate(
                    ['destination_id' => $dest->id, 'month' => $month],
                    ['avg_temp' => $avg, 'min_temp' => $min, 'max_temp' => $max]
                );
            }
        }
    }
}
