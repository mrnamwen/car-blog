<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

#[Signature('blog:generate {--resume : Resume from where generation left off} {--start=1 : Start from article number} {--count=100 : Number of articles to generate}')]
#[Description('Generate 100 real car blog articles using OpenRouter API')]
class GenerateBlogContent extends Command
{
    private array $categories = [
        [
            'name' => 'Car Reviews',
            'slug' => 'car-reviews',
            'description' => 'Comprehensive reviews of the latest cars on the market, from sedans and hatchbacks to SUVs and sports cars.',
            'meta_title' => 'Expert Car Reviews | AutoPulse',
            'meta_description' => 'Read detailed, unbiased car reviews covering performance, comfort, technology, and value for money.',
        ],
        [
            'name' => 'Electric Vehicles',
            'slug' => 'electric-vehicles',
            'description' => 'Everything about electric cars: reviews, charging infrastructure, battery technology, and the future of EVs.',
            'meta_title' => 'Electric Vehicle News & Reviews | AutoPulse',
            'meta_description' => 'Stay current with EV reviews, charging guides, battery tech breakthroughs, and the electric vehicle revolution.',
        ],
        [
            'name' => 'Maintenance & Tips',
            'slug' => 'maintenance-tips',
            'description' => 'Practical car maintenance advice, DIY guides, and expert tips to keep your vehicle running smoothly.',
            'meta_title' => 'Car Maintenance Guides & Tips | AutoPulse',
            'meta_description' => 'Expert car maintenance tips, DIY repair guides, and seasonal care advice to extend your vehicle\'s life.',
        ],
        [
            'name' => 'Automotive Technology',
            'slug' => 'automotive-technology',
            'description' => 'The latest in automotive technology including ADAS, infotainment systems, autonomous driving, and connected cars.',
            'meta_title' => 'Automotive Technology & Innovation | AutoPulse',
            'meta_description' => 'Explore cutting-edge automotive technology: self-driving cars, ADAS, infotainment, and connected vehicle features.',
        ],
        [
            'name' => 'Classic Cars',
            'slug' => 'classic-cars',
            'description' => 'Celebrating automotive heritage with stories about classic cars, restoration projects, and vintage motoring.',
            'meta_title' => 'Classic Cars & Automotive Heritage | AutoPulse',
            'meta_description' => 'Discover classic car stories, restoration guides, and the history behind the most iconic automobiles ever made.',
        ],
        [
            'name' => 'Buying Guides',
            'slug' => 'buying-guides',
            'description' => 'Expert advice on buying new and used cars, financing options, and getting the best deal on your next vehicle.',
            'meta_title' => 'Car Buying Guides & Advice | AutoPulse',
            'meta_description' => 'Navigate car buying with confidence using our expert guides on new and used cars, financing, and negotiation.',
        ],
        [
            'name' => 'Motorsport',
            'slug' => 'motorsport',
            'description' => 'Coverage of Formula 1, NASCAR, rally racing, endurance racing, and grassroots motorsport events.',
            'meta_title' => 'Motorsport News & Analysis | AutoPulse',
            'meta_description' => 'Follow F1, NASCAR, WRC, and endurance racing with expert analysis, race recaps, and driver profiles.',
        ],
        [
            'name' => 'Industry News',
            'slug' => 'industry-news',
            'description' => 'Breaking news from the automotive industry including manufacturer announcements, market trends, and regulations.',
            'meta_title' => 'Automotive Industry News | AutoPulse',
            'meta_description' => 'Stay informed with the latest automotive industry news, manufacturer updates, and market analysis.',
        ],
        [
            'name' => 'SUVs & Trucks',
            'slug' => 'suvs-trucks',
            'description' => 'In-depth coverage of SUVs, crossovers, pickup trucks, and off-road vehicles for every lifestyle.',
            'meta_title' => 'SUV & Truck Reviews and Guides | AutoPulse',
            'meta_description' => 'Find your perfect SUV or truck with our detailed reviews, comparison tests, and off-road capability guides.',
        ],
        [
            'name' => 'Luxury & Performance',
            'slug' => 'luxury-performance',
            'description' => 'The world of luxury automobiles and high-performance sports cars from brands like Ferrari, Porsche, and Bentley.',
            'meta_title' => 'Luxury Cars & Performance Vehicles | AutoPulse',
            'meta_description' => 'Explore the finest luxury cars and high-performance vehicles from Ferrari, Porsche, Mercedes-AMG, and more.',
        ],
    ];

