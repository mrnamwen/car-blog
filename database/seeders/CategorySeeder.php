<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Car Reviews', 'slug' => 'car-reviews', 'description' => 'Comprehensive reviews of the latest cars on the market, from sedans and hatchbacks to SUVs and sports cars.', 'meta_title' => 'Expert Car Reviews | AutoPulse', 'meta_description' => 'Read detailed, unbiased car reviews covering performance, comfort, technology, and value for money.'],
            ['name' => 'Electric Vehicles', 'slug' => 'electric-vehicles', 'description' => 'Everything about electric cars: reviews, charging infrastructure, battery technology, and the future of EVs.', 'meta_title' => 'Electric Vehicle News & Reviews | AutoPulse', 'meta_description' => 'Stay current with EV reviews, charging guides, battery tech breakthroughs, and the electric vehicle revolution.'],
            ['name' => 'Maintenance & Tips', 'slug' => 'maintenance-tips', 'description' => 'Practical car maintenance advice, DIY guides, and expert tips to keep your vehicle running smoothly.', 'meta_title' => 'Car Maintenance Guides & Tips | AutoPulse', 'meta_description' => 'Expert car maintenance tips, DIY repair guides, and seasonal care advice to extend your vehicle\'s life.'],
            ['name' => 'Automotive Technology', 'slug' => 'automotive-technology', 'description' => 'The latest in automotive technology including ADAS, infotainment systems, autonomous driving, and connected cars.', 'meta_title' => 'Automotive Technology & Innovation | AutoPulse', 'meta_description' => 'Explore cutting-edge automotive technology: self-driving cars, ADAS, infotainment, and connected vehicle features.'],
            ['name' => 'Classic Cars', 'slug' => 'classic-cars', 'description' => 'Celebrating automotive heritage with stories about classic cars, restoration projects, and vintage motoring.', 'meta_title' => 'Classic Cars & Automotive Heritage | AutoPulse', 'meta_description' => 'Discover classic car stories, restoration guides, and the history behind the most iconic automobiles ever made.'],
            ['name' => 'Buying Guides', 'slug' => 'buying-guides', 'description' => 'Expert advice on buying new and used cars, financing options, and getting the best deal on your next vehicle.', 'meta_title' => 'Car Buying Guides & Advice | AutoPulse', 'meta_description' => 'Navigate car buying with confidence using our expert guides on new and used cars, financing, and negotiation.'],
            ['name' => 'Motorsport', 'slug' => 'motorsport', 'description' => 'Coverage of Formula 1, NASCAR, rally racing, endurance racing, and grassroots motorsport events.', 'meta_title' => 'Motorsport News & Analysis | AutoPulse', 'meta_description' => 'Follow F1, NASCAR, WRC, and endurance racing with expert analysis, race recaps, and driver profiles.'],
            ['name' => 'Industry News', 'slug' => 'industry-news', 'description' => 'Breaking news from the automotive industry including manufacturer announcements, market trends, and regulations.', 'meta_title' => 'Automotive Industry News | AutoPulse', 'meta_description' => 'Stay informed with the latest automotive industry news, manufacturer updates, and market analysis.'],
            ['name' => 'SUVs & Trucks', 'slug' => 'suvs-trucks', 'description' => 'In-depth coverage of SUVs, crossovers, pickup trucks, and off-road vehicles for every lifestyle.', 'meta_title' => 'SUV & Truck Reviews and Guides | AutoPulse', 'meta_description' => 'Find your perfect SUV or truck with our detailed reviews, comparison tests, and off-road capability guides.'],
            ['name' => 'Luxury & Performance', 'slug' => 'luxury-performance', 'description' => 'The world of luxury automobiles and high-performance sports cars from brands like Ferrari, Porsche, and Bentley.', 'meta_title' => 'Luxury Cars & Performance Vehicles | AutoPulse', 'meta_description' => 'Explore the finest luxury cars and high-performance vehicles from Ferrari, Porsche, Mercedes-AMG, and more.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
