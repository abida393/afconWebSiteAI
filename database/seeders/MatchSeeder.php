<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Stadium;
use App\Models\Team;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class MatchSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure a TBD City and Stadium exist for unknown/TBD matches
        $tbdCity = \App\Models\City::firstOrCreate(['name' => 'TBD City'], ['description' => 'Placeholder']);
        $tbdStadium = Stadium::firstOrCreate(
            ['name' => 'Stade TBD'],
            ['city_id' => $tbdCity->id, 'capacity' => 0]
        );

        // 2. Stadium Alias Map
        $stadiumMap = [
            'Prince Moulay Abdellah' => 'Prince Moulay Abdellah Stadium',
            'Stade Mohammed V' => 'Mohammed V Stadium',
            'Grand Stade d\'Agadir' => 'Adrar Stadium',
            "Grand Stade d'Agadir" => 'Adrar Stadium',
            'Grand Stade de Marrakech' => 'Marrakesh Stadium',
            'Stade de Fes' => 'Fez Stadium',
            'Grand Stade de Tanger' => 'Ibn Batouta Stadium',
            'Stade TBD' => 'Stade TBD'
        ];

        // 3. Fixtures Data
        $fixtures = $this->getFixtures();

        foreach ($fixtures as $match) {
            // Teams
            $team1 = $this->getTeam($match['team1']);
            $team2 = $this->getTeam($match['team2']);

            // Stadium
            $stadiumNameRaw = $match['stadium'];
            $stadiumName = $stadiumMap[$stadiumNameRaw] ?? $stadiumNameRaw;
            
            $stadium = Stadium::where('name', $stadiumName)->first();
            if (!$stadium) {
                $stadium = $tbdStadium;
            }

            // Date & Time
            if ($match['date'] !== 'TBD' && $match['time'] !== 'TBD') {
                try {
                    $matchDate = Carbon::createFromFormat('d/m/Y H:i', $match['date'] . ' ' . $match['time']);
                } catch (\Exception $e) {
                    $matchDate = null;
                }
            } else {
                $matchDate = null; // TBD dates
            }

            // Determine Status
            $score = $match['score'] ?? null;
            $penaltyScore = $match['penalty_score'] ?? null;
            $status = $score ? 'FT' : 'scheduled';
            
            // Create Game
            try {
                Game::updateOrCreate(
                    [
                        'team_1_id' => $team1->id,
                        'team_2_id' => $team2->id,
                        'stage' => $match['stage'],
                    ],
                    [
                        'stadium_id' => $stadium->id,
                        'match_date' => $matchDate,
                        'score' => $score,
                        'penalty_score' => $penaltyScore,
                        'status' => $status
                    ]
                );
            } catch (\Exception $e) {
                if (property_exists($this, 'command')) {
                    $this->command->error("Failed to seed match: " . $match['team1'] . " vs " . $match['team2'] . " - " . $e->getMessage());
                }
            }
        }
    }

    private function getTeam($name)
    {
        // Alias Handling
        if ($name === 'Guinea Eq.') {
            $name = 'Equatorial Guinea';
        }

        // Try to find
        $team = Team::where('name', $name)->first();

        // If not found (e.g. 1A, QF1), create a placeholder team
        if (!$team) {
            $team = Team::create([
                'name' => $name,
                'group_name' => 'TBD',
                'fifa_rank' => 999, // placeholder rank
                'flag_url' => '/images/flags/tbd.png' // generic flag
            ]);
        }

        return $team;
    }

    private function getFixtures()
    {
        return [
            // Group A (Morocco, Comoros, Mali, Zambia)
            ['team1'=>'Morocco', 'team2'=>'Comoros', 'stadium'=>'Prince Moulay Abdellah', 'time'=>'20:00', 'date'=>'21/12/2025', 'stage'=>'Group Stage', 'score'=>'2-0'],
            ['team1'=>'Mali', 'team2'=>'Zambia', 'stadium'=>'Stade Mohammed V', 'time'=>'15:00', 'date'=>'22/12/2025', 'stage'=>'Group Stage', 'score'=>'1-1'],
            ['team1'=>'Zambia', 'team2'=>'Comoros', 'stadium'=>'Stade Mohammed V', 'time'=>'18:30', 'date'=>'26/12/2025', 'stage'=>'Group Stage', 'score'=>'0-0'],
            ['team1'=>'Morocco', 'team2'=>'Mali', 'stadium'=>'Prince Moulay Abdellah', 'time'=>'21:00', 'date'=>'26/12/2025', 'stage'=>'Group Stage', 'score'=>'1-1'],
            ['team1'=>'Comoros', 'team2'=>'Mali', 'stadium'=>'Stade Mohammed V', 'time'=>'20:00', 'date'=>'29/12/2025', 'stage'=>'Group Stage', 'score'=>'0-0'],
            ['team1'=>'Morocco', 'team2'=>'Zambia', 'stadium'=>'Prince Moulay Abdellah', 'time'=>'20:00', 'date'=>'29/12/2025', 'stage'=>'Group Stage', 'score'=>'3-0'], // User: Zambia-Morocco 0-3 so Morocco-Zambia 3-0

            // Group B (Egypt, Zimbabwe, South Africa, Angola)
            ['team1'=>'Egypt', 'team2'=>'Zimbabwe', 'stadium'=>"Grand Stade d'Agadir", 'time'=>'21:00', 'date'=>'22/12/2025', 'stage'=>'Group Stage', 'score'=>'2-1'],
            ['team1'=>'South Africa', 'team2'=>'Angola', 'stadium'=>'Grand Stade de Marrakech', 'time'=>'18:00', 'date'=>'22/12/2025', 'stage'=>'Group Stage', 'score'=>'2-1'],
            ['team1'=>'Angola', 'team2'=>'Zimbabwe', 'stadium'=>'Grand Stade de Marrakech', 'time'=>'13:30', 'date'=>'26/12/2025', 'stage'=>'Group Stage', 'score'=>'0-1'], // User: Angola-Zimbabwe 0-1
            ['team1'=>'Egypt', 'team2'=>'South Africa', 'stadium'=>"Grand Stade d'Agadir", 'time'=>'16:00', 'date'=>'26/12/2025', 'stage'=>'Group Stage', 'score'=>'1-0'],
            ['team1'=>'Zimbabwe', 'team2'=>'South Africa', 'stadium'=>'Grand Stade de Marrakech', 'time'=>'17:00', 'date'=>'29/12/2025', 'stage'=>'Group Stage', 'score'=>'2-3'],
            ['team1'=>'Egypt', 'team2'=>'Angola', 'stadium'=>"Grand Stade d'Agadir", 'time'=>'17:00', 'date'=>'29/12/2025', 'stage'=>'Group Stage', 'score'=>'0-0'], // User: Angola-Egypt 0-0 => Egypt-Angola 0-0

            // Group C (Nigeria, Tanzania, Tunisia, Uganda)
            ['team1'=>'Nigeria', 'team2'=>'Tanzania', 'stadium'=>'Stade de Fes', 'time'=>'18:30', 'date'=>'23/12/2025', 'stage'=>'Group Stage', 'score'=>'2-1'],
            ['team1'=>'Tunisia', 'team2'=>'Uganda', 'stadium'=>'Prince Moulay Abdellah', 'time'=>'21:00', 'date'=>'23/12/2025', 'stage'=>'Group Stage', 'score'=>'3-1'],
            ['team1'=>'Uganda', 'team2'=>'Tanzania', 'stadium'=>'Prince Moulay Abdellah', 'time'=>'18:30', 'date'=>'27/12/2025', 'stage'=>'Group Stage', 'score'=>'1-1'],
            ['team1'=>'Nigeria', 'team2'=>'Tunisia', 'stadium'=>'Stade de Fes', 'time'=>'21:00', 'date'=>'27/12/2025', 'stage'=>'Group Stage', 'score'=>'3-2'],
            ['team1'=>'Nigeria', 'team2'=>'Uganda', 'stadium'=>'Stade de Fes', 'time'=>'17:00', 'date'=>'30/12/2025', 'stage'=>'Group Stage', 'score'=>'3-1'], // User: Uganda-Nigeria 1-3
            ['team1'=>'Tanzania', 'team2'=>'Tunisia', 'stadium'=>'Prince Moulay Abdellah', 'time'=>'17:00', 'date'=>'30/12/2025', 'stage'=>'Group Stage', 'score'=>'1-1'],

            // Group D (DR Congo, Benin, Senegal, Botswana)
            ['team1'=>'DR Congo', 'team2'=>'Benin', 'stadium'=>'Prince Moulay Abdellah', 'time'=>'13:30', 'date'=>'23/12/2025', 'stage'=>'Group Stage', 'score'=>'1-0'],
            ['team1'=>'Senegal', 'team2'=>'Botswana', 'stadium'=>'Grand Stade de Tanger', 'time'=>'16:00', 'date'=>'23/12/2025', 'stage'=>'Group Stage', 'score'=>'3-0'],
            ['team1'=>'Benin', 'team2'=>'Botswana', 'stadium'=>'Prince Moulay Abdellah', 'time'=>'13:30', 'date'=>'27/12/2025', 'stage'=>'Group Stage', 'score'=>'1-0'],
            ['team1'=>'DR Congo', 'team2'=>'Senegal', 'stadium'=>'Grand Stade de Tanger', 'time'=>'16:00', 'date'=>'27/12/2025', 'stage'=>'Group Stage', 'score'=>'1-1'], // Senegal-DRC 1-1
            ['team1'=>'Botswana', 'team2'=>'DR Congo', 'stadium'=>'Prince Moulay Abdellah', 'time'=>'20:00', 'date'=>'30/12/2025', 'stage'=>'Group Stage', 'score'=>'0-3'],
            ['team1'=>'Benin', 'team2'=>'Senegal', 'stadium'=>'Grand Stade de Tanger', 'time'=>'20:00', 'date'=>'30/12/2025', 'stage'=>'Group Stage', 'score'=>'0-3'],

            // Group E (Burkina Faso, Eq Guinea, Algeria, Sudan)
            ['team1'=>'Burkina Faso', 'team2'=>'Equatorial Guinea', 'stadium'=>'Stade Mohammed V', 'time'=>'13:30', 'date'=>'24/12/2025', 'stage'=>'Group Stage', 'score'=>'2-1'],
            ['team1'=>'Algeria', 'team2'=>'Sudan', 'stadium'=>'Prince Moulay Abdellah', 'time'=>'16:00', 'date'=>'24/12/2025', 'stage'=>'Group Stage', 'score'=>'3-0'],
            ['team1'=>'Equatorial Guinea', 'team2'=>'Sudan', 'stadium'=>'Stade Mohammed V', 'time'=>'16:00', 'date'=>'28/12/2025', 'stage'=>'Group Stage', 'score'=>'0-1'],
            ['team1'=>'Algeria', 'team2'=>'Burkina Faso', 'stadium'=>'Prince Moulay Abdellah', 'time'=>'18:00', 'date'=>'28/12/2025', 'stage'=>'Group Stage', 'score'=>'1-0'],
            ['team1'=>'Guinea Eq.', 'team2'=>'Algeria', 'stadium'=>'Prince Moulay Abdellah', 'time'=>'17:00', 'date'=>'31/12/2025', 'stage'=>'Group Stage', 'score'=>'1-3'], // EqG-Alg 1-3
            ['team1'=>'Burkina Faso', 'team2'=>'Sudan', 'stadium'=>'Stade Mohammed V', 'time'=>'17:00', 'date'=>'31/12/2025', 'stage'=>'Group Stage', 'score'=>'2-0'], // Sudan-BF 0-2

            // Group F (Ivory Coast, Mozambique, Cameroon, Gabon)
            ['team1'=>'Ivory Coast', 'team2'=>'Mozambique', 'stadium'=>'Grand Stade de Marrakech', 'time'=>'18:30', 'date'=>'24/12/2025', 'stage'=>'Group Stage', 'score'=>'1-0'],
            ['team1'=>'Cameroon', 'team2'=>'Gabon', 'stadium'=>"Grand Stade d'Agadir", 'time'=>'21:00', 'date'=>'24/12/2025', 'stage'=>'Group Stage', 'score'=>'1-0'],
            ['team1'=>'Gabon', 'team2'=>'Mozambique', 'stadium'=>"Grand Stade d'Agadir", 'time'=>'13:30', 'date'=>'28/12/2025', 'stage'=>'Group Stage', 'score'=>'2-3'],
            ['team1'=>'Cameroon', 'team2'=>'Ivory Coast', 'stadium'=>'Grand Stade de Marrakech', 'time'=>'21:00', 'date'=>'28/12/2025', 'stage'=>'Group Stage', 'score'=>'1-1'], // IC-Cam 1-1
            ['team1'=>'Cameroon', 'team2'=>'Mozambique', 'stadium'=>"Grand Stade d'Agadir", 'time'=>'20:30', 'date'=>'31/12/2025', 'stage'=>'Group Stage', 'score'=>'2-1'], // Moz-Cam 1-2
            ['team1'=>'Ivory Coast', 'team2'=>'Gabon', 'stadium'=>'Grand Stade de Marrakech', 'time'=>'20:30', 'date'=>'31/12/2025', 'stage'=>'Group Stage', 'score'=>'3-2'], // Gab-IC 2-3

            // Round of 16
            ['team1'=>'Mali', 'team2'=>'Tunisia', 'stadium'=>'Stade Mohammed V', 'time'=>'20:00', 'date'=>'03/01/2026', 'stage'=>'Round of 16', 'score'=>'1-1', 'penalty_score'=>'3-2'], // Mali won pens
            ['team1'=>'Senegal', 'team2'=>'Sudan', 'stadium'=>'Grand Stade de Tanger', 'time'=>'20:00', 'date'=>'03/01/2026', 'stage'=>'Round of 16', 'score'=>'3-1'],
            ['team1'=>'Egypt', 'team2'=>'Benin', 'stadium'=>"Grand Stade d'Agadir", 'time'=>'20:00', 'date'=>'05/01/2026', 'stage'=>'Round of 16', 'score'=>'3-1'],
            ['team1'=>'Ivory Coast', 'team2'=>'Burkina Faso', 'stadium'=>'Grand Stade de Marrakech', 'time'=>'20:00', 'date'=>'06/01/2026', 'stage'=>'Round of 16', 'score'=>'3-0'],
            ['team1'=>'Algeria', 'team2'=>'DR Congo', 'stadium'=>'Prince Moulay Abdellah', 'time'=>'20:00', 'date'=>'06/01/2026', 'stage'=>'Round of 16', 'score'=>'1-0'],
            ['team1'=>'Nigeria', 'team2'=>'Mozambique', 'stadium'=>'Stade de Fes', 'time'=>'20:00', 'date'=>'05/01/2026', 'stage'=>'Round of 16', 'score'=>'4-0'],
            ['team1'=>'South Africa', 'team2'=>'Cameroon', 'stadium'=>'Prince Moulay Abdellah', 'time'=>'20:00', 'date'=>'04/01/2026', 'stage'=>'Round of 16', 'score'=>'1-2'],
            ['team1'=>'Morocco', 'team2'=>'Tanzania', 'stadium'=>'Prince Moulay Abdellah', 'time'=>'20:00', 'date'=>'04/01/2026', 'stage'=>'Round of 16', 'score'=>'1-0'],

            // Quarter Final
            ['team1'=>'Mali', 'team2'=>'Senegal', 'stadium'=>'Grand Stade de Tanger', 'time'=>'20:00', 'date'=>'09/01/2026', 'stage'=>'Quarter Final', 'score'=>'0-1'],
            ['team1'=>'Egypt', 'team2'=>'Ivory Coast', 'stadium'=>"Grand Stade d'Agadir", 'time'=>'20:00', 'date'=>'10/01/2026', 'stage'=>'Quarter Final', 'score'=>'3-2'],
            ['team1'=>'Algeria', 'team2'=>'Nigeria', 'stadium'=>'Grand Stade de Marrakech', 'time'=>'20:00', 'date'=>'10/01/2026', 'stage'=>'Quarter Final', 'score'=>'0-2'],
            ['team1'=>'Cameroon', 'team2'=>'Morocco', 'stadium'=>'Prince Moulay Abdellah', 'time'=>'20:00', 'date'=>'09/01/2026', 'stage'=>'Quarter Final', 'score'=>'0-2'],

            // Semi Final
            ['team1'=>'Senegal', 'team2'=>'Egypt', 'stadium'=>'Grand Stade de Tanger', 'time'=>'20:00', 'date'=>'14/01/2026', 'stage'=>'Semi Final', 'score'=>'1-0'],
            ['team1'=>'Nigeria', 'team2'=>'Morocco', 'stadium'=>'Prince Moulay Abdellah', 'time'=>'20:00', 'date'=>'14/01/2026', 'stage'=>'Semi Final', 'score'=>'0-0', 'penalty_score'=>'2-4'], // Morocco won pens

            // 3rd Place
            ['team1'=>'Egypt', 'team2'=>'Nigeria', 'stadium'=>'Stade Mohammed V', 'time'=>'20:00', 'date'=>'17/01/2026', 'stage'=>'3rd Place', 'score'=>'0-0', 'penalty_score'=>'2-4'], // Nigeria won pens

            // Final
            ['team1'=>'Senegal', 'team2'=>'Morocco', 'stadium'=>'Prince Moulay Abdellah', 'time'=>'20:00', 'date'=>'18/01/2026', 'stage'=>'Final'], // Upcoming/Unknown score
        ];
    }
}