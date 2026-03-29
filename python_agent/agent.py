from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
import os
import random
import csv
from datetime import datetime
from fastapi.middleware.cors import CORSMiddleware
from collections import defaultdict
import glob

app = FastAPI()

# ✅ CORS CONFIG
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# --------------------------
# 1. METADATA CONSTANTS
# --------------------------

CITY_METADATA = {
    "Rabat": {
        "image_url": "/images/cities/rabat_hero.jpg",
        "description": "The Royal Capital, known for its historic landmarks and administrative importance."
    },
    "Casablanca": {
        "image_url": "/images/cities/casablanca_hero.jpg",
        "description": "The economic hub and home to the majestic Hassan II Mosque."
    },
    "Marrakech": {
        "image_url": "/images/cities/marrakech_hero.jpg",
        "description": "The Red City, famous for its vibrant souks, palaces, and gardens."
    },
    "Agadir": {
        "image_url": "/images/cities/agadir_hero.jpg",
        "description": "A major city on the shore of the Atlantic Ocean, known for its beaches."
    },
    "Fes": {
        "image_url": "/images/cities/fes_hero.jpg",
        "description": "The cultural capital, home to the world's oldest university and a labyrinthine medina."
    },
    "Tanger": {
        "image_url": "/images/cities/tangier_hero.jpg",
        "description": "The gateway between Africa and Europe, offering a unique blend of cultures."
    },
    "Tangier": { # Handle potential variation
        "image_url": "/images/cities/tangier_hero.jpg",
        "description": "The gateway between Africa and Europe, offering a unique blend of cultures."
    },
    "TBD Location": {
        "image_url": "https://example.com/images/morocco-map.jpg",
        "description": "Location to be determined based on tournament progression."
    }
}

STADIUM_METADATA = {
    "Prince Moulay Abdellah": {
        "capacity": 53000,
        "image_url": "https://example.com/images/stadium-rabat.jpg"
    },
    "Stade Mohammed V": {
        "capacity": 67000,
        "image_url": "https://example.com/images/stadium-casablanca.jpg"
    },
    "Grand Stade de Marrakech": {
        "capacity": 45240,
        "image_url": "https://example.com/images/stadium-marrakech.jpg"
    },
    "Grand Stade d'Agadir": {
        "capacity": 45480,
        "image_url": "https://example.com/images/stadium-agadir.jpg"
    },
    "Stade de Fes": {
        "capacity": 45000,
        "image_url": "https://example.com/images/stadium-fes.jpg"
    },
    "Grand Stade de Tanger": {
        "capacity": 65000,
        "image_url": "https://example.com/images/stadium-tangier.jpg"
    },
    "Ibn Batouta Stadium": { # Alias for Tanger
        "capacity": 65000,
        "image_url": "https://example.com/images/stadium-tangier.jpg"
    },
    "TBD Stadium": {
        "capacity": 0,
        "image_url": "https://example.com/images/stadium-generic.jpg"
    },
    "Stade TBD": {
        "capacity": 0,
        "image_url": "https://example.com/images/stadium-generic.jpg"
    }
}

