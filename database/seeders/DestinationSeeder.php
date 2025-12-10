<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Destination;

class DestinationSeeder extends Seeder
{
    public function run()
    {
        // Beach destinations
        Destination::create([
            'name' => 'Bali Beach Resort',
            'location' => 'Bali',
            'category' => 'Beach',
            'estimated_cost' => 1500,
            'description' => 'Beautiful tropical beach with white sand and crystal clear water. Perfect for relaxation and water sports.',
            'image' => 'bali.jpg'
        ]);

        Destination::create([
            'name' => 'Boracay Island',
            'location' => 'Philippines',
            'category' => 'Beach',
            'estimated_cost' => 1200,
            'description' => 'World-famous beach destination with pristine white sand and excellent nightlife.',
            'image' => 'boracay.jpg'
        ]);

        Destination::create([
            'name' => 'Maldives Paradise',
            'location' => 'Maldives',
            'category' => 'Beach',
            'estimated_cost' => 3000,
            'description' => 'Luxury beach resort with overwater bungalows and amazing marine life.',
            'image' => 'maldives.jpg'
        ]);

        // Mountain destinations
        Destination::create([
            'name' => 'Mount Fuji Adventure',
            'location' => 'Japan',
            'category' => 'Mountain',
            'estimated_cost' => 1800,
            'description' => 'Experience climbing the iconic Mount Fuji with stunning panoramic views.',
            'image' => 'fuji.jpg'
        ]);

        Destination::create([
            'name' => 'Swiss Alps Hiking',
            'location' => 'Switzerland',
            'category' => 'Mountain',
            'estimated_cost' => 2200,
            'description' => 'World-class mountain hiking trails with breathtaking alpine scenery.',
            'image' => 'alps.jpg'
        ]);

        Destination::create([
            'name' => 'Kilimanjaro Trek',
            'location' => 'Tanzania',
            'category' => 'Mountain',
            'estimated_cost' => 1500,
            'description' => 'Challenge yourself climbing Africa\'s highest peak with experienced guides.',
            'image' => 'kilimanjaro.jpg'
        ]);

        // City destinations
        Destination::create([
            'name' => 'Paris City Tour',
            'location' => 'France',
            'category' => 'City',
            'estimated_cost' => 2000,
            'description' => 'Experience the magic of Paris with iconic landmarks and world-class cuisine.',
            'image' => 'paris.jpg'
        ]);

        Destination::create([
            'name' => 'Tokyo Metropolitan',
            'location' => 'Japan',
            'category' => 'City',
            'estimated_cost' => 1600,
            'description' => 'Modern metropolis blending tradition and technology with vibrant streets.',
            'image' => 'tokyo.jpg'
        ]);

        Destination::create([
            'name' => 'New York City',
            'location' => 'USA',
            'category' => 'City',
            'estimated_cost' => 2500,
            'description' => 'The city that never sleeps with endless attractions and entertainment.',
            'image' => 'nyc.jpg'
        ]);

        // Cultural destinations
        Destination::create([
            'name' => 'Angkor Wat Temple',
            'location' => 'Cambodia',
            'category' => 'Cultural',
            'estimated_cost' => 800,
            'description' => 'Explore the magnificent ancient temple complex with intricate architecture.',
            'image' => 'angkor.jpg'
        ]);

        Destination::create([
            'name' => 'Taj Mahal Tour',
            'location' => 'India',
            'category' => 'Cultural',
            'estimated_cost' => 1000,
            'description' => 'Visit one of the world\'s most beautiful monuments - a symbol of eternal love.',
            'image' => 'tajmahal.jpg'
        ]);

        Destination::create([
            'name' => 'Rome Historical',
            'location' => 'Italy',
            'category' => 'Cultural',
            'estimated_cost' => 1800,
            'description' => 'Discover ancient Roman ruins and Renaissance art in the Eternal City.',
            'image' => 'rome.jpg'
        ]);

        // Adventure destinations
        Destination::create([
            'name' => 'Skydiving Experience',
            'location' => 'New Zealand',
            'category' => 'Adventure',
            'estimated_cost' => 2000,
            'description' => 'Thrilling skydiving experience over stunning New Zealand landscapes.',
            'image' => 'skydiving.jpg'
        ]);

        Destination::create([
            'name' => 'Bungee Jumping',
            'location' => 'Australia',
            'category' => 'Adventure',
            'estimated_cost' => 1200,
            'description' => 'Experience an adrenaline rush with bungee jumping over scenic canyons.',
            'image' => 'bungee.jpg'
        ]);

        Destination::create([
            'name' => 'Safari Adventure',
            'location' => 'Kenya',
            'category' => 'Adventure',
            'estimated_cost' => 1500,
            'description' => 'Explore the African savanna and encounter wildlife in their natural habitat.',
            'image' => 'safari.jpg'
        ]);
    }
}
