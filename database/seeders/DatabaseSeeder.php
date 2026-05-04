<?php
namespace Database\Seeders;
use App\Models\{Don, User, Reclamation, Reservation, Review};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $admin = User::create(['nom'=>'Admin','prenom'=>'Super','email'=>'admin@donconnect.com','password'=>Hash::make('password'),'role'=>'admin','is_active'=>true]);
        $e1 = User::create(['nom'=>'Ben Ali','prenom'=>'Mohamed','email'=>'etudiant@donconnect.com','password'=>Hash::make('password'),'role'=>'etudiant','telephone'=>'+216 98 123 456','adresse'=>'Tunis','is_active'=>true]);
        $e2 = User::create(['nom'=>'Trabelsi','prenom'=>'Sarra','email'=>'sarra@donconnect.com','password'=>Hash::make('password'),'role'=>'etudiant','telephone'=>'+216 22 987 654','is_active'=>true]);
        $e3 = User::create(['nom'=>'Mejri','prenom'=>'Khalil','email'=>'khalil@donconnect.com','password'=>Hash::make('password'),'role'=>'etudiant','is_active'=>true]);

        $dons = [
            ['user_id'=>$e1->id,'titre'=>'Vélo de ville 26 pouces','description'=>'Vélo en bon état, idéal pour se déplacer en ville.','categorie'=>'Sport','etat_objet'=>'bon_etat','statut'=>'valide','ville'=>'Tunis','latitude'=>36.8190,'longitude'=>10.1658,'is_anonymous'=>false],
            ['user_id'=>$e1->id,'titre'=>'Lot de livres universitaires','description'=>'Livres de mathématiques, physique et chimie L1/L2.','categorie'=>'Livres','etat_objet'=>'bon_etat','statut'=>'valide','ville'=>'Tunis','latitude'=>36.8065,'longitude'=>10.1815,'is_anonymous'=>false],
            ['user_id'=>$e2->id,'titre'=>'Ordinateur portable HP','description'=>'HP Core i5, 8Go RAM, 256Go SSD. Fonctionne bien.','categorie'=>'Électronique','etat_objet'=>'bon_etat','statut'=>'valide','ville'=>'Sfax','latitude'=>34.7406,'longitude'=>10.7603,'is_anonymous'=>false],
            ['user_id'=>$e2->id,'titre'=>'Table de bureau IKEA','description'=>'Table blanche 120x60cm en excellent état.','categorie'=>'Mobilier','etat_objet'=>'neuf','statut'=>'valide','ville'=>'Sousse','latitude'=>35.8254,'longitude'=>10.6360,'is_anonymous'=>true],
            ['user_id'=>$e3->id,'titre'=>'Vêtements homme T. M','description'=>'Lot de 10 vêtements en taille M.','categorie'=>'Vêtements','etat_objet'=>'bon_etat','statut'=>'en_attente','ville'=>'Nabeul','latitude'=>36.4519,'longitude'=>10.7340,'is_anonymous'=>false],
            ['user_id'=>$e3->id,'titre'=>'Console PlayStation 3','description'=>'PS3 avec 2 manettes et 5 jeux.','categorie'=>'Jeux','etat_objet'=>'bon_etat','statut'=>'valide','ville'=>'Monastir','latitude'=>35.7643,'longitude'=>10.8113,'is_anonymous'=>true],
        ];
        $donModels = [];
        foreach ($dons as $d) $donModels[] = Don::create($d);

        // Réservations
        $res1 = Reservation::create(['don_id'=>$donModels[0]->id,'user_id'=>$e2->id,'statut'=>'accepte','message'=>'Bonjour, je suis intéressé par ce vélo !']);
        $res2 = Reservation::create(['don_id'=>$donModels[2]->id,'user_id'=>$e1->id,'statut'=>'accepte','message'=>'Parfait pour mes études !']);
        Reservation::create(['don_id'=>$donModels[1]->id,'user_id'=>$e3->id,'statut'=>'en_attente','message'=>'Ces livres me seraient très utiles.']);

        // Reviews
        Review::create(['don_id'=>$donModels[0]->id,'user_id'=>$e2->id,'reviewed_user_id'=>$e1->id,'rating'=>5,'commentaire'=>'Très bon donateur, vélo en parfait état. Merci !','is_visible'=>true]);
        Review::create(['don_id'=>$donModels[2]->id,'user_id'=>$e1->id,'reviewed_user_id'=>$e2->id,'rating'=>4,'commentaire'=>'Ordinateur conforme à la description. Livraison rapide.','is_visible'=>true]);
        Review::create(['don_id'=>$donModels[1]->id,'user_id'=>$e3->id,'reviewed_user_id'=>$e1->id,'rating'=>5,'commentaire'=>'Excellent ! Les livres sont en très bon état.','is_visible'=>true]);

        // Réclamations
        Reclamation::create(['user_id'=>$e1->id,'sujet'=>'Problème avec une réservation','message'=>'Le donateur ne répond plus à mes messages.','statut'=>'en_attente']);
        Reclamation::create(['user_id'=>$e2->id,'sujet'=>'Don supprimé par erreur','message'=>'Mon don a été supprimé sans raison.','statut'=>'traite','reponse_admin'=>'Votre don ne respectait pas les règles. Veuillez relire nos CGU.']);
    }
}
