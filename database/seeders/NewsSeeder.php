<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \DB::table('news')->truncate();

        $news = [
            [
                'title' => 'Morocco Officially Confirmed as Host of AFCON 2025',
                'summary' => 'CAF announces Morocco as the host nation for the 2025 Africa Cup of Nations after extensive preparations.',
                'content' => 'The Confederation of African Football has formally announced Morocco as the host nation for the 2025 Africa Cup of Nations. After months of preparations and inspections, Morocco has been given the green light to host what promises to be one of the most spectacular tournaments in African football history. The tournament will run from January 15 to February 8, 2025, across six host cities with state-of-the-art facilities ready to welcome teams and fans from across the continent.',
                'image_url' => '/news/morocco_host.png',
                'category' => 'Tournament Update',
                'published_at' => \Carbon\Carbon::parse('2024-11-15 10:00:00'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Six Stadiums Announced for AFCON 2025 Matches',
                'summary' => 'Morocco reveals the six stadiums that will host AFCON 2025 matches across the country.',
                'content' => 'The Local Organizing Committee has announced the six stadiums selected to host AFCON 2025 matches: Prince Moulay Abdellah Stadium (Rabat), Stade Mohammed V (Casablanca), Grand Stade de Tanger (Tangier), Stade d\'Agadir (Agadir), Stade de Marrakech (Marrakech), and Complexe Sportif de Fès (Fès). All venues have undergone extensive renovations with capacity increases and modern facilities to meet CAF standards. The opening match will be held at Prince Moulay Abdellah Stadium in Rabat.',
                'image_url' => '/news/stadiums_announcement.png',
                'category' => 'Host City',
                'published_at' => \Carbon\Carbon::parse('2024-11-20 14:30:00'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'AFCON 2025 Ticket Sales Launch with Overwhelming Response',
                'summary' => 'First phase of ticket sales sees unprecedented demand with matches selling out within hours.',
                'content' => 'Ticket sales for AFCON 2025 officially launched today at 10:00 AM local time, with fans from across Africa and beyond flooding online platforms. The opening match and final have already seen significant demand, with over 500,000 ticket requests received in the first three hours. The organizing committee has implemented a phased sales approach to ensure fair distribution. Prices range from $20 for group stage matches to $200 for the final, with special discounts for local residents and students.',
                'image_url' => '/news/ticket_sales.png',
                'category' => 'Ticketing',
                'published_at' => \Carbon\Carbon::parse('2024-12-01 16:45:00'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Morocco Names Preliminary 55-Man Squad for AFCON 2025',
                'summary' => 'Head coach Walid Regragui announces extended squad including European-based stars.',
                'content' => 'Moroccan national team coach Walid Regragui has named a preliminary 55-man squad for AFCON 2025 preparations. The list includes familiar faces like Achraf Hakimi, Hakim Ziyech, and Yassine Bounou, along with several young talents emerging from the domestic league. The squad will be trimmed to 27 players by December 20th. Regragui stated: "We have a mix of experience and youth. Playing at home gives us extra motivation but also pressure. We\'re preparing meticulously."',
                'image_url' => '/news/morocco_squad.png',
                'category' => 'Team News',
                'published_at' => \Carbon\Carbon::parse('2024-12-05 11:20:00'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Egypt Arrives in Marrakech for Pre-Tournament Camp',
                'summary' => 'The Pharaohs begin final preparations in Morocco three weeks before tournament kickoff.',
                'content' => 'Egypt\'s national team has arrived in Marrakech to begin their final preparations for AFCON 2025. Led by captain Mohamed Salah, the team will conduct a two-week training camp at the Mohammed VI Football Academy. Coach Rui Vitória has brought 28 players, with final squad selection expected next week. "Morocco provides excellent facilities and conditions. We\'re here to win our eighth title," said Salah during the team\'s arrival press conference.',
                'image_url' => '/news/egypt_arrival.png',
                'category' => 'Team News',
                'published_at' => \Carbon\Carbon::parse('2024-12-22 09:15:00'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'AFCON 2025 Opening Ceremony: A Celebration of African Unity',
                'summary' => 'Organizers promise spectacular show featuring 1,500 performers and special effects.',
                'content' => 'The opening ceremony for AFCON 2025 promises to be a historic spectacle celebrating African culture, music, and football. Scheduled for January 15th at Prince Moulay Abdellah Stadium, the event will feature performances by top African artists, traditional Moroccan dancers, and a light show using drone technology. Over 1,500 performers will participate in the 45-minute ceremony. The show\'s director, Amina Benkhadra, stated: "We want to showcase Africa\'s diversity and unity through art and performance."',
                'image_url' => '/news/opening_ceremony.png',
                'category' => 'Tournament News',
                'published_at' => \Carbon\Carbon::parse('2024-12-28 13:40:00'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Preview: Morocco vs South Africa - Tournament Opener',
                'summary' => 'Hosts Morocco face South Africa in what promises to be an explosive Group A encounter.',
                'content' => 'The wait is almost over as hosts Morocco kick off their AFCON 2025 campaign against South Africa\'s Bafana Bafana. This Group A opener at Prince Moulay Abdellah Stadium will set the tone for the tournament. Morocco, ranked 12th in the world, will rely on their European-based stars, while South Africa brings tactical discipline under coach Hugo Broos. Key battle: Achraf Hakimi vs Percy Tau. Morocco hasn\'t lost to South Africa in their last four meetings.',
                'image_url' => '/news/match_preview_mar_rsa.png',
                'category' => 'Match Preview',
                'published_at' => \Carbon\Carbon::parse('2025-01-14 18:00:00'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Morocco 3-1 South Africa: Hosts Begin Campaign with Convincing Win',
                'summary' => 'The Atlas Lions dominate South Africa in tournament opener with Hakimi masterclass.',
                'content' => 'Hosts Morocco started their AFCON 2025 campaign with an impressive 3-1 victory over South Africa. Achraf Hakimi opened the scoring with a stunning free-kick in the 24th minute, followed by Youssef En-Nesyri\'s header before halftime. South Africa pulled one back through Percy Tau in the 67th minute, but substitute Abdessamad Ezzalzouli sealed the win in added time. Morocco controlled possession (68%) and created 18 shots, signaling their intent as tournament contenders.',
                'image_url' => '/news/match_report_mar_rsa.png',
                'category' => 'Match Report',
                'published_at' => \Carbon\Carbon::parse('2025-01-15 22:30:00'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Player Spotlight: Victor Osimhen - Nigeria\'s Goal Machine',
                'summary' => 'Napoli striker arrives in Morocco as one of tournament\'s most feared attackers.',
                'content' => 'All eyes are on Victor Osimhen as Nigeria seeks their fourth AFCON title. The reigning African Footballer of the Year arrives in Morocco fresh from another prolific season with Napoli. With 25 goals in 30 matches for club and country this season, Osimhen is the tournament\'s most in-form striker. "I\'m here to help Nigeria win. The Golden Boot would be nice, but the trophy is everything," he told reporters. Nigeria faces Ivory Coast in a crucial Group D match tomorrow.',
                'image_url' => '/news/osimhen_spotlight.png',
                'category' => 'Player Spotlight',
                'published_at' => \Carbon\Carbon::parse('2025-01-18 12:00:00'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Cape Verde Stuns Ghana 2-0 in Group B Shock',
                'summary' => 'The Blue Sharks produce tournament\'s first major upset against four-time champions.',
                'content' => 'Cape Verde pulled off the first major upset of AFCON 2025 with a stunning 2-0 victory over Ghana in Agadir. Goals from Jovane Cabral (38\') and Ryan Mendes (72\') sealed a famous win for the island nation. Ghana, featuring stars like Thomas Partey and Mohammed Kudus, dominated possession but couldn\'t break down Cape Verde\'s organized defense. This result throws Group B wide open and puts Cape Verde in pole position for quarterfinal qualification.',
                'image_url' => '/news/cape_verde_win.png',
                'category' => 'Match Report',
                'published_at' => \Carbon\Carbon::parse('2025-01-19 20:15:00'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Quarterfinal Preview: Morocco vs Senegal - Clash of Titans',
                'summary' => 'Hosts face defending champions in what promises to be the match of the tournament.',
                'content' => 'The stage is set for a blockbuster quarterfinal between hosts Morocco and defending champions Senegal. Both teams have been impressive, with Morocco winning all four matches and Senegal conceding just one goal. Key matchup: Kalidou Koulibaly vs Youssef En-Nesyri. Senegal coach Aliou Cissé said: "We respect Morocco, but we\'re champions and we intend to keep the title." The winner will face either Nigeria or Ivory Coast in the semifinals.',
                'image_url' => '/news/qf_preview_mar_sen.png',
                'category' => 'Match Preview',
                'published_at' => \Carbon\Carbon::parse('2025-01-28 10:30:00'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Morocco vs Nigeria: AFCON 2025 Final Preview',
                'summary' => 'Hosts Morocco face Nigeria in what promises to be an epic final showdown in Rabat.',
                'content' => 'The Prince Moulay Abdellah Stadium in Rabat will host the AFCON 2025 final between hosts Morocco and Nigeria. Morocco seeks their second title (first since 1976) on home soil, while Nigeria aims for their fourth championship. Both teams have been the tournament\'s best, with Morocco\'s solid defense (2 goals conceded) facing Nigeria\'s potent attack (11 goals). Key battle: William Troost-Ekong vs Youssef En-Nesyri. Over 65,000 fans expected with millions watching worldwide.',
                'image_url' => '/news/final_preview_mar_nga.png',
                'category' => 'Match Preview',
                'published_at' => \Carbon\Carbon::parse('2025-02-07 09:00:00'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Morocco Crowned AFCON 2025 Champions After Dramatic Final',
                'summary' => 'The Atlas Lions defeat Nigeria 2-1 to claim their second Africa Cup of Nations title.',
                'content' => 'Morocco has been crowned champions of Africa after a thrilling 2-1 victory over Nigeria in the AFCON 2025 final. Achraf Hakimi\'s 87th-minute winner sent the Rabat stadium into delirium, completing Morocco\'s fairytale run on home soil. Youssef En-Nesyri had opened the scoring in the 54th minute before Victor Osimhen equalized in the 72nd. Morocco becomes the first host nation to win since Egypt in 2006. Hakimi was named Player of the Tournament.',
                'image_url' => '/news/morocco_champions.png',
                'category' => 'Tournament News',
                'published_at' => \Carbon\Carbon::parse('2025-02-08 23:45:00'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        \DB::table('news')->insert($news);
    }
}
