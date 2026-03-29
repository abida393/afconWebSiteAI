<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $teams = [
            // Group A
            ['name' => 'Morocco', 'fifa_rank' => 13, 'group_name' => 'A', 'flag_url' => '/images/national_teams_flags/morocco.png'],
            ['name' => 'Comoros', 'fifa_rank' => 119, 'group_name' => 'A', 'flag_url' => '/images/national_teams_flags/comoros.png'],
            ['name' => 'Mali', 'fifa_rank' => 51, 'group_name' => 'A', 'flag_url' => '/images/national_teams_flags/mali.png'],
            ['name' => 'Zambia', 'fifa_rank' => 84, 'group_name' => 'A', 'flag_url' => '/images/national_teams_flags/zambia.png'],
            
            // Group B
            ['name' => 'Egypt', 'fifa_rank' => 33, 'group_name' => 'B', 'flag_url' => '/images/national_teams_flags/egypt.png'],
            ['name' => 'Zimbabwe', 'fifa_rank' => 124, 'group_name' => 'B', 'flag_url' => '/images/national_teams_flags/zimbabwe.png'],
            ['name' => 'South Africa', 'fifa_rank' => 66, 'group_name' => 'B', 'flag_url' => '/images/national_teams_flags/southafrica.png'],
            ['name' => 'Angola', 'fifa_rank' => 117, 'group_name' => 'B', 'flag_url' => '/images/national_teams_flags/angola.png'],

            // Group C
            ['name' => 'Nigeria', 'fifa_rank' => 42, 'group_name' => 'C', 'flag_url' => '/images/national_teams_flags/nigeria.png'],
            ['name' => 'Tanzania', 'fifa_rank' => 121, 'group_name' => 'C', 'flag_url' => '/images/national_teams_flags/tanzania.png'],
            ['name' => 'Tunisia', 'fifa_rank' => 28, 'group_name' => 'C', 'flag_url' => '/images/national_teams_flags/tunisia.png'],
            ['name' => 'Uganda', 'fifa_rank' => 92, 'group_name' => 'C', 'flag_url' => '/images/national_teams_flags/uganda.png'],

            // Group D
            ['name' => 'DR Congo', 'fifa_rank' => 67, 'group_name' => 'D', 'flag_url' => '/images/national_teams_flags/drcongo.png'],
            ['name' => 'Benin', 'fifa_rank' => 97, 'group_name' => 'D', 'flag_url' => '/images/national_teams_flags/benin.png'],
            ['name' => 'Senegal', 'fifa_rank' => 20, 'group_name' => 'D', 'flag_url' => '/images/national_teams_flags/senegal.png'],
            ['name' => 'Botswana', 'fifa_rank' => 145, 'group_name' => 'D', 'flag_url' => '/images/national_teams_flags/botswana.png'],
             
            // Group E
            ['name' => 'Burkina Faso', 'fifa_rank' => 57, 'group_name' => 'E', 'flag_url' => '/images/national_teams_flags/burkinafaso.png'],
            ['name' => 'Equatorial Guinea', 'fifa_rank' => 88, 'group_name' => 'E', 'flag_url' => '/images/national_teams_flags/equatorialguinea.png'],
            ['name' => 'Algeria', 'fifa_rank' => 30, 'group_name' => 'E', 'flag_url' => '/images/national_teams_flags/algeria.png'],
            ['name' => 'Sudan', 'fifa_rank' => 128, 'group_name' => 'E', 'flag_url' => '/images/national_teams_flags/sudan.png'],

            // Group F
            ['name' => 'Ivory Coast', 'fifa_rank' => 49, 'group_name' => 'F', 'flag_url' => '/images/national_teams_flags/ivorycoast.png'],
            ['name' => 'Mozambique', 'fifa_rank' => 111, 'group_name' => 'F', 'flag_url' => '/images/national_teams_flags/mozambique.png'],
            ['name' => 'Cameroon', 'fifa_rank' => 46, 'group_name' => 'F', 'flag_url' => '/images/national_teams_flags/cameroon.png'],
            ['name' => 'Gabon', 'fifa_rank' => 82, 'group_name' => 'F', 'flag_url' => '/images/national_teams_flags/gabon.png'],
        ];

        foreach ($teams as $team) {
            Team::updateOrCreate(['name' => $team['name']], $team);
        }
    }
}