MUST_VISIT_PLACES = {
    "Rabat": [
        {"name": "Hassan Tower", "category": "History", "description": "Minaret of an incomplete mosque.", "image_url": "/images/places/rabat_hassan_tower.jpg"},
        {"name": "Kasbah of the Udayas", "category": "Culture", "description": "Blue and white ancient fortress.", "image_url": "/images/places/rabat_kasbah_udayas.jpg"}
    ],
    "Casablanca": [
        {"name": "Hassan II Mosque", "category": "Religion", "description": "A monumental mosque on the ocean.", "image_url": "/images/places/casablanca_hassan_ii_mosque.jpg"},
        {"name": "The Corniche", "category": "Leisure", "description": "Beachfront promenade with cafes and clubs.", "image_url": "/images/places/casablanca_corniche.jpg"}
    ],
    "Marrakech": [
        {"name": "Jemaa el-Fnaa", "category": "Culture", "description": "Famous square with storytellers and musicians.", "image_url": "/images/places/marrakech_jemaa_el_fnaa.jpg"},
        {"name": "Majorelle Garden", "category": "Nature", "description": "Botanical garden created by Jacques Majorelle.", "image_url": "/images/places/marrakech_majorelle_garden.jpg"}
    ],
    "Agadir": [
        {"name": "Agadir Oufella", "category": "History", "description": "Ruins of the old kasbah with panoramic views.", "image_url": "/images/places/agadir_oufella.jpg"},
        {"name": "Souk El Had", "category": "Shopping", "description": "One of the largest markets in Morocco.", "image_url": "/images/places/agadir_souk_el_had.jpg"}
    ],
    "Fes": [
        {"name": "Al Quaraouiyine", "category": "History", "description": "Oldest existing, continually operating educational institution.", "image_url": "/images/places/fes_al_quaraouiyine.jpg"},
        {"name": "Chouara Tannery", "category": "Culture", "description": "Iconic tanneries operating since medieval times.", "image_url": "/images/places/fes_chouara_tannery.jpg"}
    ],
    "Tanger": [
        {"name": "Hercules Caves", "category": "Nature", "description": "Mythical caves with a window to the sea.", "image_url": "/images/places/tangier_hercules_caves.jpg"},
        {"name": "Cap Spartel", "category": "Landmark", "description": "Where the Atlantic meets the Mediterranean.", "image_url": "/images/places/tangier_cap_spartel.jpg"}
    ],
    "Tangier": [
        {"name": "Hercules Caves", "category": "Nature", "description": "Mythical caves with a window to the sea.", "image_url": "/images/places/tangier_hercules_caves.jpg"},
        {"name": "Cap Spartel", "category": "Landmark", "description": "Where the Atlantic meets the Mediterranean.", "image_url": "/images/places/tangier_cap_spartel.jpg"}
    ],
    "TBD Location": []
}

# --------------------------
# 2. DATA LOADING (NO PANDAS)
# --------------------------

BASE_DIR = os.path.dirname(os.path.abspath(__file__))

fixtures_data = []
city_costs_data = {}
team_rankings = {}
team_history_scores = {}

def read_csv_dict(path, delimiter=','):
    data = []
    if not os.path.exists(path):
        return data
    with open(path, mode='r', encoding='utf-8-sig') as f:
        reader = csv.DictReader(f, delimiter=delimiter)
        for row in reader:
            data.append(row)
    return data

# Load Fixtures
try:
    fixtures_path = os.path.join(BASE_DIR, "CAN2025_FULL_FIXTURES.csv")
    fixtures_raw = read_csv_dict(fixtures_path, delimiter=';')
    
    for row in fixtures_raw:
        # Match, Stadium, Time, Date, Stage, Group, City
        match_str = row.get('Match', '')
        if ' vs ' in match_str:
            team1, team2 = match_str.split(' vs ')
        else:
            team1, team2 = match_str, ''
            
        fixtures_data.append({
            'match': match_str,
            'team_1': team1.strip(),
            'team_2': team2.strip(),
            'stadium': row.get('Stadium', ''),
            'time': row.get('Time', ''),
            'date': row.get('Date', ''),
            'stage': row.get('Stage', ''),
            'city': row.get('City', '').strip(),
            'city_norm': row.get('City', '').strip().title()
        })
except Exception as e:
    print(f"Error loading fixtures: {e}")