    private array $articles = [
        // Car Reviews (10 articles)
        ['car-reviews', 'The 2026 Toyota Camry Hybrid: A Midsize Sedan That Redefines Efficiency', 'The 2026 Toyota Camry Hybrid arrives with a completely redesigned powertrain, sharper styling, and technology that positions it as the most compelling midsize sedan on the market.'],
        ['car-reviews', 'Honda Civic Type R Review: Engineering Precision Meets Raw Thrills', 'Honda\'s hot hatch icon returns with refined aerodynamics, a more responsive turbo engine, and a chassis that communicates with surgical precision through every corner.'],
        ['car-reviews', 'Mazda CX-90 Long-Term Review: Six Months With Mazda\'s Flagship', 'After half a year and fifteen thousand miles with the Mazda CX-90, we have a comprehensive picture of what it\'s like to live with this ambitious three-row SUV.'],
        ['car-reviews', 'Hyundai Ioniq 6 Review: The Electric Sedan That Challenges Tesla', 'The Hyundai Ioniq 6 brings a striking streamliner design, over 360 miles of range, and a driving experience that makes it a serious contender in the electric sedan segment.'],
        ['car-reviews', 'BMW M3 Touring Review: The Performance Wagon America Deserves', 'BMW finally brought the M3 Touring to American shores, and after a week behind the wheel, we can confirm it was worth the wait.'],
        ['car-reviews', 'Kia EV9 Review: A Three-Row Electric SUV That Actually Delivers', 'Kia\'s EV9 proves that family-sized electric SUVs don\'t have to compromise on range, comfort, or technology to be practical daily drivers.'],
        ['car-reviews', 'Subaru WRX Review: Rally Heritage Meets Modern Reality', 'The current Subaru WRX faces criticism from purists but offers genuine performance credentials that deserve a closer look beyond the surface-level debates.'],
        ['car-reviews', 'Mercedes-Benz E-Class Review: The Benchmark Executive Sedan Returns', 'The new Mercedes-Benz E-Class arrives with a technology-laden interior, refined ride quality, and the kind of effortless luxury that has defined this nameplate for decades.'],
        ['car-reviews', 'Ford Bronco Raptor Review: Desert Runner With a Street Address', 'Ford\'s Bronco Raptor takes the already capable Bronco and transforms it into a wide-body, twin-turbo monster built for high-speed off-road running.'],
        ['car-reviews', 'Volkswagen GTI Review: The People\'s Sports Car at Forty-Plus Years', 'The Volkswagen GTI has survived over four decades of hot hatch evolution and remains a remarkably complete performance car at a price that undercuts most competitors.'],

        // Electric Vehicles (10 articles)
        ['electric-vehicles', 'The Complete Guide to Home EV Charging: Level 1 vs Level 2 Explained', 'Understanding home EV charging options is critical before purchasing an electric vehicle, and the difference between Level 1 and Level 2 charging can dramatically impact your daily routine.'],
        ['electric-vehicles', 'Tesla Model 3 Highland vs BMW i4: Which Electric Sedan Wins?', 'Two of the most popular electric sedans go head-to-head in a comprehensive comparison covering range, performance, interior quality, and total cost of ownership.'],
        ['electric-vehicles', 'Solid-State Batteries: The Technology That Will Transform Electric Cars', 'Solid-state battery technology promises to double energy density, slash charging times, and eliminate fire risks, but when will it actually arrive in production vehicles?'],
        ['electric-vehicles', 'Why Range Anxiety Is Becoming a Thing of the Past', 'With charging networks expanding rapidly and vehicle ranges exceeding 300 miles as standard, the biggest barrier to EV adoption is dissolving faster than most people realize.'],
        ['electric-vehicles', 'The Rivian R1T After Two Years: An Owner\'s Honest Assessment', 'Two years of ownership with the Rivian R1T electric pickup truck reveals both the remarkable achievements and the frustrating growing pains of a startup automaker.'],
        ['electric-vehicles', 'Electric Vehicle Tax Credits Explained: What You Qualify For', 'Navigating EV tax credits can be confusing with changing regulations, domestic content requirements, and income caps, so we break down exactly what buyers need to know.'],
        ['electric-vehicles', 'Porsche Taycan vs Mercedes EQS: Luxury EV Battle Royale', 'The Porsche Taycan and Mercedes-Benz EQS represent two philosophically different approaches to the luxury electric sedan, and the right choice depends entirely on your priorities.'],
        ['electric-vehicles', 'How Cold Weather Affects Your EV Range and What to Do About It', 'Winter can reduce electric vehicle range by 20 to 40 percent, but understanding why it happens and how to mitigate it can keep you driving confidently through the coldest months.'],
        ['electric-vehicles', 'The Rise of Chinese EVs: BYD, NIO, and the Global Market Shift', 'Chinese electric vehicle manufacturers are rapidly expanding globally with competitive pricing and advanced technology that established automakers cannot afford to ignore.'],
        ['electric-vehicles', 'Converting a Classic Car to Electric: A Complete Guide', 'Electric conversions of classic cars are gaining popularity as a way to preserve automotive heritage while embracing modern drivetrains, and the process is more accessible than ever.'],

        // Maintenance & Tips (10 articles)
        ['maintenance-tips', 'The Complete Guide to Changing Your Own Oil: Step by Step', 'Changing your car\'s engine oil is the most fundamental maintenance task any car owner can learn, saving hundreds of dollars annually while building a deeper connection with your vehicle.'],
        ['maintenance-tips', 'How to Read Your Tire Sidewall: Understanding Size, Speed, and Load Ratings', 'Every tire sidewall contains a wealth of information encoded in numbers and letters, and understanding this data is essential for making informed tire purchasing decisions.'],
        ['maintenance-tips', 'Brake Pad Replacement: When, Why, and How to Do It Yourself', 'Replacing brake pads is a moderately skilled DIY job that can save significant money and teach you valuable skills about your car\'s most critical safety system.'],
        ['maintenance-tips', 'Preparing Your Car for Winter: A 15-Point Checklist', 'Winter driving demands specific preparations to ensure your car starts reliably, stops safely, and protects you from the elements during the harshest months of the year.'],
        ['maintenance-tips', 'Understanding the Check Engine Light: Common Causes and What to Do', 'The check engine light can indicate anything from a loose gas cap to a serious engine problem, and knowing how to respond can save you from unnecessary panic and expensive misdiagnoses.'],
        ['maintenance-tips', 'How to Detail Your Car Like a Professional', 'Professional-level car detailing at home is achievable with the right products, techniques, and patience, and the results can rival what expensive detailing shops charge hundreds of dollars for.'],
        ['maintenance-tips', 'Transmission Fluid: The Maintenance Item Most People Forget', 'Transmission fluid is often overlooked in regular maintenance schedules, but neglecting it can lead to one of the most expensive repairs a car owner will ever face.'],
        ['maintenance-tips', 'How to Jump-Start a Car Safely: The Definitive Guide', 'A dead battery can strand you anywhere at any time, and knowing the correct procedure to jump-start a car safely is a fundamental skill every driver should possess.'],
        ['maintenance-tips', 'Seasonal Car Care: A Month-by-Month Maintenance Calendar', 'Organizing your car maintenance by season ensures nothing falls through the cracks and helps spread costs throughout the year rather than facing unexpected repair bills.'],
        ['maintenance-tips', 'The Truth About Premium Fuel: When You Need It and When You Don\'t', 'The debate about premium versus regular gasoline costs drivers billions in unnecessary spending each year, and understanding your engine\'s actual fuel requirements can save real money.'],

        // Automotive Technology (10 articles)
        ['automotive-technology', 'How Adaptive Cruise Control Works and Why It Matters', 'Adaptive cruise control has evolved from a luxury convenience feature to a sophisticated driver assistance system that fundamentally changes the highway driving experience.'],
        ['automotive-technology', 'The Self-Driving Car Timeline: Where We Actually Stand', 'Despite bold predictions from automakers and tech companies, fully autonomous driving remains elusive, and understanding why reveals fundamental challenges in artificial intelligence and regulation.'],
        ['automotive-technology', 'Apple CarPlay vs Android Auto: The Complete Comparison', 'Smartphone integration has become the most-used infotainment feature in modern cars, and the choice between Apple CarPlay and Android Auto can influence buying decisions.'],
        ['automotive-technology', 'How Regenerative Braking Works and Why It\'s Brilliant Engineering', 'Regenerative braking transforms kinetic energy back into stored electricity, and its implementation in modern EVs represents one of automotive engineering\'s most elegant efficiency solutions.'],
        ['automotive-technology', 'Over-the-Air Updates: How Your Car Improves While You Sleep', 'Over-the-air software updates are transforming vehicles into evolving platforms that gain features, fix bugs, and improve performance long after they leave the factory floor.'],
        ['automotive-technology', 'Heads-Up Displays: From Fighter Jets to Your Dashboard', 'Head-up display technology, originally developed for military aircraft, has become an increasingly common and genuinely useful safety feature in modern production cars.'],
        ['automotive-technology', 'How Modern Crash Safety Systems Protect You in a Collision', 'Modern vehicles use a sophisticated combination of crumple zones, airbags, pretensioners, and active safety systems that work together in milliseconds to protect occupants during a crash.'],
        ['automotive-technology', 'The Rise of 800-Volt Electrical Architecture in Electric Vehicles', 'The shift from 400-volt to 800-volt electrical architecture in EVs enables dramatically faster charging speeds and represents the next major leap in electric vehicle technology.'],
        ['automotive-technology', 'Connected Cars and Data Privacy: What Your Vehicle Knows About You', 'Modern connected vehicles collect enormous amounts of data about driving habits, locations, and personal preferences, raising serious questions about privacy and data ownership.'],
        ['automotive-technology', 'How Turbocharging Works: A Deep Dive Into Forced Induction', 'Turbocharging has become the dominant engine technology in modern vehicles, and understanding its principles reveals why it offers such a compelling balance of power and efficiency.'],

        // Classic Cars (10 articles)
        ['classic-cars', 'The Porsche 911: How a Sixty-Year-Old Design Remains Relevant', 'The Porsche 911 has evolved continuously since 1963 while maintaining its essential character, making it one of the most successful and recognizable automotive designs in history.'],
        ['classic-cars', 'Restoring a 1967 Ford Mustang: A Three-Year Journey', 'Documenting the complete frame-off restoration of a first-generation Ford Mustang fastback reveals the challenges, costs, and rewards of bringing a classic American icon back to life.'],
        ['classic-cars', 'The Greatest Japanese Sports Cars of the 1990s', 'The 1990s produced a golden era of Japanese sports cars including the NSX, Supra, RX-7, GT-R, and 300ZX that continue to appreciate in value and cultural significance.'],
        ['classic-cars', 'The Volkswagen Beetle: How a Simple Car Changed the World', 'The Volkswagen Beetle\'s journey from Ferdinand Porsche\'s people\'s car concept to global cultural icon is one of the most remarkable stories in automotive history.'],
        ['classic-cars', 'Ferrari 250 GTO: Why It Became the Most Valuable Car Ever Made', 'The Ferrari 250 GTO represents the perfect convergence of racing pedigree, stunning design, extreme rarity, and historical significance that has pushed its value beyond 70 million dollars.'],
        ['classic-cars', 'The Land Rover Defender: Seven Decades of Rugged Capability', 'From post-war agricultural workhorse to global adventure icon, the original Land Rover Defender\'s story spans seventy years of continuous production and service in the world\'s most challenging environments.'],
        ['classic-cars', 'How to Buy Your First Classic Car Without Getting Burned', 'Entering the classic car market requires knowledge, patience, and a systematic approach to avoid the costly mistakes that catch inexperienced buyers off guard.'],
        ['classic-cars', 'The BMW 2002: The Car That Created the Sports Sedan Segment', 'The BMW 2002 arrived in 1968 and single-handedly established the template for the compact sports sedan, creating a formula that BMW and its competitors have followed ever since.'],
        ['classic-cars', 'American Muscle Cars: A History From the GTO to the Hellcat', 'The American muscle car story spans six decades of horsepower wars, emissions regulations, and cultural shifts that have shaped some of the most iconic vehicles ever produced.'],
        ['classic-cars', 'The Art of Automotive Patina: Why Some Collectors Prefer Unrestored Cars', 'A growing movement in the collector car world values original, unrestored patina over concours-level restorations, arguing that wear and history tell a more authentic story.'],

        // Buying Guides (10 articles)
        ['buying-guides', 'New vs Used: How to Decide What Makes Financial Sense for You', 'The new versus used car debate involves more than just sticker price, and a thorough analysis of depreciation, financing, warranties, and maintenance costs reveals a more nuanced picture.'],
        ['buying-guides', 'The Complete Guide to Negotiating a Car Deal at the Dealership', 'Effective car buying negotiation is a learnable skill that can save thousands of dollars, and understanding dealer economics is the key to walking away with a fair deal.'],
        ['buying-guides', 'Best Cars for New Drivers: Safety, Reliability, and Value', 'Choosing a first car involves balancing safety ratings, insurance costs, reliability, and the temptation to buy something exciting against the practical needs of a new driver.'],
        ['buying-guides', 'Understanding Car Financing: APR, Lease vs Buy, and Hidden Costs', 'Car financing options can be overwhelming, and understanding the differences between buying, leasing, and various loan structures is essential to making a decision you won\'t regret.'],
        ['buying-guides', 'The Best Family Cars of 2026: Minivans, SUVs, and Crossovers Compared', 'Finding the perfect family car means evaluating crash safety, cargo space, rear-seat comfort, infotainment features, and fuel economy across dozens of worthy contenders.'],
        ['buying-guides', 'How to Inspect a Used Car Before Buying: A 30-Point Checklist', 'A thorough pre-purchase inspection can reveal hidden problems that would cost thousands to repair, and knowing what to look for gives buyers significant negotiating leverage.'],
        ['buying-guides', 'Best Cars Under 30,000 Dollars: Our Top Picks Across Every Segment', 'The sub-30,000-dollar car market has never offered more variety, technology, and quality, and these standout models prove you don\'t need to spend a fortune to get a great vehicle.'],
        ['buying-guides', 'The True Cost of Car Ownership: Beyond the Monthly Payment', 'The monthly payment represents only a fraction of what a car actually costs to own, and calculating the true cost requires factoring in insurance, fuel, maintenance, depreciation, and taxes.'],
        ['buying-guides', 'Should You Buy a Certified Pre-Owned Vehicle? Pros and Cons Explained', 'Certified pre-owned programs promise the best of both worlds between new and used cars, but understanding what CPO actually includes and excludes is essential before paying the premium.'],
        ['buying-guides', 'How to Sell Your Car Privately for Maximum Value', 'Selling your car privately rather than trading it in can net thousands more, but maximizing your return requires preparation, proper pricing, effective advertising, and negotiation skills.'],

        // Motorsport (10 articles)
        ['motorsport', 'A Beginner\'s Guide to Understanding Formula 1 Racing', 'Formula 1 is the pinnacle of motorsport engineering and driver skill, and understanding its complex rules, strategies, and technologies makes watching races dramatically more engaging.'],
        ['motorsport', 'The 24 Hours of Le Mans: Why Endurance Racing Captivates Millions', 'The 24 Hours of Le Mans combines extraordinary engineering challenges, driver endurance, strategic depth, and unpredictable drama in a format that has captivated racing fans since 1923.'],
        ['motorsport', 'How Aerodynamics Shape Modern Race Car Design', 'Aerodynamic development is the single most important performance differentiator in modern motorsport, and the science behind downforce and drag reduction is both fascinating and relentless.'],
        ['motorsport', 'The Greatest Rivalries in Motorsport History', 'Motorsport\'s most legendary rivalries have transcended the track to become cultural phenomena, from Senna versus Prost to Hunt versus Lauda, each pushing competitors to extraordinary heights.'],
        ['motorsport', 'Rally Racing 101: The Most Demanding Motorsport Explained', 'Rally racing demands more versatility from drivers and cars than any other motorsport discipline, covering everything from frozen Nordic stages to desert sand in a single championship season.'],
        ['motorsport', 'How to Get Started in Amateur Motorsport', 'Getting behind the wheel in competitive motorsport is more accessible and affordable than most people think, with entry-level options ranging from autocross to arrive-and-drive karting.'],
        ['motorsport', 'The Technology Transfer from Racing to Road Cars', 'Many technologies that define modern road cars were developed and proven in motorsport first, from disc brakes and turbocharging to hybrid powertrains and advanced materials.'],
        ['motorsport', 'NASCAR Explained: More Than Just Turning Left', 'NASCAR racing involves far more strategy, skill, and engineering sophistication than its detractors suggest, and understanding its nuances reveals one of motorsport\'s most competitive series.'],
        ['motorsport', 'The Rise of Sim Racing: From Gaming to Professional Motorsport', 'Sim racing has evolved from entertainment to a legitimate pathway into professional motorsport, with racing simulators now recognized as genuine driver development tools.'],
        ['motorsport', 'Dakar Rally: The World\'s Toughest Off-Road Race', 'The Dakar Rally sends competitors across thousands of kilometers of the world\'s most hostile terrain, testing human endurance and mechanical reliability at the absolute limit.'],

        // Industry News (10 articles)
        ['industry-news', 'The Global Shift to Electric: How Automakers Are Investing Billions', 'Every major automaker has committed billions of dollars to electrification, but their strategies vary dramatically in timeline, technology choices, and market focus.'],
        ['industry-news', 'How Supply Chain Disruptions Reshaped the Auto Industry', 'The semiconductor shortage and supply chain crises of recent years forced automakers to fundamentally rethink their sourcing strategies, inventory management, and vehicle pricing models.'],
        ['industry-news', 'The Future of Car Dealerships in the Direct-to-Consumer Era', 'The traditional franchise dealership model faces its biggest challenge as manufacturers push direct sales, online purchasing, and fixed pricing that could transform how Americans buy cars.'],
        ['industry-news', 'European Emission Regulations and Their Impact on Car Design', 'Europe\'s increasingly stringent emission regulations are forcing automakers to accelerate electrification timelines, downsize engines, and rethink their product portfolios for the continent.'],
        ['industry-news', 'The Consolidation of the Auto Industry: Who Owns Whom', 'The automotive industry has consolidated dramatically over recent decades, with a handful of corporate groups controlling dozens of brands that most consumers don\'t realize are connected.'],
        ['industry-news', 'How 3D Printing Is Revolutionizing Automotive Manufacturing', '3D printing technology is moving beyond prototyping into actual production parts manufacturing, offering automakers unprecedented design freedom and supply chain flexibility.'],
        ['industry-news', 'The Subscription Model: Are Monthly Car Payments the Future?', 'Vehicle subscription services promise flexibility and simplicity, but their economics and appeal remain debated as automakers experiment with various models and pricing structures.'],
        ['industry-news', 'Autonomous Vehicle Regulations: A Country-by-Country Comparison', 'Different countries are taking vastly different approaches to regulating autonomous vehicles, creating a patchwork of rules that affects how quickly self-driving technology can be deployed.'],
        ['industry-news', 'The Hydrogen vs Battery Debate: Which Technology Will Win?', 'The competition between hydrogen fuel cells and battery-electric powertrains continues to evolve, with each technology showing advantages in different vehicle applications and use cases.'],
        ['industry-news', 'How Tariffs and Trade Policies Affect Car Prices', 'International trade policies and tariffs have a direct and significant impact on vehicle pricing, manufacturing locations, and which cars are available in different markets.'],

        // SUVs & Trucks (10 articles)
        ['suvs-trucks', 'The Best Midsize SUVs for Families: A Comprehensive Comparison', 'Midsize SUVs have become the default choice for American families, and the current crop of models offers more capability, technology, and refinement than ever before.'],
        ['suvs-trucks', 'Ford F-150 vs Ram 1500 vs Chevrolet Silverado: The Full-Size Truck Battle', 'America\'s three best-selling vehicles compete fiercely in the full-size pickup truck segment, and each brings distinct strengths that appeal to different buyer priorities.'],
        ['suvs-trucks', 'Off-Road Capability Explained: What Makes a Vehicle Truly Trail-Ready', 'Marketing departments love to call every SUV rugged and capable, but genuine off-road performance depends on specific mechanical features that separate the capable from the pretenders.'],
        ['suvs-trucks', 'The Electric Truck Revolution: F-150 Lightning, Cybertruck, and Rivian R1T', 'Electric pickup trucks are arriving from established manufacturers and startups alike, each promising to combine zero-emission driving with the utility truck buyers demand.'],
        ['suvs-trucks', 'Compact Crossovers: Why They Dominate the American Market', 'Compact crossover SUVs have become the best-selling vehicle segment in America, and understanding their appeal explains one of the biggest shifts in automotive consumer behavior.'],
        ['suvs-trucks', 'Toyota Land Cruiser: The Return of an Off-Road Legend', 'Toyota brought the Land Cruiser back to America with a more focused, more affordable approach that stays true to the nameplate\'s legendary reputation for go-anywhere reliability.'],
        ['suvs-trucks', 'How to Choose the Right Towing Vehicle for Your Needs', 'Selecting a vehicle for towing requires understanding payload ratings, tongue weight, cooling systems, and transmission capabilities that determine safe and comfortable towing performance.'],
        ['suvs-trucks', 'The Rise of Luxury Off-Roaders: Range Rover, G-Wagon, and Beyond', 'The luxury off-road segment has exploded in recent years as buyers demand vehicles that can handle rugged trails without sacrificing premium interior appointments and highway comfort.'],
        ['suvs-trucks', 'Subcompact SUVs: The Best Small Crossovers for City Living', 'Subcompact crossovers combine the elevated seating position and rugged styling of larger SUVs with the maneuverability and fuel efficiency that urban driving demands.'],
        ['suvs-trucks', 'Pickup Truck Bed Accessories: Building the Ultimate Work or Adventure Truck', 'Transforming a pickup truck bed from empty cargo space into a purpose-built work station or adventure platform requires the right combination of accessories and organization systems.'],

        // Luxury & Performance (10 articles)
        ['luxury-performance', 'Porsche 911 GT3 RS: Track Weapon With a License Plate', 'The Porsche 911 GT3 RS represents the absolute pinnacle of naturally aspirated, rear-engine performance, delivering race car dynamics in a vehicle you can technically drive to work.'],
        ['luxury-performance', 'Rolls-Royce Spectre: The Silent Revolution in Ultra-Luxury', 'The Rolls-Royce Spectre proves that electric propulsion and ultra-luxury are natural partners, delivering the silence and smoothness that Rolls-Royce has always pursued through revolutionary technology.'],
        ['luxury-performance', 'The Mercedes-AMG GT: A Front-Engine Grand Tourer Done Right', 'The Mercedes-AMG GT combines handcrafted twin-turbo V8 power with genuine grand touring capability, offering a distinctly different proposition from mid-engine supercar competitors.'],
        ['luxury-performance', 'Bentley Continental GT Review: The Ultimate Grand Touring Machine', 'The Bentley Continental GT effortlessly covers continents with its twin-turbo W12 power, exquisite craftsmanship, and a cabin that redefines what luxury means in a performance car.'],
        ['luxury-performance', 'Ferrari Roma: Italian Elegance Meets Sports Car Performance', 'The Ferrari Roma channels the spirit of 1960s Italian grand tourers with a design of restrained beauty that belies its 612-horsepower twin-turbo V8 performance.'],
        ['luxury-performance', 'Lamborghini Revuelto: The V12 Hybrid Supercar Era Begins', 'Lamborghini\'s first plug-in hybrid supercar combines a naturally aspirated V12 with three electric motors for a combined output that reshapes expectations of what a supercar can deliver.'],
        ['luxury-performance', 'Why the Aston Martin Vantage Is the Best Sports Car You Can Buy', 'The Aston Martin Vantage combines devastating twin-turbo V8 performance with a design of rare beauty, creating a sports car that satisfies both the driver and the aesthete.'],
        ['luxury-performance', 'The Rise of Hyper-Performance SUVs: Urus, DBX707, and Cayenne Turbo GT', 'Luxury brands are pushing SUV performance to absurd levels, creating high-riding vehicles that can outrun most sports cars while carrying five passengers and their luggage.'],
        ['luxury-performance', 'McLaren Artura: Mid-Engine Hybrid Supercar Precision', 'The McLaren Artura represents the brand\'s vision for a hybrid future, pairing a compact twin-turbo V6 with an electric motor in a package that weighs less than most sports sedans.'],
        ['luxury-performance', 'Comparing Luxury Car Interior Materials: Leather, Alcantara, and Sustainable Alternatives', 'The materials inside a luxury car define its character as much as its performance, and the shift toward sustainable alternatives is changing how premium interiors are crafted.'],
    ];

