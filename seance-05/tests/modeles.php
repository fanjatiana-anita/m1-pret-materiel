<?php
define('DB_FILE', sys_get_temp_dir() . '/pret-test-' . getmypid() . '.sqlite');

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

$echecs = 0;
$total = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs, $total;
    $total++;
    if ($condition) {
        echo "OK     $message\n";
    } else {
        echo "ÉCHEC  $message\n";
        $echecs++;
    }
}

$pretValide = [
    'emprunteur'  => 'Aina',
    'email'       => 'aina@example.com',
    'equipement'  => 3,
    'date_sortie' => '2026-12-28',
    'date_retour' => '2026-12-30',
    'remarques'   => '',
];

verifier(count(Equipement::tous()) === 4, 'tous() sans recherche renvoie 4 équipements');
verifier(count(Equipement::tous('Vidéo')) === 1, "tous('Vidéo') renvoie 1 équipement");
verifier(count(Equipement::tous("' OR 1=1 --")) === 0, 'tous() avec une injection ne renvoie rien');

$equipement = Equipement::trouver(3);
verifier($equipement !== false && $equipement['reference'] === 'RP-003', 'trouver(3) renvoie RP-003');
verifier(Equipement::trouver(999) === false, 'trouver(999) renvoie false');

verifier(count(Equipement::disponibles()) === 2, 'disponibles() renvoie 2 équipements');

verifier(Pret::valider($pretValide) === [], 'valider() accepte un prêt correct');
verifier(count(Pret::valider(['email' => 'pas-un-email'] + $pretValide)) === 1, 'valider() refuse un e-mail invalide');
verifier(count(Pret::valider(['equipement' => 2] + $pretValide)) === 1, 'valider() refuse un équipement déjà prêté');
verifier(count(Pret::valider(['date_retour' => '2026-12-01'] + $pretValide)) === 1, 'valider() refuse un retour avant la sortie');
verifier(Pret::valider(['date_retour' => '2027-01-11'] + $pretValide) === [], 'valider() accepte un prêt de 14 jours');
verifier(count(Pret::valider(['date_retour' => '2027-01-12'] + $pretValide)) === 1, 'valider() refuse un prêt de 15 jours');

Pret::enregistrer($pretValide);
verifier(Equipement::trouver(3)['etat'] === 'Prêté', "enregistrer() passe l'équipement à Prêté");
$pret = Pret::deEquipement(3)[0];
verifier($pret['emprunteur'] === 'Aina' && $pret['date_retour_effective'] === null, 'le prêt enregistré est en cours');

Pret::rendre((int) $pret['id']);
verifier(Equipement::trouver(3)['etat'] === 'Disponible', "rendre() remet l'équipement à Disponible");
verifier(Pret::trouver((int) $pret['id'])['date_retour_effective'] === date('Y-m-d'), 'rendre() enregistre la date du jour');

$retards = Pret::enRetard();
verifier(count($retards) === 1 && $retards[0]['emprunteur'] === 'Hery', 'enRetard() renvoie le prêt de Hery');
verifier($retards[0]['jours_retard'] > 0 && $retards[0]['reference'] === 'PC-014', 'enRetard() donne la référence et les jours de retard');
Pret::rendre((int) $retards[0]['id']);
verifier(Pret::enRetard() === [], 'enRetard() ignore un prêt rendu');

unlink(DB_FILE);

echo "\n" . ($total - $echecs) . " / $total vérifications réussies\n";
exit($echecs > 0 ? 1 : 0);