# Load Hotels & Calculate Costs
try:
    hotels_path = os.path.join(BASE_DIR, "file1.csv")
    hotels_raw = read_csv_dict(hotels_path, delimiter=';')
    
    # helper to grouping
    grouped_by_city = defaultdict(list)
    for h in hotels_raw:
        city = h.get('city', '').strip().title()
        try:
            stars = int(h.get('stars', 0))
            price = float(h.get('price_usd_per_night', 0))
            grouped_by_city[city].append({'stars': stars, 'price': price})
        except ValueError:
            continue
            
    # Calculate avgs
    global_prices = {'budget': [], 'mid': [], 'luxury': []}
    
    for city, hotels in grouped_by_city.items():
        budget = [h['price'] for h in hotels if h['stars'] <= 3]
        mid = [h['price'] for h in hotels if h['stars'] == 4]
        luxury = [h['price'] for h in hotels if h['stars'] >= 5]
        
        city_costs_data[city] = {
            'daily_budget_usd': sum(budget)/len(budget) if budget else None,
            'daily_mid_usd': sum(mid)/len(mid) if mid else None,
            'daily_luxury_usd': sum(luxury)/len(luxury) if luxury else None
        }
        
        global_prices['budget'].extend(budget)
        global_prices['mid'].extend(mid)
        global_prices['luxury'].extend(luxury)
        
    global_avgs = {
        'daily_budget_usd': sum(global_prices['budget'])/len(global_prices['budget']) if global_prices['budget'] else 100.0,
        'daily_mid_usd': sum(global_prices['mid'])/len(global_prices['mid']) if global_prices['mid'] else 150.0,
        'daily_luxury_usd': sum(global_prices['luxury'])/len(global_prices['luxury']) if global_prices['luxury'] else 300.0
    }

except Exception as e:
    print(f"Error loading hotels: {e}")
    global_avgs = {'daily_budget_usd': 100.0, 'daily_mid_usd': 150.0, 'daily_luxury_usd': 300.0}


# Load Rankings
try:
    rankings_path = os.path.join(BASE_DIR, "afcon_2025_fifa_rankings.csv")
    rankings_raw = read_csv_dict(rankings_path, delimiter=',')
    for row in rankings_raw:
        team = row.get('Team', '').strip().title()
        try:
            rank = int(row.get('FIFA_Ranking_2025', 100))
            team_rankings[team] = rank
        except:
            pass
except Exception as e:
    print(f"Error loading rankings: {e}")

# Load History
try:
    history_path = os.path.join(BASE_DIR, "afcon_last_10_editions_team_status.csv")
    history_raw = read_csv_dict(history_path, delimiter=';')
    
    POINTS = {
        "Champions": 10, "Runners-up": 7, "Third Place": 5, "Fourth Place": 5,
        "Semi-Finals": 5, "Quarter-finals": 3, "R16": 1, "Group Stage": 0, "DNP": 0
    }
    
    for row in history_raw:
        team = row.get('Team', '').strip().title()
        score = 0
        # Iterate over year columns. We assume keys that are 4 digits are years
        for k, v in row.items():
            if k.isdigit() and len(k) == 4:
                score += POINTS.get(v.strip(), 0)
        team_history_scores[team] = score
        
except Exception as e:
    print(f"Error loading history: {e}")


# --------------------------
# 3. PREDICTION LOGIC
# --------------------------

def simulate_prediction(team_name):
    team_name = team_name.title()
    rank = team_rankings.get(team_name, 100)
    ranking_score = max(0, 150 - rank) / 1.5 
    
    raw_history = team_history_scores.get(team_name, 0)
    history_score = min(100, raw_history * 1.5) 
    
    power_score = (ranking_score * 0.5) + (history_score * 0.5)
    
    if power_score >= 60:
        stages = ["Round of 16", "Quarter-Finals", "Semi-Finals", "Final", "Winner"]
        weights = [0.05, 0.15, 0.3, 0.3, 0.2]
    elif power_score >= 30:
        stages = ["Group Stage", "Round of 16", "Quarter-Finals", "Semi-Finals"]
        weights = [0.1, 0.4, 0.4, 0.1]
    else:
        stages = ["Group Stage", "Round of 16", "Quarter-Finals"]
        weights = [0.7, 0.25, 0.05]
        
    rng = random.Random(team_name)
    predicted_stage = rng.choices(stages, weights=weights, k=1)[0]
    
    if power_score >= 70: confidence = "High"
    elif power_score >= 40: confidence = "Medium"
    else: confidence = "Low"
        
    return predicted_stage, confidence

class PlanRequest(BaseModel):
    team: str
    budget_tier: str  # 'budget_daily', 'mid_daily', or 'luxury_daily'

