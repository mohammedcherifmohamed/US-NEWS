<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\ClientReminder;
use App\Models\FieldReport;
use App\Models\ReportMeeting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@yasratex.dz')->first();
        $commerciale = User::where('email', 'sara@yasratex.dz')->first();

        $c1 = Client::updateOrCreate(
            ['name' => 'Hôtel El Aurassi'],
            [
                'client_type' => Client::TYPE_HOTEL,
                'city' => 'Alger',
                'address' => '2 Bd Frantz Fanon',
                'stars' => 5,
                'rooms_count' => 455,
                'has_pool' => true,
                'has_restaurant' => true,
                'has_event_hall' => true,
                'contact_name' => 'Karim Benali',
                'phone' => '021 74 82 52',
                'email' => 'achats@elaurassi.dz',
                'assigned_agent_id' => $commerciale?->id,
                'status' => Client::STATUS_ACTIF,
                'notes' => 'Client prioritaire, livraisons le matin.',
            ]
        );

        $c2 = Client::updateOrCreate(
            ['name' => 'Hôtel Le Phare'],
            [
                'client_type' => Client::TYPE_HOTEL,
                'city' => 'Oran',
                'address' => 'Corniche Oranaise',
                'stars' => 4,
                'rooms_count' => 120,
                'has_pool' => true,
                'has_restaurant' => true,
                'has_event_hall' => false,
                'contact_name' => 'Nadia Mansouri',
                'phone' => '041 33 10 20',
                'email' => 'direction@lephare-oran.dz',
                'assigned_agent_id' => $commerciale?->id,
                'status' => Client::STATUS_ACTIF,
            ]
        );

        Client::updateOrCreate(
            ['name' => 'SARL Atlas Textile'],
            [
                'client_type' => Client::TYPE_ENTREPRISE,
                'city' => 'Tlemcen',
                'address' => 'Zone Industrielle',
                'contact_name' => 'Mourad Khelifi',
                'phone' => '043 27 71 00',
                'email' => 'contact@atlastextile.dz',
                'assigned_agent_id' => $commerciale?->id,
                'status' => Client::STATUS_POTENTIEL,
            ]
        );

        if (FieldReport::count() === 0 && $commerciale) {
            $r1 = FieldReport::create([
                'number' => 'RAP-001',
                'employee_id' => $commerciale->id,
                'client_id' => $c1->id,
                'report_date' => now()->subDays(2)->toDateString(),
                'title' => 'Tournée Alger & Oran',
                'notes' => 'Visite de deux établissements, retours positifs sur la nouvelle gamme.',
                'status' => FieldReport::STATUS_VALIDE,
                'validated_by' => $admin?->id,
                'validated_at' => now()->subDay(),
            ]);

            ReportMeeting::create([
                'field_report_id' => $r1->id,
                'client_id' => $c1->id,
                'meeting_at' => now()->subDays(2)->setTime(10, 0),
                'details' => 'Présentation du catalogue 2026 et remise de la proforma.',
                'notes' => 'Demande de confirmation sous 48h.',
                'total_income' => 185000,
            ]);

            ReportMeeting::create([
                'field_report_id' => $r1->id,
                'client_id' => $c2->id,
                'meeting_at' => now()->subDays(2)->setTime(14, 30),
                'details' => 'Suivi de commande et validation de la facture.',
                'notes' => 'RAS',
                'total_income' => 92000,
            ]);
        }

        if (ClientReminder::count() === 0) {
            ClientReminder::create([
                'client_id' => $c2->id,
                'user_id' => $commerciale?->id,
                'remind_at' => now()->toDateString(),
                'note' => 'Relancer pour la commande trimestrielle.',
            ]);
        }
    }
}
