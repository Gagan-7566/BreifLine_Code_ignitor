<?php

namespace App\Database\Seeds;

use App\Models\NewsModel;
use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

/**
 * Populates an initial admin user and starter Science & Space articles.
 */
class BriefLineSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();
        if (! $userModel->where('role', 'admin')->first()) {
            $userModel->insert([
                'name'     => 'BriefLine Admin',
                'email'    => 'admin@briefline.local',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role'     => 'admin',
            ]);
        }

        $newsModel = new NewsModel();
        if ($newsModel->countAllResults() === 0) {
            $newsModel->insertBatch([
                [
                    'title'       => 'New Telescopes Capture Clearer Deep-Space Views',
                    'description' => 'Modern observatories combine sharper sensors and radio dishes to study distant stars and galaxies, helping astronomers map cosmic light with greater detail.',
                    'content'     => "Modern observatories combine sharper optical sensors and synchronized radio dishes to study distant stars, exoplanets, and early galaxies.\n\nBy reducing atmospheric distortion and collecting faint infrared wavelengths, researchers can map cosmic light and trace how star-forming nebulae evolve over billions of years.",
                    'category'    => 'Space',
                    'image'       => 'images/space_observatory.jpg',
                    'status'      => 'published',
                ],
                [
                    'title'       => 'Clean Wind Power Expands Across Regional Grids',
                    'description' => 'Taller wind turbines and smarter grid storage are delivering steadier renewable electricity, cutting emissions while powering homes and local communities.',
                    'content'     => "Taller offshore and onshore wind turbines paired with utility-scale battery storage are delivering steadier renewable electricity across regional power grids.\n\nImproved forecasting software balances supply and demand in real time, cutting carbon emissions while keeping electricity reliable for homes and local businesses.",
                    'category'    => 'Clean Energy',
                    'image'       => 'images/clean_wind_energy.jpg',
                    'status'      => 'published',
                ],
            ]);
        }
    }
}