    public function handle(): int
    {
        $apiKey = config('services.openrouter.api_key') ?: env('OPENROUTER_API_KEY');

        if (! $apiKey) {
            $this->error('OPENROUTER_API_KEY is not set. Add it to your .env file.');
            return self::FAILURE;
        }

        // Seed categories
        $this->info('Seeding categories...');
        $categoryMap = [];
        foreach ($this->categories as $cat) {
            $category = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
            $categoryMap[$cat['slug']] = $category->id;
        }
        $this->info('Created ' . count($this->categories) . ' categories.');

        // Determine which articles to generate
        $start = (int) $this->option('start') - 1;
        $count = (int) $this->option('count');

        if ($this->option('resume')) {
            $existingSlugs = Article::pluck('slug')->toArray();
            $pending = collect($this->articles)->filter(fn($a) => ! in_array(Str::slug($a[1]), $existingSlugs));
            $this->info("Resuming: {$pending->count()} articles remaining.");
        } else {
            $pending = collect($this->articles)->slice($start)->take($count);
        }

        $total = $pending->count();
        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $allArticleTitles = collect($this->articles)->pluck(1)->toArray();

        foreach ($pending as $index => $articleDef) {
            [$catSlug, $title, $excerpt] = $articleDef;

            $slug = Str::slug($title);

            if (Article::where('slug', $slug)->exists()) {
                $bar->advance();
                continue;
            }

            // Build related article titles for interlinking
            $sameCategoryTitles = collect($this->articles)
                ->filter(fn($a) => $a[0] === $catSlug && $a[1] !== $title)
                ->pluck(1)
                ->shuffle()
                ->take(3)
                ->toArray();

            $otherCategoryTitles = collect($this->articles)
                ->filter(fn($a) => $a[0] !== $catSlug)
                ->pluck(1)
                ->shuffle()
                ->take(2)
                ->toArray();

            $relatedTitles = array_merge($sameCategoryTitles, $otherCategoryTitles);
            $relatedLinks = collect($relatedTitles)->map(fn($t) => "- \"{$t}\" (URL: /blog/" . Str::slug($t) . ")")->implode("\n");

            $content = $this->generateArticle($apiKey, $title, $excerpt, $catSlug, $relatedLinks);

            if (! $content) {
                $this->newLine();
                $this->warn("Failed to generate: {$title}. Skipping...");
                $bar->advance();
                continue;
            }

            Article::create([
                'category_id' => $categoryMap[$catSlug],
                'title' => $title,
                'slug' => $slug,
                'excerpt' => $excerpt,
                'content' => $content,
                'meta_title' => Str::limit($title, 60) . ' | AutoPulse',
                'meta_description' => Str::limit($excerpt, 155),
                'author' => $this->getAuthorForCategory($catSlug),
                'published_at' => now()->subDays(rand(1, 365))->setTime(rand(8, 18), rand(0, 59)),
            ]);

            $bar->advance();

            // Small delay to avoid rate limiting
            usleep(500000);
        }

        $bar->finish();
        $this->newLine(2);
        $this->info('Blog content generation complete! Total articles: ' . Article::count());

        return self::SUCCESS;
    }

