<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index()
    {
        $games = \App\Models\Game::with(['team1', 'team2', 'stadium.city'])
            ->orderBy('match_date')
            ->get();
        // Group by Date
        $grouped = $games->groupBy(function ($game) {
            return $game->match_date ? $game->match_date->format('Y-m-d') : 'TBD';
        });

        $response = [];

        foreach ($grouped as $dateStr => $dayMatches) {
            $matchesForDay = [];
            foreach ($dayMatches as $match) {
                // Score Parsing
                $scoreHome = 0;
                $scoreAway = 0;
                if (!empty($match->score) && strpos($match->score, '-') !== false) {
                    $parts = explode('-', $match->score);
                    $scoreHome = (int) trim($parts[0]);
                    $scoreAway = (int) trim($parts[1]);
                }

                $penaltiesHome = null;
                $penaltiesAway = null;
                if (!empty($match->penalty_score) && strpos($match->penalty_score, '-') !== false) {
                    $pParts = explode('-', $match->penalty_score);
                    $penaltiesHome = (int) trim($pParts[0]);
                    $penaltiesAway = (int) trim($pParts[1]);
                }

                // Status Logic (Prioritize DB status if not default)
                $dbStatus = $match->status ?? 'scheduled';
                if ($dbStatus !== 'scheduled') {
                    $status = strtoupper($dbStatus); // e.g. 'FT', 'LIVE'
                } else {
                    // Fallback to inferred
                    $isPast = $match->match_date && $match->match_date->isPast();
                    $status = $isPast ? 'FT' : 'UPCOMING';
                    if ($match->match_date && $match->match_date->isToday()) {
                        $status = 'LIVE';
                    }
                }

                // Format Time
                $time = $match->match_date ? $match->match_date->format('H:i') : 'TBD';

                $matchesForDay[] = [
                    'id' => $match->id,
                    'group' => $match->team1->group_name ? 'Group ' . $match->team1->group_name : $match->stage,
                    'stage' => $match->stage ?? 'Group Stage',
                    'venue' => $match->stadium ? $match->stadium->name : 'TBD',
                    'home_team' => $match->team1->name ?? 'TBD',
                    'home_flag' => $match->team1->flag_url ?? '',
                    'home_abbr' => strtoupper(substr($match->team1->name ?? 'TBD', 0, 3)),
                    'away_team' => $match->team2->name ?? 'TBD',
                    'away_flag' => $match->team2->flag_url ?? '',
                    'away_abbr' => strtoupper(substr($match->team2->name ?? 'TBD', 0, 3)),
                    'score_home' => $scoreHome,
                    'score_away' => $scoreAway,
                    'penalties_home' => $penaltiesHome,
                    'penalties_away' => $penaltiesAway,
                    'status' => $status,
                    'time' => $time,
                ];
            }

            $response[] = [
                'date' => $dateStr, // Keep ISO for JS parsing
                'is_today' => $dateStr === now()->format('Y-m-d'),
                'matches' => $matchesForDay
            ];
        }
        return view('calendar', ['matches' => $response]);
    }
}
