<?php

namespace Database\Seeders;

use App\Models\Delivery;
use App\Models\DeliveryHistory;
use App\Models\FieldReport;
use App\Models\Hotel;
use App\Models\HotelPurchase;
use App\Models\HotelReminder;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@yasratex.dz')->first();
        $commerciale = User::where('email', 'sara@yasratex.dz')->first();
        $livreur = User::where('email', 'ahmed@yasratex.dz')->first();

        $p1 = Product::updateOrCreate(
            ['reference' => 'YT-DRAP-200'],
            [
                'name' => 'Draps percale 200x200',
                'description' => 'Coton peigné 120 fils/cm², blanc hôtelier',
                'available_quantity' => 150,
                'warranty_info' => '12 mois',
                'status' => Product::STATUS_ACTIF,
            ]
        );

        $p2 = Product::updateOrCreate(
            ['reference' => 'YT-SERV-500'],
            [
                'name' => 'Serviettes bain 500g',
                'description' => 'Éponge bouclette 500g/m², haute absorption',
                'available_quantity' => 300,
                'warranty_info' => '6 mois',
                'status' => Product::STATUS_ACTIF,
            ]
        );

        $p3 = Product::updateOrCreate(
            ['reference' => 'YT-PEIG-COT'],
            [
                'name' => 'Peignoirs coton',
                'description' => 'Peignoir col châle taille unique',
                'available_quantity' => 80,
                'maintenance_info' => 'Lavage 60°C',
                'status' => Product::STATUS_ACTIF,
            ]
        );

        $h1 = Hotel::updateOrCreate(
            ['name' => 'Hôtel El Aurassi'],
            [
                'city' => 'Alger',
                'address' => '2 Bd Frantz Fanon',
                'category' => 5,
                'contact_name' => 'Karim Benali',
                'phone' => '021 74 82 52',
                'email' => 'achats@elaurassi.dz',
                'assigned_agent_id' => $commerciale?->id,
                'status' => Hotel::STATUS_ACTIF,
                'notes' => 'Client prioritaire, livraisons le matin.',
            ]
        );

        $h2 = Hotel::updateOrCreate(
            ['name' => 'Hôtel Le Phare'],
            [
                'city' => 'Oran',
                'address' => 'Corniche Oranaise',
                'category' => 4,
                'contact_name' => 'Nadia Mansouri',
                'phone' => '041 33 10 20',
                'email' => 'direction@lephare-oran.dz',
                'assigned_agent_id' => $commerciale?->id,
                'status' => Hotel::STATUS_ACTIF,
            ]
        );

        Hotel::updateOrCreate(
            ['name' => 'Hôtel Les Zianides'],
            [
                'city' => 'Tlemcen',
                'address' => 'Route de Lalla Setti',
                'category' => 4,
                'contact_name' => 'Mourad Khelifi',
                'phone' => '043 27 71 00',
                'email' => 'contact@zianides.dz',
                'assigned_agent_id' => $commerciale?->id,
                'status' => Hotel::STATUS_POTENTIEL,
            ]
        );

        if (HotelPurchase::count() === 0) {
            HotelPurchase::create(['hotel_id' => $h1->id, 'product_id' => $p1->id, 'purchased_at' => now()->subMonths(2)->toDateString(), 'quantity' => 40]);
            HotelPurchase::create(['hotel_id' => $h1->id, 'product_id' => $p2->id, 'purchased_at' => now()->subMonth()->toDateString(), 'quantity' => 80]);
            HotelPurchase::create(['hotel_id' => $h1->id, 'product_id' => $p3->id, 'purchased_at' => now()->subDays(5)->toDateString(), 'quantity' => 20]);
        }

        if (Delivery::count() === 0 && $livreur) {
            $d1 = Delivery::create([
                'number' => 'DEL-001',
                'hotel_id' => $h1->id,
                'product_id' => $p1->id,
                'quantity' => 25,
                'planned_date' => now()->subDays(2)->toDateString(),
                'assigned_employee_id' => $livreur->id,
                'status' => Delivery::STATUS_LIVREE,
            ]);
            DeliveryHistory::create([
                'delivery_id' => $d1->id,
                'user_id' => $livreur->id,
                'action' => 'status_change',
                'from_value' => Delivery::STATUS_ASSIGNEE,
                'to_value' => Delivery::STATUS_LIVREE,
                'created_at' => now()->subDays(2),
            ]);

            $d2 = Delivery::create([
                'number' => 'DEL-002',
                'hotel_id' => $h2->id,
                'product_id' => $p2->id,
                'quantity' => 50,
                'planned_date' => now()->toDateString(),
                'assigned_employee_id' => $livreur->id,
                'status' => Delivery::STATUS_ASSIGNEE,
            ]);

            Delivery::create([
                'number' => 'DEL-003',
                'hotel_id' => $h2->id,
                'product_id' => $p3->id,
                'quantity' => 15,
                'planned_date' => now()->subDay()->toDateString(),
                'assigned_employee_id' => $livreur->id,
                'status' => Delivery::STATUS_ECHEC,
                'notes' => 'Réception fermée lors du passage.',
            ]);

            if (FieldReport::count() === 0) {
                FieldReport::create([
                    'number' => 'RAP-001',
                    'delivery_id' => $d1->id,
                    'employee_id' => $livreur->id,
                    'hotel_id' => $h1->id,
                    'report_date' => now()->subDays(2)->toDateString(),
                    'quantity' => 25,
                    'client_feedback' => 'Client très satisfait de la qualité du linge.',
                    'observations' => 'RAS',
                    'status' => FieldReport::STATUS_VALIDE,
                    'validated_by' => $admin?->id,
                    'validated_at' => now()->subDay(),
                ]);

                FieldReport::create([
                    'number' => 'RAP-002',
                    'delivery_id' => $d2->id,
                    'employee_id' => $livreur->id,
                    'hotel_id' => $h2->id,
                    'report_date' => now()->toDateString(),
                    'quantity' => 50,
                    'client_feedback' => 'Demande de devis pour oreillers supplémentaires.',
                    'status' => FieldReport::STATUS_A_VALIDER,
                ]);
            }
        }

        Invoice::updateOrCreate(
            ['code' => 'INV-2026-0001'],
            ['status' => Invoice::STATUS_NON_REGLEE, 'hotel_id' => $h1->id]
        );
        Invoice::updateOrCreate(
            ['code' => 'INV-2026-0002'],
            ['status' => Invoice::STATUS_REGLEE, 'hotel_id' => $h2->id]
        );

        if (HotelReminder::count() === 0) {
            HotelReminder::create([
                'hotel_id' => $h2->id,
                'user_id' => $commerciale?->id,
                'remind_at' => now()->toDateString(),
                'note' => 'Relancer pour la commande trimestrielle.',
            ]);
        }
    }
}