    private function generateArticle(string $apiKey, string $title, string $excerpt, string $category, string $relatedLinks): ?string
    {
        $prompt = <<<PROMPT
Write a detailed, well-researched blog article about cars. The article must be approximately 1000 words.

Title: {$title}
Category: {$category}
Brief: {$excerpt}

Requirements:
- Write in a professional, engaging automotive journalism style
- Use real facts, specifications, and details (no made-up data)
- Structure with clear H2 and H3 subheadings for SEO
- Include an engaging introduction that hooks the reader
- Include a conclusion that summarizes key points
- Use short paragraphs for readability
- Include bullet points or numbered lists where appropriate
- Write naturally with varied sentence structure

IMPORTANT - Internal Linking:
You MUST include 3-5 contextual links to these related articles on the same blog. Weave them naturally into the text as HTML anchor tags. Do NOT list them at the end — place them within relevant paragraphs where a reader would naturally want to explore that topic.

Related articles to link to:
{$relatedLinks}

Format the links as: <a href="/blog/slug-here">anchor text</a>

Output ONLY the HTML body content (starting with <h2>, using <p>, <h2>, <h3>, <ul>, <ol>, <li>, <blockquote>, <strong>, <a> tags). Do NOT include the article title as an H1 — that is handled separately. Do NOT include any markdown, code fences, or wrapper elements.
PROMPT;

        $maxRetries = 3;
        for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
            try {
                $response = Http::timeout(120)
                    ->withHeaders([
                        'Authorization' => 'Bearer ' . $apiKey,
                        'Content-Type' => 'application/json',
                        'HTTP-Referer' => 'https://autopulse.dev',
                        'X-Title' => 'AutoPulse Blog Generator',
                    ])
                    ->post('https://openrouter.ai/api/v1/chat/completions', [
                        'model' => 'anthropic/claude-sonnet-4',
                        'max_tokens' => 4096,
                        'messages' => [
                            ['role' => 'user', 'content' => $prompt],
                        ],
                    ]);

                if ($response->successful()) {
                    $text = $response->json('choices.0.message.content', '');
                    // Strip any markdown code fences if present
                    $text = preg_replace('/^```html?\s*/m', '', $text);
                    $text = preg_replace('/```\s*$/m', '', $text);
                    return trim($text);
                }

                $this->warn("API error (attempt {$attempt}): " . $response->status() . ' ' . $response->body());
            } catch (\Exception $e) {
                $this->warn("Request failed (attempt {$attempt}): " . $e->getMessage());
            }

            if ($attempt < $maxRetries) {
                sleep(2 * $attempt);
            }
        }

        return null;
    }

    private function getAuthorForCategory(string $category): string
    {
        return match ($category) {
            'car-reviews' => 'Sarah Chen',
            'electric-vehicles' => 'Marcus Rivera',
            'maintenance-tips' => 'Tom Blackwood',
            'automotive-technology' => 'Dr. Priya Sharma',
            'classic-cars' => 'James McAllister',
            'buying-guides' => 'Rachel Torres',
            'motorsport' => 'Luca Bianchi',
            'industry-news' => 'David Park',
            'suvs-trucks' => 'Mike Hennessey',
            'luxury-performance' => 'Isabella Fontaine',
            default => 'AutoPulse Editorial Team',
        };
    }
}