@app.post("/generate-plan")
async def generate_plan(request: PlanRequest):
    team = request.team.title()
    
    # Parse budget tier
    if 'budget' in request.budget_tier: budget_tier_key = 'budget'
    elif 'mid' in request.budget_tier: budget_tier_key = 'mid'
    elif 'luxury' in request.budget_tier: budget_tier_key = 'luxury'
    else: budget_tier_key = 'budget' # fallback
    
    cost_key = f"daily_{budget_tier_key}_usd"

    # Find matches for team
    team_matches_found = [
        m for m in fixtures_data 
        if m['team_1'] == team or m['team_2'] == team
    ]
    
    if not team_matches_found:
        raise HTTPException(status_code=404, detail="Team not found in schedule.")

    itinerary = []
    
    total_breakdown = {
        "accommodation": 0, "food": 0, "transport": 0, "tickets": 0, "total": 0
    }
    
    TIER_ESTIMATES = {
        "budget": {"food": 20, "transport": 10},
        "mid": {"food": 50, "transport": 30},
        "luxury": {"food": 150, "transport": 100}
    }
    estimates = TIER_ESTIMATES.get(budget_tier_key, TIER_ESTIMATES['budget'])
    TICKET_COST = 50 

    prediction, confidence = simulate_prediction(team)
    
    step_counter = 1
    all_dates = []

    # GROUP STAGE
    for match in team_matches_found:
        days_per_match = 3
        
        city = match['city_norm']
        
        # Get city cost or global avg
        city_cost_info = city_costs_data.get(city, {})
        daily_rate = city_cost_info.get(cost_key)
        if daily_rate is None:
            daily_rate = global_avgs.get(cost_key, 100.0)
            
        stay_cost = days_per_match * daily_rate
        food_cost = days_per_match * estimates['food']
        transport_cost = days_per_match * estimates['transport']
        ticket_cost = TICKET_COST
        
        total_breakdown['accommodation'] += stay_cost
        total_breakdown['food'] += food_cost
        total_breakdown['transport'] += transport_cost
        total_breakdown['tickets'] += ticket_cost
        
        total_leg_cost = stay_cost + food_cost + transport_cost + ticket_cost
        
        display_city = "Tangier" if city == "Tanger" else city
        opponent = match['team_2'] if match['team_1'] == team else match['team_1']
        
        all_dates.append(match['date'])

        itinerary.append({
            "step_order": step_counter,
            "date": match['date'],
            "city": display_city,
            "city_metadata": CITY_METADATA.get(display_city, CITY_METADATA.get(match['city'], {})),
            "match": {
                "opponent": opponent,
                "stage": "Group Stage",
                "time": match['time'],
                "is_predicted": False
            },
            "stadium": {
                "name": match['stadium'],
                "capacity": STADIUM_METADATA.get(match['stadium'], {}).get("capacity", "N/A"),
                "image_url": STADIUM_METADATA.get(match['stadium'], {}).get("image_url", "")
            },
            "estimated_cost": total_leg_cost,
            "costs": {
                "breakdown": {
                    "hotel": stay_cost,
                    "transport": transport_cost,
                    "food": food_cost,
                    "tickets": ticket_cost,
                    "exploration": 50
                },
                "total": total_leg_cost
            },
            "must_visit": MUST_VISIT_PLACES.get(display_city, MUST_VISIT_PLACES.get(match['city'], []))
        })
        step_counter += 1

    # SIMULATE KNOCKOUT
    STAGES_ORDER = ["Group Stage", "Round of 16", "Quarter-Finals", "Semi-Finals", "Final", "Winner"]
    
    try:
        current_stage_index = STAGES_ORDER.index("Group Stage")
        predicted_index = STAGES_ORDER.index(prediction) if prediction in STAGES_ORDER else 0
        target_index = predicted_index if prediction != "Winner" else STAGES_ORDER.index("Final")
        
        if target_index > current_stage_index:
            avg_daily_rate = global_avgs.get(cost_key, 100.0)
            
            STAGE_DATES = {
                "Round of 16": "03/01/2026",
                "Quarter-Finals": "09/01/2026",
                "Semi-Finals": "14/01/2026",
                "Final": "18/01/2026"
            }
            
            for i in range(current_stage_index + 1, target_index + 1):
                stage_name = STAGES_ORDER[i]
                if stage_name == "Winner": continue
                    
                days_per_match = 3
                
                stay_cost = days_per_match * avg_daily_rate
                food_cost = days_per_match * estimates['food']
                transport_cost = days_per_match * estimates['transport']
                ticket_cost = TICKET_COST * 2 if stage_name in ["Semi-Finals", "Final"] else TICKET_COST
                
                total_breakdown['accommodation'] += stay_cost
                total_breakdown['food'] += food_cost
                total_breakdown['transport'] += transport_cost
                total_breakdown['tickets'] += ticket_cost
                
                total_leg_cost = stay_cost + food_cost + transport_cost + ticket_cost
                
                city = "Rabat" if stage_name == "Final" else "TBD Location"
                stadium = "Prince Moulay Abdellah" if stage_name == "Final" else "TBD Stadium"
                
                match_date = STAGE_DATES.get(stage_name, "TBD")
                all_dates.append(match_date)
                
                itinerary.append({
                    "step_order": step_counter,
                    "date": match_date,
                    "city": city,
                    "city_metadata": CITY_METADATA.get(city, {}),
                    "match": {
                        "opponent": "TBD (Opponent)",
                        "stage": stage_name,
                        "time": "TBD GMT+1",
                        "is_predicted": True
                    },
                    "stadium": {
                        "name": stadium,
                        "capacity": STADIUM_METADATA.get(stadium, {}).get("capacity", "N/A"),
                        "image_url": STADIUM_METADATA.get(stadium, {}).get("image_url", "")
                    },
                    "estimated_cost": total_leg_cost,
                    "costs": {
                        "breakdown": {
                            "hotel": stay_cost,
                            "transport": transport_cost,
                            "food": food_cost,
                            "tickets": ticket_cost,
                            "exploration": 50
                        },
                        "total": total_leg_cost
                    },
                    "must_visit": MUST_VISIT_PLACES.get(city, [])
                })
                step_counter += 1
                
    except ValueError:
        pass

    total_breakdown['total'] = sum(total_breakdown.values())

    # Duration
    try:
        sorted_dates = sorted([d for d in all_dates if d != "TBD"], key=lambda x: datetime.strptime(x, "%d/%m/%Y"))
        if sorted_dates:
            start_date = datetime.strptime(sorted_dates[0], "%d/%m/%Y")
            end_date = datetime.strptime(sorted_dates[-1], "%d/%m/%Y")
            duration_days = (end_date - start_date).days + 1
            duration_str = f"{duration_days} days"
        else:
            duration_str = "Unknown"
    except Exception:
        duration_str = "Unknown"

    return {
        "team": team,
        "prediction": prediction,
        "video_url": "https://example.com/video.mp4",
        "budget_tier": budget_tier_key,
        "currency": "USD",
        "summary": {
            "total_duration": duration_str,
            "total_budget": round(total_breakdown['total'], 2),
            "confidence_score": confidence
        },
        "itinerary": itinerary
    }

if __name__ == "__main__":
    import argparse
    import json
    import asyncio
    import sys
    import uvicorn

    parser = argparse.ArgumentParser(description='AFCON Journey Planner Agent')
    parser.add_argument('--team', type=str, help='Team name')
    parser.add_argument('--budget', type=str, help='Budget tier (budget, mid, luxury)')
    
    args, unknown = parser.parse_known_args()

    if args.team and args.budget:
        try:
            req = PlanRequest(team=args.team, budget_tier=args.budget)
            result = asyncio.run(generate_plan(req))
            print(json.dumps(result))
        except Exception as e:
            # Print error as JSON
            print(json.dumps({"error": str(e)}))
            sys.exit(1)
    else:
        # Check if port 8001 is available or just let it fail/restart
        uvicorn.run(app, host="127.0.0.1", port=8001)